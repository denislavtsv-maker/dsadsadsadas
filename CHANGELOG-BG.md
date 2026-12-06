# AUREON директен Extract release

- Frontend source от `AUREON_FUNCTIONAL_AUDIT_SOURCE_FIXED.zip` е transpiled до стандартни browser ES modules; няма TSX директно в браузъра.
- В production `index.html` сочи към реален `.js` entry, а не `/src/main.tsx`.
- Vite `import.meta.env` стойностите са фиксирани към production API режим (`/api/v1`).
- Включени са frontend функционалностите от source проекта: channel CRUD UI, channel icon studio, emoji picker, stickers, chat composer, community controls.
- PHP API, private backend и migrations са включени; реалният `config.php` не се презаписва.
- Added boot fallback screen вместо празна страница, ако browser ESM зависимости не се заредят.
- Framework packages are loaded from pinned esm.sh ESM URLs; internet access to esm.sh is required.

## UI / Scroll Repair (2026-12-05)
- Main application root is now a viewport-height flex shell; the main workspace owns vertical scrolling instead of locking all content behind body overflow.
- Community message history has its own bounded scroll viewport while the overall page remains scrollable.
- Channel management actions are now in a contextual menu opened from the channel row; right-click also opens the menu. The permanently visible inline action strip was removed.
- Channel menu supports rename/icon editor, move up/down and delete (subject to existing roles and backend permissions).
- Added Escape and outside-click dismissal.
- Softened panel corners, surfaces, borders, message bubbles and buttons; removed link underlines and replaced beige-looking primary buttons with a violet gradient.
- Route changes now reset the inner main viewport rather than calling window.scrollTo while the document itself is scroll-locked.


## Orbit Polish — профили, общности и права (2026-12-05)
- Настолен изглед с 90% визуален мащаб и компенсация спрямо viewport-а; таблети 92%, телефони 100%.
- Неактивните бутони и раздели са по-тъмни/приглушени, активното състояние запазва виолетовия акцент.
- Orbit pin е компактен pill бутон.
- Личният и публичният профил използват общ компактен layout: нормална височина на корицата, аватар върху нея, ясна идентичност и подредени секции. Премахнат е автоматично генерираният декоративен звезден блок от профилната страница.
- Общностите имат карти с корица и аватар; редакторът качва, заменя и премахва двете изображения.
- Добавени са персонализируеми роли с цвят, права, йерархия и разпределяне към членове. Сървърът проверява йерархията и действията.
- Добавени са права на ниво канал с наследяване/разрешаване/забраняване за всяка роля. Историята, изпращането, реакциите, анкетите, стикерите, файловете и модерацията се проверяват от PHP API.
- Каналите вече поддържат файлови прикачвания според `attach_files`; достъпът до файловете се проверява спрямо правото за виждане на съответния канал.
- Реакциите, action иконите и DM търсенето са уплътнени и ограничени в собствените си панели.
- Светлата тема е преработена с общи светли повърхности за навигация, карти, диалози, форми и панели.
- Нови additive миграции: `019_community_roles_permissions.sql` и `020_community_attachments.sql`.

## V8 layout pass 1 — съобщения и кръгове (чат)
- Добавен слой `assets/aureon-v8/aureon-v8-layout.css` (зарежда се последен, след aureon-v8-design.css). Само надграждащи правила, нищо не е премахнато.
- Кръгове: скрит декоративният банер над чата (≈70px), по-компактна шапка, канали 200–240px, съобщения 15px, полето за писане 40px и до 180px височина. Мобилно: каналите са хоризонтална лента, чатът получава височина от оставащия екран.
- Съобщения: по-широка колона за разговори (270px), шрифт 15px, поле за писане 44px, заглавието без описание.
- Без промени в бекенд, миграции и API. index.html: един нов `<link>`.
- Проверка: статичен мок със същата DOM структура и реалния CSS, Chrome, 4 размера екран. Реалното приложение не е тествано (esm.sh е блокиран в тази среда).

