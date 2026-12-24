# Improvements in this revision

## Reliability

- Repaired the broken `database.php` structure and removed duplicate/orphaned methods.
- Fixed the `mood19.php` parse error and rewrote the malformed `security.php`.
- Made database connections lazy so a DB outage does not prevent basic bot commands.
- Added guards for invalid JSON, missing update fields, callback queries, and request size.

## Security

- Removed credentials from tracked files and added safe `.env.example` values.
- Replaced query-string bot-token authentication with Telegram's `secret_token` header and `hash_equals`.
- Added prepared-statement parameter binding and identifier validation.
- Prevented token-bearing URLs and exception messages from being written to logs.
- Added HTTPS media URLs, HTML escaping, safe path checks, and legacy HTTP guards.

## Maintainability

- Centralized environment loading and security headers in `config.php`.
- Separated routine info logs from error logs.
- Updated deployment scripts and documentation to match the actual root-level layout.
- `prepare_upload.sh` builds a package without `.env`, runtime data, or legacy mood files.

Legacy source files remain for reference because they contain different custom behavior; they are guarded and excluded from the maintained deployment package rather than silently deleted.
