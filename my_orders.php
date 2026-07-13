<?php
session_start();
include 'db.php';

$uid = $_SESSION['user_id'];

// ✅ Fetch all orders of user
$q = mysqli_query($conn,"SELECT * FROM orders WHERE user_id='$uid' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .product-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
            margin-right: 10px;
        }
        .order-card {
            border-left: 5px solid #0d6efd;
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">📦 My Orders</h2>
        <a href="home.php" class="btn btn-secondary">⬅ Back to Home</a>
    </div>

    <?php if(mysqli_num_rows($q) > 0){ ?>
        <div class="row">
            <?php while($order = mysqli_fetch_assoc($q)){ ?>
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm order-card">
                        <div class="card-body">
                            <h5 class="card-title">Order #<?php echo $order['id']; ?></h5>
                            <p class="card-text mb-2">
                                <strong>Total:</strong> Rs <?php echo $order['total']; ?><br>
                                <strong>Status:</strong> 
                                <?php 
                                    if($order['status'] == 'Pending'){
                                        echo "<span class='badge bg-warning text-dark'>Pending</span>";
                                    } elseif($order['status'] == 'Completed'){
                                        echo "<span class='badge bg-success'>Completed</span>";
                                    } else {
                                        echo "<span class='badge bg-secondary'>".$order['status']."</span>";
                                    }
                                ?>
                            </p>

                            <!-- ✅ Fetch products of this order -->
                            <div class="mt-3">
                                <h6 class="fw-bold">Products:</h6>
                                <?php
                                $items = mysqli_query($conn,"
                                    SELECT order_items.*, products.name, products.id 
                                    FROM order_items 
                                    JOIN products ON order_items.product_id = products.id 
                                    WHERE order_items.order_id='".$order['id']."'
                                ");
                                while($item=mysqli_fetch_assoc($items)){
                                    $imgQ = mysqli_query($conn,"SELECT * FROM product_images WHERE product_id='".$item['product_id']."' LIMIT 1");
                                    $img = mysqli_fetch_assoc($imgQ);
                                ?>
                                    <div class="d-flex align-items-center mb-2">
                                        <?php if($img){ ?>
                                            <img src="images/<?php echo $img['image']; ?>" class="product-img">
                                        <?php } else { ?>
                                            <span class="text-muted me-2">📦</span>
                                        <?php } ?>
                                        <div>
                                            <span class="fw-bold"><?php echo $item['name']; ?></span><br>
                                            <small>Qty: <?php echo $item['quantity']; ?> | Rs <?php echo $item['price']; ?></small>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } else { ?>
        <div class="alert alert-info text-center">
            You have no orders yet.
        </div>
    <?php } ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
