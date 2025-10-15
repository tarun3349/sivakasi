<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

logout_user();
flash('success', 'You have been logged out.');
redirect('/public/index.php');
