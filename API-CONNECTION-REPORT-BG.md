# AUREON — Clean Orbit UI release / API compatibility report

Release: `20261205-clean-orbit-7`

## Какво се променя

Това е UI/layout release върху production source `app-v4-20261205`. Променени са:

- `app-v4-20261205/app/Account.js`: Settings получава визуална карта с реалния avatar/banner на текущия профил.
- `assets/aureon-v4-20261205/aureon-clean-orbit-20261205.css`: нова крайна stylesheet система за компактна навигация, по-широк community chat viewport, единствен скрол в историята, по-компактен direct messenger, профилни карти и Settings.
- `index.html`: зарежда Clean Orbit stylesheet и използва нов cache key.
- Всички локални JS imports: cache key е обновен до `20261205-clean-orbit-7`.

## API / Backend

PHP API, endpoint-ите, JSON договорите, CSRF механизма и SQL схемата не са променяни в този release. Backend остава от предходния API-connected release с build marker `20261205-ui-repair-5`.

Не се добавят SQL миграции. Не изпълнявай миграциите 001–020 повторно.

## Локални проверки за този пакет

- JavaScript syntax check: 35 модула — PASS.
- PHP syntax check: всички PHP файлове в `api/` и `admin-media.php` — PASS.
- Локални JS imports — PASS.
- Статични CSS/JS пътища в `index.html` — PASS.
- ZIP integrity — трябва да е PASS при release packaging.

## Не могат да бъдат потвърдени офлайн

- Реалната MySQL връзка и текущото състояние на `schema_migrations` на cPanel.
- Production uploads permissions, SSL cookies, rewrite правила и browser rendering на живия домейн.
- Реално запазване към production DB след инсталация.

За production потвърждение health check трябва да покаже `ok: true`, `database_connection: connected`, `migrations.missing: []`. API build header продължава да отразява backend marker `20261205-ui-repair-5` — това е очаквано, защото този release не променя PHP backend.
