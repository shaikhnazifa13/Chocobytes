<?php
include('database.php');

// Step 1: Get product ID from URL
if (!isset($_GET['id'])) {
    echo "<script>alert('No product selected!'); window.location='show_product.php';</script>";
    exit;
}
$product_id = $_GET['id'];

// Step 2: Fetch product details
$product_sql = "SELECT * FROM products WHERE product_id = '$product_id'";
$product_result = mysqli_query($conn, $product_sql);

if (mysqli_num_rows($product_result) == 0) {
    echo "<script>alert('Product not found!'); window.location='show_product.php';</script>";
    exit;
}
$product = mysqli_fetch_assoc($product_result);

// Step 3: Fetch product sizes and prices
$size_sql = "SELECT * FROM product_sizes WHERE product_id = '$product_id'";
$size_result = mysqli_query($conn, $size_sql);
$sizes = [];
while ($row = mysqli_fetch_assoc($size_result)) {
    $sizes[] = $row;
}

// Step 4: Update logic
if (isset($_POST['update_product'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];

    // Image handling
    if (!empty($_FILES['image']['name'])) {
        $target_dir = "../customer_side/";
        $image_name = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = $image_name;
            $update_sql = "UPDATE products SET name='$name', category='$category', image='$image_path' WHERE product_id='$product_id'";
        }
    } else {
        $update_sql = "UPDATE products SET name='$name', category='$category' WHERE product_id='$product_id'";
    }

    if (mysqli_query($conn, $update_sql)) {
        // Update product sizes
        mysqli_query($conn, "DELETE FROM product_sizes WHERE product_id='$product_id'");
        foreach ($_POST['size_label'] as $i => $label) {
            $price = $_POST['size_price'][$i];
            if (!empty($label) && !empty($price)) {
                mysqli_query($conn, "INSERT INTO product_sizes (product_id, size_label, price) 
                                    VALUES ('$product_id', '$label', '$price')");
            }
        }

        // ✅ Redirect to show_products.php after successful update
        header("Location: show_product.php");
        exit;
    } else {
        echo "<script>alert('❌ Error updating product!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Product</title>
    <style>
        body { font-family: Arial; background: #fff5f8; padding: 40px; }
        form {
            max-width: 600px; margin: auto; background: white; padding: 30px;
            border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 { text-align: center; color: #c94f7c; }
        input { width: 100%; padding: 8px; margin: 8px 0; border-radius: 5px; border: 1px solid #ccc; }
        .btn {
            background: #c94f7c; color: white; padding: 10px 15px; border: none; border-radius: 5px;
            cursor: pointer; width: 100%;
        }
        .sizes { margin-top: 20px; }
        .size-row { display: flex; gap: 10px; margin-bottom: 8px; }
        .size-row input { flex: 1; }
        img { width: 100px; height: 100px; border-radius: 10px; margin-top: 10px; object-fit: cover; }
    </style>
</head>
<body>

<h2>✏️ Update Product</h2>

<form method="POST" enctype="multipart/form-data">
    <label>Product Name:</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>

    <label>Category:</label>
    <input type="text" name="category" value="<?php echo htmlspecialchars($product['category']); ?>" required>

    <label>Current Image:</label><br>
    <img src="../customer_side/<?php echo htmlspecialchars($product['image']); ?>" alt="Product">

    <label>Upload New Image (optional):</label>
    <input type="file" name="image">

    <div class="sizes">
        <label>Size Labels & Prices:</label>
        <div id="sizeContainer">
            <?php foreach ($sizes as $s): ?>
                <div class="size-row">
                    <input type="text" name="size_label[]" value="<?php echo htmlspecialchars($s['size_label']); ?>" placeholder="Size label">
                    <input type="number" name="size_price[]" step="0.01" value="<?php echo htmlspecialchars($s['price']); ?>" placeholder="Price">
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <button type="submit" name="update_product" class="btn">Update Product</button>
</form>

</body>
</html>
