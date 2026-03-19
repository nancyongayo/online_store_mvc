<?php

class OrderController {

private $order;
private $cart;

public function __construct($conn){
require_once BASE_PATH . '/app/models/Order.php';
require_once BASE_PATH . '/app/models/Cart.php';
$this->order = new Order($conn);
$this->cart = new Cart();
}

public function success(){

$orderId = (int)($_GET['order_id'] ?? 0);
if($orderId > 0){
    // Mark as paid (demo flow). Real apps should use webhooks.
    $ref = '';
    $stmt = $GLOBALS['conn']->prepare("SELECT payment_reference FROM orders WHERE id=?");
    if($stmt){
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $ref = $row['payment_reference'] ?? '';
    }
    $this->order->updatePaymentStatus($orderId, 'paid', (string)$ref);
    $this->cart->clear();
}

include BASE_PATH . '/app/views/orders/success.php';

}

public function cancel(){

$orderId = (int)($_GET['order_id'] ?? 0);
if($orderId > 0){
    $ref = '';
    $stmt = $GLOBALS['conn']->prepare("SELECT payment_reference FROM orders WHERE id=?");
    if($stmt){
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $ref = $row['payment_reference'] ?? '';
    }
    $this->order->updatePaymentStatus($orderId, 'failed', (string)$ref);
}

header("Location: " . BASE_URL . "/cart");
exit;
}

}