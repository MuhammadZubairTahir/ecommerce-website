<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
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
        .login-link {
            text-align: center;
            margin-top: 15px;
        }
        .login-link a {
            color: #0d6efd;
            font-weight: bold;
            text-decoration: none;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="form-box">
    <h2>📝 Register</h2>
    <?php if(isset($_GET['error'])){ ?>
    <div class="alert alert-danger text-center">
        ❌ <?php echo htmlspecialchars($_GET['error']); ?>
    </div>
<?php } ?>

<?php if(isset($_GET['success'])){ ?>
    <div class="alert alert-success text-center">
        ✅ <?php echo htmlspecialchars($_GET['success']); ?>
    </div>
<?php } ?>

    <form action="data_ins.php" method="POST">
        <div class="mb-3">
            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
        </div>
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        </div>
        <div class="mb-3">
            <input type="password" name="pass" class="form-control" placeholder="Password" required>
        </div>
        <div class="mb-3">
            <select name="role" class="form-select" required>
                <option value="" disabled selected>Select Role</option>
                <option value="buyer">Buyer</option>
                <option value="seller">Seller</option>
            </select>
        </div>
        <button class="btn btn-custom w-100">Register ✅</button>
    </form>

    <!-- ✅ Already have account link -->
    <div class="login-link">
        Already have an account? <a href="login_page.php">Login</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
