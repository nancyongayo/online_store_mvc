<?php
require_once BASE_PATH . '/app/models/Product.php';
require_once BASE_PATH . '/app/models/Cart.php';

class CartController {

    private $cart;
    private $productModel;

    public function __construct($conn){
        $this->cart = new Cart();
        $this->productModel = new Product($conn);
    }

    public function add(){
        $this->cart->add($_POST['product_id'], $_POST['quantity']);
        header("Location: " . BASE_URL . "/cart");
    }

    public function remove(){
        $this->cart->remove($_GET['product_id']);
        header("Location: " . BASE_URL . "/cart");
    }

    public function view(){
        $cart_items = $this->cart->getCart();
        include BASE_PATH . '/app/views/cart/cart.php';
    }

}