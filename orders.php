<?php
session_start();
include 'db.php';

// ✅ Fetch all orders
$q = mysqli_query($conn,"SELECT * FROM orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .product-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
            margin-right: 8px;
        }
        .order-table th {
            background: #0d6efd;
            color: #fff;
        }
        .order-products {
            background: #f8f9fa;
            border-radius: 6px;
            padding: 10px;
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">📋 Manage Orders</h2>
        <a href="seller_dashboard.php" class="btn btn-secondary">⬅ Back to Home</a>
    </div>

    <?php if(mysqli_num_rows($q) > 0){ ?>
        <table class="table table-bordered order-table align-middle">
            <thead>
                <tr>
                    <th>Products</th>
                    <th>Total (Rs)</th>
                    <th>Address</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($order=mysqli_fetch_assoc($q)){ ?>
                <tr>
                    <td>
                        <div class="order-products">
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
                    </td>
                    <td class="fw-bold text-success">Rs <?php echo $order['total']; ?></td>
                    <td><?php echo $order['address']; ?></td>
                    <td><?php echo $order['phone']; ?></td>
                    <td>
                        <?php 
                            if($order['status'] == 'Pending'){
                                echo "<span class='badge bg-warning text-dark'>Pending</span>";
                            } elseif($order['status'] == 'Confirmed'){
                                echo "<span class='badge bg-info text-dark'>Confirmed</span>";
                            } elseif($order['status'] == 'Completed'){
                                echo "<span class='badge bg-success'>Completed</span>";
                            } elseif($order['status'] == 'Cancelled'){
                                echo "<span class='badge bg-danger'>Cancelled</span>";
                            } else {
                                echo "<span class='badge bg-secondary'>".$order['status']."</span>";
                            }
                        ?>
                    </td>
                    <td>
                        <?php if($order['status'] == 'Pending'){ ?>
                            <!-- ✅ Buttons only visible if Pending -->
                            <a href="update_order.php?id=<?php echo $order['id']; ?>&status=Confirmed" 
                               class="btn btn-sm btn-success">✔ Confirm</a>
                            <a href="update_order.php?id=<?php echo $order['id']; ?>&status=Cancelled" 
                               class="btn btn-sm btn-danger">✖ Cancel</a>
                        <?php } else { ?>
                            <!-- ✅ Once action taken, disable buttons -->
                            <span class="text-muted">No further action</span>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } else { ?>
        <div class="alert alert-info text-center">
            No orders found.
        </div>
    <?php } ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
