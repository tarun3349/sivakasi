<h2 style="margin-top:0">Order History: <?= e($user['email']) ?> (<?= e($user['user_code']) ?>)</h2>
<p style="color:var(--text-muted)">Mobile: <?= e($user['mobile']) ?> • Role: <?= e($user['role']) ?></p>

<?php if (!$orders): ?>
  <p>No orders yet.</p>
<?php else: ?>
  <?php foreach ($orders as $o): ?>
    <div class="card" style="padding:16px; margin-bottom:12px;">
      <div style="display:flex; justify-content:space-between; align-items:center;">
        <strong>Order #<?= (int)$o['id'] ?></strong>
        <div><?= e($o['created_at']) ?> • <em><?= e(ucfirst($o['status'])) ?></em></div>
      </div>
      <div style="height:8px"></div>
      <table class="table">
        <thead><tr><th>Product</th><th>Code</th><th>Qty</th><th>Price</th></tr></thead>
        <tbody>
        <?php foreach ($itemsByOrder[$o['id']] ?? [] as $it): ?>
          <tr>
            <td><?= e($it['name']) ?></td>
            <td><?= e($it['product_code']) ?></td>
            <td><?= (int)$it['quantity'] ?></td>
            <td><?= currency($it['unit_price']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <div style="text-align:right; font-weight:700;">Total: <?= currency($o['total_amount']) ?></div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<a class="button" href="/admin/users.php">Back to Users</a>
