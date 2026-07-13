<?php
session_start();
include 'db.php';

$buyer_id = $_SESSION['user_id'];

// ✅ Fetch buyer profile
$profile = mysqli_query($conn,"SELECT * FROM users WHERE id='$buyer_id'");
$buyer = mysqli_fetch_assoc($profile);

// ✅ UPDATED QUERY (available stock logic)
$res = mysqli_query($conn,"
SELECT p.*, 
       (p.stock - IFNULL(SUM(c.quantity),0)) AS available_stock
FROM products p
LEFT JOIN cart c 
    ON p.id = c.product_id AND c.user_id='$buyer_id'
GROUP BY p.id
");
?>
<?php if(isset($_GET['success'])){ ?>
<div class="alert alert-success text-center">
    ✅ Success!
</div>
<?php } ?>
<?php if(isset($_GET['error'])){ ?>
<div class="alert alert-danger text-center">
    ❌ <?php echo htmlspecialchars($_GET['error']); ?>
</div>
<?php } ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <style>
        .product-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-4">

    <!-- Navbar -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">🛍️ Products</h2>
        <div>
            <a href="my_orders.php" class="btn btn-outline-secondary me-2">📦 My Orders</a>
            <a href="cart.php" class="btn btn-primary me-2">🛒 View Cart</a>
            <a href="edit_profile.php" class="btn btn-warning me-2">👤 My Profile</a>
            <a href="logout.php" class="btn btn-danger">🔓 Logout</a>
        </div>
    </div>

    <!-- Products -->
    <div class="row">
        <?php while($row=mysqli_fetch_assoc($res)){ ?>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">

                    <!-- Images -->
                    <div id="carousel<?php echo $row['id']; ?>" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <?php
                            $imgs = mysqli_query($conn,"SELECT * FROM product_images WHERE product_id='".$row['id']."'");
                            $active = true;
                            while($img=mysqli_fetch_assoc($imgs)){
                                echo '<div class="carousel-item '.($active?'active':'').'">';
                                echo '<img src="images/'.$img['image'].'" class="d-block w-100 product-img">';
                                echo '</div>';
                                $active = false;
                            }
                            ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carousel<?php echo $row['id']; ?>" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carousel<?php echo $row['id']; ?>" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>

                    <!-- Body -->
                    <div class="card-body text-center">
                        <h5 class="card-title"><?php echo $row['name']; ?></h5>
                        <p class="card-text text-success fw-bold">Rs <?php echo $row['price']; ?></p>

                        <!-- ✅ UPDATED STOCK -->
                        <p class="card-text">Stock: <?php echo $row['available_stock']; ?></p>

                        <!-- ✅ Add to Cart -->
                        <form action="add_to_cart.php" method="POST"
                              onsubmit="return checkStock(this, <?php echo $row['available_stock']; ?>)"
                              style="display:inline-block;">
                              
                            <input type="hidden" name="pid" value="<?php echo $row['id']; ?>">

                            <div class="mb-2">
                                <input type="number" name="quantity" class="form-control"
                                       min="1"
                                       max="<?php echo $row['available_stock']; ?>"
                                       value="1" required>
                            </div>

                            <?php if($row['available_stock'] > 0){ ?>
                                <button class="btn btn-outline-primary">🛒 Add to Cart</button>
                            <?php } else { ?>
                                <button class="btn btn-secondary" disabled>Out of Stock</button>
                            <?php } ?>
                        </form>

                        <!-- ✅ Buy Now (hide if out of stock) -->
                        <?php if($row['available_stock'] > 0){ ?>
                        <form action="checkout.php" method="POST" style="display:inline-block; margin-left:5px;">
                            <input type="hidden" name="pid" value="<?php echo $row['id']; ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button class="btn btn-success">⚡ Buy Now</button>
                        </form>
                        <?php } ?>

                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function checkStock(form, stock){
    let qty = form.quantity.value;
    if(parseInt(qty) > stock){
        alert("❌ Out of Stock! Available quantity: " + stock);
        return false;
    }
    return true;
}
</script>

</body>
</html>
