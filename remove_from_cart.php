<?php
session_start();
include 'db.php';

$uid = $_SESSION['user_id'];

if(isset($_GET['id'])){
    $cart_id = $_GET['id'];

    // ✅ Delete product from cart
    mysqli_query($conn,"DELETE FROM cart WHERE id='$cart_id' AND user_id='$uid'");

    // ✅ Redirect back to cart page
    header("Location: cart.php?removed=1");
    exit;
} else {
    header("Location: cart.php?error=Invalid request");
    exit;
}
?>