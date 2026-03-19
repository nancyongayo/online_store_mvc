<?php
require_once BASE_PATH . '/app/models/Cart.php';
require_once BASE_PATH . '/app/models/Order.php';

class CheckoutController {

private $cart;
private $order;

public function __construct($conn){

$this->cart = new Cart();
$this->order = new Order($conn);

}

public function index(){
include BASE_PATH . '/app/views/checkout/checkout.php';
}

public function process(){

$cart_items = $this->cart->getCart();

if(!$cart_items) die("Cart is empty");

$total = 0;

foreach($cart_items as $id=>$qty){

$product = $GLOBALS['conn']->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

$total += $product['price'] * $qty;

}

// Demo user (activity uses user_id=1). Ensure it exists to satisfy FK constraint.
$userId = 1;
$user = $GLOBALS['conn']->query("SELECT id FROM users WHERE id=".(int)$userId)->fetch_assoc();
if(!$user){
    $name = "Demo User";
    $email = "demo@example.com";
    $password = password_hash("demo1234", PASSWORD_DEFAULT);
    $stmt = $GLOBALS['conn']->prepare("INSERT INTO users (id, name, email, password) VALUES (?,?,?,?)");
    if($stmt){
        $stmt->bind_param("isss", $userId, $name, $email, $password);
        $stmt->execute();
    }
}

$order_id = $this->order->create($userId,$total,$cart_items);

$amount = $total * 100;

$data = [
"data"=>[
"attributes"=>[
"line_items"=>[
[
"name"=>"Order #$order_id",
"amount"=>$amount,
"currency"=>"PHP",
"quantity"=>1
]
],
"payment_method_types"=>["gcash","card"],
"success_url"=>"http://localhost" . BASE_URL . "/orders/success?order_id=$order_id",
"cancel_url"=>"http://localhost" . BASE_URL . "/orders/cancel?order_id=$order_id"
]
]
];

$ch = curl_init();

curl_setopt($ch,CURLOPT_URL,"https://api.paymongo.com/v1/checkout_sessions");
curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
curl_setopt($ch,CURLOPT_USERPWD,PAYMONGO_SECRET.":");
curl_setopt($ch,CURLOPT_HTTPHEADER,["Content-Type: application/json"]);
curl_setopt($ch,CURLOPT_POSTFIELDS,json_encode($data));

$response = curl_exec($ch);
$curlErr = curl_error($ch);
$httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$result = json_decode($response,true);

if($response === false || $curlErr){
    http_response_code(500);
    echo "PayMongo request failed: " . htmlspecialchars($curlErr ?: 'Unknown cURL error', ENT_QUOTES, 'UTF-8');
    exit;
}

if($httpCode < 200 || $httpCode >= 300){
    http_response_code(502);
    echo "PayMongo API error (HTTP $httpCode):<br><pre>" . htmlspecialchars($response, ENT_QUOTES, 'UTF-8') . "</pre>";
    exit;
}

if(!is_array($result) || !isset($result['data']['attributes']['checkout_url'])){
    http_response_code(502);
    echo "Unexpected PayMongo response:<br><pre>" . htmlspecialchars($response, ENT_QUOTES, 'UTF-8') . "</pre>";
    exit;
}

$checkoutSessionId = $result['data']['id'] ?? '';
if(is_string($checkoutSessionId) && $checkoutSessionId !== ''){
    // Store a reference for later viewing/debugging
    $this->order->updatePaymentStatus($order_id, 'pending', $checkoutSessionId);
}

header("Location: ".$result['data']['attributes']['checkout_url']);

exit;

}

}