<?php
declare(strict_types=1);

/* Admin → Контент: site texts, media library, contacts and social links. */

/* ----------------------------------------------------------------- texts */

function text_tag_label(string $tag): string
{
    static $map = [
        'h1' => 'Заголовок H1', 'h2' => 'Заголовок H2', 'h3' => 'Заголовок H3', 'h4' => 'Подзаголовок',
        'p' => 'Абзац', 'a' => 'Ссылка / кнопка', 'button' => 'Кнопка', 'li' => 'Пункт списка', 'label' => 'Подпись поля',
        'option' => 'Вариант в списке', 'figcaption' => 'Подпись к картинке', 'small' => 'Мелкий текст', 'strong' => 'Выделенный текст',
        'b' => 'Выделенный текст', 'em' => 'Курсив', 'span' => 'Текст', 'div' => 'Текст', 'dt' => 'Название', 'dd' => 'Значение',
        'th' => 'Заголовок таблицы', 'td' => 'Ячейка таблицы', 'blockquote' => 'Цитата', 'legend' => 'Заголовок группы полей',
        'text' => 'Подпись на карте', 'tspan' => 'Подпись на карте', 'title' => 'Подсказка', 'summary' => 'Заголовок раскрывающегося блока',
        'img' => 'Картинка', 'img[alt]' => 'Описание картинки (alt, для SEO)', 'input[placeholder]' => 'Подсказка в поле',
        'textarea[placeholder]' => 'Подсказка в поле', 'категория' => 'Категория товаров (фильтр)', 'nav' => 'Меню', 'main' => 'Текст',
    ];
    return $map[$tag] ?? 'Текст';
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
                        $errors[] = 'Неверный путь к картинке: «' . $path . '». Скопируйте путь в разделе «Изображения».';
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
        flash('ok', $changed ? "Сохранено изменений: $changed." : 'Изменений нет.');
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
        'title' => 'Тексты сайта', 'groups' => $groups, 'group' => $group, 'rows' => $rows, 'lang' => $lang,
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
        return ['error' => 'Файл «' . $name . '» больше, чем разрешает сервер (upload_max_filesize).'];
    }
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file((string) $file['tmp_name'])) {
        return ['error' => 'Не удалось загрузить файл «' . $name . '».'];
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
            return ['error' => 'GIF повреждён или больше ' . round($cfg['upload_max_bytes'] / 1048576) . ' МБ.'];
        }
        $ext = 'gif';
    } elseif (!$imagesOnly && in_array($mime, ['video/mp4', 'video/webm'], true)) {
        if ($file['size'] > $cfg['media_max_bytes']) {
            return ['error' => 'Видео больше ' . round($cfg['media_max_bytes'] / 1048576) . ' МБ.'];
        }
        $ext = $mime === 'video/mp4' ? 'mp4' : 'webm';
    } else {
        return ['error' => 'Файл «' . $name . '»: допустимы ' . ($imagesOnly ? 'JPG, PNG, WEBP и GIF.' : 'JPG, PNG, WEBP, GIF, MP4 и WEBM.')];
    }
    $target = $dir . '/' . $prefix . '-' . bin2hex(random_bytes(3)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $target)) {
        return ['error' => 'Не удалось сохранить файл.'];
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

/** Where a file is used on the site (texts, pages, products). */
function media_usage(string $path): array
{
    $where = [];
    $like = '%' . $path . '%';
    $st = db()->prepare('SELECT COUNT(*) FROM texts WHERE value = ?');
    $st->execute([$path]);
    if ($st->fetchColumn()) $where[] = 'Тексты сайта';
    $st = db()->prepare('SELECT COUNT(*) FROM pages WHERE content LIKE ?');
    $st->execute([$like]);
    if ($st->fetchColumn()) $where[] = 'Страницы';
    $st = db()->prepare('SELECT COUNT(*) FROM products WHERE img_front = ? OR img_back = ? OR img_card = ? OR description LIKE ?');
    $st->execute([$path, $path, $path, $like]);
    if ($st->fetchColumn()) $where[] = 'Товары';
    return $where;
}

function admin_media(): void
{
    $cfg = $GLOBALS['config'];
    admin_view('media', [
        'title' => 'Изображения',
        'uploaded' => media_list($cfg['media_dir'], $cfg['media_url']),
        'productImgs' => media_list($cfg['upload_dir'], $cfg['upload_url']),
        'theme' => media_list(PUBLIC_PATH . '/assets', '/assets', 'webp|png|jpe?g|gif|svg'),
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
            flash('error', 'Файлы слишком большие для настроек сервера (post_max_size).');
        }
        if ($ok) {
            flash('ok', "Загружено файлов: $ok. Нажмите на путь под картинкой, чтобы скопировать его.");
        } elseif (!isset($_SESSION['flash'])) {
            flash('error', 'Выберите файл для загрузки.');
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
            flash('error', 'Файл не найден.');
        } elseif ($used = media_usage($path)) {
            flash('error', 'Файл используется на сайте (' . implode(', ', $used) . '). Сначала замените его там.');
        } else {
            @unlink($file);
            flash('ok', 'Файл удалён.');
        }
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
        if (!preg_match('/^\+?[\d\s()-]{7,20}$/', $in['phone'])) $errors[] = 'Телефон указан неверно.';
        if (strlen($in['wa_number']) < 8) $errors[] = 'Номер WhatsApp — только цифры с кодом страны (например 994555448080).';
        if (!filter_var($in['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'E-mail указан неверно.';
        if ($in['address'] === '') $errors[] = 'Укажите адрес.';
        if ($in['maps_url'] !== '' && !preg_match('#^https://#', $in['maps_url'])) $errors[] = 'Ссылка на карту должна начинаться с https://';
        foreach (['instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok', 'youtube' => 'YouTube'] as $k => $label) {
            if ($in[$k] !== '' && (!filter_var($in[$k], FILTER_VALIDATE_URL) || !preg_match('#^https://#', $in[$k]))) {
                $errors[] = "Ссылка на $label должна быть полным адресом, начинающимся с https://";
            }
        }
        $values = array_replace($values, $in);
        if (!$errors) {
            settings_save($in);
            flash('ok', 'Контакты сохранены. Они уже обновились на всех страницах сайта.');
            admin_redirect('contacts');
        }
    }
    admin_view('contacts', ['title' => 'Контакты и соцсети', 'values' => $values, 'errors' => $errors]);
}
