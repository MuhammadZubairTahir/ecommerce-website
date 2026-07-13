<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .form-box {
            max-width: 500px;
            margin: 60px auto;
            padding: 30px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .form-box h2 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: bold;
            color: #0d6efd;
        }
        .btn-custom {
            background: #0d6efd;
            color: #fff;
            font-weight: bold;
        }
        .btn-custom:hover {
            background: #0b5ed7;
        }
    </style>
</head>
<body>
 
<div class="form-box">
    <h2>➕ Add Product</h2>
     

    <form action="insert_product.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label fw-bold">Product Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter product name" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Price (Rs)</label>
            <input type="number" name="price" class="form-control" placeholder="Enter price" required>
        </div>
        <!-- ✅ New Stock Quantity Field -->
        <div class="mb-3">
            <label class="form-label fw-bold">Stock Quantity</label>
            <input type="number" name="stock" class="form-control" placeholder="Enter stock quantity" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Upload Images</label>
            <input type="file" name="images[]" class="form-control" multiple required>
            <small class="text-muted">You can select multiple images</small>
        </div>
        <button class="btn btn-custom w-100">Add Product ✅</button>
         <a href="seller_dashboard.php" class="btn btn-light btn-sm">⬅️ Back </a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
