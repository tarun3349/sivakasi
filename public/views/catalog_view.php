<h2 style="margin-top:0">Products <?= isset($category) ? 'in ' . e($category['name']) : '' ?></h2>
<div class="grid">
  <?php foreach ($products as $p): ?>
    <div class="card">
      <div class="media"><img src="<?= e($p['image_url'] ?: 'https://picsum.photos/seed/' . urlencode($p['product_code']) . '/600/400') ?>" alt="<?= e($p['name']) ?>" /></div>
      <div class="body">
        <div class="title"><?= e($p['name']) ?></div>
        <div class="price"><?= currency($p['price']) ?></div>
        <p style="color:var(--text-muted); font-size: 14px;">Category: <?= e($p['category_name']) ?></p>
        <form method="post" action="/public/cart.php">
          <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>" />
          <button class="button primary" type="submit" name="action" value="add">Add to Cart</button>
        </form>
      </div>
    </div>
  <?php endforeach; ?>
</div>
