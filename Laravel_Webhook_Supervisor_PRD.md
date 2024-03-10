# Product Requirements Document (PRD)

**Project Title:** Laravel Webhook Supervisor
**Category:** PHP/Laravel - AI SaaS
**Target Audience:** Backend Developers, Integrators.

## 1. Executive Summary & Objective
Managing failing webhooks from Stripe or GitHub is stressful. The "Laravel Webhook Supervisor" is a centralized logging application. It receives webhooks, logs the payload to the database, and if the payload contains an "error" or "failed" status, it uses an LLM to read the JSON and send a Slack/Discord alert explaining *why* the webhook failed in plain English.

## 2. Core Features & Capabilities
- **Universal Receiver:** A catch-all route (`/api/webhooks/receive`) that accepts any JSON payload.
- **JSON Flattening & Search:** Stores payloads in a MySQL `JSON` column, allowing the user to search past webhooks via the Laravel dashboard.
- **AI Diagnostics:** Instead of just sending a raw JSON dump to Slack, the LLM summarizes the issue (e.g., "Stripe payment failed because the customer's card expired").

## 3. Technical Specifications & Architecture
- **Language/Framework:** PHP 8.2+, Laravel 10/11.
- **Paradigm:** Developer Tooling / Observability.
- **Dependencies:** `openai-php/client`, `laravel/slack-notification-channel` (or HTTP client for Discord).

### 3.1 Required Directory Structure
```text
Laravel_Webhook_Supervisor/
├── Laravel_Webhook_Supervisor_PRD.md
├── README.md
├── composer.json
├── .gitignore
├── LICENSE
├── app/
│   ├── Http/Controllers/WebhookReceiver.php
│   ├── Notifications/DiscordAlert.php
│   └── Models/WebhookLog.php
├── public/
│   └── index.php
└── routes/
    ├── api.php
    └── web.php
```

## 4. Organic Git & Anti-Bot Strategy
- **README Style:** "DevOps / SRE" style.
- **Commit Strategy (Backdating Script):**
  - **Commit 1:** Message: `Init Webhook Supervisor`.
  - **Commit 2:** Message: `Add catch-all API route and JSON column storage`.
  - **Commit 3:** Message: `Add LLM JSON diagnostics and Discord notification channel`.

## 5. Security & Edge Cases
- **Database Bloat:** Webhooks happen thousands of times a day. The system MUST include a scheduled Artisan command (`php artisan webhooks:prune`) that deletes `WebhookLog` records older than 30 days to prevent the database from exploding in size.
