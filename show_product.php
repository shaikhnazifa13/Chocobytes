<?php
include('database.php');
session_start();
if (!isset($_SESSION['name'])) {
  header("Location: login.php");
  exit();
}

// 🗑️ Delete product if delete button clicked
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // First delete related sizes
    $conn->query("DELETE FROM product_sizes WHERE product_id = $id");

    // Then delete product itself
    $conn->query("DELETE FROM products WHERE product_id = $id");

    echo "<script>alert('🗑️ Product deleted successfully!'); window.location='show_product.php';</script>";
    exit;
}

// 📦 Fetch all products
$result = $conn->query("SELECT * FROM products");
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Products | Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff5f8;
            padding: 40px;
        }
        h2 {
            text-align: center;
            color: #c94f7c;
        }
        table {
            width: 90%;
            margin: 30px auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #f3d6dc;
        }
        th {
            background-color: #c94f7c;
            color: white;
        }
        tr:hover {
            background-color: #ffe9f0;
        }
        img {
            width: 70px;
            height: 70px;
            border-radius: 8px;
            object-fit: cover;
        }
        .btn {
            padding: 7px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            color: white;
        }
        .update-btn {
            background-color: #c94f7c;
        }
        .delete-btn {
            background-color: #e74c3c;
        }
        .update-btn:hover {
            background-color: #a63d67;
        }
        .delete-btn:hover {
            background-color: #c0392b;
        }
        .nevigation {
    border: 1px solid transparent;
    width: 89.7%;
    margin-left: 72px;
    border-radius: 10px;
    height: 39px;
    background: #c94f7c;
    display: flex;              /* enables flexbox layout */
    justify-content: space-around;  /* evenly spaces the links */
    align-items: center;        /* vertically centers them */
}

.nevigation a {
    text-decoration: none;
    color: white;
    font-weight: bold;
    font-size: 16px;
}

    </style>
</head>
<body>

<h2>🍫 All Products</h2>
<div class='nevigation'>
<a href="add_product.php">+ ADD</a>
<a href="show_contact.php">CONTACTS</a>
<a href="logout.php">LOGOUT</a>
</div>
<table>
    <tr>
        <th>Image</th>
        <th>Name</th>
        <th>Category</th>
        <th>Actions</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><img src="../customer_side/<?php echo htmlspecialchars($row['image']); ?>" alt="Product"></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['category']); ?></td>
                <td>
                    <a href="update_product.php?id=<?php echo $row['product_id']; ?>" class="btn update-btn">✏️ Update</a>
                    <a href="show_product.php?delete=<?php echo $row['product_id']; ?>" class="btn delete-btn" onclick="return confirm('Are you sure you want to delete this product?')">🗑️ Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="4">No products found.</td></tr>
    <?php endif; ?>
</table>

</body>
</html>
