<?php
include('database.php');

if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];

    // Save uploaded image directly inside customer_side folder
    $target_dir = "../customer_side/";
    $image_name = basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $image_name;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        // Store relative path in database
        $image_path = $image_name;

        // Insert product
        $stmt = $conn->prepare("INSERT INTO products (name, category, image) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $category, $image_path);
        $stmt->execute();
        $product_id = $stmt->insert_id;
        $stmt->close();

        // Insert multiple sizes & prices
        $sizes = $_POST['size_label'];
        $prices = $_POST['price'];

        $stmt2 = $conn->prepare("INSERT INTO product_sizes (product_id, size_label, price) VALUES (?, ?, ?)");
        for ($i = 0; $i < count($sizes); $i++) {
            if (!empty($sizes[$i]) && !empty($prices[$i])) {
                $stmt2->bind_param("isd", $product_id, $sizes[$i], $prices[$i]);
                $stmt2->execute();
            }
        }
        $stmt2->close();

        echo "<script>alert('✅ Product added successfully!'); window.location='show_product.php';</script>";
    } else {
        echo "<script>alert('⚠️ Failed to upload image!');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Product | Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff5f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        form {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            width: 400px;
        }
        h2 { text-align: center; color: #c94f7c; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input {
            width: 100%; padding: 8px; margin-top: 5px;
            border: 1px solid #ccc; border-radius: 5px;
        }
        .size-price {
            margin-top: 10px; padding: 10px; background: #fff0f5;
            border-radius: 6px;
        }
        button {
            background: #c94f7c; color: white; border: none;
            padding: 10px; width: 100%; border-radius: 5px;
            margin-top: 15px; cursor: pointer;
        }
        button:hover { background: #a63d67; }
        .add-btn {
            background: #a63d67; width: auto; padding: 6px 12px; font-size: 13px;
        }
    </style>
</head>
<body>
<form method="POST" enctype="multipart/form-data">
    <label>Product Name:</label>
    <input type="text" name="name" required>

    <label>Category:</label>
    <input type="text" name="category" required>

    <label>Image:</label>
    <input type="file" name="image" required>

    <div id="sizes">
        <div class="size-row">
            <label>Size Label:</label>
            <input type="text" name="size_label[]" placeholder="e.g., 0.5 Kg">
            <label>Price:</label>
            <input type="number" name="price[]" placeholder="e.g., 250" step="0.01">
        </div>
    </div>

    <button type="button" onclick="addMore()">➕ Add More Size</button>
    <br><br>
    <button type="submit" name="add_product">Add Product</button>
</form>

<script>
function addMore() {
    const div = document.createElement('div');
    div.classList.add('size-row');
    div.innerHTML = `
        <label>Size Label:</label>
        <input type="text" name="size_label[]" placeholder="e.g., 1 Kg">
        <label>Price:</label>
        <input type="number" name="price[]" placeholder="e.g., 450" step="0.01">
    `;
    document.getElementById('sizes').appendChild(div);
}
</script>
</body>
</html>