# Contributing

Thanks for your interest in the Laravel Webhook Supervisor sketch.

## Setup

- PHP 8.2 or newer, Laravel 10 or 11
- Signed fixture deliveries only, never real provider payloads with customer data
- Verification, deduplication, and replay behaviour need tests before alert wording changes

## Process

- Open an issue first for provider verification, inbox schema, classification, queue, or retention changes.
- Add tests for invalid signatures, stale timestamps, duplicates, classification, Discord failure, and pruning.
- Mock output must stay labelled as mock output.
