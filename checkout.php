<?php
session_start();
include 'db.php';

$uid = $_SESSION['user_id'];

// ✅ Agar Buy Now se aya hai
$buyNow = false;
if(isset($_POST['pid'])){
    $buyNow = true;
    $pid = $_POST['pid'];
    $qty = $_POST['quantity'];
}

// ✅ Fetch cart items
$q = mysqli_query($conn,"SELECT products.*, cart.quantity FROM products 
                         JOIN cart ON products.id = cart.product_id 
                         WHERE cart.user_id='$uid'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">🧾 Checkout</h3>
        </div>
        <div class="card-body">

            <form action="place_order.php" method="POST" class="needs-validation" novalidate>

                <!-- ✅ Address -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Enter Address</label>
                    <textarea name="address" class="form-control" rows="3" required></textarea>
                    <div class="invalid-feedback">Please enter your address.</div>
                </div>

                <!-- ✅ Phone -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Phone Number</label>
                    <input type="text" name="phone" class="form-control" placeholder="03xxxxxxxxx" required pattern="03[0-9]{9}">
                    <div class="invalid-feedback">Enter valid phone (03xxxxxxxxx)</div>
                </div>

                <?php if($buyNow){ ?>
                    <!-- ✅ Buy Now hidden -->
                    <input type="hidden" name="buy_now_pid" value="<?php echo $pid; ?>">
                    <input type="hidden" name="buy_now_qty" value="<?php echo $qty; ?>">
                <?php } else { ?>
                    <!-- ✅ Cart selected products -->
                    <?php 
                    if(!empty($_POST['selected_products'])){
                        foreach($_POST['selected_products'] as $pid){
                            $qty = $_POST['quantities'][$pid];
                            ?>
                            <input type="hidden" name="selected_products[]" value="<?php echo $pid; ?>">
                            <input type="hidden" name="quantities[<?php echo $pid; ?>]" value="<?php echo $qty; ?>">
                            <?php
                        }
                    }
                    ?>
                <?php } ?>

                <button class="btn btn-success btn-lg w-100">Place Order ✅</button>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- 🔥 Bootstrap Validation Script -->
<script>
(function () {
  'use strict'
  var forms = document.querySelectorAll('.needs-validation')

  Array.prototype.slice.call(forms)
    .forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        form.classList.add('was-validated')
      }, false)
    })
})();
</script>

</body>
</html>