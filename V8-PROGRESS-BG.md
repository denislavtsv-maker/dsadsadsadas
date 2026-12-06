# AUREON V8 — отчет за частичното изпълнение (версия 2)

## Новото във версия 2 (бекенд)

- **Насрочени съобщения:** действията `scheduleMessage` и `cancelScheduled` в `aureon-private/actions.php`. Доставката е в `dispatchScheduledMessages()` и се извиква при изграждане на състоянието (`snapshot()` в `core.php`).
- **История на редакциите:** `editMessage` записва предишния текст в `message_edits` преди промяната.
- **Безопасно внедряване:** кодът проверява дали таблиците от миграция 021 съществуват. Преди миграцията редакцията работи както досега, а насрочването връща 501 `not_available`.

## Какво е от версия 1

- Дизайн слой `assets/aureon-v8/aureon-v8-design.css`, зареден последен в `index.html`. Токени, фокус, обратна връзка при натискане, тънки скролбари, състояния loading/empty/error/success, адаптиране по размер на екрана, уважаване на намалено движение.
- Миграция `database/021_messaging_v8_foundation.sql`: таблиците `message_edits`, `scheduled_messages`, `message_mentions`.

## Какво НЕ е направено

**Интерфейс (фронтенд):**
- Бутон за насрочване в композера и списък с насрочените съобщения.
- Показване на историята на редакциите.
- Споменавания (@име), известия за тях и записи в `message_mentions`.
- Медийна галерия на разговор.
- Гласови съобщения.
- Общ pinboard през всички разговори.
- GIF и превод (изискват външен доставчик и ключ).
- Търсене в текста на съобщенията (не е проверено).
- Разминаване в спецификацията: 8 участника в AUREON SQUAD срещу 12 в системата.

**Други модули от спецификацията (нищо не е направено):**
Общности 3.0, Profile Studio 3.0, Duo Space, Worlds 2.0, Moments 3.0, Live Rooms и Watch Party (нужен е TURN), Events 2.0, Clans, Tournaments, Find Your Team, AUREON Play, Gamification 3.0, Relics и AURA Drops, Store и козметика, Mini Apps, Aura AI (нужен е OpenAI ключ), Smart Notification Center, Community Analytics, Security & Privacy Center, Admin 3.0, многоезичност (20–30 локализации), Payments и Stripe (нужни са ключове и Price ID).

**Дизайн:** няма преработен компонент (Shell, Messages, Profile, Community). Има само слой с токени и състояния.

## Проверки

- Двете backend файла са проверени за идентичност на всички копия преди промяна.
- Добавеният PHP код е проверен за баланс на скобите и за липса на `?>`.
- **PHP не е изпълнен:** в тази среда няма PHP, затова `php -l` не е минал. Миграцията не е приложена, а базата не е тествана.

## Как да проверш на хостинга

1. Backup на базата и файловете.
2. Качи файловете, като `aureon-private/config.php` не се презаписва.
3. Изпълни `php -l aureon-private/actions.php` и `php -l aureon-private/core.php`.
4. Изпълни миграция 021 веднъж.
5. Редактирай съобщение и провери, че `message_edits` получава ред.
6. Насрочи съобщение за 2–3 минути напред, зареди приложението и провери, че се появява в разговора.

## Как да върнеш backend промените

Възстанови `aureon-private/actions.php` и `aureon-private/core.php` от оригиналния архив `figma__7_.zip`. Дизайнът и миграцията могат да останат.
- Решение: групите нямат ограничение на участниците (пакет 2). Спецификацията за AUREON SQUAD (8) е заменена с решението на собственика.
- Финален пакет: дизайн слой (theme), чат (layout), групи без лимит. Оставащото е в CHANGELOG-BG.md, раздел "НЕ Е направено".

---

# AUREON V8 — пакет 1 (2026-12-06)

## Изпълнено в този пакет

