<?php
// ============================================================
//  GIFTLY — Database & App Configuration
//  Reads environment variables on Render.com
//  Falls back to hardcoded values for local/shared hosting
// ============================================================

define('DB_HOST',    getenv('DB_HOST')    ?: 'localhost');
define('DB_NAME',    getenv('DB_NAME')    ?: 'giftly_db');
define('DB_USER',    getenv('DB_USER')    ?: 'giftly_user');
define('DB_PASS',    getenv('DB_PASS')    ?: 'your_password');
define('DB_CHARSET', 'utf8mb4');

define('APP_NAME', 'Giftly');
define('APP_ENV',  getenv('APP_ENV') ?: 'production');
define('APP_KEY',  getenv('APP_KEY') ?: 'change-this-to-32-random-chars');

// Auto-detect URL (works on Render, shared hosting, and local)
if (getenv('RENDER_EXTERNAL_URL')) {
    define('APP_URL', rtrim(getenv('RENDER_EXTERNAL_URL'), '/'));
} elseif (isset($_SERVER['HTTP_HOST'])) {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    define('APP_URL', $scheme . '://' . $_SERVER['HTTP_HOST']);
} else {
    define('APP_URL', 'https://yourdomain.com');
}

define('SESSION_NAME',     'giftly_session');
define('SESSION_LIFETIME', 86400 * 30);

define('UPLOAD_PATH', __DIR__ . '/../public/assets/uploads/');
define('UPLOAD_URL',  APP_URL . '/assets/uploads/');
define('MAX_UPLOAD_SIZE', 10 * 1024 * 1024);

define('MAIL_FROM',      getenv('MAIL_FROM')      ?: 'orders@giftly.com');
define('MAIL_FROM_NAME', 'Giftly');
define('MAIL_SMTP_HOST', getenv('MAIL_SMTP_HOST') ?: '');
define('MAIL_SMTP_PORT', 587);
define('MAIL_SMTP_USER', getenv('MAIL_SMTP_USER') ?: '');
define('MAIL_SMTP_PASS', getenv('MAIL_SMTP_PASS') ?: '');
