<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Skills Test - Product Inventory</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
<div class="container my-5">
    <h1 class="mb-4 text-center">Product Inventory Form</h1>

    <!-- Form -->
    <div class="card p-4 mb-4">
        <form id="productForm">
            <input type="hidden" id="editIndex" value="">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="productName" class="form-label">Product Name</label>
                    <input type="text" class="form-control" id="productName" required>
                </div>
                <div class="col-md-4">
                    <label for="quantity" class="form-label">Quantity in Stock</label>
                    <input type="number" class="form-control" id="quantity" required min="0">
                </div>
                <div class="col-md-4">
                    <label for="price" class="form-label">Price per Item</label>
                    <input type="number" class="form-control" id="price" required min="0" step="0.01">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>

    <!-- Table -->
    <div class="card p-4">
        <h3 class="mb-3">Submitted Products</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="productTable">
                <thead class="table-dark">
                    <tr>
                        <th>Product Name</th>
                        <th>Quantity in Stock</th>
                        <th>Price per Item</th>
                        <th>Datetime Submitted</th>
                        <th>Total Value</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Dynamic rows go here -->
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-end">Sum Total:</th>
                        <th id="sumTotal">0.00</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Bootstrap JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>
