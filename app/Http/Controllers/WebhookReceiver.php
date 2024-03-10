<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WebhookLog;
use OpenAI;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WebhookReceiver extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->all();
        $source = $request->header('User-Agent') ?? 'Unknown Source';
        
        $log = WebhookLog::create([
            'source' => $source,
            'payload' => $payload, // Casts to JSON automatically
        ]);

        // Simple heuristic: if the payload contains "error" or "failed"
        $jsonString = json_encode($payload);
        if (stripos($jsonString, '"error"') !== false || stripos($jsonString, '"failed"') !== false) {
            $this->diagnoseAndAlert($log);
        }

        return response()->json(['status' => 'received'], 200);
    }

    protected function diagnoseAndAlert(WebhookLog $log)
    {
        try {
            if (env('OPENAI_API_KEY', 'mock') === 'mock') {
                $summary = "Mock Diagnosis: The webhook failed due to a mock error in the payload.";
            } else {
                $client = OpenAI::client(env('OPENAI_API_KEY'));
                
                $prompt = "You are a DevOps assistant. I received a failing webhook payload from '{$log->source}'. " .
                          "Read the JSON and explain in 1-2 plain English sentences WHY it failed. Do not just repeat the JSON.\n\n" .
                          "Payload:\n" . substr(json_encode($log->payload), 0, 2000);

                $result = $client->chat()->create([
                    'model' => 'gpt-3.5-turbo',
                    'messages' => [['role' => 'user', 'content' => $prompt]],
                    'max_tokens' => 150
                ]);

                $summary = trim($result->choices[0]->message->content);
            }

            // Send Discord Alert
            if ($discordUrl = env('DISCORD_WEBHOOK_URL')) {
                Http::post($discordUrl, [
                    'content' => "🚨 **Webhook Failure Alert** ({$log->source})\n\n**Diagnosis:** {$summary}\n\n*Log ID: {$log->id}*"
                ]);
            } else {
                Log::warning("Discord webhook URL not set. Diagnosis: " . $summary);
            }

        } catch (\Exception $e) {
            Log::error("Failed to diagnose webhook {$log->id}: " . $e->getMessage());
        }
    }
}