## V8 пакет 2 — групи без ограничение на участниците
- `actions.php` (и `api/v1/_private/actions.php`, идентични): махнат е горният лимит от 12 участника при създаване на групов разговор. Остават проверки: поне един участник, дедупликация, блокиране и приватни профили.
- Не е тествано в браузър и с MySQL (няма MySQL в тази среда). PHP синтаксисът е проверен.
- Забележка: създаването на групата вмъква участниците по един ред. За много големи групи (хиляди) е нужен отделен дизайн (канали/кръгове), не разговор.

## V8 финален пакет — дизайн слой, чат, групи, частичен V8
- Дизайн: `assets/aureon-v8/aureon-v8-theme.css` (зарежда се последен): стъклени панели, меки полета с фокус пръстен, градиентни основни бутони, по-мек чат балон, тънки скролбари, светла и тъмна тема, reduced-motion. Визуален слой, не мести кутии.
- Чат: `aureon-v8-layout.css` (пакет 1): по-голям чат за съобщения и кръгове, скрит декоративен банер, мобилна лента за канали.
- Групи: без горен лимит на участниците (пакет 2) в `actions.php` (двете копия).
- Частичният V8 пакет (design токени, миграция 021, scheduleMessage/cancelScheduled, dispatchScheduledMessages, история на редакциите) е включен непроменен.
- НЕ Е направено: UI за насрочване и списък, UI за история на редакциите, @споменавания с известия, галерия на разговора, общ pinboard, скрываем чат дълбоко в shell, модулите от спецификацията (общности 3.0, профили, известия, събития, геймификация, магазин, сигурност, админ, многоезичност, плащания). Миграция 021 не е приложена, MySQL не е тестван.
- Проверка: PHP синтаксис (4 файла, без грешки). Оформлението е проверено със статичен мок в Chrome (4 размера), реалното приложение не е тествано (esm.sh е блокиран в тази среда).

## V8 пакет — съобщения 3.0: насрочване в интерфейса
- Нов файл `app-v4-20261205/app/ScheduleBar.js`: бутон "Насрочи" до полето за съобщение (дата и час, 1 минута до 30 дни), списък с насрочените в разговора и бутон за отмяна.
- `app-v4-20261205/app/Messages.js`: импорт, бутонът за насрочване, списъкът и изпращане с действие scheduleMessage / cancelScheduled (бекендът вече го поддържа от частичния пакет).
- `aureon-private/core.php` и `api/v1/_private/core.php` (идентични): нов `scheduledView()` и ключ `scheduled` в snapshot, само за текущия потребител, само ако таблицата съществува.
- CSS за насрочването е добавен в `aureon-v8-theme.css`.
- НЕ Е ТЕСТВАНО: няма MySQL, esm.sh е блокиран. Проверено е само синтаксисът (esbuild за JS, php -l за PHP). Изисква миграция 021 преди да работи.

## V8 пакет — история на редакциите (съобщения 3.0)
- Нов файл `app-v4-20261205/app/EditHistory.js`: при редактирано съобщение се показва "Редактирано · история (N)" с предишните версии.
- `app-v4-20261205/app/Messages.js`: показва EditHistory вместо статичния етикет "Редактирано".
- `aureon-private/core.php` и `api/v1/_private/core.php` (идентични): `editHistoryView()` и ключ `editHistory` в snapshot (до 300 последни записа за разговорите на потребителя). Работи само след миграция 021.
- НЕ Е ТЕСТВАНО: без MySQL и браузър. Проверено: синтаксис (esbuild, php -l).

