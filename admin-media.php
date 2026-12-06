<?php
declare(strict_types=1);

ini_set('display_errors', '0');
date_default_timezone_set('UTC');

function mediaEsc(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function mediaPrivateDirs(): ?array {
    $starts = [(string)(getenv('HOME') ?: ''), (string)($_SERVER['DOCUMENT_ROOT'] ?? ''), __DIR__];
    $candidates = [];
    $envPrivate = getenv('AUREON_PRIVATE_DIR');
    if (is_string($envPrivate) && trim($envPrivate) !== '') $candidates[] = trim($envPrivate);
    foreach ($starts as $start) {
        if ($start === '') continue;
        $cursor = realpath($start) ?: rtrim($start, '/\\');
        for ($i = 0; $i < 14 && $cursor !== '' && $cursor !== DIRECTORY_SEPARATOR; $i++) {
            $candidates[] = $cursor . DIRECTORY_SEPARATOR . 'aureon-private';
            $parent = dirname($cursor);
            if ($parent === $cursor) break;
            $cursor = $parent;
        }
    }
    $candidates[] = __DIR__ . '/api/v1/_private';
    $found = [];
    foreach (array_unique($candidates) as $candidate) {
        $real = realpath($candidate);
        if (!$real || !is_dir($real)) continue;
        $hasCode = is_readable($real . '/core.php') && is_readable($real . '/actions.php');
        $hasConfig = is_readable($real . '/config.php');
        if ($hasCode || $hasConfig) $found[] = $real;
    }
    $bundled = realpath(__DIR__ . '/aureon-private');
    $code = ($bundled && is_readable($bundled . '/core.php')) ? $bundled : null;
    if (!$code) {
        foreach ($found as $candidate) {
            if (is_readable($candidate . '/core.php')) { $code = $candidate; break; }
        }
    }
    $config = null;
    foreach ($found as $candidate) {
        if (is_readable($candidate . '/config.php')) { $config = $candidate; break; }
    }
    return ($code && $config) ? ['code' => $code, 'config' => $config] : null;
}
function mediaSlots(): array {
    return [
        'brand.logo' => ['Лого на AUREON', 'Main AUREON logo', 'Лого с прозрачен фон; PNG или WebP.', 'Transparent logo; PNG or WebP.'],
        'brand.favicon' => ['Икона на сайта', 'Site favicon', 'Квадратна икона, 256 × 256 px.', 'Square icon, 256 × 256 px.'],
        'background.app' => ['Общ фон на приложението', 'Application background', 'Широк, ненатрапчив фон зад работното пространство.', 'Wide, subtle background behind the workspace.'],
        'background.auth' => ['Фон за вход и регистрация', 'Login and registration background', 'Изображение за екрана за достъп.', 'Artwork for authentication pages.'],
        'background.messages' => ['Фон на съобщенията', 'Messages background', 'Фон зад разговорите.', 'Background behind conversations.'],
        'background.vault' => ['Фон на Vault', 'Vault background', 'Фон за личното хранилище.', 'Background for the private vault.'],
        'banner.home' => ['Главен банер', 'Home hero banner', 'Препоръчително широко изображение 16:5.', 'Recommended wide image, 16:5.'],
        'banner.pulse' => ['Банер Neural Pulse', 'Neural Pulse banner', 'Банер на страницата Neural Pulse.', 'Neural Pulse page heading image.'],
        'banner.discover' => ['Банер Discover', 'Discover banner', 'Банер на страницата Discover.', 'Discover page heading image.'],
        'banner.circles' => ['Банер Circles', 'Circles banner', 'Банер на страницата Circles.', 'Circles page heading image.'],
        'banner.messages' => ['Банер Messages', 'Messages banner', 'Банер на страницата Messages.', 'Messages page heading image.'],
        'banner.live' => ['Банер Live Rooms', 'Live Rooms banner', 'Банер на Live Rooms.', 'Live Rooms page heading image.'],
        'banner.arcade' => ['Банер Arcade', 'Arcade banner', 'Банер на Arcade.', 'Arcade page heading image.'],
        'banner.vault' => ['Банер Vault', 'Vault banner', 'Банер на Vault.', 'Vault page heading image.'],
        'banner.intelligence' => ['Банер Intelligence', 'Intelligence banner', 'Банер на AUREON Intelligence.', 'AUREON Intelligence page heading image.'],
        'banner.store' => ['Банер Store', 'Store banner', 'Банер на магазина.', 'Store page heading image.'],
        'banner.profile' => ['Профилен банер по подразбиране', 'Default profile banner', 'Използва се, когато потребителят няма собствен банер.', 'Fallback when a member has no profile banner.'],
        'card.discover.pulse' => ['Discover · карта Pulse', 'Discover · Pulse card', 'Снимка за картата Neural Pulse.', 'Artwork for the Neural Pulse discovery card.'],
        'card.discover.circles' => ['Discover · карта Circles', 'Discover · Circles card', 'Снимка за картата Circles.', 'Artwork for the Circles discovery card.'],
        'card.discover.arcade' => ['Discover · карта Arcade', 'Discover · Arcade card', 'Снимка за картата Arcade.', 'Artwork for the Arcade discovery card.'],
        'card.home.pulse' => ['Начало · карта Pulse', 'Home · Pulse card', 'Изображение за модул Pulse на началната страница.', 'Artwork for the home Pulse module.'],
        'card.home.circles' => ['Начало · карта Circles', 'Home · Circles card', 'Изображение за модул Circles.', 'Artwork for the home Circles module.'],
        'card.home.arcade' => ['Начало · карта Arcade', 'Home · Arcade card', 'Изображение за модул Arcade.', 'Artwork for the home Arcade module.'],
        'card.home.intelligence' => ['Начало · карта Intelligence', 'Home · Intelligence card', 'Изображение за AI модула.', 'Artwork for the home AI module.'],
        'card.store.hero' => ['Основна карта в Store', 'Store feature artwork', 'Голямо изображение в магазина.', 'Featured image inside the store.'],
        'profile.default_avatar' => ['Стандартен аватар', 'Default avatar artwork', 'Използва се при липса на личен аватар.', 'Fallback when a member has no avatar.'],
        'profile.default_banner' => ['Стандартен профилен фон', 'Default profile background', 'Използва се при липса на личен профилен банер.', 'Fallback when a profile has no custom banner.'],
        'community.default_banner' => ['Стандартен банер за общности', 'Default community banner', 'Използва се като резервен банер за общности.', 'Fallback banner for community pages.'],
        'chat.background' => ['Фон на разговора', 'Conversation canvas', 'Ненатрапчив фон зад съобщенията.', 'Subtle background behind message history.'],
    ];
}

$private = mediaPrivateDirs();
if (!$private) {
    http_response_code(503);
    exit('AUREON private backend was not found. Keep aureon-private next to public_html.');
}
if (!extension_loaded('pdo_mysql') || !extension_loaded('mbstring') || !extension_loaded('fileinfo')) {
    http_response_code(503);
    exit('AUREON requires pdo_mysql, mbstring, and fileinfo PHP extensions.');
}
$config = require $private['config'] . '/config.php';
if (!is_array($config) || !is_string($config['dsn'] ?? null) || !str_starts_with($config['dsn'], 'mysql:') || empty($config['db_user']) || empty($config['db_password'])) {
    http_response_code(503);
    exit('AUREON private configuration is incomplete.');
}
try {
    $db = new PDO((string)$config['dsn'], (string)$config['db_user'], (string)$config['db_password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $db->exec("SET time_zone='+00:00'");
    require_once $private['code'] . '/core.php';
    session_name('__Host-AUREON');
    session_start([
        'use_strict_mode' => 1, 'use_only_cookies' => 1, 'cookie_secure' => 1,
        'cookie_httponly' => 1, 'cookie_samesite' => 'Lax', 'cookie_path' => '/', 'gc_maxlifetime' => 43200,
    ]);
    $admin = currentUser();
    if (!$admin || ($admin['role'] ?? '') !== 'admin') {
        http_response_code($admin ? 403 : 401);
        header('Content-Type: text/html; charset=utf-8');
        echo '<!doctype html><meta charset="utf-8"><title>AUREON · Access denied</title><style>body{margin:0;background:#0b0d12;color:#f1f4ff;font:16px Inter,Arial;padding:48px}a{color:#83dff5}</style><h1>Admin access required</h1><p>Sign in with an administrator account to manage site visuals.</p><p><a href="/login">Return to AUREON login</a></p>';
        exit;
    }
    adminOnly($admin);
} catch (Throwable $e) {
    error_log('[AUREON] Admin media manager setup failed: ' . $e->getMessage());
    http_response_code(503);
    exit('AUREON admin media manager could not connect to the configured backend.');
}

$slots = mediaSlots();
$error = '';
$success = isset($_GET['saved']) ? 'Промяната е запазена успешно.' : '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    try {
        if (isset($_SERVER['HTTP_ORIGIN']) && !hash_equals((string)($config['origin'] ?? ''), (string)$_SERVER['HTTP_ORIGIN'])) stop('csrf', 403);
        if (!hash_equals(csrf(), (string)($_POST['csrf'] ?? ''))) stop('csrf', 403);
        $action = (string)($_POST['action'] ?? '');
        $key = (string)($_POST['asset_key'] ?? '');
        if (!isset($slots[$key])) stop('invalid_input', 422);
        if ($action === 'upload') {
            rate('admin-media-upload', $admin['id'], 35, 3600);
            $file = $_FILES['file'] ?? null;
            if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file((string)$file['tmp_name'])) stop('invalid_input', 422);
            if ((int)$file['size'] < 1 || (int)$file['size'] > 10485760) stop('file_too_large', 413);
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
            if (!in_array($mime, ['image/png','image/jpeg','image/webp','image/gif'], true)) stop('invalid_input', 422);
            $image = @getimagesize($file['tmp_name']);
            if (!$image || $image[0] < 16 || $image[1] < 16 || $image[0] > 8000 || $image[1] > 8000 || ($image[0] * $image[1]) > 40000000) stop('invalid_input', 422);
            $alt = trim((string)($_POST['alt_text'] ?? ''));
            if (mb_strlen($alt, 'UTF-8') > 160) stop('invalid_input', 422);
            $uploadDir = (string)($config['uploads'] ?? '');
            if ($uploadDir === '' || (!is_dir($uploadDir) && !@mkdir($uploadDir, 0750, true)) || !is_writable($uploadDir)) stop('not_available', 503);
            $uploadId = uid();
            $destination = rtrim($uploadDir, '/\\') . DIRECTORY_SEPARATOR . $uploadId;
            if (!move_uploaded_file($file['tmp_name'], $destination)) stop('not_available', 503);
            @chmod($destination, 0640);
            try {
                atom(function () use ($uploadId,$admin,$file,$mime,$key,$alt) {
                    $name = preg_replace('/[\x00-\x1f\x7f]/u', '', basename(str_replace('\\', '/', (string)$file['name']))) ?: 'site-image';
                    run('INSERT INTO uploads(id,owner_id,original_name,mime,bytes) VALUES(?,?,?,?,?)', [$uploadId,$admin['id'],mb_substr($name,0,180,'UTF-8'),$mime,(int)$file['size']]);
                    run('INSERT INTO site_assets(asset_key,upload_id,alt_text,updated_by) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE upload_id=VALUES(upload_id),alt_text=VALUES(alt_text),updated_by=VALUES(updated_by),updated_at=CURRENT_TIMESTAMP', [$key,$uploadId,$alt,$admin['id']]);
                    setAudit($admin, 'siteAssetUpload', uid());
                });
            } catch (Throwable $e) { @unlink($destination); throw $e; }
            header('Location: /admin-media.php?saved=1');
            exit;
        }
        if ($action === 'remove') {
            $existing = row('SELECT upload_id FROM site_assets WHERE asset_key=?', [$key]);
            if (!$existing) stop('not_found', 404);
            atom(function () use ($key,$admin) { run('DELETE FROM site_assets WHERE asset_key=?', [$key]); setAudit($admin, 'siteAssetRemove', uid()); });
            header('Location: /admin-media.php?saved=1');
            exit;
        }
        stop('invalid_input', 422);
    } catch (Throwable $e) {
        $error = $e instanceof ApiError ? $e->apiCode : 'server_error';
        error_log('[AUREON] Admin media action failed: ' . $e->getMessage());
    }
}

