<?php
namespace App\Controllers;

use App\Models\Product;

class ProductController {
    private $product;
    
    public function __construct() {
        $this->product = new Product();
    }
    
    /**
     * Display the main products page
     */
    public function index() {
        // Load the main view
        include __DIR__ . '/../../views/products.php';
    }
    
    /**
     * Store a new product
     */
    public function store() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validate input
            $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
            $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
            $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
            
            if (!$name || $quantity === false || $price === false) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Invalid input data'
                ]);
                return;
            }
            
            // Store product
            $result = $this->product->store([
                'name' => $name,
                'quantity' => $quantity,
                'price' => $price
            ]);
            
            // Return all products after saving
            echo json_encode([
                'success' => $result,
                'products' => $this->product->all()
            ]);
        }
    }
    
    /**
     * Update an existing product
     */
    public function update() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Validate input
            $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_STRING);
            $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
            $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
            $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
            
            if (!$id || !$name || $quantity === false || $price === false) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Invalid input data'
                ]);
                return;
            }
            
            // Update product
            $result = $this->product->update($id, [
                'name' => $name,
                'quantity' => $quantity,
                'price' => $price
            ]);
            
            // Return all products after updating
            echo json_encode([
                'success' => $result,
                'products' => $this->product->all()
            ]);
        }
    }
}
