<h2 style="margin-top:0">Products</h2>
<div class="card" style="padding:16px; margin-bottom:16px;">
  <h3 style="margin-top:0">Create Product</h3>
  <form method="post" style="display:grid; grid-template-columns: repeat(auto-fit,minmax(200px,1fr)); gap:8px;">
    <input type="hidden" name="action" value="create" />
    <input class="input" type="text" name="name" required placeholder="Product name" />
    <input class="input" type="number" step="0.01" name="price" required placeholder="Price" />
    <select name="category_id" class="input" required>
      <option value="">Select category</option>
      <?php foreach ($cats as $c): ?>
        <option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option>
      <?php endforeach; ?>
    </select>
    <input class="input" type="text" name="image_url" placeholder="Image URL (optional)" />
    <textarea class="input" name="description" placeholder="Description"></textarea>
    <button class="button primary" type="submit">Create</button>
  </form>
</div>

<table class="table">
  <thead><tr><th>ID</th><th>Code</th><th>Name</th><th>Price</th><th>Category</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($products as $p): ?>
    <tr>
      <td><?= (int)$p['id'] ?></td>
      <td><?= e($p['product_code']) ?></td>
      <td><?= e($p['name']) ?></td>
      <td><?= currency($p['price']) ?></td>
      <td><?= e($p['category_name']) ?></td>
      <td>
        <form method="post" style="display:grid; grid-template-columns: repeat(auto-fit,minmax(160px,1fr)); gap:6px;">
          <input type="hidden" name="action" value="update" />
          <input type="hidden" name="id" value="<?= (int)$p['id'] ?>" />
          <input class="input" type="text" name="name" value="<?= e($p['name']) ?>" />
          <input class="input" type="number" step="0.01" name="price" value="<?= e($p['price']) ?>" />
          <select name="category_id" class="input">
            <?php foreach ($cats as $c): ?>
              <option value="<?= (int)$c['id'] ?>" <?= $c['id']==$p['category_id']?'selected':'' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
          </select>
          <input class="input" type="text" name="image_url" value="<?= e((string)$p['image_url']) ?>" placeholder="Image URL" />
          <textarea class="input" name="description" placeholder="Description"><?= e((string)$p['description']) ?></textarea>
          <div style="display:flex; gap:6px; align-items:center;">
            <button class="button" type="submit">Save</button>
          </div>
        </form>
        <form method="post" onsubmit="return confirm('Delete product?');" style="margin-top:6px;">
          <input type="hidden" name="action" value="delete" />
          <input type="hidden" name="id" value="<?= (int)$p['id'] ?>" />
          <button class="button danger" type="submit">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
