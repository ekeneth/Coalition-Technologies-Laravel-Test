<?php
// Entry point for the application
require_once __DIR__ . '/../app/bootstrap.php';

// Route the request
$route = isset($_GET['route']) ? $_GET['route'] : 'products';

// Simple routing
switch ($route) {
    case 'products':
        $controller = new \App\Controllers\ProductController();
        $controller->index();
        break;
    case 'api/products/store':
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            // If it's a GET request, just return all products
            $controller = new \App\Controllers\ApiController();
            $controller->getProducts();
        } else {
            // If it's a POST request, store a new product
            $controller = new \App\Controllers\ProductController();
            $controller->store();
        }
        break;
    case 'api/products/update':
        $controller = new \App\Controllers\ProductController();
        $controller->update();
        break;
    default:
        header('HTTP/1.1 404 Not Found');
        echo '404 - Page not found';
}
