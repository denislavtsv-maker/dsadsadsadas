# AUREON Orbit

AUREON is a React/Vite communication workspace backed by the existing PHP 8.3 and MySQL/MariaDB REST API. The Make preview uses labeled local demo data. Production uses the same-origin `/api/v1/` backend and never falls back to demo data.

- [Source audit and phase gaps](docs/AUDIT.md)
- [Release report in Bulgarian](docs/RELEASE-BG.md)
- [cPanel installation and rollback](docs/CPANEL-BG.md)
- [Verification commands](docs/TESTING.md)
- [cPanel/API repair report in Bulgarian](docs/REPAIR-REPORT-BG.md)
- [Existing REST API](docs/API.md)

On Windows, run `BUILD-AUREON-CPANEL.bat` from the extracted source folder. It installs the locked dependencies, typechecks the source, tests the Unicode emoji catalogue, builds the production API-mode frontend, and creates `public/downloads/AUREON-Orbit-cPanel.zip`. Upload only that generated deployment ZIP to cPanel HOME; never upload the source ZIP to `public_html`. The deployment archive does not include production `config.php` or runtime uploads.
