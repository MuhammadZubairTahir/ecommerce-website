<?php
session_start();
include 'db.php';

$uid = $_SESSION['user_id'];
$pid = $_POST['pid'];
$qty = $_POST['quantity'];

// ❌ Basic validation
if($qty <= 0){
    header("Location: home.php?error=Invalid quantity");
    exit;
}

// ✅ Get actual product stock
$res = mysqli_query($conn,"SELECT stock FROM products WHERE id='$pid'");
$product = mysqli_fetch_assoc($res);

if(!$product){
    header("Location: home.php?error=Product not found");
    exit;
}

// ✅ Get already added cart quantity
$cartQ = mysqli_query($conn,"
SELECT SUM(quantity) as total 
FROM cart 
WHERE user_id='$uid' AND product_id='$pid'
");
$cdata = mysqli_fetch_assoc($cartQ);

$alreadyInCart = $cdata['total'] ? $cdata['total'] : 0;

// ✅ Calculate available stock
$available = $product['stock'] - $alreadyInCart;

// ❌ Check stock properly (IMPORTANT FIX)
if($qty > $available){
    header("Location: home.php?error=Only $available item(s) left in stock!");
    exit;
}

// ✅ Check if product already exists in cart
$check = mysqli_query($conn,"
SELECT * FROM cart 
WHERE user_id='$uid' AND product_id='$pid'
");

if(mysqli_num_rows($check) > 0){
    $existing = mysqli_fetch_assoc($check);
    $newQty = $existing['quantity'] + $qty;

    mysqli_query($conn,"
    UPDATE cart 
    SET quantity='$newQty' 
    WHERE id='".$existing['id']."'
    ");
} else {
    mysqli_query($conn,"
    INSERT INTO cart(user_id,product_id,quantity) 
    VALUES('$uid','$pid','$qty')
    ");
}             


// ✅ Success
header("Location: home.php?success=Product added to cart");
exit;
?>