## Неизпълнено към този момент
- @споменавания с известия (таблица message_mentions е в миграция 021, логиката при изпращане не е написана).
- Галерия на разговора (медия от съществуващите uploads).
- Общ pinboard през разговорите.
- Скрываем чат като отделен панел в shell и място за чата в общността.
- Дизайн система за Shell, Profile и Community по екрани; адаптиране на Messages на телефон.
- Модулите от спецификацията: общности 3.0, профили, известия, събития, геймификация, магазин, сигурност, админ, многоезичност, плащания.
- Live Rooms, OpenAI и Stripe: нужни са външни ключове и инфраструктура.

## V8 пакет 1 — @споменавания, галерия, общ pinboard и скриваем чат (2026-12-06)

- **@споменавания в директните разговори:** `message` и `editMessage` разпознават `@handle` и еднозначни имена на участници в същия разговор, без автора. Проверява се членството преди действието; съвпаденията се ограничават до участниците в разговора и нерестриктирани акаунти. Записът в `message_mentions` се прави само ако таблицата съществува. Известие се създава само за ново добавено споменаване. Насрочените съобщения също преминават през същата логика при доставяне. В `Messages.js`, `Community.js` и новия бърз чат @имената се визуализират отделно.
- **Галерия на разговор:** нов `ConversationGallery.js` използва съществуващите `messages.upload_id` и `uploads.mime`; snapshot подава до 200 прикачвания от разговор, в който текущият потребител е участник. Не е добавяна нова таблица.
- **Общо табло със закачени съобщения:** нова страница `/pinboard`, бутон за pin на съобщение и елемент в Orbit PinStrip. Използва съществуващата `user_pins`. `pinVisible()` и заявката за таблото проверяват членството в разговора. При изтриване на съобщение свързаните message pin записи се почистват, ако `user_pins` съществува. Нова адитивна миграция `database/022_message_pinboard.sql` разширява ENUM с `message`, без да променя старите редове.
- **Скриваем чат в Shell:** нов `QuickChat.js` предоставя директни разговори и достъпни канали от присъединени общности. Изпращането използва съществуващите `message` и `circleMessage` actions; не е добавен паралелен messaging API.
- **API build marker:** `X-AUREON-API-Build` е обновен до `20261206-v8-package-01` за проверимо разпознаване на backend release-а.
- **Дизайн слой:** добавени са само надграждащи правила в края на `aureon-v8-theme.css` за mention, галерия, pinboard, quick-chat overlay, адаптивни панели и общи контролни състояния. `index.html` запазва реда на V8 CSS файловете и обновява cache token на theme слоя.
- **Ограничения:** не е променян `src/` или `source/`. `aureon-private/config.php` не е пипан и не е включен. Двете копия на `core.php` и `actions.php` са синхронизирани.
- **Миграции:** `021_messaging_v8_foundation.sql` трябва да бъде приложена за запис на mentions, история на редакциите и насрочени съобщения; `022_message_pinboard.sql` трябва да бъде приложена след `015_workspace_pins.sql`, за да се разреши pin на съобщение. Миграциите не са изпълнявани срещу реална база в тази среда.
- **Проверки:** `php -l` за всички 11 PHP файла — PASS; `node --check` за всички 41 production JavaScript файла — PASS; backend mirror comparison — PASS; статични проверки за frontend import/route, mention hooks, gallery, pinboard и migration — PASS.
- **НЕ Е ТЕСТВАНО:** реална MariaDB/MySQL миграция и заявки; browser end-to-end с автентикирана сесия; доставка на реални известия; достъп до uploads на production хостинг. Наличният PHP runtime няма `pdo_mysql`/`mbstring`, а няма конфигурирана база в контейнера.


## 2026-12-06 — cPanel Hosting Compatibility Repair
- Поправен API bootstrap: използва пълния `aureon-private` backend и проверява всички шест необходими PHP модула преди зареждане.
- Синхронизирани `core.php` и `actions.php` копията в `api/v1/_private/`.
- Поправен изборът на backend източник в `admin-media.php`.
- Разширен health-check за миграции 015–025, всички V8 таблици/колони, ENUM стойности, PHP extensions и uploads права.
- Защитени docs/tests/translations и създаден flattened deployment ZIP с production `index.html` на кореново ниво.
- Root `.htaccess` блокира и останали `production/`, `src/`, `public/` и dev metadata файлове от предишно извличане, за да няма второ/старо приложение публично достъпно.

