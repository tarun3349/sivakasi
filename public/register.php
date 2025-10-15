<?php
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

start_session_if_needed();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email && $mobile && $password) {
        $exists = db()->prepare('SELECT id FROM users WHERE email = ? OR mobile = ? LIMIT 1');
        $exists->execute([$email, $mobile]);
        if ($exists->fetch()) {
            flash('error', 'Email or mobile already registered');
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = db()->prepare('INSERT INTO users (email, mobile, password_hash, role, name) VALUES (?, ?, ?, "customer", NULL)');
            $stmt->execute([$email, $mobile, $hash]);
            $id = (int)db()->lastInsertId();
            $code = generate_user_code($id);
            $upd = db()->prepare('UPDATE users SET user_code = ? WHERE id = ?');
            $upd->execute([$code, $id]);
            flash('success', 'Registered successfully. Please login.');
            redirect('/public/login.php');
        }
    } else {
        flash('error', 'All fields are required');
    }
}

$view = __DIR__ . '/views/register_form.php';
include __DIR__ . '/layout.php';
