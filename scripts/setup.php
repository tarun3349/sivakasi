<?php
// CLI script: php scripts/setup.php
require_once __DIR__ . '/../includes/config.php';

function pdoRoot(): PDO {
    // Try DB_NAME first
    try {
        return new PDO(sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME), DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (Throwable $e) {
        // Fallback to server without db (if user has rights to create DB manually use schemas/create_db.sql)
        return new PDO(sprintf('mysql:host=%s;port=%d;charset=utf8mb4', DB_HOST, DB_PORT), DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}

$pdo = pdoRoot();

// Ensure database exists (best-effort)
try { $pdo->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'); } catch (Throwable $e) {}
$pdo->exec('USE `' . DB_NAME . '`');

// Load schema
$schemaFile = __DIR__ . '/../schemas/schema.sql';
$sql = file_get_contents($schemaFile);
foreach (array_filter(array_map('trim', preg_split('/;\s*\n/', $sql))) as $statement) {
    if ($statement) { $pdo->exec($statement); }
}

// Seed default admin if not present
$check = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$check->execute([DEFAULT_ADMIN_EMAIL]);
if (!$check->fetch()) {
    $hash = password_hash(DEFAULT_ADMIN_PASSWORD, PASSWORD_DEFAULT);
    $ins = $pdo->prepare('INSERT INTO users (email, mobile, password_hash, role, name) VALUES (?,?,?,?,?)');
    $ins->execute([DEFAULT_ADMIN_EMAIL, '9597203715', $hash, 'admin', 'KTS Admin']);
    $id = (int)$pdo->lastInsertId();
    $code = 'KTSU' . str_pad((string)$id, 6, '0', STR_PAD_LEFT);
    $pdo->prepare('UPDATE users SET user_code=? WHERE id=?')->execute([$code, $id]);
}

// Seed some categories if none
$cnt = (int)$pdo->query('SELECT COUNT(*) AS c FROM categories')->fetch()['c'];
if ($cnt === 0) {
    $cats = [
        ['Sparklers','sparklers'],
        ['Ground Chakkars','chakkars'],
        ['Rockets','rockets'],
    ];
    $stmt = $pdo->prepare('INSERT INTO categories (name, slug) VALUES (?, ?)');
    foreach ($cats as [$n,$s]) { $stmt->execute([$n,$s]); }
}

echo "Setup complete.\n";
