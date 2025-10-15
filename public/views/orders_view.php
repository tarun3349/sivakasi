<h2 style="margin-top:0">My Orders</h2>
<?php if (!$orders): ?>
  <p>No orders yet.</p>
<?php else: ?>
  <table class="table">
    <thead><tr><th>#</th><th>Date</th><th>Status</th><th>Total</th></tr></thead>
    <tbody>
      <?php foreach ($orders as $o): ?>
        <tr>
          <td><?= (int)$o['id'] ?></td>
          <td><?= e($o['created_at']) ?></td>
          <td><?= e(ucfirst($o['status'])) ?></td>
          <td><?= currency($o['total_amount']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
