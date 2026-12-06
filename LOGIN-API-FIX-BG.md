# AUREON V3 Phase 2 — login/API repair

## What was found
- The source ZIP contained the canonical `api/v1/index.php`, but the CPANEL ZIP did not include that entry point. Its own manifest said the API entry was "unchanged". This meant the updated API router from the source archive could be missed during cPanel installation.
- Registration, password reset and login rehash used `PASSWORD_ARGON2ID` unconditionally. Some cPanel PHP 8.3 builds do not have Argon2 support compiled in. In those builds, hashing or rehashing could throw and return a generic API 503 even after the password had verified.

## What changed
- Added a password algorithm selector in `aureon-private/core.php`: Argon2id when available, otherwise Argon2i, otherwise PHP `PASSWORD_DEFAULT`.
- Registration, successful-login rehash, and password reset now use the same compatible helper.
- Unknown-email login attempts use a dummy hash generated with the supported algorithm; real password hashes are never sent to the browser.
- If an existing account has an Argon hash that the active PHP build cannot verify, the API responds with `password_algorithm_unavailable` rather than an unexplained generic error. Password recovery can then set a supported hash.
- PDO failures now use safe, non-secret API codes for missing schema, denied database access, missing database, or unreachable host. Detailed exception messages remain in the server error log only.
- Synced `api/v1/_private/core.php` with `aureon-private/core.php`.
- Updated the health check to include migrations 014 and 015 and tables `site_assets` and `user_pins`.

## Deployment
- Extract `AUREON_V3_PHASE2_CPANEL_LOGIN_FIXED.zip` in the cPanel account HOME directory (one level above `public_html`).
- Keep the existing `aureon-private/config.php`, uploads, and user data. The ZIP intentionally contains no live config.php.
- Run migration `015_workspace_pins.sql` only if `015_workspace_pins` is not present in `schema_migrations`.
- No frontend rebuild is required for the backend login compatibility fix. The updated source ZIP includes frontend error-message mappings for a future build, but the cPanel patch does not replace current frontend assets.

## Verification limits
- PHP syntax and the password helper were tested locally.
- The actual cPanel PHP build, DB credentials, session cookie behavior and real login cannot be verified from this environment. Test on cPanel using `/api/v1/health-check.php`, then `/api/v1/session`, then a real login.
- Delete the public health-check endpoint after deployment/testing.

- Additional compatibility guards: missing optional tables for mute filtering, reactions, sticker metadata and workspace pins no longer abort the post-login workspace snapshot. The affected optional feature is returned empty/hidden until its migration is applied.


## Additional workspace compatibility
- The initial authenticated state projection calls `pinView()`. Before this repair, a missing `user_pins` table (migration 015 not yet applied) could make `/state` fail immediately after `/auth/login` succeeded. `pinView()` now returns an empty list when only that optional table is missing.
- The feed now falls back to the unmuted-filtered query if `muted_users` is absent, and logs that migration 012 is pending.
- Missing reaction tables/columns and sticker metadata migrations no longer abort the initial snapshot; those optional elements are returned empty/without sticker metadata until their migrations are applied.
- The pin action reports `pins_migration_required` if someone tries to use pins before migration 015.
