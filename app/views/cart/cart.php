<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">

<div class="page-header cart-header">
  <a class="back-arrow" href="<?= BASE_URL ?>/">←</a>
  <h1>Your Cart</h1>
</div>

<div class="cart-container">

<?php if($cart_items): $total = 0; ?>

<?php foreach($cart_items as $id => $qty):

$product = $GLOBALS['conn']->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

$subtotal = $product['price'] * $qty;
$total += $subtotal;
?>

<div class="cart-item">

<?php
  $img = trim($product['image'] ?? '');
  $src = '';
  if ($img !== '') {
    $src = preg_match('/^https?:\/\//i', $img)
      ? $img
      : (BASE_URL . '/assets/images/' . rawurlencode($img));
  }
?>

<?php if ($src !== ''): ?>
  <img class="cart-image" src="<?= htmlspecialchars($src, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>">
<?php endif; ?>

  <div class="cart-details">
  <h3><?= htmlspecialchars($product['name']) ?></h3>

  <p class="cart-price">
    ₱<?= number_format($product['price'], 2) ?> x <?= $qty ?> 
    = ₱<?= number_format($subtotal, 2) ?>
  </p>

  <a class="remove-btn" href="<?= BASE_URL ?>/cart/remove?product_id=<?= $id ?>">
    Remove
  </a>
  </div>

</div>

<?php endforeach; ?>

<h3 class="cart-total">Total: ₱<?= number_format($total, 2) ?></h3>

<a class="checkout-btn" href="<?= BASE_URL ?>/checkout">Checkout</a>

<?php else: ?>

<p class="empty-cart">Cart is empty</p>

<?php endif; ?>

</div>