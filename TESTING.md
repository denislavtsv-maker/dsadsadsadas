# Verification

## Build and browser smoke suite

Run these commands from the standalone `source/` folder on a local machine with Node.js and pnpm installed. The browser smoke suite uses Playwright route interception; its API check uses a test session response, not a live PHP server. `CHROMIUM_PATH` can override `/usr/bin/chromium`.

```sh
pnpm install
pnpm run typecheck
VITE_AUREON_MODE=demo pnpm run build
pnpm run test:smoke -- demo
pnpm run build
pnpm run test:smoke -- api
find ../aureon-private ../public_html/api -name '*.php' -exec php -l {} \;
```

The demo suite checks navigation, direct paths, a refresh, width/overflow at 1920/1440/1366/1024/768/390/360 on the home, message, and store layouts, mobile menu, form validation, filter/search, persisted demo post and message draft, unlocking Eclipse, Vault, locale, and browser exceptions. It does not establish visual correctness of every page at every width.

## PHP integration checklist (HTTPS staging host)

- Run migrations on a clean MySQL/MariaDB database. Verify both schema records. Register two non-admin accounts, match the secure cookie attributes and confirm the CSRF token rotates at login and logout. Verify credential, origin, CSRF, and rate-limit errors.
- In two isolated browser contexts, confirm friend accept/reject/block, post visibility after a privacy toggle, group-member ACL and cross-thread reply denial, read receipts, typing expiry, and notification behavior with mutes/preferences.
- As user B, request user A's Vault records, AI history, private-circle channels and attachment IDs; verify unauthorized operations fail. Verify intended access via a message, disabled account authorization, secure serving of allowed uploads, oversized/rejected formats, and downloads after removing shared references.
- Verify owner-only community role changes, private invitations/join/leave, room invitation and moderator visibility, and the explicit unavailable AV/AI states.
- Attempt moderation as an ordinary user. Then use an administrator to resolve one report and suspend a test user, verify affected account sessions are invalidated, and verify the two audit records. Verify double purchase cannot double-debit a SKU; seed a sandbox credit manually for this test only.
- Review cPanel/PHP logs, observed query counts, and response sizes. Add migrations, browser accessibility testing, versioned backups, email/account recovery, operational quotas, and load testing before opening registration to the public.
