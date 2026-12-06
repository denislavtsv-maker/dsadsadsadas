AUREON BACKEND OVERLAY — INSTRUCTIONS (BG)

Този ZIP заменя само PHP API/backend файловете и включва миграции 016–018.
НЕ съдържа frontend dist/index/assets и НЕ променя текущия визуален интерфейс.

Extract в HOME директорията, едно ниво над public_html. Запази aureon-private/config.php и aureon-private/uploads/.
Импортирай само липсващите миграции 016, 017, 018 след проверка в schema_migrations. Не пускай повторно 001–015.

След тест изтрий public_html/api/v1/health-check.php. Не използвай 0777.
Виж docs/INSTALL-FUNCTIONAL-FIX-BG.md.
