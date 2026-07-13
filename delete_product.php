<?php
session_start();
include 'db.php';

$seller_id = $_SESSION['user_id'];
$id = $_GET['id'];

// Delete product images first
$imgs = mysqli_query($conn,"SELECT * FROM product_images WHERE product_id='$id'");
while($img = mysqli_fetch_assoc($imgs)){
    $filePath = "images/".$img['image'];
    if(file_exists($filePath)){
        unlink($filePath);
    }
}
mysqli_query($conn,"DELETE FROM product_images WHERE product_id='$id'");

// Delete product itself
mysqli_query($conn,"DELETE FROM products WHERE id='$id' AND seller_id='$seller_id'");

header("Location: seller_dashboard.php?deleted=1");
exit;
?>
