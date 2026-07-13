<?php
session_start();
include 'db.php';

$id = $_GET['id'];
$status = $_GET['status'];

// Update order status
mysqli_query($conn,"UPDATE orders SET status='$status' WHERE id='$id'");

header("Location: orders.php?updated=1");
exit;
?>
