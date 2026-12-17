<?php
declare(strict_types=1);

/* Admin → Контент: site texts, media library, contacts and social links. */

/* ----------------------------------------------------------------- texts */

function text_tag_label(string $tag): string
{
    static $map = null;
    $map ??= [
        'h1' => __('Заголовок H1'), 'h2' => __('Заголовок H2'), 'h3' => __('Заголовок H3'), 'h4' => __('Подзаголовок'),
        'p' => __('Абзац'), 'a' => __('Ссылка / кнопка'), 'button' => __('Кнопка'), 'li' => __('Пункт списка'), 'label' => __('Подпись поля'),
        'option' => __('Вариант в списке'), 'figcaption' => __('Подпись к картинке'), 'small' => __('Мелкий текст'), 'strong' => __('Выделенный текст'),
        'b' => __('Выделенный текст'), 'em' => __('Курсив'), 'span' => __('Текст'), 'div' => __('Текст'), 'dt' => __('Название'), 'dd' => __('Значение'),
        'th' => __('Заголовок таблицы'), 'td' => __('Ячейка таблицы'), 'blockquote' => __('Цитата'), 'legend' => __('Заголовок группы полей'),
        'text' => __('Подпись на карте'), 'tspan' => __('Подпись на карте'), 'title' => __('Подсказка'), 'summary' => __('Заголовок раскрывающегося блока'),
        'img' => __('Картинка'), 'img[alt]' => __('Описание картинки (alt, для SEO)'), 'input[placeholder]' => __('Подсказка в поле'),
        'textarea[placeholder]' => __('Подсказка в поле'), 'категория' => __('Категория товаров (фильтр)'), 'nav' => __('Меню'), 'main' => __('Текст'),
    ];
    return $map[$tag] ?? __('Текст');
}

