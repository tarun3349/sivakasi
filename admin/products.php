<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/db.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $category_id = (int)($_POST['category_id'] ?? 0);
        $image_url = trim($_POST['image_url'] ?? '');
        if ($name && $price > 0 && $category_id) {
            db()->prepare('INSERT INTO products (name, description, price, category_id, image_url) VALUES (?, ?, ?, ?, ?)')->execute([$name, $desc ?: null, $price, $category_id, $image_url ?: null]);
            $id = (int)db()->lastInsertId();
            $code = generate_product_code($id);
            db()->prepare('UPDATE products SET product_code = ? WHERE id = ?')->execute([$code, $id]);
            flash('success', 'Product created');
        }
        redirect('/admin/products.php');
    } elseif ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $category_id = (int)($_POST['category_id'] ?? 0);
        $image_url = trim($_POST['image_url'] ?? '');
        if ($id && $name && $price > 0 && $category_id) {
            db()->prepare('UPDATE products SET name=?, description=?, price=?, category_id=?, image_url=? WHERE id=?')->execute([$name, $desc ?: null, $price, $category_id, $image_url ?: null, $id]);
            flash('success', 'Product updated');
        }
        redirect('/admin/products.php');
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            db()->prepare('DELETE FROM products WHERE id=?')->execute([$id]);
            flash('success', 'Product deleted');
        }
        redirect('/admin/products.php');
    }
}

$cats = db()->query('SELECT * FROM categories ORDER BY name ASC')->fetchAll();
$products = db()->query('SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.created_at DESC')->fetchAll();

$view = __DIR__ . '/views/products_view.php';
include __DIR__ . '/../public/layout.php';