## 06.12.2026 — Host reliability, profile and settings polish
- Подобрена е диагностика на API: PDO грешките вече се разграничават от реален мрежов отказ; добавени са ясни кодове за липсващи миграции при Events и Pin действия.
- Кореновият `.htaccess` маршрутизира виртуалните `/api/v1/*` заявки към PHP front controller, без да изпраща API към React fallback.
- Актуализиран е API client за безопасно JSON парсване и запазване на HTTP/path диагностиката.
- Светлата тема е начална; добавена е еднократна миграция 026 за съществуващите профили и default стойността в базата.
- Настройките са разделени в категории; добавена е реална визуализация на текущите avatar/cover изображения.
- Profile Studio вече не показва отделната AUREON ID карта; премахнат е и неизползваният Signature модул.
- Редакторът на аватар/корица използва ImageCropper преди upload и ограничава preview рамките.
- Добавен е стартов AUREON splash екран с blur-to-sharp reveal и уважение към prefers-reduced-motion.
- Добавени са стилове за по-висок чат и по-стегнати настройки/профилни изображения.

## 06.12.2026 — API rewrite hardening, light-first and product UI fixes (host-polish-3)
- **API маршрутизация:** кореновият и вложеният `api/v1/.htaccess` вече предават оригиналния виртуален маршрут чрез вътрешния параметър `__aureon_path`. `api/v1/index.php` валидира и използва този път, така че `/session`, `/actions`, `/uploads`, `/events` и останалите endpoint-и не зависят от начина, по който Apache/cPanel променя `REQUEST_URI` при вътрешно пренаписване.
- **Release идентификация:** `X-AUREON-API-Build` и health-check използват общ build marker `20261206-host-polish-3`; production ESM/CSS cache-buster-ите са обновени.
- **Тема:** светлата тема е начална; добавена е еднократна миграция `026_light_theme_default.sql`, която задава `light` на съществуващите профили само при първото ѝ прилагане и задава DB default за нови профили. Тъмната тема остава достъпна от Settings.
- **Settings:** категориите са разделени в отделна навигация; категорията „Профил“ показва текущите реални аватар и корица.
- **Profile Studio:** аватарът и корицата се изрязват в ограничен viewport преди upload; avatar output е квадратен, banner output е 16:5. Preview-ите са ограничени в рамките на съответните полета. GIF се запазва като анимация при качване, когато се избере GIF.
- **AUREON ID:** активната production ESM система вече не съдържа ID/Signature UI или компоненти.
- **Splash:** добавен е AUREON logo loading screen с орбитална анимация, blur-to-sharp reveal, timeout fallback и `prefers-reduced-motion`.
- **Обработка на грешки:** API клиентът различава мрежов отказ, timeout, HTTP статус, невалиден JSON и конкретни server/database/migration кодове. Frontend страниците показват конкретни инструкции вместо общото „Действието не беше изпълнено“.
- **Права и файлове:** не е променян `aureon-private/config.php`; потребителски качвания не са включени в deployment ZIP.
- **Проверки:** `php -l` за всички 13 PHP файла — PASS; Node ESM syntax за всички 43 production JS файла — PASS; проверени са 115 относителни ESM импорта и 20 локални root asset references — няма липси; основните CSS файлове минават tinycss2 parse без синтактични грешки; `core.php` и `actions.php` mirror файловете са идентични.
- **НЕ Е ТЕСТВАНО:** live Apache/cPanel rewrite; production PHP extensions; реален MySQL/MariaDB; изпълнение на миграция 026; автентикиран browser E2E; запис/качване с реалния `config.php`. В тази среда няма `pdo_mysql`, `mbstring`, MySQL client или достъп до production DNS/хостинг.


