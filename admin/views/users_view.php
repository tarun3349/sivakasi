<h2 style="margin-top:0">Users</h2>
<form method="get" style="margin-bottom:16px; display:flex; gap:8px;">
  <input class="input" type="text" name="q" placeholder="Search by email or mobile" value="<?= e($_GET['q'] ?? '') ?>" />
  <button class="button" type="submit">Search</button>
</form>

<div class="card" style="padding:16px; margin-bottom:16px;">
  <h3 style="margin-top:0">Create User</h3>
  <form method="post" style="display:grid; grid-template-columns: repeat(auto-fit,minmax(200px,1fr)); gap:8px;">
    <input type="hidden" name="action" value="create" />
    <input class="input" type="text" name="name" placeholder="Name (optional)" />
    <input class="input" type="email" name="email" required placeholder="Email" />
    <input class="input" type="tel" name="mobile" required placeholder="10-digit mobile" pattern="[0-9]{10}" />
    <input class="input" type="password" name="password" required placeholder="Temp password" />
    <select name="role" class="input">
      <option value="customer">Customer</option>
      <option value="admin">Admin</option>
    </select>
    <button class="button primary" type="submit">Create</button>
  </form>
</div>

<table class="table">
  <thead><tr><th>ID</th><th>User Code</th><th>Email</th><th>Mobile</th><th>Role</th><th>Name</th><th>Actions</th><th>History</th></tr></thead>
  <tbody>
  <?php foreach ($users as $u): ?>
    <tr>
      <td><?= (int)$u['id'] ?></td>
      <td><?= e($u['user_code']) ?></td>
      <td><?= e($u['email']) ?></td>
      <td><?= e($u['mobile']) ?></td>
      <td><?= e($u['role']) ?></td>
      <td><?= e($u['name']) ?></td>
      <td style="display:flex; gap:8px;">
        <form method="post" style="display:inline-flex; gap:6px;">
          <input type="hidden" name="action" value="update" />
          <input type="hidden" name="id" value="<?= (int)$u['id'] ?>" />
          <input class="input" type="email" name="email" value="<?= e($u['email']) ?>" />
          <input class="input" type="tel" name="mobile" value="<?= e($u['mobile']) ?>" />
          <input class="input" type="text" name="name" value="<?= e((string)$u['name']) ?>" />
          <select name="role" class="input">
            <option value="customer" <?= $u['role']==='customer'?'selected':'' ?>>Customer</option>
            <option value="admin" <?= $u['role']==='admin'?'selected':'' ?>>Admin</option>
          </select>
          <button class="button" type="submit">Save</button>
        </form>
        <form method="post" onsubmit="return confirm('Delete user?');">
          <input type="hidden" name="action" value="delete" />
          <input type="hidden" name="id" value="<?= (int)$u['id'] ?>" />
          <button class="button danger" type="submit">Delete</button>
        </form>
        <form method="post">
          <input type="hidden" name="action" value="reset_password" />
          <input type="hidden" name="id" value="<?= (int)$u['id'] ?>" />
          <input class="input" type="password" name="password" placeholder="New password" />
          <button class="button" type="submit">Set Password</button>
        </form>
      </td>
      <td><a class="button" href="/admin/user_orders.php?id=<?= (int)$u['id'] ?>">View</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
