<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">

<div class="page-header cart-header">
  <a class="back-arrow" href="<?= BASE_URL ?>/cart">←</a>
  <h1>Checkout</h1>
</div>

<div class="checkout-container">

<?php
$cart = $_SESSION['cart'] ?? [];

if(!$cart){
  echo '<p class="empty-cart">Your cart is empty.</p>';
  echo '<a class="back-link" href="' . BASE_URL . '/">Back to Store</a>';
  return;
}

$total = 0;
?>

<h3 class="checkout-title">Order Summary</h3>

<?php foreach($cart as $id=>$qty):

$product = $GLOBALS['conn']->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

$subtotal = $product['price'] * $qty;
$total += $subtotal;
?>

<div class="checkout-item">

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
  <img class="checkout-image" src="<?= htmlspecialchars($src, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>">
<?php endif; ?>

  <div class="checkout-details">
  <h4><?= htmlspecialchars($product['name']) ?></h4>

  <p>Price: ₱<?= number_format($product['price'], 2) ?></p>
  <p>Quantity: <?= $qty ?></p>
  <p class="subtotal">Subtotal: ₱<?= number_format($subtotal, 2) ?></p>
  </div>

</div>

<?php endforeach; ?>

<h2 class="checkout-total">Total: ₱<?= number_format($total, 2) ?></h2>

<form action="<?= BASE_URL ?>/checkout/process" method="POST">
  <button class="checkout-btn" type="submit">Proceed to Payment</button>
</form>

<a class="back-link" href="<?= BASE_URL ?>/cart">Back to Cart</a>

</div>