<?php
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e(APP_NAME) ?></title>
  <link rel="stylesheet" href="<?= e(base_url('assets/css/theme.css')) ?>" />
</head>
<body>
  <div class="bubbles"></div>
  <div class="navbar">
    <div class="inner container">
      <div class="brand">KTS Crackers</div>
      <nav>
        <a href="<?= e(base_url('public/index.php')) ?>">Home</a>
        <a href="<?= e(base_url('public/catalog.php')) ?>">Products</a>
        <a href="<?= e(base_url('public/cart.php')) ?>">Cart</a>
        <?php if (is_logged_in()): $u = current_user(); ?>
          <?php if (is_admin()): ?>
            <a href="<?= e(base_url('admin/index.php')) ?>">Admin</a>
          <?php endif; ?>
          <a href="<?= e(base_url('public/orders.php')) ?>">My Orders</a>
          <a href="<?= e(base_url('public/logout.php')) ?>">Logout</a>
        <?php else: ?>
          <a href="<?= e(base_url('public/login.php')) ?>">Login</a>
          <a href="<?= e(base_url('public/register.php')) ?>">Register</a>
        <?php endif; ?>
      </nav>
    </div>
  </div>
  <main class="container">
    <?php if ($m = flash('success')): ?><div class="card" data-flash style="padding:12px; border-left: 3px solid var(--success); margin-bottom: 12px;"><?= e($m) ?></div><?php endif; ?>
    <?php if ($m = flash('error')): ?><div class="card" data-flash style="padding:12px; border-left: 3px solid var(--danger); margin-bottom: 12px;"><?= e($m) ?></div><?php endif; ?>
    <?php include $view ?? __DIR__ . '/home.php'; ?>
  </main>
  <footer class="footer">
    <div class="container">© <?= date('Y') ?> KTS Crackers • Salem • WhatsApp <?= e(ADMIN_WHATSAPP_DISPLAY) ?></div>
  </footer>
  <script src="<?= e(base_url('assets/js/app.js')) ?>"></script>
</body>
</html>
