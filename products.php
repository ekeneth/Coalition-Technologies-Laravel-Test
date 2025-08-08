<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .edit-mode {
            background-color: rgba(255, 255, 0, 0.1);
        }
        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05);
        }
        .form-container {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .product-table {
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h1 class="mb-4 text-center">Product Management System</h1>
        
        <!-- Product Form -->
        <div class="row justify-content-center mb-5">
            <div class="col-md-8">
                <div class="form-container">
                    <h3 class="mb-3">Add New Product</h3>
                    <form id="productForm">
                        <div class="mb-3">
                            <label for="productName" class="form-label">Product Name</label>
                            <input type="text" class="form-control" id="productName" name="name" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="quantity" class="form-label">Quantity in Stock</label>
                                <input type="number" class="form-control" id="quantity" name="quantity" min="0" step="1" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="price" class="form-label">Price per Item</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" class="form-control" id="price" name="price" min="0.01" step="0.01" required>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" id="productId" name="id" value="">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="button" id="cancelEdit" class="btn btn-secondary me-md-2" style="display: none;">Cancel</button>
                            <button type="submit" id="submitBtn" class="btn btn-primary">Add Product</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Products Table -->
        <div class="row">
            <div class="col-12">
                <h3 class="mb-3">Product List</h3>
                <div class="table-responsive product-table">
                    <table class="table table-hover table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Product Name</th>
                                <th>Quantity in Stock</th>
                                <th>Price per Item</th>
                                <th>Date Submitted</th>
                                <th>Total Value</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="productsTable">
                            <!-- Products will be loaded here via JavaScript -->
                        </tbody>
                        <tfoot class="table-secondary">
                            <tr>
                                <td colspan="4" class="text-end fw-bold">Sum Total:</td>
                                <td id="sumTotal" class="fw-bold">$0.00</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Load products on page load
            loadProducts();
            
            // Handle form submission
            $('#productForm').on('submit', function(e) {
                e.preventDefault();
                
                const formData = {
                    name: $('#productName').val(),
                    quantity: $('#quantity').val(),
                    price: $('#price').val()
                };
                
                const productId = $('#productId').val();
                
                if (productId) {
                    // Update existing product
                    formData.id = productId;
                    $.ajax({
                        url: '?route=api/products/update',
                        type: 'POST',
                        data: formData,
                        success: function(response) {
                            if (response.success) {
                                resetForm();
                                updateProductsTable(response.products);
                            } else {
                                alert('Failed to update product: ' + response.message);
                            }
                        },
                        error: function() {
                            alert('An error occurred while updating the product.');
                        }
                    });
                } else {
                    // Add new product
                    $.ajax({
                        url: '?route=api/products/store',
                        type: 'POST',
                        data: formData,
                        success: function(response) {
                            if (response.success) {
                                resetForm();
                                updateProductsTable(response.products);
                            } else {
                                alert('Failed to add product: ' + response.message);
                            }
                        },
                        error: function() {
                            alert('An error occurred while adding the product.');
                        }
                    });
                }
            });
            
            // Cancel edit button
            $('#cancelEdit').on('click', function() {
                resetForm();
            });
            
            // Function to load products
            function loadProducts() {
                $.ajax({
                    url: '?route=api/products/store',
                    type: 'GET',
                    success: function(response) {
                        updateProductsTable(response.products);
                    },
                    error: function() {
                        alert('Failed to load products.');
                    }
                });
            }
            
            // Function to update products table
            function updateProductsTable(products) {
                const $tbody = $('#productsTable');
                $tbody.empty();
                
                let sumTotal = 0;
                
                // Sort products by date (newest first)
                products.sort(function(a, b) {
                    return new Date(b.submitted_at) - new Date(a.submitted_at);
                });
                
                products.forEach(function(product) {
                    const totalValue = parseFloat(product.total_value);
                    sumTotal += totalValue;
                    
                    $tbody.append(`
                        <tr data-id="${product.id}">
                            <td>${product.name}</td>
                            <td>${product.quantity}</td>
                            <td>$${parseFloat(product.price).toFixed(2)}</td>
                            <td>${product.submitted_at}</td>
                            <td>$${totalValue.toFixed(2)}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary edit-product" data-id="${product.id}">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                            </td>
                        </tr>
                    `);
                });
                
                // Update sum total
                $('#sumTotal').text('$' + sumTotal.toFixed(2));
                
                // Attach edit event handlers
                attachEditHandlers();
            }
            
            // Function to attach edit handlers to buttons
            function attachEditHandlers() {
                $('.edit-product').on('click', function() {
                    const id = $(this).data('id');
                    const row = $(`tr[data-id="${id}"]`);
                    
                    // Get values from row
                    const name = row.find('td:eq(0)').text();
                    const quantity = row.find('td:eq(1)').text();
                    const price = parseFloat(row.find('td:eq(2)').text().replace('$', '')).toFixed(2);
                    
                    // Set form to edit mode
                    $('#productId').val(id);
                    $('#productName').val(name);
                    $('#quantity').val(quantity);
                    $('#price').val(price);
                    $('#submitBtn').text('Update Product');
                    $('#cancelEdit').show();
                    
                    // Highlight the row being edited
                    $('tr').removeClass('edit-mode');
                    row.addClass('edit-mode');
                    
                    // Scroll to form
                    $('html, body').animate({
                        scrollTop: $("#productForm").offset().top - 100
                    }, 400);
                });
            }
            
            // Function to reset form
            function resetForm() {
                $('#productForm')[0].reset();
                $('#productId').val('');
                $('#submitBtn').text('Add Product');
                $('#cancelEdit').hide();
                $('tr').removeClass('edit-mode');
            }
        });
    </script>
</body>
</html>
