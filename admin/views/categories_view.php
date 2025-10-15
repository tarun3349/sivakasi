<h2 style="margin-top:0">Categories</h2>
<div class="card" style="padding:16px; margin-bottom:16px;">
  <h3 style="margin-top:0">Create Category</h3>
  <form method="post" style="display:flex; gap:8px;">
    <input type="hidden" name="action" value="create" />
    <input class="input" type="text" name="name" required placeholder="Category name" />
    <button class="button primary" type="submit">Create</button>
  </form>
</div>

<table class="table">
  <thead><tr><th>ID</th><th>Name</th><th>Slug</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($cats as $c): ?>
    <tr>
      <td><?= (int)$c['id'] ?></td>
      <td><?= e($c['name']) ?></td>
      <td><?= e($c['slug']) ?></td>
      <td style="display:flex; gap:8px;">
        <form method="post" style="display:inline-flex; gap:6px;">
          <input type="hidden" name="action" value="update" />
          <input type="hidden" name="id" value="<?= (int)$c['id'] ?>" />
          <input class="input" type="text" name="name" value="<?= e($c['name']) ?>" />
          <button class="button" type="submit">Save</button>
        </form>
        <form method="post" onsubmit="return confirm('Delete category?');">
          <input type="hidden" name="action" value="delete" />
          <input type="hidden" name="id" value="<?= (int)$c['id'] ?>" />
          <button class="button danger" type="submit">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
