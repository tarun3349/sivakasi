<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/db.php';

require_admin();

$action = $_POST['action'] ?? $_GET['action'] ?? 'list';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'create') {
        $email = trim($_POST['email'] ?? '');
        $mobile = trim($_POST['mobile'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] === 'admin' ? 'admin' : 'customer';
        $name = trim($_POST['name'] ?? '');
        if ($email && $mobile && $password) {
            $exists = db()->prepare('SELECT id FROM users WHERE email = ? OR mobile = ? LIMIT 1');
            $exists->execute([$email, $mobile]);
            if ($exists->fetch()) {
                flash('error', 'Email or mobile already exists');
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = db()->prepare('INSERT INTO users (email, mobile, password_hash, role, name) VALUES (?, ?, ?, ?, ?)');
                $stmt->execute([$email, $mobile, $hash, $role, $name ?: null]);
                $id = (int)db()->lastInsertId();
                $code = generate_user_code($id);
                db()->prepare('UPDATE users SET user_code = ? WHERE id = ?')->execute([$code, $id]);
                flash('success', 'User created');
                redirect('/admin/users.php');
            }
        } else { flash('error', 'All fields required'); }
    } elseif ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $email = trim($_POST['email'] ?? '');
        $mobile = trim($_POST['mobile'] ?? '');
        $role = $_POST['role'] === 'admin' ? 'admin' : 'customer';
        $name = trim($_POST['name'] ?? '');
        if ($id && $email && $mobile) {
            $stmt = db()->prepare('UPDATE users SET email=?, mobile=?, role=?, name=? WHERE id=?');
            $stmt->execute([$email, $mobile, $role, $name ?: null, $id]);
            flash('success', 'User updated');
        }
        redirect('/admin/users.php');
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            db()->prepare('DELETE FROM users WHERE id=?')->execute([$id]);
            flash('success', 'User deleted');
        }
        redirect('/admin/users.php');
    } elseif ($action === 'reset_password') {
        $id = (int)($_POST['id'] ?? 0);
        $password = (string)($_POST['password'] ?? '');
        if ($id && $password) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            db()->prepare('UPDATE users SET password_hash=? WHERE id=?')->execute([$hash, $id]);
            flash('success', 'Password updated');
        }
        redirect('/admin/users.php');
    }
}

$search = trim($_GET['q'] ?? '');
if ($search) {
    $like = '%' . $search . '%';
    $stmt = db()->prepare('SELECT * FROM users WHERE email LIKE ? OR mobile LIKE ? ORDER BY created_at DESC');
    $stmt->execute([$like, $like]);
} else {
    $stmt = db()->query('SELECT * FROM users ORDER BY created_at DESC');
}
$users = $stmt->fetchAll();

$view = __DIR__ . '/views/users_view.php';
include __DIR__ . '/../public/layout.php';