$assets = [];
$migrationMissing = false;
try {
    foreach (rows('SELECT s.asset_key,s.alt_text,s.updated_at,u.id upload_id,u.original_name,u.mime,u.bytes FROM site_assets s JOIN uploads u ON u.id=s.upload_id ORDER BY s.asset_key') as $asset) $assets[$asset['asset_key']] = $asset;
} catch (Throwable $e) {
    $migrationMissing = true;
    error_log('[AUREON] Site asset manager listing failed: ' . $e->getMessage());
}
$token = csrf();
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
?>
<!doctype html>
<html lang="bg">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>AUREON · Управление на визията</title>
<style>
:root{color-scheme:dark;--bg:#0b0e15;--panel:#131a27;--panel2:#1a2434;--line:#2a384d;--text:#eef4ff;--muted:#9aaac0;--accent:#70d7f0;--good:#71d5ae;--danger:#ff8f9b}*{box-sizing:border-box}body{margin:0;background:radial-gradient(ellipse at 85% 0%,#16304b 0,transparent 42%),var(--bg);color:var(--text);font:14px/1.5 Inter,system-ui,sans-serif}.wrap{max-width:1380px;margin:auto;padding:30px 24px 60px}.head{display:flex;align-items:center;justify-content:space-between;gap:18px;margin-bottom:24px}.brand{font-weight:800;letter-spacing:.18em;color:var(--accent);font-size:21px}.head p{color:var(--muted);margin:5px 0}.btn{display:inline-flex;align-items:center;gap:8px;border:1px solid var(--line);border-radius:9px;padding:9px 13px;background:var(--panel2);color:var(--text);text-decoration:none;font-weight:650;font-size:12px;cursor:pointer}.btn.primary{background:var(--accent);color:#08202a;border-color:transparent}.btn.danger{color:#ffc0c7}.summary,.group,.notice{background:color-mix(in srgb,var(--panel) 95%,transparent);border:1px solid var(--line);border-radius:14px;padding:18px;margin-bottom:16px}.summary-row{display:flex;gap:16px;flex-wrap:wrap;color:var(--muted);font-size:12px}.summary-row strong{color:var(--text)}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:14px;margin-top:14px}.asset{min-width:0;overflow:hidden;border:1px solid var(--line);border-radius:12px;background:#0f1520}.preview{height:155px;display:grid;place-items:center;position:relative;background:linear-gradient(135deg,#182234,#25374c);border-bottom:1px solid var(--line);overflow:hidden}.preview img{width:100%;height:100%;object-fit:cover}.preview.contain img{object-fit:contain;padding:18px}.empty{color:var(--muted);font-size:12px}.badge{position:absolute;top:9px;left:9px;border-radius:20px;padding:4px 8px;background:#07121dcc;color:var(--good);font-size:10px;font-weight:800}.body{padding:13px;display:grid;gap:9px}.title{font-weight:750}.key{font-size:10px;color:var(--muted);overflow-wrap:anywhere}.hint{min-height:32px;color:var(--muted);font-size:11px}.file{display:grid;gap:5px;color:var(--muted);font-size:11px}.file input{width:100%;font-size:12px}input[type=text]{width:100%;min-height:37px;background:#0b111c;border:1px solid var(--line);border-radius:8px;padding:8px 10px;color:var(--text)}.actions{display:flex;gap:8px;flex-wrap:wrap}.notice{border-color:#705b2a;color:#ffe1a0}.notice.error{border-color:#7d3944;color:#ffb6bf}.section-title{font-size:14px;font-weight:800}.footer{color:var(--muted);font-size:11px;margin-top:20px}@media(max-width:600px){.wrap{padding:18px 12px 40px}.head{align-items:flex-start;flex-direction:column}.grid{grid-template-columns:1fr}}
</style>
</head>
<body>
<main class="wrap">
  <header class="head"><div><div class="brand">AUREON / VISUAL CONTROL</div><h1>Управление на изображенията</h1><p>Смяна на лого, фонoве, банери и снимки на карти за целия сайт.</p></div><div class="actions"><a class="btn" href="/admin">← Обратно към админ панела</a><a class="btn" href="/" target="_blank" rel="noopener">Отвори сайта ↗</a></div></header>
  <section class="summary"><div class="summary-row"><span>Качени визуални ресурси: <strong><?= count($assets) ?> / <?= count($slots) ?></strong></span><span>Формати: PNG · JPG · WebP · GIF</span><span>Максимум: 10 MB на изображение</span></div></section>
  <?php if ($migrationMissing): ?><section class="notice">Липсва таблицата <code>site_assets</code>. Импортирай еднократно <code>database/014_site_assets.sql</code> чрез phpMyAdmin.</section><?php endif; ?>
  <?php if ($success): ?><section class="notice"><?= mediaEsc($success) ?></section><?php endif; ?>
  <?php if ($error): ?><section class="notice error">Грешка: <code><?= mediaEsc($error) ?></code><?php if ($error === 'site_assets_migration_required'): ?> — импортирай database/014_site_assets.sql.<?php endif; ?></section><?php endif; ?>
  <?php
    $groups = [
      'Бранд идентичност' => ['brand.logo','brand.favicon'],
      'Глобални фонове' => ['background.app','background.auth','background.messages','background.vault'],
      'Банери на страниците' => ['banner.home','banner.pulse','banner.discover','banner.circles','banner.messages','banner.live','banner.arcade','banner.vault','banner.intelligence','banner.store','banner.profile'],
      'Снимки на карти и модули' => ['card.discover.pulse','card.discover.circles','card.discover.arcade','card.home.pulse','card.home.circles','card.home.arcade','card.home.intelligence','card.store.hero'],
      'Профили и общности' => ['profile.default_avatar','profile.default_banner','community.default_banner','chat.background'],
    ];
    foreach ($groups as $groupTitle => $keys):
  ?>
  <section class="group"><div class="section-title"><?= mediaEsc($groupTitle) ?></div><div class="grid">
    <?php foreach ($keys as $key): $slot = $slots[$key]; $asset = $assets[$key] ?? null; $url = $asset ? '/api/v1/site-assets/' . rawurlencode($key) . '?v=' . rawurlencode((string)$asset['upload_id']) : '';  ?>
    <article class="asset">
      <div class="preview <?= in_array($key,['brand.logo','brand.favicon','profile.default_avatar'],true) ? 'contain' : '' ?>"><?php if ($url): ?><img src="<?= mediaEsc($url) ?>" alt="<?= mediaEsc((string)$asset['alt_text']) ?>"><span class="badge">Персонално</span><?php else: ?><span class="empty">Използва се стандартното изображение</span><?php endif; ?></div>
      <div class="body"><div class="title"><?= mediaEsc($slot[0]) ?></div><div class="key"><?= mediaEsc($key) ?></div><div class="hint"><?= mediaEsc($slot[2]) ?></div>
        <form method="post" enctype="multipart/form-data" class="actions"><input type="hidden" name="csrf" value="<?= mediaEsc($token) ?>"><input type="hidden" name="action" value="upload"><input type="hidden" name="asset_key" value="<?= mediaEsc($key) ?>"><label class="file">Избери изображение<input type="file" name="file" accept="image/png,image/jpeg,image/webp,image/gif" required></label><label class="file">Alt описание (по избор)<input type="text" name="alt_text" maxlength="160" value="<?= mediaEsc((string)($asset['alt_text'] ?? '')) ?>" placeholder="Кратко описание"></label><button class="btn primary" type="submit">⬆ Качи / замени</button></form>
        <?php if ($asset): ?><form method="post" onsubmit="return confirm('Да върна ли стандартното изображение?')"><input type="hidden" name="csrf" value="<?= mediaEsc($token) ?>"><input type="hidden" name="action" value="remove"><input type="hidden" name="asset_key" value="<?= mediaEsc($key) ?>"><button class="btn danger" type="submit">Възстанови стандартното</button></form><small class="key"><?= mediaEsc((string)$asset['original_name']) ?> · <?= number_format(((int)$asset['bytes'])/1048576,1) ?> MB</small><?php endif; ?>
      </div>
    </article>
    <?php endforeach; ?>
  </div></section>
  <?php endforeach; ?>
  <p class="footer">Качванията се валидират от PHP. SVG файлове не се приемат от съображения за сигурност. При смяна старият файл остава в частното хранилище, за да не се изтрие ресурс, използван от друга функция.</p>
</main>
</body></html>
