<?php
include 'db.php';

$id = $_GET['id'];

// Product ka data fetch karna
$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id='$id'"));

// Product ke images fetch karna
$imgs_res = mysqli_query($conn, "SELECT * FROM product_images WHERE product_id='$id'");
$images = [];
while($img = mysqli_fetch_assoc($imgs_res)){
    $images[] = $img;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .img-box {
            display:inline-block;
            margin:10px;
            text-align:center;
        }
        .img-box img {
            width:120px;
            height:120px;
            object-fit:cover;
            border-radius:8px;
            box-shadow:0 2px 6px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">✏️ Edit Product</h3>
        </div>
        <div class="card-body">
            <form action="update_product.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

                <div class="mb-3">
                    <label class="form-label fw-bold">Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $data['name']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Price (Rs)</label>
                    <input type="number" name="price" class="form-control" value="<?php echo $data['price']; ?>" required>
                </div>

                <!-- ✅ New Stock Quantity Field -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Stock Quantity</label>
                    <input type="number" name="stock" class="form-control" value="<?php echo $data['stock']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Existing Images</label><br>
                    <?php foreach($images as $img){ ?>
                        <div class="img-box">
                            <img src="images/<?php echo $img['image']; ?>">
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="delete_images[]" value="<?php echo $img['id']; ?>">
                                <label class="form-check-label">Delete</label>
                            </div>
                        </div>
                    <?php } ?>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Add More Images</label>
                    <input type="file" name="new_images[]" class="form-control" multiple>
                </div>
                 
                <button class="btn btn-success w-100">Update ✅</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
