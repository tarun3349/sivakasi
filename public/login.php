<?php
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

start_session_if_needed();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        $stmt = db()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            login_user($user);
            $redirect = $_GET['redirect'] ?? '/public/index.php';
            redirect($redirect);
        } else {
            flash('error', 'Invalid credentials');
        }
    } else {
        flash('error', 'Please enter email and password');
    }
}

$view = __DIR__ . '/views/login_form.php';
include __DIR__ . '/layout.php';
