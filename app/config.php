<?php
/*
 * Default configuration. Do not put secrets here: override values in
 * app/config.local.php (ignored by git), which returns an array too.
 */
return [
    'debug'      => false,
    'timezone'   => 'Asia/Baku',
    'db_path'    => STORAGE_PATH . '/database.sqlite',
    'upload_dir' => PUBLIC_PATH . '/uploads/products',
    'upload_url' => '/uploads/products',
    'upload_max_bytes' => 5 * 1024 * 1024,
    // Media library (Admin → Изображения)
    'media_dir' => PUBLIC_PATH . '/uploads/media',
    'media_url' => '/uploads/media',
    'media_max_bytes' => 30 * 1024 * 1024,
    // Admin login protection
    'login_max_attempts'  => 5,
    'login_window_sec'    => 900,
    'admin_idle_timeout'  => 7200,
    // Public form protection
    'request_max_per_ip'  => 5,
    'request_window_sec'  => 600,
    // Emergency switch: set to true in app/config.local.php if a wrong
    // Turnstile key ever locks you out of the admin panel.
    'turnstile_off'       => false,
];
