<h2 style="margin-top:0">Orders</h2>
<table class="table">
  <thead><tr><th>ID</th><th>Date</th><th>User</th><th>Mobile</th><th>Total</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($orders as $o): ?>
    <tr>
      <td><?= (int)$o['id'] ?></td>
      <td><?= e($o['created_at']) ?></td>
      <td><?= e($o['email']) ?></td>
      <td><?= e($o['mobile']) ?></td>
      <td><?= currency($o['total_amount']) ?></td>
      <td><?= e(ucfirst($o['status'])) ?></td>
      <td>
        <form method="post" style="display:flex; gap:6px;">
          <input type="hidden" name="id" value="<?= (int)$o['id'] ?>" />
          <select name="status" class="input">
            <option value="received" <?= $o['status']==='received'?'selected':'' ?>>Received</option>
            <option value="shipped" <?= $o['status']==='shipped'?'selected':'' ?>>Shipped</option>
            <option value="delivered" <?= $o['status']==='delivered'?'selected':'' ?>>Delivered</option>
          </select>
          <button class="button" type="submit">Update</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