function admin_texts(): void
{
    $groups = text_groups();
    $group = (string) ($_GET['group'] ?? 'index');
    if (!isset($groups[$group])) {
        $group = 'index';
    }
    $lang = admin_lang();
    $base = default_lang();
    $items = array_filter(text_defaults(), fn($i) => $i['g'] === $group);
    // Texts are stored per language; pictures are shared by all languages.
    $overText = text_overrides($lang);
    $overImg = text_overrides($base);
    $default = fn(string $key, array $item) => $item['type'] === 'img' ? (string) $item['value'] : text_default_value($key, $lang);
    $override = fn(string $key, array $item) => $item['type'] === 'img' ? ($overImg[$key] ?? null) : ($overText[$key] ?? null);

    if (is_post()) {
        $vals = is_array($_POST['t'] ?? null) ? $_POST['t'] : [];
        $reset = is_array($_POST['reset'] ?? null) ? $_POST['reset'] : [];
        $files = $_FILES['img'] ?? null;
        $save = db()->prepare('INSERT INTO texts(lang, key, value, updated_at) VALUES(?, ?, ?, CURRENT_TIMESTAMP)
            ON CONFLICT(lang, key) DO UPDATE SET value = excluded.value, updated_at = CURRENT_TIMESTAMP');
        $del = db()->prepare('DELETE FROM texts WHERE lang = ? AND key = ?');
        $errors = [];
        $changed = 0;
        db()->beginTransaction();
        foreach ($items as $key => $item) {
            $rowLang = $item['type'] === 'img' ? $base : $lang;
            $over = $override($key, $item);
            if (isset($reset[$key])) {
                if ($over !== null) {
                    $del->execute([$rowLang, $key]);
                    $changed++;
                }
                continue;
            }
            $def = $default($key, $item);
            if ($item['type'] === 'img') {
                $path = null;
                if (is_array($files) && ($files['error'][$key] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                    $one = ['name' => $files['name'][$key], 'type' => $files['type'][$key], 'tmp_name' => $files['tmp_name'][$key],
                        'error' => $files['error'][$key], 'size' => $files['size'][$key]];
                    $res = media_store($one, true);
                    if (isset($res['error'])) {
                        $errors[] = $res['error'];
                        continue;
                    }
                    $path = $res['path'];
                } elseif (isset($vals[$key]) && is_string($vals[$key])) {
                    $path = clean_str($vals[$key], 300);
                    if ($path !== '' && !is_safe_image_path($path)) {
                        $errors[] = __('Неверный путь к картинке: «{path}». Скопируйте путь в разделе «Изображения».', ['{path}' => $path]);
                        continue;
                    }
                }
                if ($path === null) {
                    continue;
                }
                $value = $path === '' ? $def : $path;
            } else {
                if (!isset($vals[$key]) || !is_string($vals[$key])) {
                    continue;
                }
                $value = str_replace(["\r\n", "\r"], "\n", clean_str($vals[$key], 5000));
            }
            if ($value === ($over ?? $def)) {
                continue;
            }
            $value === $def ? $del->execute([$rowLang, $key]) : $save->execute([$rowLang, $key, $value]);
            $changed++;
        }
        db()->commit();
        foreach ($errors as $err) {
            flash('error', $err);
        }
        flash('ok', $changed ? __('Сохранено изменений: {n}.', ['{n}' => $changed]) : __('Изменений нет.'));
        admin_redirect('texts', ['group' => $group, 'lang' => $lang]);
    }

    $counts = [];
    $changedCounts = [];
    foreach (text_defaults() as $key => $item) {
        $counts[$item['g']] = ($counts[$item['g']] ?? 0) + 1;
        if ($override($key, $item) !== null) {
            $changedCounts[$item['g']] = ($changedCounts[$item['g']] ?? 0) + 1;
        }
    }
    $rows = [];
    foreach ($items as $key => $item) {
        $over = $override($key, $item);
        $def = $default($key, $item);
        $rows[$key] = $item + ['current' => $over ?? $def, 'default' => $def, 'changed' => $over !== null,
            'az' => $lang !== $base && $item['type'] !== 'img' ? text_value($key, $base) : null];
    }
    admin_view('texts', [
        'title' => __('Тексты сайта'), 'groups' => $groups, 'group' => $group, 'rows' => $rows, 'lang' => $lang,
        'counts' => $counts, 'changedCounts' => $changedCounts,
    ]);
}

/* ----------------------------------------------------------------- media */

function media_name_prefix(string $original): string
{
    $base = slugify(pathinfo($original, PATHINFO_FILENAME));
    return substr($base !== '' ? $base : 'file', 0, 40);
}

/**
 * Stores an uploaded file in the media folder.
 * JPG/PNG/WEBP are re-encoded to WebP (drops any hidden payload), GIF is checked
 * and kept, MP4/WEBM video is allowed unless $imagesOnly. SVG is never accepted
 * (it can carry scripts). Returns ['path' => ...] or ['error' => ...].
 */
function media_store(array $file, bool $imagesOnly = false): array
{
    $cfg = $GLOBALS['config'];
    $dir = $cfg['media_dir'];
    $url = $cfg['media_url'];
    $name = (string) ($file['name'] ?? '');
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_INI_SIZE || ($file['error'] ?? 0) === UPLOAD_ERR_FORM_SIZE) {
        return ['error' => __('Файл «{name}» больше, чем разрешает сервер (upload_max_filesize).', ['{name}' => $name])];
    }
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file((string) $file['tmp_name'])) {
        return ['error' => __('Не удалось загрузить файл «{name}».', ['{name}' => $name])];
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $prefix = media_name_prefix($name);

    if (in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
        return admin_upload_image($file, $dir, $url, $prefix);
    }
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    if ($mime === 'image/gif') {
        $info = @getimagesize($file['tmp_name']);
        if (!$info || $info[2] !== IMAGETYPE_GIF || $file['size'] > $cfg['upload_max_bytes']) {
            return ['error' => __('GIF повреждён или больше {mb} МБ.', ['{mb}' => round($cfg['upload_max_bytes'] / 1048576)])];
        }
        $ext = 'gif';
    } elseif (!$imagesOnly && in_array($mime, ['video/mp4', 'video/webm'], true)) {
        if ($file['size'] > $cfg['media_max_bytes']) {
            return ['error' => __('Видео больше {mb} МБ.', ['{mb}' => round($cfg['media_max_bytes'] / 1048576)])];
        }
        $ext = $mime === 'video/mp4' ? 'mp4' : 'webm';
    } else {
        return ['error' => $imagesOnly
            ? __('Файл «{name}»: допустимы JPG, PNG, WEBP и GIF.', ['{name}' => $name])
            : __('Файл «{name}»: допустимы JPG, PNG, WEBP, GIF, MP4 и WEBM.', ['{name}' => $name])];
    }
    $target = $dir . '/' . $prefix . '-' . bin2hex(random_bytes(3)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $target)) {
        return ['error' => __('Не удалось сохранить файл.')];
    }
    @chmod($target, 0644);
    return ['path' => rtrim($url, '/') . '/' . basename($target)];
}

