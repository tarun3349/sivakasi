<h2 style="margin-top:0">Your Cart</h2>
<?php if (empty($_SESSION['cart'])): ?>
  <p>Your cart is empty.</p>
<?php else: ?>
  <form method="post">
    <table class="table">
      <thead>
        <tr><th>Item</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr>
      </thead>
      <tbody>
      <?php $grand = 0; foreach ($cartItems as $it): $qty = (int)$_SESSION['cart'][$it['id']]; $sub = $qty * (float)$it['price']; $grand += $sub; ?>
        <tr>
          <td>
            <div style="display:flex;gap:10px;align-items:center;">
              <img src="<?= e($it['image_url'] ?: 'https://picsum.photos/seed/' . urlencode($it['product_code']) . '/80/60') ?>" alt="<?= e($it['name']) ?>" style="width:80px;height:60px;object-fit:cover;border-radius:8px;" />
              <div>
                <div class="title" style="margin:0; font-size:16px;"><?= e($it['name']) ?></div>
                <div style="color:var(--text-muted); font-size:12px;">Code: <?= e($it['product_code']) ?></div>
              </div>
            </div>
          </td>
          <td><?= currency($it['price']) ?></td>
          <td style="width:120px"><input class="input" type="number" name="qty[<?= (int)$it['id'] ?>]" min="0" value="<?= (int)$qty ?>" /></td>
          <td><?= currency($sub) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr><th colspan="3" style="text-align:right">Total</th><th><?= currency($grand) ?></th></tr>
      </tfoot>
    </table>
    <div style="display:flex; gap:8px;">
      <button class="button" type="submit" name="action" value="update">Update Cart</button>
      <button class="button danger" type="submit" name="action" value="clear">Clear</button>
      <button class="button primary" type="submit" name="action" value="place">Place Order (WhatsApp)</button>
    </div>
  </form>
<?php endif; ?>
