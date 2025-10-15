<?php
// KTS Crackers - Global configuration

define('APP_NAME', 'KTS Crackers');
// Adjust BASE_URL if deploying under subfolder, e.g., '/kts_crackers'
define('BASE_URL', '/');

define('DB_HOST', 'localhost');
define('DB_PORT', 3306);
define('DB_NAME', 'kts_crackers');
define('DB_USER', 'kts_user');
define('DB_PASS', 'kts_password');

// WhatsApp integration
// Admin number must be in international format without + for wa.me links
// Display may keep the +, but links use digits only
const ADMIN_WHATSAPP_DISPLAY = '+919597203715';
const ADMIN_WHATSAPP_NUMBER = '919597203715';

// Admin default credentials (will be seeded)
const DEFAULT_ADMIN_EMAIL = 'admin@ktscrackers.in';
const DEFAULT_ADMIN_PASSWORD = 'ChangeMe123!';

// Security
const PASSWORD_ALGO = PASSWORD_DEFAULT;

// Sessions
ini_set('session.cookie_httponly', '1');
ini_set('session.use_only_cookies', '1');
session_name('kts_session');

?>