/** Lists files of a public folder: [['path' => '/uploads/...', 'size' => ..., 'time' => ...], ...] newest first. */
function media_list(string $dir, string $url, string $exts = 'webp|png|jpe?g|gif|svg|mp4|webm'): array
{
    $out = [];
    // No GLOB_BRACE: it does not exist on every platform (e.g. Alpine/musl).
    foreach (glob($dir . '/*') ?: [] as $file) {
        if (is_file($file) && preg_match('/\.(' . $exts . ')$/i', $file)) {
            $out[] = ['path' => rtrim($url, '/') . '/' . basename($file), 'size' => filesize($file), 'time' => filemtime($file)];
        }
    }
    usort($out, fn($a, $b) => $b['time'] <=> $a['time']);
    return $out;
}

/**
 * Where a picture is used on the site: content in the database (every language) and, for
 * theme pictures in /assets, the code of the site. Returns readable labels, [] = not used.
 */
function media_usage(string $path): array
{
    $where = [];
    $has = static function (string $sql, array $args): bool {
        $st = db()->prepare($sql);
        $st->execute($args);
        return (bool) $st->fetchColumn();
    };
    $like = '%' . $path . '%';
    $likeJson = '%' . str_replace('/', '\/', $path) . '%'; // product translations are JSON with escaped slashes
    if ($has('SELECT COUNT(*) FROM texts WHERE value LIKE ?', [$like])) {
        $where[] = __('Тексты сайта');
    }
    if ($has('SELECT COUNT(*) FROM pages WHERE content LIKE ?', [$like])
        || $has('SELECT COUNT(*) FROM page_translations WHERE content LIKE ?', [$like])) {
        $where[] = __('Страницы');
    }
    if ($has('SELECT COUNT(*) FROM products WHERE img_front = ? OR img_back = ? OR img_card = ? OR description LIKE ?', [$path, $path, $path, $like])
        || $has('SELECT COUNT(*) FROM product_translations WHERE data LIKE ? OR data LIKE ?', [$like, $likeJson])) {
        $where[] = __('Товары');
    }
    if ($has("SELECT COUNT(*) FROM settings WHERE key <> 'media_hidden' AND value LIKE ?", [$like])) {
        $where[] = __('Сайт и SEO');
    }
    if (str_starts_with($path, '/assets/') && theme_code_uses($path)) {
        $where[] = __('оформление сайта');
    }
    return $where;
}

/** Source of the templates, stylesheets and scripts, read once per request. */
function theme_code_files(): array
{
    static $files = null;
    if ($files === null) {
        $files = [];
        foreach ([TEMPLATE_PATH, PUBLIC_PATH . '/assets', PUBLIC_PATH . '/admin'] as $root) {
            $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
            foreach ($it as $f) {
                if ($f->isFile() && preg_match('/\.(php|css|js)$/', $f->getFilename())) {
                    $files[] = (string) file_get_contents($f->getPathname());
                }
            }
        }
    }
    return $files;
}

