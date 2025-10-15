<?php
require_once __DIR__ . '/config.php';

function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function base_url(string $path = ''): string {
    $base = rtrim((string)BASE_URL, '/');
    $path = ltrim($path, '/');
    if ($base === '') { $base = ''; }
    if ($base === '' || $base === '/') { return '/' . $path; }
    return $base . '/' . $path;
}

function redirect(string $url): void {
    // Absolute URLs go as-is
    if (preg_match('~^https?://~i', $url)) {
        header('Location: ' . $url);
        exit;
    }
    // Prevent double-prefix if already starts with BASE_URL
    $basePrefix = rtrim((string)BASE_URL, '/') . '/';
    if ($basePrefix === '//') { $basePrefix = '/'; }
    $normalized = $url;
    if (!str_starts_with($normalized, $basePrefix)) {
        $normalized = base_url($normalized);
    }
    header('Location: ' . $normalized);
    exit;
}

function flash(string $key, ?string $message = null): ?string {
    if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $msg = $_SESSION['flash'][$key] ?? null;
    if ($msg !== null) { unset($_SESSION['flash'][$key]); }
    return $msg;
}

function wa_link_for_order(string $userNumberDigits, string $text): string {
    $encoded = rawurlencode($text);
    $digits = preg_replace('/\D+/', '', $userNumberDigits);
    return 'https://wa.me/' . $digits . '?text=' . $encoded;
}

function admin_wa_link(string $text): string {
    $encoded = rawurlencode($text);
    return 'https://wa.me/' . ADMIN_WHATSAPP_NUMBER . '?text=' . $encoded;
}

function currency(int|float $amount): string {
    return '₹' . number_format((float)$amount, 2);
}

function generate_user_code(int $id): string {
    return 'KTSU' . str_pad((string)$id, 6, '0', STR_PAD_LEFT);
}

function generate_product_code(int $id): string {
    return 'KTSP' . str_pad((string)$id, 6, '0', STR_PAD_LEFT);
}
?>
