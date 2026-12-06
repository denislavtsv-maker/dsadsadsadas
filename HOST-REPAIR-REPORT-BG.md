# AUREON — Hosting compatibility repair report

## Открити проблеми в качения ZIP

1. **Грешен deployment root / потенциален бял екран:** ZIP-ът съдържаше root `index.html` от Figma/Vite, който има празен `#root`, докато истинският production `index.html` беше вътре в `production/`. Извличане на целия първоначален ZIP директно в `public_html` можеше да остави сайта да обслужва празния Vite shell. Финалният deployment ZIP е flatten-нат от `production/` и поставя production `index.html` в архива на кореново ниво.
2. **API bootstrap фатална грешка:** `api/v1/index.php` предпочиташе `api/v1/_private/`, която съдържа само `core.php` и `actions.php`, а след това изискваше `workspace_v8.php`, `integrations_v8.php`, `billing_v8.php` и `communities_v8.php` от същата непълна директория. Това води до PHP `require` грешка и API `server_internal_error`/503. Поправено е да зарежда пълния backend от `public_html/aureon-private/` и да проверява всички задължителни модули.
3. **Несинхронизиран backend mirror:** `aureon-private/core.php` не беше идентичен с `api/v1/_private/core.php`. Синхронизирано е копието; `actions.php` също е синхронизиран.
4. **Admin Media Manager:** кодът избираше непълния `api/v1/_private` за core helpers. Поправено е да използва пълния `aureon-private` източник.
5. **Непълен health-check:** проверяваше само миграции до 020 и пропускаше втората миграция 015, както и 021–025 и техните таблици/колони. Добавени са 26 migration markers, новите таблици/колони и важните ENUM стойности за pins, notices и channel messages.
6. **Защита на вътрешни файлове:** `docs/`, `tests/` и `translations/` не бяха изрично блокирани в root `.htaccess`. Добавени са забрани и локални `.htaccess` защити.
7. **Health-check критерии:** вече включват PHP 8.3+, нужните PHP extensions и writable uploads директория.

## Проверки, изпълнени локално

- ZIP integrity на оригиналния архив — PASS.
- PHP lint — всички 15 PHP файла в production — PASS (локална среда PHP 8.4.24).
- Зареждане на всички шест backend модула чрез PHP CLI — PASS.
- `aureon-private/core.php` и `api/v1/_private/core.php` — byte-identical.
- `aureon-private/actions.php` и `api/v1/_private/actions.php` — byte-identical.
- 118 относителни ESM импорта — 0 липсващи локални файла.
- JavaScript syntax check — 44 файла — PASS.
- Локално HTTP извикване на `api/v1/health-check.php` — backend намерен и шестте backend модула отчетени; отговорът е 503, защото тази изолирана среда няма config.php и няма pdo_mysql/mbstring.
- Финален flattened cPanel ZIP — `unzip -t` — PASS; коренът съдържа production `index.html` и `.htaccess`, няма `production/` wrapper, тестови скриптове или реален `config.php`.

## НЕ Е ТЕСТВАНО

- Реалната база MariaDB на cPanel.
- PHP 8.3 на конкретния хостинг (локалният PHP е 8.4.24).
- Наличието и съдържанието на частния `~/aureon-private/config.php`.
- Реалните права за запис в uploads на хостинга.
- Apache `mod_rewrite`/`mod_headers` на конкретния акаунт.
- Външната достъпност на `esm.sh` от браузъра на посетителите; изходящият DNS от локалната среда е ограничен.
- Истински автентикиран браузърен E2E тест с реална MariaDB.

## Важни условия преди production

- Използвай flattened ZIP, не оригиналния Figma project ZIP.
- Запази частния config извън `public_html`.
- Приложи само миграциите, които `health-check.php` отчита като липсващи, след backup.
- Не публикувай пароли, `rate_key`, session cookies или CSRF токени.