1. **@mentions:** backend парсва `@handle` и еднозначни display имена в директни/групови разговори при `message` и `editMessage`, пропуска автора, ограничава до участници в разговора, записва само ако `message_mentions` съществува и изпраща notice за новите споменавания. Доставянето на насрочени съобщения използва същата логика. Frontend highlighter е включен в Messages, Community и QuickChat.
2. **Conversation gallery:** добавен панел за файлове и изображения от `messages.upload_id` + `uploads.mime`, без нова таблица; данните се добавят към snapshot на вече оторизирани разговори.
3. **Global pinboard:** нов `/pinboard`, pin toggle на съобщение, pin chip в Orbit и `pinboard` snapshot. Нова миграция `022_message_pinboard.sql` разширява `user_pins.kind` със стойност `message`.
4. **QuickChat в Shell:** нов скриваем overlay с два режима — директни разговори и достъпни канали на присъединени кръгове. Използва съществуващите API actions и не премахва маршрута `/messages`.
5. **API build marker:** `X-AUREON-API-Build` е обновен до `20261206-v8-package-01`. При изтриване на съобщение message pin записите се почистват, ако таблицата е налична.
6. **Надграждащ дизайн слой:** новите компоненти и адаптивните им състояния са стилизирани само чрез добавяне в `assets/aureon-v8/aureon-v8-theme.css`; редът на CSS файловете е запазен.

## Миграции и внедряване

- Приложи `021_messaging_v8_foundation.sql`, ако още не е приложена.
- След като `015_workspace_pins.sql` е налична, приложи `022_message_pinboard.sql`.
- И двете са предназначени за MariaDB/MySQL; `022` е повторяемо `ALTER ... MODIFY` към същия ENUM плюс `INSERT IGNORE`.
- Не е включен и не е променян `aureon-private/config.php`.

## Проверки

- `php -l`: 11 PHP файла — PASS.
- `node --check`: 41 production ESM JavaScript файла — PASS.
- `aureon-private/core.php` = `api/v1/_private/core.php` — идентични.
- `aureon-private/actions.php` = `api/v1/_private/actions.php` — идентични.
- Статични проверки за импорти, route `/pinboard`, UI mention rendering, gallery hook, QuickChat Actions и миграция 022 — PASS.

## НЕ Е ТЕСТВАНО

- MySQL/MariaDB изпълнение на миграции 021 и 022.
- Реални INSERT/SELECT за mentions, gallery и pinboard.
- Браузърен E2E тест с реална сесия и качени файлове.
- Push/real-time доставка; приложението използва съществуващия polling механизъм.
- Production upload authorization на хостинга.

## Следващи пакети според зададения ред

- Общности 3.0.
- Профили.
- Известия.
- Събития.
- Геймификация.
- Магазин и козметика.
- Сигурност.
- Админ панел.
- Многоезичност.
- Плащания.
- Подготовка на Live Rooms, OpenAI и Stripe без фиктивни ключове, Price IDs или TURN настройки.


## Hosting compatibility repair — 2026-12-06
- [x] Изолиран и поправен грешният избор на непълната `api/v1/_private` директория при API bootstrap.
- [x] Production `index.html` поставен на кореново ниво в cPanel deployment архива.
- [x] Синхронизирани backend mirror файловете.
- [x] Health-check разширен до миграции 001–025, включително двата отделни 015 markers.
- [x] Проверени локалните imports, PHP/JS синтаксис и зареждането на PHP модулите.
- [ ] Реална проверка на cPanel PHP 8.3, частния config и MariaDB — НЕ Е ТЕСТВАНО от тази среда.
- [x] Root `.htaccess` блокира стари dev/production директории и файлови типове, които не са нужни за runtime.

