# AUREON V3 Phase 2 — cPanel login/API repair

Този архив е **overlay пакет за съществуващия cPanel AUREON**, не е нов празен сайт. Разархивирай го в HOME директорията на акаунта, едно ниво над `public_html`.

## Какво поправя
- Включва актуалния `public_html/api/v1/index.php`, който липсваше от предишния CPANEL ZIP.
- Използва Argon2id, ако PHP го поддържа; иначе Argon2i; иначе `PASSWORD_DEFAULT`.
- Регистрация, password reset и rehash след успешен login използват един и същ избран алгоритъм.
- Ако акаунт има Argon hash, който текущият PHP не може да обработи, API връща отделен код `password_algorithm_unavailable`.
- API връща по-ясни безопасни кодове при липсваща таблица, отказан достъп до DB, липсваща база или недостъпен DB host.
- Синхронизира външния `aureon-private` backend и защитеното резервно копие в `public_html/api/v1/_private`.

## Преди Extract
1. Направи backup на `public_html/` и `aureon-private/`.
2. В phpMyAdmin направи Export на базата `aureonbase`.
3. Увери се, че имаш работещия стар `aureon-private/config.php`.

## Инсталиране
1. Качи `AUREON_V3_PHASE2_CPANEL_LOGIN_FIXED.zip` в HOME директорията, на същото ниво като `public_html`.
2. Натисни Extract и разреши замяна на файловете.
3. **Не изтривай и не заменяй**:
   - `aureon-private/config.php`
   - `aureon-private/uploads/` и съдържанието му
   - `public_html/api/v1/_private/config.php`, ако вече го имаш
   - съществуващи потребителски файлове и изображения
4. Провери, че се получи:
   - `/home/ACCOUNT/aureon-private/core.php`
   - `/home/ACCOUNT/aureon-private/actions.php`
   - `/home/ACCOUNT/aureon-private/config.php` (старият)
   - `/home/ACCOUNT/public_html/api/v1/index.php`
   - `/home/ACCOUNT/public_html/api/v1/_private/core.php`
5. Не променяй permissions към 777. Запази работещите cPanel права; ориентировъчно public директории 755, public файлове 644, private директории 750/755, private файлове 640/644 според PHP handler-а.

## SQL миграции 012 и 015
Този пакет включва две безопасни помощни SQL поправки:
- `database/PATCH-012-MUTED-USERS-IF-MISSING.sql`
- `database/015_workspace_pins.sql`

За 012 провери:
`SHOW TABLES LIKE 'muted_users';`
- Ако таблицата липсва, изпълни `PATCH-012-MUTED-USERS-IF-MISSING.sql`.
- Ако таблицата съществува, не е нужно да изпълняваш patch-а. Той използва `CREATE TABLE IF NOT EXISTS` и `INSERT IGNORE`, но все пак направи backup.

За 015 провери:
`SELECT version FROM schema_migrations WHERE version='015_workspace_pins';`
- Ако има резултат, **не импортирай** миграцията повторно.
- Ако няма резултат, направи backup и изпълни `database/015_workspace_pins.sql`.
- Не импортирай отново миграции 001–014.
- Липсващи таблици 011/012/015 вече не трябва да блокират самото влизане; съответните sticker/reaction/mute/pin функции остават частично недостъпни до поправка на схемата.

## Проверка
1. Отвори `https://aureon-ai.online/api/v1/health-check.php`.
2. Провери `extensions.pdo_mysql`, `extensions.mbstring`, `config`, `database_connection`, `migrations.missing`, `tables` и `password_algorithm`.
3. Ако health-check отчете всичко наред, отвори `https://aureon-ai.online/api/v1/session`. Трябва да върне JSON с `csrf` и `authenticated`.
4. Опитай login. Ако акаунтът е с неподдържан Argon хеш, ще получиш `password_algorithm_unavailable`; използвай password recovery, за да запишеш паролата с поддържания от хостинга алгоритъм.
5. **След проверката изтрий** `public_html/api/v1/health-check.php`, защото това е временен диагностичен endpoint.

## Важно
- Не се включва live `config.php`, DB парола, API ключ или uploads.
- Не се изисква нов Node build за този backend/login fix. Съществуващият frontend остава на място.
- Source ZIP съдържа React/TypeScript изходния код и новите UI error messages; този CPANEL overlay не заменя компилираните frontend assets.
- Реален login към production DB може да се докаже само на твоя cPanel след Extract.