## 06.12.2026 — Profile Surface & Chat Space Fix
- Поправена е идентичността на React Context: AppState и Shell вече зареждат един и същ URL към `state.js`, за да няма втори изолиран context provider.
- Редовете в списъка с канали са ограничени до 40px; групите използват min-content подредба и не разтягат един канал по височината на панела.
- Community и Direct Messages използват наличната ширина и остатъчната височина на екрана; скролът остава само в историята на съобщенията.
- Добавен е общ `ProfileCover` компонент за профила и Settings: един и същ `data.me.banner`, еднакво contain мащабиране и огледално отражение.
- Добавен е запазваем цвят за glow/отражението на профилната корица чрез `profile_glow` и миграция `027_profile_glow.sql`.
- Светлата тема остава начална: root `data-theme=light`, DB default и еднократната миграция 026 са запазени; ръчно избраната тъмна тема остава достъпна.

- **Профилни корици:** Profile и Settings вече използват общ компонент и еднакъв източник на изображението; визуализацията използва contain, glow и огледално отражение.


## 06.12.2026 — Profile Surface & Chat Space Fix (release 2)

- Каналните редове са ограничени до 40px с вътрешен бутон 34px; списъците използват min-content подредба, така че единичен канал да не разтяга групата.
- Community и Direct Messages използват остатъчната височина на viewport-а, а скролът е ограничен до историята на съобщенията.
- Profile и Settings споделят един и същ `ProfileCover` компонент и `data.me.banner` източник; preview-ът включва contain мащабиране, glow, отражение и избираем цвят.
- Добавена е адитивна миграция `028_light_theme_rollout.sql`, която еднократно задава светла тема за съществуващите профили; след това тъмната тема остава свободен избор.
- Уеднаквени са API build header/health marker и production ESM/CSS cache-buster-ите: `20261206-profile-surface-2`.

## V9 STUDIO — дизайн, чат, профили и бърза навигация (2026-12-06)

- Нов финален визуален слой `assets/aureon-v9/aureon-v9-studio.css` (зарежда се последен): еднакви размери на бутони (40px, малки 32px) и полета (42px), по-меки преходи, градиентни основни бутони, стъклени панели и фонова светлина.
- Съобщения и Кръгове: чатът заема почти целия екран; полето за писане расте според текста (до 180px); балончетата са по-широки и четливи.
- Публичен и личен профил: корицата, аватарът и идентичността са на една подредена мрежа. Аватарът стои върху корицата, името и данните са подравнени по левия ръб, бутоните са вдясно. Статистиките са в две равни карти, а на телефон всичко е в една колона.
- Настройките на профила използват същите размери за корицата и аватара.
- Нов `assets/aureon-v9/aureon-v9-studio.js` (без React зависимост): палитра за бърза навигация с Ctrl+K / ⌘K (търсене, ↑ ↓ Enter Esc) и достъп до разговорите на екрана. Светлинен ефект следва курсора (само при мишка).
- `index.html`: добавени са новите CSS и JS файлове. PHP API, миграции и бази данни не са променяни.
- Проверка: статичен мок в Chromium (десктоп 1440px и телефон 390px) и тест на палитрата. Реалното приложение не е тествано в браузър, защото esm.sh е блокиран в средата.
- НЕ Е НАПРАВЕНО: пълен редизайн на всеки екран; под-функциите в Community (роли, канали), Live Rooms, плащания и модулите от спецификацията.

