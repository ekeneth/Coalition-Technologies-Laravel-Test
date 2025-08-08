<?php
// Bootstrap file for application initialization
session_start();

// Set up autoloading (simplified)
spl_autoload_register(function ($class) {
    // Convert namespace to file path
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/';
    
    // Check if the class uses the namespace prefix
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    // Get the relative class name
    $relative_class = substr($class, $len);
    
    // Replace namespace separators with directory separators
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    // If the file exists, require it
    if (file_exists($file)) {
        require $file;
    }
});

// Define storage path for JSON data
define('STORAGE_PATH', __DIR__ . '/../storage/');

// Create storage directory if it doesn't exist
if (!is_dir(STORAGE_PATH)) {
    mkdir(STORAGE_PATH, 0777, true);
}

// Path to products data file
define('PRODUCTS_FILE', STORAGE_PATH . 'products.json');

// Initialize products file if it doesn't exist
if (!file_exists(PRODUCTS_FILE)) {
    file_put_contents(PRODUCTS_FILE, json_encode([]));
}
