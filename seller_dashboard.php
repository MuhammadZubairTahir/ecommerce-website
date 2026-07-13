<?php
session_start();
include 'db.php';

$seller_id = $_SESSION['user_id'];

// ✅ Fetch seller profile
$profile = mysqli_query($conn,"SELECT * FROM users WHERE id='$seller_id'");
$seller = mysqli_fetch_assoc($profile);

// ✅ Fetch products
$result = mysqli_query($conn,"SELECT * FROM products WHERE seller_id='$seller_id'");
$total_products = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Seller Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f8f9fa; }
        .sidebar {
            height:100vh;
            background:#343a40;
            color:#fff;
            padding:20px;
        }
        .sidebar a {
            display:block;
            color:#fff;
            padding:10px;
            margin-bottom:10px;
            text-decoration:none;
            border-radius:5px;
        }
        .sidebar a:hover { background:#495057; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar">
            <h4 class="mb-4">📦 Seller Panel</h4>
            <a href="seller_dashboard.php">Dashboard</a>
            <a href="add_product.php">➕ Add Product</a>
            <a href="my_products.php">📋 My Products</a>
            <a href="orders.php">🛒 Orders</a>
            <a href="logout.php">🚪 Logout</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 p-4">
            
            <!-- ✅ Welcome + Edit Profile -->
            <h2 class="mb-4 d-flex justify-content-between align-items-center">
                <span>Welcome, <?php echo htmlspecialchars($seller['name']); ?></span>
                <a href="edit_profile.php" class="btn btn-warning btn-sm">✏️ Edit Profile</a>
            </h2>

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card text-center shadow">
                        <div class="card-body">
                            <h5>Total Products</h5>
                            <h3><?php echo $total_products; ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Success Alert -->
            <?php if(isset($_GET['updated'])){ ?>
                <div class="alert alert-success text-center">
                    ✅ Product Updated Successfully!
                </div>
            <?php } ?>

            <!-- Products Table -->
            <div class="card shadow">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">My Products</h5>
                    <a href="add_product.php" class="btn btn-light btn-sm">➕ Add Product</a>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Name</th>
                                <th>Price (Rs)</th>
                                <th>Stock Quantity</th>
                                <th style="width:150px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row=mysqli_fetch_assoc($result)){ ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['price']); ?></td>
                                <td><?php echo htmlspecialchars($row['stock']); ?></td>
                                <td>
                                    <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">✏️ Edit</a>
                                    <a href="delete_product.php?id=<?php echo $row['id']; ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this product?');">🗑️ Delete</a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>
