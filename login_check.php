<?php
session_start();
include 'db.php';

$email = $_POST['email'];
$pass  = $_POST['pass'];

// ✅ Find user by email only
$res = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($res);

if($user && password_verify($pass, $user['password'])){
    // ✅ Password matched
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role']    = $user['role'];

    // ✅ Redirect based on role
    if($user['role'] == "seller"){
        header("Location: seller_dashboard.php");
    } else {
        header("Location: home.php");
    }
    exit;
} else {
    // ❌ Invalid email or password
    header("Location: login_page.php?error=Invalid Email or Password");
    exit;
}
?>
