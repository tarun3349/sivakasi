<?php
// Site configuration
define('SITE_NAME', 'KTS Crackers');
define('SITE_URL', 'http://localhost/kts-crackers');
define('ADMIN_EMAIL', 'admin@ktscrackers.com');
define('WHATSAPP_NUMBER', '+919597203715');
define('SHOP_ADDRESS', 'Salem, Tamil Nadu, India');

// File upload configuration
define('UPLOAD_PATH', 'uploads/products/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

// Create upload directory if it doesn't exist
if (!file_exists(UPLOAD_PATH)) {
    mkdir(UPLOAD_PATH, 0777, true);
}

// Include database configuration
require_once 'database.php';
?>