## 06.12.2026 — Host polish follow-up
- [x] API: разграничаване на PDO/database failure от network failure и конкретни migration error codes.
- [x] API rewrite fallback на кореновото ниво за виртуални `/api/v1/*` маршрути.
- [x] Light-first default + migration 026 (еднократна актуализация на съществуващите потребители).
- [x] Settings category navigation и текущ avatar/cover preview.
- [x] Profile image cropper за avatar и banner.
- [x] Премахнат AUREON ID UI/неизползвания Signature модул.
- [x] Animated AUREON startup splash.
- [x] Chat/profile/settings CSS refinement.
- [ ] НЕ Е ТЕСТВАНО: live cPanel rewrite, production database миграция 026, real upload с production config, browser E2E в живия домейн.

## 06.12.2026 — API routing and UI reliability patch (host-polish-3)
- [x] Root `.htaccess` предава оригиналния API path чрез `__aureon_path` при rewrite към PHP front controller.
- [x] `api/v1/.htaccess` има същия path-preserving fallback за случай, когато root rewrite не се използва.
- [x] `api/v1/index.php` валидира и предпочита вътрешния `__aureon_path`, с fallback към оригиналния `/api/v1/*` URI.
- [x] API build marker и health-check marker синхронизирани: `20261206-host-polish-3`.
- [x] Light-first DB/default поведение е добавено чрез migration 026; тъмната тема остава опция.
- [x] Settings категориите и profile image preview/crop flow са интегрирани в активните production ESM файлове.
- [x] AUREON ID/Signature е премахнато от активния production ESM интерфейс.
- [x] Logo splash screen включва blur-to-sharp reveal, motion fallback и boot error timeout.
- [x] PHP lint — 13 файла PASS; production JS syntax — 43 файла PASS.
- [x] 115 относителни ESM импорта и 20 локални assets от root index — без липси.
- [x] CSS parser — 4 ключови активни файла без parse errors.
- [x] `aureon-private/core.php` = `api/v1/_private/core.php`; `actions.php` копията също са идентични.
- [ ] НЕ Е ТЕСТВАНО: cPanel Apache реално rewrite поведение, live `config.php`, production PHP extensions, MariaDB миграция 026 и автентикирани действия на живия сайт.


## 06.12.2026 — Profile Surface & Chat Space Fix
- [x] Единна React Context идентичност между `App.js`, `Shell.js` и production модулите.
- [x] Компактни канални редове с min-content височина.
- [x] По-широк/по-висок viewport за Community и Direct Messages; вътрешен скрол за историята.
- [x] Единен `ProfileCover` компонент за профила и Settings с идентичен източник на изображението.
- [x] Glow цвят с готови палитри и custom color picker; запис в MySQL чрез API.
- [x] Добавена миграция 027 и health-check marker.
- [x] Запазена light-first настройка и dark theme като опция.
- [ ] Реална MariaDB миграция 027 и браузърен тест на live cPanel — НЕ Е ТЕСТВАНО.


## 06.12.2026 — Profile Surface & Chat Space Fix (release 2)
- [x] Каналните редове са ограничени до компактна 40px височина; групите не разпъват елементите по височина.
- [x] Community и Direct Messages използват максималното налично пространство за чат; историята е единствената основна скролираща област.
- [x] Единен `ProfileCover` за профил и Settings — еднакъв източник на изображението, contain, glow и отражение.
- [x] Персонален цвят на glow/отражението се запазва чрез API в `users.profile_glow` (миграция 027).
- [x] Добавена миграция 028 за еднократен light-first rollout на съществуващи акаунти.
- [x] React Context singleton fix е запазен; App/Shell и всички production модули използват един URL за `state.js`.
- [x] API build marker и production cache-buster-и са уеднаквени: `20261206-profile-surface-2`.
- [ ] НЕ Е ТЕСТВАНО: реално изпълнение на миграции 027/028 в production MariaDB, автентикиран browser E2E и физическия cPanel layout.

