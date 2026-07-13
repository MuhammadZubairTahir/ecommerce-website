<?php
session_start();
include 'db.php';

$name=$_POST['name'];
$price=$_POST['price'];
$seller_id=$_SESSION['user_id'];

$image=$_FILES['image']['name'];
$tmp=$_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"images/".$image);

mysqli_query($conn,"INSERT INTO products(seller_id,name,price,image)
VALUES('$seller_id','$name','$price','$image')");

header("Location: upload.php");
?>
