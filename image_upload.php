<?php
include 'database.php'; // your DB connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_POST['product_id'];

    // Store in same folder as this PHP file
    $target_dir = __DIR__ . "/";  
    $filename = basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $filename;

    // Allowed file types
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    if (in_array($imageFileType, $allowed)) {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            // Store only the file name in database
            $db_path = $filename; 

            // Update image path in database
            $sql = "UPDATE products SET image = '$db_path' WHERE product_id = $product_id";

            if ($conn->query($sql) === TRUE) {
                echo "<p style='color:green;'>✅ Image updated successfully for Product ID: $product_id</p>";
            } else {
                echo "<p style='color:red;'>❌ Database error: " . $conn->error . "</p>";
            }
        } else {
            echo "<p style='color:red;'>❌ Failed to upload image file. Please check file permissions.</p>";
        }
    } else {
        echo "<p style='color:red;'>❌ Invalid file type. Only JPG, PNG, and GIF allowed.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Product Image</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fffaf4;
            padding: 40px;
        }
        form {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            width: 320px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        label {
            font-weight: bold;
        }
        select, input {
            width: 100%;
            margin-top: 8px;
            padding: 8px;
        }
        .btn {
            margin-top: 15px;
            background-color: #c77a3f;
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #a85f25;
        }
    </style>
</head>
<body>

<h2>🖼️ Update Product Image</h2>

<form method="POST" enctype="multipart/form-data">
    <label>Select Product ID:</label>
    <select name="product_id" required>
        <option value="">-- Select Product ID --</option>
        <?php
        // Fetch product IDs and names
        $result = $conn->query("SELECT product_id, name FROM products");
        while ($row = $result->fetch_assoc()) {
            echo "<option value='{$row['product_id']}'>{$row['product_id']} - {$row['name']}</option>";
        }
        ?>
    </select>

    <label>Upload New Image:</label>
    <input type="file" name="image" accept="image/*" required>

    <button type="submit" class="btn">Update Image</button>
</form>

</body>
</html>
