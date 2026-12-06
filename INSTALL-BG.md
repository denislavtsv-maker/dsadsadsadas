# AUREON — инсталиране на cPanel / public_html

## Какво съдържа този архив

Този архив е **flattened production ZIP**: съдържанието му е директно коренът на сайта. Вътре няма външна папка `production/` и няма dev `index.html` от Figma/Vite. Извличай съдържанието директно в `public_html`.

## 1. Backup и файлове

1. Направи backup на целия `public_html` и MySQL/MariaDB базата.
2. Направи отделно копие на частната конфигурация `~/aureon-private/config.php` и uploads директорията.
3. Качи този ZIP в `public_html` и Extract с Replace/Overwrite.
4. **Не изтривай и не презаписвай** `~/aureon-private/config.php` или частните uploads.
5. Не качвай файла `config.php` в `public_html`. В архива има само `config.example.php`.

## 2. Backend структура — важна поправка

Текущият API вече зарежда пълния backend от:

`public_html/aureon-private/`

Тази директория трябва да съдържа:

- `core.php`
- `actions.php`
- `workspace_v8.php`
- `integrations_v8.php`
- `billing_v8.php`
- `communities_v8.php`

Копията `api/v1/_private/core.php` и `api/v1/_private/actions.php` са синхронизирани с основните файлове. API не трябва да използва непълната `_private` директория като източник на всички backend модули.

Частната конфигурация остава извън `public_html`, по подразбиране `~/aureon-private/config.php`. Конфигурацията трябва да съдържа реалните `dsn`, `db_user`, `db_password`, HTTPS `origin`, `rate_key` (поне 32 случайни знака) и абсолютен път към `uploads`.

Ако вече имаш работещ `config.php`, не го генерирай отново и не променяй паролата.

## 3. PHP настройки в cPanel

Избери PHP **8.3 или по-нова съвместима версия** и включи:

- `pdo`
- `pdo_mysql`
- `mbstring`
- `fileinfo`
- `session`

`.user.ini` в архива задава лимити за качвания и памет. API ограничава отделните файлове до 5 MB.

Увери се, че Apache `mod_rewrite` и `mod_headers` са налични. Без `mod_rewrite` API маршрутите и SPA deep links няма да работят правилно.

## 4. SQL миграции

**Не изпълнявай всички миграции на сляпо върху съществуваща база.**

1. Отвори `/api/v1/health-check.php`.
2. Провери `checks.migrations.missing`, `checks.tables.names` и `checks.columns.names`.
3. Направи нов backup на базата.
4. В phpMyAdmin изпълни само липсващите SQL файлове от `database/` в следния ред:

`001_core` → `002_spaces` → `003_languages` → `004_progress` → `005_security` → `006_account_safety` → `007_store_v2` → `008_profile_progress` → `009_message_reactions` → `010_content_reactions` → `011_stickers` → `012_safety_mutes` → `013_password_recovery` → `014_site_assets` → `015_conversation_workspace` → `015_workspace_pins` → `016_channel_management` → `017_channel_sections` → `018_community_stickers` → `019_community_roles_permissions` → `020_community_attachments` → `021_messaging_v8_foundation` → `022_message_pinboard` → `023_aureon_workspace` → `024_billing` → `025_community_operations` → `026_light_theme_default` → `027_profile_glow` → `028_light_theme_rollout`.

Има две отделни миграции с номер 015. И двете трябва да присъстват в `schema_migrations`. `PATCH-012-MUTED-USERS-IF-MISSING.sql` е само възстановителен patch при липсваща таблица `muted_users`; не го изпълнявай рутинно.

Миграциите са адитивни за MariaDB. Въпреки това направи backup преди DDL операциите.

## 5. Проверка след deployment

Отвори:

- `https://ТВОЯТ-ДОМЕЙН/` — трябва да зареди production AUREON интерфейса.
- `https://ТВОЯТ-ДОМЕЙН/api/v1/health-check.php` — очаквано `ok: true` след конфигуриране на PHP, config, uploads и всички миграции.
- `https://ТВОЯТ-ДОМЕЙН/api/v1/session` — очаквано HTTP 200 и JSON със `csrf` и `authenticated`.

След това тествай вход, изход, профил, общности, директни съобщения и качване на файл.

Ако `health-check.php` връща грешка, запази целия JSON и PHP error log. Не публикувай `config.php`, DB паролата, `rate_key`, session cookies или CSRF стойности.

## 6. Важно за белия екран

Frontend използва React/React Router/Lucide от pinned ESM адреси в `esm.sh`. Браузърът на посетителя трябва да има достъп до `https://esm.sh`. Ако CDN е блокиран, началният екран показва boot error вместо безкраен бял екран. Google Fonts също се зареждат външно, но не са критични за функционалността.

Тази среда не е свързана с твоя cPanel и не може да потвърди реалната DNS, PHP 8.3, config, MySQL или Apache конфигурация на хостинга.


### Profile Glow (нова миграция)

Ако `027_profile_glow` липсва в `schema_migrations`, приложи еднократно `database/027_profile_glow.sql`. Тя добавя само `users.profile_glow`; не променя снимки или останали настройки. Health Check вече очаква и колоната `users.profile_glow`.


## Profile Surface release 2 — компактни канали, чат и единна корица

- Ако липсва `027_profile_glow`, приложи `database/027_profile_glow.sql` за запазване на цвета на профилното сияние.
- Ако липсва `028_light_theme_rollout`, приложи `database/028_light_theme_rollout.sql` еднократно. Тя задава светла тема на всички съществуващи профили при първото прилагане; след това потребителите могат отново да изберат тъмна тема.
- Светлата тема остава DB default за нови акаунти. Не изпълнявай вече приложена миграция повторно и не презаписвай `aureon-private/config.php`.
- API build за тази версия: `20261206-profile-surface-2`.
