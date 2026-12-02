<?php
// Sessions, roles (farmer / specialist) and CSRF protection.
session_start();
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function is_specialist(): bool { return (current_user()['role'] ?? '') === 'specialist'; }
function is_farmer(): bool { return (current_user()['role'] ?? '') === 'farmer'; }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_ok(): bool {
    $sent = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf'] ?? '');
    return hash_equals($_SESSION['csrf'] ?? '', $sent);
}
// Page guard: sends visitors without the right role away.
function require_role(string $role): void {
    $u = current_user();
    if (!$u) { header('Location: login.php' . ($role === 'specialist' ? '?as=specialist' : '')); exit; }
    if ($u['role'] !== $role) { header('Location: index.php'); exit; }
}
