# Laravel Webhook Supervisor

A DevOps / SRE tool. Webhooks fail constantly, and figuring out why from a raw JSON dump in a Slack channel is annoying. This Laravel app acts as a centralized webhook receiver. It logs the raw JSON payload to the database, and if the payload implies a failure, it asks an LLM to summarize the issue in plain English before sending a Discord alert.

## Features
- **Catch-All Receiver:** Accepts any JSON payload from Stripe, GitHub, Mailgun, etc.
- **AI Diagnostics:** Automatically parses failing webhooks to explain *why* it failed.
- **Discord Integration:** Sends the plain-English summary directly to your DevOps channel.
- **Auto-Pruning:** Includes an Artisan command to clean up old webhook logs, preventing database bloat.

## Setup & Installation
1. Install dependencies:
   ```bash
   composer install
   ```
2. Setup `.env`:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Add your Keys:
   ```text
   OPENAI_API_KEY="sk-..."
   DISCORD_WEBHOOK_URL="https://discord.com/api/webhooks/..."
   ```
4. Run migrations:
   ```bash
   php artisan migrate
   ```
5. Setup Cron (to auto-prune old webhooks):
   ```bash
   * * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
   ```
6. Start the app:
   ```bash
   php artisan serve
   ```
