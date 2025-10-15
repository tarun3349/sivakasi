<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/db.php';

require_admin();

$userId = (int)($_GET['id'] ?? 0);
if (!$userId) { redirect('/admin/users.php'); }

$usr = db()->prepare('SELECT * FROM users WHERE id=?');
$usr->execute([$userId]);
$user = $usr->fetch();
if (!$user) { redirect('/admin/users.php'); }

$orders = db()->prepare('SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC');
$orders->execute([$userId]);
$orders = $orders->fetchAll();

// Map items per order
$orderIds = array_column($orders, 'id');
$itemsByOrder = [];
if ($orderIds) {
    $in = implode(',', array_fill(0, count($orderIds), '?'));
    $it = db()->prepare("SELECT oi.*, p.name, p.product_code FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE oi.order_id IN ($in) ORDER BY oi.order_id");
    $it->execute($orderIds);
    foreach ($it->fetchAll() as $row) {
        $itemsByOrder[$row['order_id']][] = $row;
    }
}

$view = __DIR__ . '/views/user_orders_view.php';
include __DIR__ . '/../public/layout.php';
