<?php
// ============================================================
//  GIFTLY — Application Bootstrap
//  Loaded by public/index.php on every request
// ============================================================

require_once __DIR__ . '/config/database.php';

// Define ROOT if not already set (for shared hosting compatibility)
if (!defined('ROOT')) {
    define('ROOT', __DIR__);
}

// ── DATABASE CONNECTION ────────────────────────────────────
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        // Render provides DATABASE_URL as a full connection string
        // e.g. postgres://user:pass@host:5432/dbname
        $dbUrl = getenv('DATABASE_URL');
        if ($dbUrl) {
            $parts = parse_url($dbUrl);
            $dsn   = sprintf(
                'pgsql:host=%s;port=%s;dbname=%s;sslmode=require',
                $parts['host'],
                $parts['port'] ?? 5432,
                ltrim($parts['path'], '/')
            );
            $user = $parts['user'];
            $pass = $parts['pass'];
        } else {
            // Fallback for local/manual config
            $dsn  = "pgsql:host=" . DB_HOST . ";port=5432;dbname=" . DB_NAME . ";sslmode=prefer";
            $user = DB_USER;
            $pass = DB_PASS;
        }
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

// ── SESSION ───────────────────────────────────────────────
session_name(SESSION_NAME);
session_set_cookie_params([
    'lifetime' => SESSION_LIFETIME,
    'path'     => '/',
    'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
    'httponly' => true,
    'samesite' => 'Lax',
]);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── HELPERS ───────────────────────────────────────────────
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void {
    header('Location: ' . APP_URL . $path);
    exit;
}

function back(): void {
    $ref = $_SERVER['HTTP_REFERER'] ?? '/';
    header('Location: ' . $ref);
    exit;
}

function view(string $template, array $data = []): void {
    extract($data);
    require __DIR__ . '/views/' . $template . '.php';
}

function json(array $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function flash(string $key, string $msg): void {
    $_SESSION['flash'][$key] = $msg;
}

function getFlash(string $key): ?string {
    $msg = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $msg;
}

function csrf(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(): bool {
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

function formatPrice(float $usd, ?array $geo = null): string {
    if (!$geo) $geo = getCurrentGeo();
    $converted = $usd * ($geo['rate'] ?? 1);
    $symbol    = $geo['symbol'] ?? '$';
    if (($geo['currency'] ?? 'USD') === 'JPY') {
        return $symbol . number_format(round($converted));
    }
    return $symbol . number_format($converted, 2);
}

function getCurrentGeo(): array {
    $countries = require __DIR__ . '/config/countries.php';
    $code      = $_COOKIE['giftly_country'] ?? 'US';
    return $countries[$code] ?? $countries['US'];
}

function setGeo(string $code): void {
    setcookie('giftly_country', strtoupper($code), time() + 86400*365, '/', '', (APP_ENV==='production'), true);
    setcookie('giftly_geo_set', '1', time() + 86400*365, '/', '', (APP_ENV==='production'), true);
}

function generateOrderId(): string {
    return 'ORD-' . date('Y') . '-' . strtoupper(substr(uniqid(), -6));
}

function slugify(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

function isPost(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }
function isAjax(): bool { return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'; }
function isLoggedIn(): bool { return !empty($_SESSION['user_id']); }
function isAdmin(): bool { return ($_SESSION['user_role'] ?? '') === 'admin'; }

function requireAuth(): void {
    if (!isLoggedIn()) redirect('/login?redirect=' . urlencode($_SERVER['REQUEST_URI']));
}

function requireAdmin(): void {
    if (!isAdmin()) redirect('/');
}

function sanitize(string $val): string {
    return trim(strip_tags($val));
}

function upload(array $file, string $dir = 'products'): ?string {
    $allowed = ['image/jpeg','image/png','image/webp','image/gif'];
    if (!in_array($file['type'], $allowed)) return null;
    if ($file['size'] > MAX_UPLOAD_SIZE) return null;

    $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . strtolower($ext);
    $dest     = UPLOAD_PATH . $dir . '/' . $filename;

    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return $filename;
    }
    return null;
}

// ── ROUTER ────────────────────────────────────────────────
class Router {
    private static array $routes = [];

    public static function get(string $path, callable $handler): void {
        self::$routes['GET'][$path] = $handler;
    }
    public static function post(string $path, callable $handler): void {
        self::$routes['POST'][$path] = $handler;
    }

    public static function dispatch(string $method, string $uri): void {
        // Strip query string
        $uri = strtok($uri, '?');
        $uri = '/' . trim($uri, '/');

        $routes = self::$routes[$method] ?? [];

        // Exact match
        if (isset($routes[$uri])) {
            call_user_func($routes[$uri]);
            return;
        }

        // Pattern matching (e.g. /product/{slug})
        foreach ($routes as $route => $handler) {
            $pattern = preg_replace('/\{[^}]+\}/', '([^/]+)', $route);
            $pattern = '#^' . $pattern . '$#';
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                // Extract param names from route
                preg_match_all('/\{([^}]+)\}/', $route, $names);
                foreach ($names[1] as $i => $name) {
                    $_GET[$name] = $matches[$i] ?? '';
                }
                call_user_func_array($handler, $matches);
                return;
            }
        }

        // 404
        http_response_code(404);
        view('404');
    }
}

// ── LOAD MODELS ───────────────────────────────────────────
require_once __DIR__ . '/app/Models/Models.php';
require_once __DIR__ . '/app/Models/Product.php';

// ── LOAD CONTROLLERS ──────────────────────────────────────
require_once __DIR__ . '/app/Controllers/Controllers.php';
