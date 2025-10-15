<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/db.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $name = trim($_POST['name'] ?? '');
        $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));
        if ($name) {
            db()->prepare('INSERT INTO categories (name, slug) VALUES (?, ?)')->execute([$name, $slug]);
            flash('success', 'Category created');
        }
        redirect('/admin/categories.php');
    } elseif ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));
        if ($id && $name) {
            db()->prepare('UPDATE categories SET name=?, slug=? WHERE id=?')->execute([$name, $slug, $id]);
            flash('success', 'Category updated');
        }
        redirect('/admin/categories.php');
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            db()->prepare('DELETE FROM categories WHERE id=?')->execute([$id]);
            flash('success', 'Category deleted');
        }
        redirect('/admin/categories.php');
    }
}

$cats = db()->query('SELECT * FROM categories ORDER BY name ASC')->fetchAll();

$view = __DIR__ . '/views/categories_view.php';
include __DIR__ . '/../public/layout.php';
