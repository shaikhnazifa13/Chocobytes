<?php
include('database.php');

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    // 1️⃣ Get product image filename
    $result = mysqli_query($conn, "SELECT image FROM products WHERE product_id = '$product_id'");
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $image_path = "../customer_side/" . $row['image']; // image name only in DB

        // 2️⃣ Delete sizes first
        mysqli_query($conn, "DELETE FROM product_sizes WHERE product_id = '$product_id'");

        // 3️⃣ Delete product
        if (mysqli_query($conn, "DELETE FROM products WHERE product_id = '$product_id'")) {

            // 4️⃣ Delete image file if exists
            if (file_exists($image_path)) {
                unlink($image_path);
            }

            // ✅ Redirect after delete
            header("Location: show_product.php");
            exit;
        } else {
            header("Location: show_product.php?msg=error");
            exit;
        }
    } else {
        header("Location: show_product.php?msg=notfound");
        exit;
    }
} else {
    header("Location: show_product.php?msg=invalid");
    exit;
}
?>
