<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/db.php';

require_login();
if (!is_admin()) { redirect('/public/login.php'); }

$view = __DIR__ . '/views/dashboard.php';
include __DIR__ . '/../public/layout.php';
