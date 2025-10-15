<?php
require_once __DIR__ . '/db.php';

function start_session_if_needed(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function is_logged_in(): bool {
    start_session_if_needed();
    return isset($_SESSION['user']);
}

function current_user(): ?array {
    start_session_if_needed();
    return $_SESSION['user'] ?? null;
}

function require_login(): void {
    if (!is_logged_in()) {
        header('Location: /public/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI'] ?? '/'));
        exit;
    }
}

function is_admin(): bool {
    $user = current_user();
    return $user && ($user['role'] ?? '') === 'admin';
}

function require_admin(): void {
    if (!is_admin()) {
        header('Location: /public/login.php');
        exit;
    }
}

function login_user(array $user): void {
    start_session_if_needed();
    $_SESSION['user'] = [
        'id' => $user['id'],
        'user_code' => $user['user_code'] ?? null,
        'email' => $user['email'],
        'mobile' => $user['mobile'] ?? null,
        'role' => $user['role'] ?? 'customer',
        'name' => $user['name'] ?? null,
    ];
}

function logout_user(): void {
    start_session_if_needed();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'], $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}
?>
