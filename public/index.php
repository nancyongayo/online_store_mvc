<?php

include '../config/config.php';

$projectRoot = realpath(__DIR__ . '/..');
if ($projectRoot === false) {
    http_response_code(500);
    echo "Server error: project root not found";
    exit;
}
define('BASE_PATH', $projectRoot);

$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
define('BASE_URL', $scriptDir);

$requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
// Strip the directory this front-controller is mounted under (works for / and /online_store_mvc/public).
if ($scriptDir !== '' && str_starts_with($requestPath, $scriptDir)) {
    $requestPath = substr($requestPath, strlen($scriptDir)) ?: '/';
}
// Support URLs like /public/index.php/cart when rewrite is disabled.
if ($requestPath === '/index.php') {
    $requestPath = '/';
} elseif (str_starts_with($requestPath, '/index.php/')) {
    $requestPath = substr($requestPath, strlen('/index.php')) ?: '/';
}

switch($requestPath){

case '/':
include BASE_PATH . '/app/controllers/ProductController.php';
$ctrl=new ProductController($conn);
$ctrl->index();
break;

case '/cart':
include BASE_PATH . '/app/controllers/CartController.php';
$ctrl=new CartController($conn);
$ctrl->view();
break;

case '/cart/add':
include BASE_PATH . '/app/controllers/CartController.php';
$ctrl=new CartController($conn);
$ctrl->add();
break;

case '/cart/remove':
include BASE_PATH . '/app/controllers/CartController.php';
$ctrl=new CartController($conn);
$ctrl->remove();
break;

case '/checkout/process':
include BASE_PATH . '/app/controllers/CheckoutController.php';
$ctrl=new CheckoutController($conn);
$ctrl->process();
break;

case '/checkout':
include BASE_PATH . '/app/controllers/CheckoutController.php';
$ctrl=new CheckoutController($conn);
$ctrl->index();
break;

case '/orders/success':
include BASE_PATH . '/app/controllers/OrderController.php';
$ctrl=new OrderController($conn);
$ctrl->success();
break;

case '/orders/cancel':
include BASE_PATH . '/app/controllers/OrderController.php';
$ctrl=new OrderController($conn);
$ctrl->cancel();
break;

default:
http_response_code(404);
echo "Page not found";
}