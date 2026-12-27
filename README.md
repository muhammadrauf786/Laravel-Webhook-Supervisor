# Laravel Webhook Supervisor: Receiver Sketch

A Laravel sketch that stores incoming webhook payloads, searches them for failure language, and asks a model for a plain English Discord alert.

Write-up with honest limits: https://muhammadrauf.com/laravel-webhook-receiver-signature-verification-idempotency/

## Honest scope first

This is a sketch, not a safe universal webhook receiver. Do not point a real provider at it until signature verification, deduplication, queued processing, and the missing Laravel shell exist.

- No sender verification. The public POST route has no provider signature check, timestamp tolerance, authentication, allowlist, rate limit, payload size cap, or content type policy. The stored source is the caller supplied User-Agent header, so any script can claim to be Stripe or GitHub and trigger storage, model spend, and a Discord alert.
- Raw evidence is discarded. Parsed request input is stored through a JSON cast, while the exact signed body, signature header, event identifier, delivery identifier, timestamp, and other headers are lost. Exact replay and later signature verification are impossible.
- Duplicates are not handled. There is no provider field, event identifier, unique index, or idempotency check, so normal provider retries create repeated logs, diagnoses, and alerts.
- Failure detection is a substring search for quoted error or quoted failed anywhere in the re-encoded payload. Successful events with an error count can alert, while declined, cancelled, disputed, or failure status events can pass silently. Event type and severity are never extracted.
- Slow work happens before acknowledgement. Database storage, model diagnosis, and Discord delivery run synchronously, so a slow diagnosis can cause a provider timeout and another retry. There is no queue, processing state, alert state, dead letter handling, or replay.
- Mock diagnosis is labelled in the alert text, which is a credit, but it still sends an invented explanation to Discord when configured and mock mode is not stored on the log. An empty key slips past the mock check. Configuration is read directly from the environment and the model name is hardcoded with no timeout, retry, or cost ceiling.
- Only the first 2,000 characters of the re-encoded payload reach the prompt, so the relevant nested error can be cut away. Source and payload text are prompt injection surfaces, sensitive fields are not redacted, the summary is unvalidated, and Discord mass mentions are not suppressed. Discord HTTP failures are not checked or stored.
- The promised dashboard, JSON flattening, and search do not exist. The web route returns a welcome view that is not committed. The promised Discord notification class is absent.
- The prune command deletes logs older than 30 days in one query, but nothing schedules it. Retention is hardcoded, deletion is not chunked, and unresolved failures expire on the same rule as harmless successes. Payload access control, redaction, archive, and legal hold are absent.
- The Laravel shell is missing: no artisan, bootstrap, configuration, environment example, migration, base controller, factory, views, lockfile, or tests. The front controller is empty. It is a project, not an installable package.

## What is in the code

- WebhookReceiver controller with receive, diagnose, and Discord alert logic.
- WebhookLog Eloquent model with source and payload fields and a JSON array cast.
- PruneWebhooks Artisan command deleting logs older than 30 days.
- API route for receiving webhooks and a web route returning a welcome view.
- Requirements document describing the intended dashboard and diagnostics.

## Installation

The committed code cannot assemble until the missing Laravel shell, configuration, environment example, migration, and views are added, or the classes are copied into an existing Laravel application. The intended local flow is:

```bash
git clone https://github.com/muhammadrauf786/Laravel-Webhook-Supervisor.git
cd Laravel-Webhook-Supervisor
composer install
```

Keep the receiver private or behind a test tunnel until provider signature verification, rate limits, deduplication, and queued processing exist.

## Configuration

Environment variable names referenced by the code:

- `OPENAI_API_KEY`
- `DISCORD_WEBHOOK_URL`

No environment example or boot time validation is committed. The model key is read directly from the environment with mock as the default. The model name is hardcoded with no timeout, retry, or cost ceiling configuration.

## Testing

No test suite is committed. Before real use, add signed fixture deliveries covering valid and invalid signatures, stale timestamps, duplicate event identifiers, out of order events, false positive and false negative classification, queue failure, Discord failure, mention suppression, redaction, replay, and scheduled chunked pruning.

Dependencies, Laravel, provider webhooks, model calls, and Discord delivery were not run in the 27 December 2026 check. This README is based on a static trace of the committed source.

## Build order

1. Assemble the Laravel shell or convert to a real package with provider, configuration, migration, authenticated dashboard, lockfile, and tests.
2. Store raw deliveries in a webhook inbox with provider, event identifier, event type, headers, hash, signature result, processing state, alert state, and a unique provider plus event identifier index.
3. Verify provider signatures over raw bytes with timestamp tolerance, quarantine invalid deliveries, and rate limit public routes.
4. Acknowledge after durable storage, then process in queued jobs with retries, dead letter state, and replay.
5. Classify by provider event type and documented status fields, redact before model use, validate summaries, and suppress mass mentions.
6. Schedule chunked retention with separate rules for successful, failed, and unresolved events.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Signed fixture deliveries only in issues and tests, never real provider payloads with customer data.

## License

MIT, see [LICENSE](LICENSE).