/**
 * True when the site's code shows a theme picture: written directly into a template,
 * stylesheet or script, or the default picture of an img_src('key', …) spot whose
 * key has not been given another picture in «Тексты сайта».
 */
function theme_code_uses(string $path): bool
{
    $name = basename($path);
    $overrides = text_overrides(default_lang());
    $spot = '#img_src\(\s*\'([^\']+)\'\s*,\s*\'' . preg_quote($path, '#') . '\'\s*\)#';
    foreach (theme_code_files() as $code) {
        $total = substr_count($code, $name);
        if ($total === 0) {
            continue;
        }
        $spots = preg_match_all($spot, $code, $m) ?: 0;
        if ($total > $spots) {
            return true; // written directly (favicon, logo in the admin, CSS backgrounds …)
        }
        foreach ($m[1] as $key) {
            if (!is_safe_image_path((string) ($overrides[$key] ?? ''))) {
                return true; // nothing replaces the default picture of this spot
            }
        }
    }
    return false;
}

/** Theme pictures removed from the media library (the files stay: they belong to the code). */
function media_hidden(): array
{
    $list = json_decode(setting('media_hidden'), true);
    return is_array($list) ? array_values(array_filter($list, 'is_string')) : [];
}

function admin_media(): void
{
    $cfg = $GLOBALS['config'];
    $withUsage = static fn (array $list): array => array_map(static fn (array $f): array => $f + ['used' => media_usage($f['path'])], $list);
    $hidden = media_hidden();
    $theme = media_list(PUBLIC_PATH . '/assets', '/assets', 'webp|png|jpe?g|gif|svg');
    admin_view('media', [
        'title' => __('Изображения'),
        'uploaded' => $withUsage(media_list($cfg['media_dir'], $cfg['media_url'])),
        'productImgs' => media_list($cfg['upload_dir'], $cfg['upload_url']),
        'theme' => $withUsage(array_values(array_filter($theme, static fn (array $f): bool => !in_array($f['path'], $hidden, true)))),
        'hiddenTheme' => array_values(array_filter($theme, static fn (array $f): bool => in_array($f['path'], $hidden, true))),
        'maxMb' => round($cfg['media_max_bytes'] / 1048576),
    ]);
}

function admin_media_upload(): void
{
    if (is_post()) {
        $files = $_FILES['files'] ?? null;
        $ok = 0;
        if (is_array($files) && is_array($files['name'])) {
            foreach (array_keys($files['name']) as $i) {
                if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                $res = media_store(['name' => $files['name'][$i], 'type' => $files['type'][$i], 'tmp_name' => $files['tmp_name'][$i],
                    'error' => $files['error'][$i], 'size' => $files['size'][$i]]);
                isset($res['error']) ? flash('error', $res['error']) : $ok++;
            }
        } elseif (empty($_FILES) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            flash('error', __('Файлы слишком большие для настроек сервера (post_max_size).'));
        }
        if ($ok) {
            flash('ok', __('Загружено файлов: {n}. Нажмите на путь под картинкой, чтобы скопировать его.', ['{n}' => $ok]));
        } elseif (!isset($_SESSION['flash'])) {
            flash('error', __('Выберите файл для загрузки.'));
        }
    }
    admin_redirect('media');
}

function admin_media_delete(): void
{
    if (is_post()) {
        $cfg = $GLOBALS['config'];
        $base = basename((string) ($_POST['file'] ?? ''));
        $file = $cfg['media_dir'] . '/' . $base;
        $path = rtrim($cfg['media_url'], '/') . '/' . $base;
        if ($base === '' || $base[0] === '.' || !is_file($file)) {
            flash('error', __('Файл не найден.'));
        } elseif ($used = media_usage($path)) {
            flash('error', __('Файл используется на сайте ({where}). Сначала замените его там.', ['{where}' => implode(', ', $used)]));
        } else {
            @unlink($file);
            flash('ok', __('Файл удалён.'));
        }
    }
    admin_redirect('media');
}