## 06.12.2026 — V9 Identity Cosmetics & Live Room Ownership
- Добавена е Identity Lab секция в Profile Studio с 8 рамки за аватар и 8 цветови палитри за профила.
- Добавени са 11 нови типографски ефекта в списъка за Profile Studio: Flare, Spectrum, Hologram, Inferno, Void, Quantum, Aether, Celestial, Electric, Matrix и Prismwave.
- Добавена е адитивна миграция `029_profile_cosmetics.sql`, която създава колоните `users.avatar_frame` и `users.profile_palette` при нужда и добавя козметичния каталог чрез `INSERT IGNORE`.
- Администраторските акаунти (`users.role='admin'`) получават всички активни козметични SKU в snapshot-а и server-side bypass на инвентар/XP проверките само за козметичните действия; не е hardcode-нат потребителски ID.
- Рамките се запазват в `users.avatar_frame`, палитрите в `users.profile_palette`/`profile_glow`, а текстовите ефекти в съществуващото `users.name_fx`.
- Профилният аватар използва кръгла форма и активната рамка във Profile, Settings и Shell; Settings вече използва същия Avatar компонент, а не отделно изображение без рамка.
- ProfileCover използва избраната палитра за glow/отражение; общият компонент остава източникът на профилната корица.
- Добавено е изтриване на Live Room от неговия създател: UI confirmation, `deleteRoom` action, проверка `host_id` на сървъра и изтриване през FK cascade.
- Коригирана е липсващата `useNavigate()` декларация в LiveRooms, използвана след успешно изтриване.
- Уеднаквени са всички production ESM query версии, особено `state.js`, за да се зарежда само един React workspace context; AppState, Shell и останалите модули използват един URL.
- Backend копията `aureon-private/core.php`/`actions.php` и `api/v1/_private/core.php`/`actions.php` са синхронизирани байт по байт.
- **Проверено локално:** PHP lint за всички PHP файлове — PASS; JavaScript syntax за всички production JS файлове — PASS; 125 относителни ESM импорта — без липси; CSS parse за 20 stylesheet файла — PASS; backend mirror identity — PASS.
- **НЕ Е ТЕСТВАНО:** реална MariaDB/MySQL миграция 029; автентикирани браузърни сценарии за equip/unequip на всеки козметичен SKU; реално изтриване на стая в production и FK cascade; cPanel/PHP 8.3 runtime.

- Health Check е обновен с migration marker `029_profile_cosmetics` и проверка на `users.avatar_frame`/`users.profile_palette`; API build marker е `20261206-verified-1`. Добавени са точни frontend съобщения при липсваща миграция 029 или базовата Store схема.


## 2026-12-06 — V9 visual FX and profile/chat geometry repair
- Fixed the profile avatar wrapper sizing: the full-width identity grid no longer expands the circular avatar to the width of the card. Desktop avatar frame is 108px; mobile is 88px.
- Forced the profile and Settings cover image to fill the complete cover field, removing the centered thumbnail/max-height conflict and keeping one shared presentation.
- Added a final CSS layer with explicit styling for all 26 server-supported text FX IDs, including high-contrast previews and reduced-motion behavior.
- Applied the selected profile name effect to author labels in direct messages, community chat, QuickChat and the Shell account menu.
- Corrected outgoing message row sizing/alignment so the bubble and avatar stay together on the right instead of stretching across the chat.
- Added a versioned ESM/CSS cache-bust for the updated modules and the new final stylesheet.
- No database or PHP logic changed.


## 06.12.2026 — Визуализация на текстови ефекти и геометрия на профил/чат
- Фиксиран е размерът на аватара в личния и публичния профил: 108px на desktop и 88px на мобилен екран; wrapper-ът вече не наследява ширината на цялата grid колона.
- Корицата в Profile и Settings запълва целия си контейнер с един и същ `ProfileCover` компонент и `object-fit: cover`.
- Добавен е последен CSS слой с видим стил за всичките 26 FX идентификатора, приемани от backend.
- Текстовият ефект се визуализира върху автора в директни съобщения, общностния чат, QuickChat и Shell менюто.
- Изходящите съобщения са с компактна ширина и аватарът остава до балона вдясно, без празно разтягане през целия ред.
- Обновени са ESM/CSS cache-buster версиите до `20261206-v9-visual-fx-2`.
- Без промени по PHP, API действия или SQL.
- Локално проверено: JS 47 файла, PHP 15 файла, 129 относителни ESM импорта, backend копията идентични; cPanel/Chromium E2E — НЕ Е ТЕСТВАНО.

