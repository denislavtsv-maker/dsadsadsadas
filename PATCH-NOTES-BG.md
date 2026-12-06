# AUREON — бележки за поправката

## Коренна причина
URL версията на изображенията се правеше от `updated_at` с точност до секунда. Това не е уникален cache key за всяка подмяна и браузърът може да показва предишния файл.

## Поправки
- Asset URL използва уникалния `uploads.id`.
- Публичният asset manifest отговаря с `Cache-Control: no-store`.
- Image endpoint проверява `v` и пренасочва старите версии към актуалния upload ID.
- Валидните версионирани image URL адреси използват immutable caching.
- Standalone admin media preview използва upload ID.
- `site-assets-bridge.js` презарежда asset manifest на 12 секунди и не дублира React-managed logo.
- HTML добавя cache-busting параметър към bridge файла.
- React source patch изпраща update event и валидира, че публичният manifest вижда качения ресурс.

## Проверки
- PHP lint: `api/v1/index.php` — PASS.
- PHP lint: `admin-media.php` — PASS.
- JavaScript syntax: `site-assets-bridge.js` — PASS.
- Проверени са всички asset URL генератори: manifest, admin list, upload response и standalone preview.
- ZIP цялост: PASS.

## Не е тествано тук
Няма директен достъп до реалната MySQL база и cPanel файловата система, затова реално качване в production не е симулирано.
