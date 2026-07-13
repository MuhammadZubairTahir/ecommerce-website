<?php
session_start();
include 'db.php';

$uid = $_SESSION['user_id'];

$q = mysqli_query($conn,"
SELECT products.*, cart.quantity, cart.id as cart_id FROM products
JOIN cart ON products.id = cart.product_id
WHERE cart.user_id='$uid'
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .cart-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0">🛒 Your Cart</h3>
            <a href="home.php" class="btn btn-light btn-sm">⬅️ Back</a>
        </div>
        <div class="card-body">
            <form action="checkout.php" method="POST" id="cartForm">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Select</th> <!-- ✅ Select column restored -->
                            <th>Image</th>
                            <th>Product</th>
                            <th>Price (Rs)</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row=mysqli_fetch_assoc($q)){ 
                            $imgs = mysqli_query($conn,"SELECT * FROM product_images WHERE product_id='".$row['id']."' LIMIT 1");
                            $img = mysqli_fetch_assoc($imgs);

                            if($row['stock'] > 0){
                                if($row['quantity'] > $row['stock']){
                                    $allowedQty = $row['stock'];
                                    mysqli_query($conn,"UPDATE cart SET quantity='".$row['stock']."' WHERE id='".$row['cart_id']."'");
                                } else {
                                    $allowedQty = $row['quantity'];
                                }
                            } else {
                                $allowedQty = $row['quantity'];
                            }
                        ?>
                        <tr>
                            <td>
                                <!-- ✅ Checkbox added -->
                                <input type="checkbox" class="select-item" name="selected_products[]" value="<?php echo $row['id']; ?>">
                            </td>
                            <td>
                                <?php if($img){ ?>
                                    <img src="images/<?php echo $img['image']; ?>" class="cart-img">
                                <?php } else { ?>
                                    <span class="text-muted">No Image</span>
                                <?php } ?>
                            </td>
                            <td><?php echo $row['name']; ?></td>
                            <td class="text-success fw-bold price"><?php echo $row['price']; ?></td>
                            <td>
                                <?php if($row['stock'] > 0){ ?>
                                    <input type="number" 
                                           name="quantities[<?php echo $row['id']; ?>]" 
                                           class="form-control quantity" 
                                           value="<?php echo $allowedQty; ?>" 
                                           min="1" 
                                           max="<?php echo $row['stock']; ?>">
                                <?php } else { ?>
                                    <input type="number" class="form-control" value="<?php echo $allowedQty; ?>" disabled>
                                    <small class="text-danger">Out of Stock</small>
                                <?php } ?>
                            </td>
                            <td class="subtotal text-primary fw-bold">0</td>
                            <td>
                                <a href="remove_from_cart.php?id=<?php echo $row['cart_id']; ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Remove this product from cart?');">🗑️ Remove</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <h4 class="fw-bold">Total: Rs <span id="total">0</span></h4>
                    <button type="submit" class="btn btn-success btn-lg">Proceed to Checkout ➡️</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function updateTotals(){
    let total = 0;
    $("tbody tr").each(function(){
        let checkbox = $(this).find(".select-item");
        let price = parseFloat($(this).find(".price").text());
        let qty = parseInt($(this).find(".quantity").val()) || 0;
        let subtotalCell = $(this).find(".subtotal");

        let subtotal = price * qty;
        subtotalCell.text(subtotal);

        if(checkbox.is(":checked")){
            total += subtotal; // ✅ Only add selected products
        }
    });
    $("#total").text(total);
}

$(document).on("change", ".select-item, .quantity", updateTotals);
updateTotals();

// ✅ Prevent checkout if no product selected
$("#cartForm").on("submit", function(e){
    let checked = $(".select-item:checked").length;
    if(checked === 0){
        alert("❌ Please select at least one product before proceeding to checkout!");
        e.preventDefault();
        return false;
    }
});
</script>
</body>
</html>
