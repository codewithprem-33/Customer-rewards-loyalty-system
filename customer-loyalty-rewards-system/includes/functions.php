<?php
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect(string $path): never { header('Location: ' . $path); exit; }
function is_logged_in(): bool { return !empty($_SESSION['user']); }
function is_admin(): bool { return is_logged_in() && $_SESSION['user']['role'] === 'admin'; }
function require_login(): void { if (!is_logged_in()) redirect('/customer-loyalty-rewards-system/login.php'); }
function require_admin(): void { if (!is_admin()) redirect('/customer-loyalty-rewards-system/login.php'); }
function flash(string $message, string $type='success'): void { $_SESSION['flash'] = ['message'=>$message, 'type'=>$type]; }
function get_flash(): ?array { $f=$_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419); exit('Invalid or expired form token. Refresh and try again.');
    }
}
function points_for_code(string $code): int {
    $stmt = db()->prepare('SELECT points_value FROM product_codes WHERE code = ? AND status = "active" LIMIT 1');
    $stmt->execute([$code]); return (int)($stmt->fetchColumn() ?: 0);
}
