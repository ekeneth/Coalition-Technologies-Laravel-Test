<?php
namespace App\Models;

class Product {
    private $storage_file;

    public function __construct() {
        $this->storage_file = PRODUCTS_FILE;
    }

    /**
     * Get all products from storage
     * @return array
     */
    public function all() {
        $data = file_get_contents($this->storage_file);
        return json_decode($data, true) ?: [];
    }

    /**
     * Save a new product
     * @param array $data
     * @return bool
     */
    public function store($data) {
        $products = $this->all();
        
        // Add timestamp and calculate total value
        $data['submitted_at'] = date('Y-m-d H:i:s');
        $data['total_value'] = (float)$data['quantity'] * (float)$data['price'];
        $data['id'] = uniqid(); // Generate unique ID for the product
        
        // Add to products array
        $products[] = $data;
        
        // Save back to file
        return file_put_contents($this->storage_file, json_encode($products)) !== false;
    }

    /**
     * Update an existing product
     * @param string $id
     * @param array $data
     * @return bool
     */
    public function update($id, $data) {
        $products = $this->all();
        $updated = false;
        
        foreach ($products as $key => $product) {
            if ($product['id'] === $id) {
                // Update fields while preserving the original submission time
                $products[$key]['name'] = $data['name'];
                $products[$key]['quantity'] = $data['quantity'];
                $products[$key]['price'] = $data['price'];
                $products[$key]['total_value'] = (float)$data['quantity'] * (float)$data['price'];
                $updated = true;
                break;
            }
        }
        
        if ($updated) {
            return file_put_contents($this->storage_file, json_encode($products)) !== false;
        }
        
        return false;
    }
}
