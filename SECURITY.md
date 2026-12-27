# Security Policy

Supported version: v0.1.0, the initial public release.

The receiver route is public with no provider signature verification, timestamp tolerance, rate limit, payload cap, or deduplication, and the stored source is a caller supplied User-Agent header. Do not expose it to real providers until verification, inbox deduplication, queued processing, redaction, and mention suppression are built. Report security concerns privately through https://muhammadrauf.com/ai-solutions/ with fixture based reproduction details only.
