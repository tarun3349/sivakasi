<?php
require_once __DIR__ . '/config.php';

function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function redirect(string $url): void { header('Location: ' . $url); exit; }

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
