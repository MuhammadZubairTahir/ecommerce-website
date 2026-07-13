<?php
session_start();
include 'db.php';

$seller_id = $_SESSION['user_id'];

$id    = $_POST['id'];
$name  = mysqli_real_escape_string($conn, $_POST['name']);
$price = mysqli_real_escape_string($conn, $_POST['price']);
$stock = mysqli_real_escape_string($conn, $_POST['stock']); // ✅ Stock from form

// ✅ Update product info (name, price & stock)
mysqli_query($conn,"
    UPDATE products 
    SET name='$name', price='$price', stock='$stock'
    WHERE id='$id' AND seller_id='$seller_id'
");

// ✅ Delete selected images
if(!empty($_POST['delete_images'])){
    foreach($_POST['delete_images'] as $img_id){
        $img = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM product_images WHERE id='$img_id'"));
        if($img){
            $filePath = "images/".$img['image'];
            if(file_exists($filePath)){
                unlink($filePath); // delete file from folder
            }
            mysqli_query($conn,"DELETE FROM product_images WHERE id='$img_id'");
        }
    }
}

// ✅ Upload new images
if(!empty($_FILES['new_images']['name'][0])){
    foreach($_FILES['new_images']['name'] as $key => $val){
        if(!empty($val)){
            $fileName = time().'_'.$val;
            $targetPath = "images/".$fileName;

            if(move_uploaded_file($_FILES['new_images']['tmp_name'][$key], $targetPath)){
                mysqli_query($conn,"
                    INSERT INTO product_images(product_id,image)
                    VALUES('$id','$fileName')
                ");
            }
        }
    }
}

// ✅ Redirect back with success message
header("Location: seller_dashboard.php?updated=1");
exit;
?>
