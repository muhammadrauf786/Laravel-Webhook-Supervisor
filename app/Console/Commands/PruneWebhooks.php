<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\WebhookLog;

class PruneWebhooks extends Command
{
    protected $signature = 'webhooks:prune';
    protected $description = 'Delete webhook logs older than 30 days to prevent database bloat.';

    public function handle()
    {
        $deleted = WebhookLog::where('created_at', '<', now()->subDays(30))->delete();
        $this->info("Pruned {$deleted} old webhook logs.");
        return 0;
    }
}
