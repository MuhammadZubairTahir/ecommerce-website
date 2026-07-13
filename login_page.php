<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .form-box {
            max-width: 400px;
            margin: 60px auto;
            padding: 30px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .form-box h2 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: bold;
            color: #0d6efd;
        }
        .btn-custom {
            background: #0d6efd;
            color: #fff;
            font-weight: bold;
        }
        .btn-custom:hover {
            background: #0b5ed7;
        }
        .link-text {
            text-align: center;
            margin-top: 15px;
        }
        .link-text a {
            color: #0d6efd;
            text-decoration: none;
            font-weight: 500;
        }
        .link-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="form-box">
    <h2>🔑 Login</h2>

    <!-- ✅ Agar error message ho to show karo -->
    <?php if(isset($_GET['error'])){ ?>
        <div class="alert alert-danger text-center">
            ❌ <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php } ?>

    <form action="login_check.php" method="POST">
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        </div>
        <div class="mb-3">
            <input type="password" name="pass" class="form-control" placeholder="Password" required>
        </div>
        <button class="btn btn-custom w-100">Login ✅</button>
    </form>

    <!-- ✅ Register Message (same style as register page) -->
    <div class="link-text">
        Don’t have an account? <a href="register.php">📝 Register</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
