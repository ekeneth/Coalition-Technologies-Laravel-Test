<?php
namespace App\Controllers;

use App\Models\Product;

class ApiController {
    private $product;
    
    public function __construct() {
        $this->product = new Product();
    }
    
    /**
     * Get all products
     */
    public function getProducts() {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'products' => $this->product->all()
        ]);
    }
}