## 06.12.2026 — V9 Identity Cosmetics & Live Room Ownership
- [x] Създаден е `ProfileCosmetics.js` с избор на аватарни рамки и профилни цветови палитри.
- [x] Добавени са 8 рамки и 8 палитри в `store_items` чрез адитивна миграция 029.
- [x] Добавени са 11 нови текстови ефекта във FX каталога и CSS визуалната система.
- [x] Всички активни козметични артикули се отключват автоматично за акаунти с `role='admin'`; проверката е server-side.
- [x] Рамка, палитра и текстов ефект се записват в съществуващите полета/инвентар; няма нова таблица.
- [x] Profile, Settings и Shell показват същата кръгла Avatar компонента и текущата рамка.
- [x] ProfileCover използва същата корица и цветова палитра за glow/отражение.
- [x] Създадено е `deleteRoom` действие; само `live_rooms.host_id` може да изтрие стаята; FK cascade премахва членствата и свързаните RTC записи.
- [x] Поправен е `useNavigate()` в LiveRooms.
- [x] Всички production import query версии са обновени; `state.js` е единствен URL за целия React workspace context.
- [x] PHP lint, JS syntax, 125 relative ESM import paths, CSS parsing и backend mirror identity — PASS.
- [ ] **НЕ Е ТЕСТВАНО:** миграция 029 върху MariaDB; реални API действия за козметика; browser E2E; изтриване на live room на production; cPanel/PHP 8.3.

- [x] Health Check проверява migration 029 и колоните `users.avatar_frame`/`users.profile_palette`; build marker `20261206-verified-1`.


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

## Repair update — 06.12.2026
- [x] Avatar rendering: image/fallback are mutually exclusive; round image clipping applies globally.
- [x] DM participant identity includes allowed avatar and name effect data, including users outside the global people list.
- [x] Community channel author identity is returned per circle and used by the community chat.
- [x] Direct/community chat histories use a dark contrast surface for text effects.
- [x] Settings identity preview displays the selected name effect.
- [x] Image editor previews, file attachments and stickers are constrained to their frames.
- [ ] Live cPanel + MariaDB + browser verification: NOT TESTED in this environment.


## 06.12.2026 — Store Equip & Chat Surface Repair
- Реализиран backend fix за екипиране на legacy cosmetic SKU `prism`/`nova` от администратори без inventory ред, съгласно admin-unlock логиката в snapshot.
- Проверка за ownership остава задължителна за non-admin и за всички не-козметични артикули.
- Store UI е синхронизиран с admin unlock и legacy equipped state.
- Въведени са адаптивни light/dark chat surfaces и borderless gradient message bubbles за Direct Messages и Community.
- НЕ Е ТЕСТВАНО: реална MariaDB/cPanel заявка и браузърен E2E equip flow.

## 06.12.2026 — Message Action Dock & Orbit Pin Cleanup
- **Реализирано:** унифициран action dock за DM съобщения; отваряне на подробности; премахнати нови Orbit pin controls от Messages, Community и Account; light-only nameplate за имената в chat headers.
- **Запазено:** Pinboard маршрутът и възможността за откачане на вече съществуващи pin записи.
- **НЕ Е ТЕСТВАНО:** live browser E2E и production API на cPanel; извършени са локални синтактични и структурни проверки.


## 06.12.2026 — Conversation Balance & Channel Menu Repair
- Реализиран е viewport-aware channel context menu чрез React portal към document.body.
- Менюто се затваря при Escape, външен pointer, resize или scroll; съдържанието не се изрязва от sidebar overflow.
- Добавен е последен CSS слой за плавни theme-aware Direct/Community chat surfaces, четими bubble текстове и тъмни nameplate плочи в светъл режим.
- Локално проверени са PHP/JS синтаксисът, CSS парсването, import graph и ZIP integrity. Production браузърен/API тест: НЕ Е ТЕСТВАНО.
## Sticker Delivery Repair — 06.12.2026
- Кодът за picker, DM и Community е обновен с устойчиво зареждане на стикерите и видим emoji fallback.
- Backend mapping-ът за лични стикери в DM вече използва upload-а на самия sticker запис, а API проверява реалното участие/достъп преди доставка на файла.
- Добавена е миграция 030. Тя трябва да се приложи на staging/production, ако `schema_migrations` още няма `030_sticker_delivery_repair`.
- Production MariaDB и браузърен E2E тест с два акаунта: НЕ Е ТЕСТВАНО.


