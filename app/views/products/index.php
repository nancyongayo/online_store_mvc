<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">

<div class="page-header">
  <h1>Products</h1>
  <a class="cart-link" href="<?= BASE_URL ?>/cart">View Cart</a>
</div>

<div class="products-container">

<?php foreach($products as $p): ?>

<?php
  $img = trim($p['image'] ?? '');
  $src = '';
  if ($img !== '') {
    $src = preg_match('/^https?:\/\//i', $img)
      ? $img
      : (BASE_URL . '/assets/images/' . rawurlencode($img));
  }
?>

<div class="product-card">

  <?php if ($src !== ''): ?>
    <img src="<?= htmlspecialchars($src, ENT_QUOTES, 'UTF-8') ?>" 
         alt="<?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>" 
         class="product-image">
  <?php endif; ?>

  <h3><?= htmlspecialchars($p['name']) ?></h3>

  <p class="product-description">
    <?= htmlspecialchars($p['description']) ?>
  </p>

  <p class="product-price">₱<?= number_format($p['price'], 2) ?></p>

  <form class="product-actions" action="<?= BASE_URL ?>/cart/add" method="POST">
    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
    <input type="number" name="quantity" value="1" min="1">
    <button type="submit">Add to Cart</button>
  </form>

</div>

<?php endforeach; ?>

</div>