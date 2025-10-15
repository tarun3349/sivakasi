<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/db.php';

require_admin();
$user = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['change_password'])) {
        $password = (string)($_POST['password'] ?? '');
        if ($password) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            db()->prepare('UPDATE users SET password_hash=? WHERE id=?')->execute([$hash, $user['id']]);
            flash('success', 'Password updated');
            redirect('/admin/profile.php');
        }
    } elseif (isset($_POST['update_profile'])) {
        $email = trim($_POST['email'] ?? '');
        $mobile = trim($_POST['mobile'] ?? '');
        if ($email && $mobile) {
            $stmt = db()->prepare('UPDATE users SET email=?, mobile=? WHERE id=?');
            $stmt->execute([$email, $mobile, $user['id']]);
            $_SESSION['user']['email'] = $email;
            $_SESSION['user']['mobile'] = $mobile;
            flash('success', 'Profile updated');
            redirect('/admin/profile.php');
        }
    }
}

$view = __DIR__ . '/views/profile_view.php';
include __DIR__ . '/../public/layout.php';
