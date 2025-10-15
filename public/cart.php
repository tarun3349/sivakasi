<?php
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

start_session_if_needed();

if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_logged_in()) {
        redirect('/public/login.php?redirect=' . urlencode('/public/cart.php'));
    }
    $action = $_POST['action'] ?? '';
    $productId = (int)($_POST['product_id'] ?? 0);
    if ($action === 'add' && $productId > 0) {
        $_SESSION['cart'][$productId] = ($_SESSION['cart'][$productId] ?? 0) + 1;
        flash('success', 'Added to cart');
        redirect('/public/cart.php');
    } elseif ($action === 'update') {
        foreach (($_POST['qty'] ?? []) as $pid => $qty) {
            $pid = (int)$pid; $qty = max(0, (int)$qty);
            if ($qty === 0) { unset($_SESSION['cart'][$pid]); } else { $_SESSION['cart'][$pid] = $qty; }
        }
        flash('success', 'Cart updated');
        redirect('/public/cart.php');
    } elseif ($action === 'clear') {
        $_SESSION['cart'] = [];
        flash('success', 'Cart cleared');
        redirect('/public/cart.php');
    } elseif ($action === 'place') {
        if (empty($_SESSION['cart'])) { flash('error', 'Cart is empty'); redirect('/public/cart.php'); }
        // Persist order and show WhatsApp link
        $user = current_user();
        $ids = array_map('intval', array_keys($_SESSION['cart']));
        if (!$ids) { flash('error', 'Cart is empty'); redirect('/public/cart.php'); }
        $in = implode(',', array_fill(0, count($ids), '?'));
        $stmt = db()->prepare("SELECT id, name, price, product_code FROM products WHERE id IN ($in)");
        $stmt->execute($ids);
        $items = $stmt->fetchAll();
        $total = 0; $lines = [];
        foreach ($items as $it) {
            $qty = (int)($_SESSION['cart'][$it['id']] ?? 0);
            $lineTotal = $qty * (float)$it['price'];
            $total += $lineTotal;
            $lines[] = $it['product_code'] . ' ' . $it['name'] . ' x ' . $qty . ' = ' . currency($lineTotal);
        }
        $orderText = "New order from " . ($user['email'] ?? 'guest') . " (" . ($user['mobile'] ?? 'N/A') . ")\n" .
                     implode("\n", $lines) . "\nTotal: " . currency($total) . "\nShip to: Salem";
        // Insert order
        db()->beginTransaction();
        $o = db()->prepare('INSERT INTO orders (user_id, status, total_amount, shipping_address) VALUES (?, "received", ?, ?)');
        $o->execute([$user['id'], $total, 'Salem']);
        $orderId = (int)db()->lastInsertId();
        $oi = db()->prepare('INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)');
        foreach ($items as $it) {
            $qty = (int)($_SESSION['cart'][$it['id']] ?? 0);
            if ($qty > 0) {
                $oi->execute([$orderId, $it['id'], $qty, $it['price']]);
            }
        }
        db()->commit();
        $_SESSION['cart'] = [];
        $wa = admin_wa_link($orderText);
        redirect($wa);
    }
}

// Load items in cart to display
$cartItems = [];
if (!empty($_SESSION['cart'])) {
    $ids = array_map('intval', array_keys($_SESSION['cart']));
    $in = implode(',', array_fill(0, count($ids), '?'));
    $stmt = db()->prepare("SELECT id, name, price, product_code, image_url FROM products WHERE id IN ($in)");
    $stmt->execute($ids);
    $cartItems = $stmt->fetchAll();
}

$view = __DIR__ . '/views/cart_view.php';
include __DIR__ . '/layout.php';