## 06.12.2026 — Avatar / Chat Contrast / Settings FX Repair
- Поправено е визуализирането на аватарите: снимката заема целия кръг, инициалите се показват само при липсваща/невалидна снимка.
- Conversation participant snapshot вече предоставя avatar/avatarFrame/name FX за участниците, които не попадат в общия people списък, със запазване на ограниченията за private profile.
- Community snapshot връща компактни identity записи за авторите на съобщенията; чатът ги използва преди общия people списък.
- Историята на директните и общностните разговори получава тъмен, контрастен фон за по-добра видимост на текстовите ефекти.
- Settings профилният preview визуализира активния текстов ефект върху името.
- Profile image previews, attachment изображения и стикери са ограничени в собствените си контейнери и не разпъват редовете.


## 06.12.2026 — Store Equip & Chat Surface Repair
- Поправено е екипирането на legacy Store козметики `prism` и `nova`: администраторският override вече съвпада с отключването, което snapshot показва в магазина.
- Запазена е проверката за собственост при обикновени потребители и за не-козметични артикули.
- Обновен е Store UI да третира активните козметики като отключени за `role=admin`, като показва коректно поставените legacy рамки.
- Добавени са съгласувани чат повърхности за светла и тъмна тема и модерни балончета без външен border.
- Cache-busting е обновен за `Experiences.js` и V9 cosmetics CSS.

## 06.12.2026 — Message Action Dock & Orbit Pin Cleanup
- Подредена е лентата с действията на съобщенията в фиксиран ред: препращане, редактиране (за собствени), отваряне на подробности, запазване, отговор и реакции; изтриването остава последно за собствените съобщения.
- Добавен е реален прозорец „Подробности на съобщението“.
- Премахнати са действията „Закачи в Orbit“ от разговори, съобщения, профили на хора и общности. Съществуващият Pinboard остава достъпен за преглед/откачане на вече запазени елементи.
- В светла тема имената в чатовете се показват върху контрастна светла enamel-плоча; в тъмна тема плочата не се показва.
- Добавена е унифицирана стилова лента за съобщенията, без тежки рамки и с подравнени икони.


## 06.12.2026 — Conversation Balance & Channel Menu Repair
- Портално меню за действия на каналите, позиционирано спрямо бутона и ограничено в рамките на екрана; дългите български етикети се пренасят и вече не се изрязват от sidebar контейнера.
- Преработени са повърхностите на Direct Messages и Community Chat: светлият режим използва смесени перлено-лавандулови повърхности вместо рязък черно-бял контраст; тъмният режим запазва дълбоки navy повърхности.
- Балоните са без твърди рамки, с ясна типографска йерархия и различим собствен/чужд стил.
- В светъл режим имената с текстови ефекти са върху тъмна enamel плоча за четливост.
## 06.12.2026 — Sticker Delivery Repair
- Поправени са URL адресите и визуализацията на вградените AUREON стикери; осемте SVG файла вече са пакетирани под `assets/aureon-v9/stickers/`.
- Добавен е emoji fallback в picker-а и в съобщенията при неуспешно зареждане на изображение.
- DM съобщенията вече използват `stickers.upload_id` за custom stickers; API разрешава качения файл само на участници в разговора или членове с право `view_channel` в канал, където е публикуван.
- Добавена е идемпотентна миграция `030_sticker_delivery_repair.sql` за таблици/колони, built-in pack и осемте оригинални стикера.


