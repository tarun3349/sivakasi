<?php
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

$categorySlug = trim($_GET['category'] ?? '');

if ($categorySlug) {
    $cat = db()->prepare('SELECT * FROM categories WHERE slug = ?');
    $cat->execute([$categorySlug]);
    $category = $cat->fetch();
} else {
    $category = null;
}

if ($category) {
    $stmt = db()->prepare('SELECT p.*, c.name as category_name FROM products p JOIN categories c ON c.id = p.category_id WHERE c.id = ? ORDER BY p.created_at DESC');
    $stmt->execute([$category['id']]);
} else {
    $stmt = db()->query('SELECT p.*, c.name as category_name FROM products p JOIN categories c ON c.id = p.category_id ORDER BY p.created_at DESC');
}
$products = $stmt->fetchAll();

$view = __DIR__ . '/views/catalog_view.php';
include __DIR__ . '/layout.php';