## 06.12.2026 — Profile navigation & sharing
- [x] DM message avatars and author names navigate to `/profile/:id`; one-to-one thread title is also clickable.
- [x] Community chat author avatars and names navigate to `/profile/:id`.
- [x] QuickChat author names navigate to the public profile.
- [x] Profile page includes a share action using Web Share API with clipboard fallback.
- [x] Snapshot enriches the shared people index with visible community members while preserving private-profile field filtering.
- [x] Backend mirror synchronized; no schema migration required.
- [ ] НЕ Е ТЕСТВАНО: authenticated production E2E for all profile navigation paths, browser Share Sheet and clipboard permissions on live cPanel.


## 06.12.2026 — Profile links + sticker/text presentation
- [x] DM author avatar/name navigate to public profile.
- [x] Community author avatar/name navigate to public profile.
- [x] QuickChat author names navigate to public profile.
- [x] Profile share action uses Web Share API with clipboard fallback.
- [x] Visible community members are included in profile resolution while respecting private-profile filtering.
- [x] Plain text messages have no surrounding bubble/card in DM and community chat.
- [x] Sticker messages render only the sticker artwork without outer padding/card/background.
- [x] ESM and stylesheet cache-busters updated.
- [ ] НЕ Е ТЕСТВАНО: live cPanel/browser E2E, Web Share/clipboard behavior on real devices, visual verification against production uploads.


## 20261206-v10-cpanel-repair-1
- Проверени production ESM imports и React Context: няма липсващи локални файлове; всички импорти към `state.js` използват един cache URL.
- API front controller и health check са с общ build marker `20261206-v10-cpanel-repair-1`.
- PDO грешките за Events, Worlds, Duo, Team Finder, Notification Center и AURA вече посочват миграция 023 вместо обща `schema_missing`.
- Health Check вече очаква миграция 030, проверява колоните на `sticker_packs`/`stickers` и наличието на осемте built-in SVG стикера.
- Deployment пакетът е изчистен от `api/v1/error_log`, source workspace и инструменти за разработка; включва само cPanel runtime, миграции и инструкции.

## 06.12.2026 — ChatGPT-inspired Conversation Refresh
- [x] DM EmojiPicker и StickerPicker използват portal позициониране; премахнат е рискът от clipping в composer/sidebar контейнери.
- [x] Emoji picker е с постоянно тъмна графитена повърхност и тъмни клетки в light/dark теми.
- [x] Sticker picker е визуално уеднаквен с тъмната повърхност; tile състоянията са контрастни и без бежов вид.
- [x] DM и Community chat получават смесени navy/indigo повърхности, ясни метаданни, по-меки балончета и подреден composer — ChatGPT-inspired, но брандиран за AUREON.
- [x] В светла тема всички текстови FX са върху тъмна enamel плоча; самият ефект не се заменя с бял/сив текст.
- [x] `Messages.js` е с един cache-busting URL в `routes.js`, `Vault.js` и `Community.js`.
- [x] Няма SQL или PHP промени.
- [ ] НЕ Е ТЕСТВАНО: реално визуално поведение в живия cPanel и браузърен E2E с реални стикери/потребителски текстови ефекти.


## 06.12.2026 — Profile, Navigation & Light Popover Polish
- [x] Profile bio/status/following controls have readable explicit colors in both themes.
- [x] Avatar menu is anchored below the top-right avatar.
- [x] Profile, Settings, Notifications, Friends and Help are removed from the persistent left rail; account-only items remain in the avatar menu.
- [x] Mobile navigation menu no longer duplicates avatar-menu destinations.
- [x] Message action controls reduced to a compact 23–24px icon dock.
- [x] Light-theme emoji, sticker, channel context, participant and scheduling popovers use light surfaces and dark readable text.
- [ ] НЕ Е ТЕСТВАНО: live cPanel/browser visual verification at desktop/mobile sizes.