## 06.12.2026 — Profile navigation & share links
- В Direct Messages са кликаеми аватарите и имената на авторите; директният разговор с един събеседник има и кликаемо заглавие към профила му.
- В Community chat авторските аватари и имена водят към съответния публичен профил. Същото поведение е добавено в QuickChat.
- В профилната карта е добавено „Сподели профил“: използва системния Share Sheet, когато е наличен, и иначе копира директния `/profile/{id}` адрес.
- Snapshot включва безопасни профилни данни за видимите членове на общностите, така че линковете от канали и списъка с членове да намират профила и извън глобалния 120-потребителски directory. Частните профили остават със скрити лични полета за непотвърдени връзки.
- PHP mirror `aureon-private/core.php` / `api/v1/_private/core.php` е синхронизиран. Не се добавят SQL миграции.


## 06.12.2026 — Профили от чат, споделяне и чисти съобщения
- В Direct Messages и Community chat аватарите/имената на авторите водят към публичния им профил; QuickChat имената също са кликаеми.
- Заглавието на разговор 1:1 води към профила на събеседника.
- Добавен е бутон „Сподели профил“ с Web Share API и clipboard fallback.
- Обикновените текстови съобщения в DM и общностите вече са само текст без балон/карта.
- Стикерите се визуализират като самото изображение без външен padding, фон, рамка или карта; оставен е само мек drop-shadow за отделяне от фона.
- Обновени ESM cache-busters; не са добавени SQL миграции или backend действия за споделянето.


## 20261206-v10-cpanel-repair-1
- Проверени production ESM imports и React Context: няма липсващи локални файлове; всички импорти към `state.js` използват един cache URL.
- API front controller и health check са с общ build marker `20261206-v10-cpanel-repair-1`.
- PDO грешките за Events, Worlds, Duo, Team Finder, Notification Center и AURA вече посочват миграция 023 вместо обща `schema_missing`.
- Health Check вече очаква миграция 030, проверява колоните на `sticker_packs`/`stickers` и наличието на осемте built-in SVG стикера.
- Deployment пакетът е изчистен от `api/v1/error_log`, source workspace и инструменти за разработка; включва само cPanel runtime, миграции и инструкции.

## 06.12.2026 — ChatGPT-inspired Conversation Refresh
- В Direct Messages emoji и sticker picker-ите вече се отварят през React portal към `document.body`, за да не бъдат изрязвани от sidebar/composer overflow и да се позиционират спрямо бутона.
- Добавен е последен V10 CSS слой с единна тъмна графитено-navy тема за emoji/sticker picker-ите и тъмни клетки вместо бежови бутони; стилът е еднакъв в светъл и тъмен режим.
- Преработени са Direct Messages и Community chat повърхностите с по-мек navy canvas, плавни акценти, по-четими контроли и балончета без тежки рамки — минималистична ChatGPT-inspired композиция със собствена AUREON идентичност.
- В светъл режим всички профилни текстови ефекти получават тъмна enamel плоча под текста; оригиналният цветен/градиентен ефект се запазва, включително белите и светлите ефекти.
- Обновен е cache-buster-ът на `Messages.js` във всички три production import места, така че да се използва един и същ ESM модул.
- Няма нови API действия, database промени или SQL миграции.


## 06.12.2026 — Profile, Account Menu & Light Popover Polish
- Профилната биография, статусът, връзката „Последвани“ и вторичните бутони имат изрични контрастни повърхности и четим текст в светла и тъмна тема.
- Менюто на аватара е фиксирано непосредствено под аватара в горния десен ъгъл; мобилното навигационно меню вече не дублира account-only дестинациите.
- Известия, настройки и връзки са премахнати от постоянната лява навигация и се намират в менюто на профила; премахнат е и дублиращият профилен shortcut от долната част на rail-а.
- Лентата с действията на съобщенията е по-компактна с по-малки икони и hit targets, без да се премахват действия.
- В светла тема emoji/sticker picker-ите, менюто на каналите, participant picker и schedule popover използват бели/перлени повърхности вместо тъмни остатъчни стилове.
- Няма промени по API, PHP, база данни или SQL миграции.
