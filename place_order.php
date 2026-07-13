<?php
session_start();
include 'db.php';

$uid = $_SESSION['user_id'];
$address = $_POST['address'];
$phone = $_POST['phone'];

// ✅ Agar Buy Now se aya hai
if(isset($_POST['buy_now_pid'])){
    $pid = $_POST['buy_now_pid'];
    $qty = $_POST['buy_now_qty'];

    $p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id='$pid'"));
    $total = $p['price'] * $qty;

    // ✅ Insert order
    mysqli_query($conn,"INSERT INTO orders(user_id,total,address,phone) 
                        VALUES('$uid','$total','$address','$phone')");
    $order_id = mysqli_insert_id($conn);

    // ✅ Insert order item
    mysqli_query($conn,"INSERT INTO order_items(order_id,product_id,price,quantity) 
                        VALUES('$order_id','$pid','".$p['price']."','$qty')");

    // ✅ Reduce stock
    mysqli_query($conn,"UPDATE products SET stock = stock - $qty WHERE id='$pid'");

} else {
    // ✅ Normal Cart Checkout Flow (only selected products)
    if(!empty($_POST['selected_products'])){
        $selected = $_POST['selected_products'];   // array of product IDs
        $quantities = $_POST['quantities'];        // array of product quantities

        $total = 0;
        foreach($selected as $pid){
            $qty = $quantities[$pid];
            $p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id='$pid'"));
            $total += $p['price'] * $qty;
        }

        // ✅ Insert order
        mysqli_query($conn,"INSERT INTO orders(user_id,total,address,phone) 
                            VALUES('$uid','$total','$address','$phone')");
        $order_id = mysqli_insert_id($conn);

        foreach($selected as $pid){
            $qty = $quantities[$pid];
            $p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id='$pid'"));

            // ✅ Insert order item
            mysqli_query($conn,"INSERT INTO order_items(order_id,product_id,price,quantity) 
                                VALUES('$order_id','$pid','".$p['price']."','$qty')");

            // ✅ Reduce stock
            mysqli_query($conn,"UPDATE products SET stock = stock - $qty WHERE id='$pid'");

            // ✅ Remove only selected product from cart
            mysqli_query($conn,"DELETE FROM cart WHERE user_id='$uid' AND product_id='$pid'");
        }
    }
}

// ✅ Redirect
header("Location: home.php?success=Order placed successfully!");
exit;
?>
