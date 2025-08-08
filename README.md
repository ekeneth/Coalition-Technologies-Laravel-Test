# Product Management System

A simple PHP product management system that allows users to add, edit, and view products with calculated total values.

## Features

- Add new products with name, quantity, and price
- Edit existing products
- View all products in a table sorted by submission date
- Automatic calculation of total value (Quantity × Price)
- Sum total of all product values displayed at the bottom
- Data stored in JSON format
- AJAX-based form submission for seamless user experience
- Responsive UI using Twitter Bootstrap

## Requirements

- PHP 7.0 or higher
- Web server with URL rewriting capability (Apache with mod_rewrite)
- WAMP, XAMPP, or similar local development environment

## Installation

1. Clone or download this repository to your web server's document root (e.g., `www` folder in WAMP)
2. Ensure your web server is running
3. Access the application through your browser: `http://localhost/PHP_Skills_Test/public/`

## Project Structure

```
PHP_Skills_Test/
├── app/
│   ├── bootstrap.php       # Application initialization
│   ├── controllers/        # Controller classes
│   │   ├── ApiController.php
│   │   └── ProductController.php
│   └── models/            # Model classes
│       └── Product.php
├── public/                # Web accessible files
│   ├── .htaccess          # URL rewriting rules
│   └── index.php          # Application entry point
├── storage/               # Data storage (JSON files)
├── views/                 # View templates
│   └── products.php       # Main product page
└── README.md              # Project documentation
```

## Usage

1. Open the application in your browser
2. Use the form at the top to add new products
3. View the list of products in the table below
4. Click the "Edit" button next to a product to modify its details
5. The total value for each product and sum total are calculated automatically
