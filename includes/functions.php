<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    ini_set('session.cookie_secure', $https ? '1' : '0');
    session_start();
}
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function redirect(string $url): void { header("Location: {$url}"); exit; }
function is_logged_in(): bool { return !empty($_SESSION['admin_id']); }
function require_login(): void { if (!is_logged_in()) redirect('login.php'); }
function has_permission(string $permission): bool {
    $role = $_SESSION['admin_role'] ?? 'viewer';
    $map = [
        'admin' => ['transactions.view','transactions.create','transactions.edit','transactions.delete','categories.manage','users.manage','reports.view'],
        'accountant' => ['transactions.view','transactions.create','transactions.edit','reports.view'],
        'viewer' => ['transactions.view','reports.view'],
    ];
    return in_array($permission, $map[$role] ?? [], true);
}
function require_permission(string $permission): void {
    require_login();
    if (!has_permission($permission)) { http_response_code(403); exit('403 Forbidden: You do not have permission.'); }
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419); exit('Invalid request token. Please go back and try again.');
    }
}
function money($amount): string { return number_format((float)$amount, 2) . ' MMK'; }
function flash(string $type, string $message): void { $_SESSION['flash'] = ['type'=>$type,'message'=>$message]; }
function get_flash(): ?array {
    if (empty($_SESSION['flash'])) return null;
    $message = $_SESSION['flash']; unset($_SESSION['flash']); return $message;
}
