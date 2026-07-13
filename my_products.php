<?php
session_start();
include 'db.php';

// Agar user login nahi hai to redirect
if(!isset($_SESSION['user_id'])){
    header("Location: login.php?error=Please login first");
    exit;
}

$seller_id = $_SESSION['user_id'];
$result = mysqli_query($conn,"SELECT * FROM products WHERE seller_id='$seller_id'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0">📋 My Products</h3>
            <a href="add_product.php" class="btn btn-light btn-sm">➕ Add Product</a>
            
        </div>
        <div class="card-body">
            <!-- Alerts -->
            <?php if(isset($_GET['deleted'])){ ?>
                <div class="alert alert-danger text-center">
                    🗑️ Product Deleted Successfully!
                </div>
            <?php } ?>
            <?php if(isset($_GET['updated'])){ ?>
                <div class="alert alert-success text-center">
                    ✅ Product Updated Successfully!
                </div>
            <?php } ?>

            <!-- Products Table -->
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Price (Rs)</th>
                        <th style="width:150px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0){ ?>
                        <?php while($row=mysqli_fetch_assoc($result)){ ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['price']); ?></td>
                            <td>
                                <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">✏️ Edit</a>
                                <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this product?');">🗑️ Delete</a>
                            </td>
                        </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted">No products found. Add your first product!</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
             <a href="seller_dashboard.php" class="btn btn-light btn-sm">⬅️ Back </a>
        </div>
         
    </div>
    
</div>

</body>
</html>