/** Theme picture path from the form, or '' when it is not an existing picture in /assets. */
function media_theme_path(): string
{
    $base = basename((string) ($_POST['file'] ?? ''));
    if ($base === '' || $base[0] === '.' || !preg_match('/\.(webp|png|jpe?g|gif|svg)$/i', $base) || !is_file(PUBLIC_PATH . '/assets/' . $base)) {
        return '';
    }
    return '/assets/' . $base;
}

/** Removes a theme picture from the media library. Only pictures the site does not show. */
function admin_media_hide(): void
{
    if (is_post()) {
        $path = media_theme_path();
        if ($path === '') {
            flash('error', __('Файл не найден.'));
        } elseif ($used = media_usage($path)) {
            flash('error', __('Картинка используется на сайте ({where}). Сначала поставьте на её место другую: в «Текстах сайта» или в карточке товара.', ['{where}' => implode(', ', $used)]));
        } else {
            settings_save(['media_hidden' => json_encode(array_values(array_unique([...media_hidden(), $path])), JSON_UNESCAPED_SLASHES)]);
            flash('ok', __('Картинка удалена из медиатеки. Вернуть её можно внизу страницы.'));
        }
    }
    admin_redirect('media');
}

function admin_media_restore(): void
{
    if (is_post()) {
        $path = media_theme_path();
        settings_save(['media_hidden' => json_encode(array_values(array_diff(media_hidden(), [$path])), JSON_UNESCAPED_SLASHES)]);
        flash('ok', __('Картинка возвращена в медиатеку.'));
    }
    admin_redirect('media');
}

/* -------------------------------------------------------------- contacts */

function admin_contacts(): void
{
    $keys = ['phone', 'wa_number', 'email', 'address', 'maps_url', 'wa_text', 'hours_weekdays', 'hours_saturday',
        'instagram', 'facebook', 'tiktok', 'youtube'];
    // Address, WhatsApp text and working hours also have RU / EN versions (address_ru, wa_text_en …).
    foreach (array_keys(languages()) as $l) {
        if ($l !== default_lang()) {
            foreach (localized_settings() as $k) {
                $keys[] = $k . '_' . $l;
            }
        }
    }
    $values = [];
    foreach ($keys as $k) {
        $values[$k] = setting($k);
    }
    $errors = [];
    if (is_post()) {
        $in = [];
        foreach ($keys as $k) {
            $in[$k] = clean_str($_POST[$k] ?? '', str_starts_with($k, 'wa_text') ? 500 : 255);
        }
        $in['wa_number'] = preg_replace('/\D+/', '', $in['wa_number']);
        if (!preg_match('/^\+?[\d\s()-]{7,20}$/', $in['phone'])) $errors[] = __('Телефон указан неверно.');
        if (strlen($in['wa_number']) < 8) $errors[] = __('Номер WhatsApp — только цифры с кодом страны (например 994555448080).');
        if (!filter_var($in['email'], FILTER_VALIDATE_EMAIL)) $errors[] = __('E-mail указан неверно.');
        if ($in['address'] === '') $errors[] = __('Укажите адрес.');
        if ($in['maps_url'] !== '' && !preg_match('#^https://#', $in['maps_url'])) $errors[] = __('Ссылка на карту должна начинаться с https://');
        foreach (['instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok', 'youtube' => 'YouTube'] as $k => $label) {
            if ($in[$k] !== '' && (!filter_var($in[$k], FILTER_VALIDATE_URL) || !preg_match('#^https://#', $in[$k]))) {
                $errors[] = __('Ссылка на {network} должна быть полным адресом, начинающимся с https://', ['{network}' => $label]);
            }
        }
        $values = array_replace($values, $in);
        if (!$errors) {
            settings_save($in);
            flash('ok', __('Контакты сохранены. Они уже обновились на всех страницах сайта.'));
            admin_redirect('contacts');
        }
    }
    admin_view('contacts', ['title' => __('Контакты и соцсети'), 'values' => $values, 'errors' => $errors]);
}
