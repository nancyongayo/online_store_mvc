<?php
require_once BASE_PATH . '/app/models/Product.php';

class ProductController {
private $productModel;
public function __construct($conn){ $this->productModel=new Product($conn); }
public function index(){ $products=$this->productModel->getAllProducts(); 
include BASE_PATH . '/app/views/products/index.php'; 
}
}