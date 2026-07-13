<?php
session_start();
include 'db.php'; // DB connection

// Check if product id is passed
if(!isset($_GET['id'])){
    echo "Product ID missing!";
    exit;
}

$pid = $_GET['id'];

// Fetch product details
$q = mysqli_query($conn, "SELECT * FROM products WHERE id='$pid'");
$product = mysqli_fetch_assoc($q);

if(!$product){
    echo "Product not found!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="card">
        <div class="row g-0">
            <div class="col-md-4">
                <!-- Product image -->
                <img src="<?php echo $product['image'] ?? 'placeholder.png'; ?>" class="img-fluid rounded-start" alt="Product Image">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h3 class="card-title"><?php echo $product['name']; ?></h3>
                    <p class="card-text"><?php echo $product['description']; ?></p>
                    <p class="card-text"><strong>Price:</strong> $<?php echo $product['price']; ?></p>
                    <p class="card-text"><strong>Stock:</strong> <?php echo $product['stock']; ?></p>

                    <!-- Add to Cart / Buy Now buttons -->
                    <form action="add_to_cart.php" method="POST">
                        <input type="hidden" name="pid" value="<?php echo $product['id']; ?>">
                        <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" class="form-control mb-2" style="width:100px;">
                        <button type="submit" class="btn btn-primary">Add to Cart</button>
                        <button type="submit" formaction="buy_now.php" class="btn btn-success">Buy Now</button>
                    </form>

                    <a href="index.php" class="btn btn-secondary mt-3">Back to Products</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>