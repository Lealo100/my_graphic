<?php
declare(strict_types=1);
define('DB_HOST', 'localhost');
define('DB_NAME', 'laelo_designs');
define('DB_USER', 'root');
define('DB_PASS', '');
define('SITE_NAME', 'LAELO DESIGNS');
define('BASE_URL', '/laelo_designs'); // Change to empty only when installed at the web-server document root
define('WHATSAPP_NUMBER', '260XXXXXXXXX'); // Replace with your number, digits only
define('UPLOAD_DIR', dirname(__DIR__) . '/uploads/');
define('MAX_UPLOAD_BYTES', 25 * 1024 * 1024);
date_default_timezone_set('Africa/Lusaka');
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly'=>true, 'samesite'=>'Lax', 'secure'=>!empty($_SERVER['HTTPS'])]);
    session_start();
}
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES=>false
        ]);
    }
    return $pdo;
}
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function url(string $path=''): string { return BASE_URL . '/' . ltrim($path, '/'); }
function redirect(string $path): never { header('Location: '.url($path)); exit; }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_check(): void {
    if ($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419); exit('Your session expired. Go back and try again.');
    }
}
function flash(string $message, string $type='success'): void { $_SESSION['flash']=['message'=>$message,'type'=>$type]; }
function show_flash(): void {
    if (!empty($_SESSION['flash'])) { $f=$_SESSION['flash']; echo '<div class="alert '.e($f['type']).'">'.e($f['message']).'</div>'; unset($_SESSION['flash']); }
}
function logged_in(): bool { return !empty($_SESSION['admin_id']); }
function require_admin(): void { if (!logged_in()) redirect('admin/login.php'); }
function slugify(string $text): string {
    $text = strtolower(trim($text)); $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-') ?: 'post-'.bin2hex(random_bytes(3));
}
function setting(string $key, string $default=''): string {
    try { $s=db()->prepare('SELECT setting_value FROM settings WHERE setting_key=?'); $s->execute([$key]); return (string)($s->fetchColumn() ?: $default); }
    catch (Throwable $e) { return $default; }
}
