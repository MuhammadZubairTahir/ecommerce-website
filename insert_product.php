<?php
session_start();
include 'db.php';

$name  = mysqli_real_escape_string($conn, $_POST['name']);
$price = mysqli_real_escape_string($conn, $_POST['price']);
$stock = mysqli_real_escape_string($conn, $_POST['stock']); // ✅ Stock from form
$seller_id = $_SESSION['user_id'];

// ✅ Insert product with stock
mysqli_query($conn,"INSERT INTO products(seller_id,name,price,stock)
VALUES('$seller_id','$name','$price','$stock')");

$product_id = mysqli_insert_id($conn);

// ✅ Multiple images upload
foreach($_FILES['images']['name'] as $key => $img){
    $tmp = $_FILES['images']['tmp_name'][$key];
    move_uploaded_file($tmp,"images/".$img);

    mysqli_query($conn,"INSERT INTO product_images(product_id,image)
    VALUES('$product_id','$img')");
}

header("Location: seller_dashboard.php?updated=1");
exit;
?>
