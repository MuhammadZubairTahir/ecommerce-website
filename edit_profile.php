<?php
session_start();
include 'db.php';

$user_id = $_SESSION['user_id'];

// ✅ Fetch current profile data
$res = mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($res);

// ✅ Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $pass  = $_POST['pass'];

    // Agar password empty hai to update na karo
    if(!empty($pass)){
        $hashedPass = password_hash($pass, PASSWORD_DEFAULT);
        $update = "UPDATE users SET name='$name', email='$email', password='$hashedPass' WHERE id='$user_id'";
    } else {
        $update = "UPDATE users SET name='$name', email='$email' WHERE id='$user_id'";
    }

    if(mysqli_query($conn,$update)){
        // ✅ Redirect based on role
        if($user['role'] == "seller"){
            header("Location: seller_dashboard.php?updated=Profile Updated Successfully!");
        } else {
            header("Location: home.php?updated=Profile Updated Successfully!");
        }
        exit;
    } else {
        $error = "Profile update failed!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-info text-white">
            <h4>Edit Profile</h4>
        </div>
        <div class="card-body">
            <?php if(isset($error)){ ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php } ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">New Password (leave blank to keep current)</label>
                    <input type="password" name="pass" class="form-control">
                </div>
                <button class="btn btn-success">Save Changes ✅</button>
                <a href="<?php echo ($user['role']=="seller" ? "seller_dashboard.php" : "home.php"); ?>" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>
