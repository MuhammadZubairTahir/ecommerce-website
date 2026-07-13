<?php
session_start();
include 'db.php';

$name  = $_POST['name'];
$email = $_POST['email'];
$pass  = $_POST['pass'];
$role  = $_POST['role'];

// ✅ Check if email already exists (for ANY role)
$check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
if(mysqli_num_rows($check) > 0){
    // ❌ Email already registered → show error
    header("Location: register.php?error=Email already registered!");
    exit;
}

// ✅ Hash password before saving
$hashedPass = password_hash($pass, PASSWORD_DEFAULT);

// ✅ Save user in DB
$query = "INSERT INTO users (name,email,password,role) VALUES ('$name','$email','$hashedPass','$role')";
if(mysqli_query($conn, $query)){
    // ✅ Registration success → go to login page
    header("Location: login_page.php?success=Registration Successful! Please login.");
    exit;
} else {
    header("Location: register.php?error=Registration Failed");
    exit;
}
?>
