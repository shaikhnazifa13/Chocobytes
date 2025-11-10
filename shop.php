<?php
session_start();
include 'database.php'; // Include database connection

// ✅ Get logged-in user info
$user_id = isset($_SESSION['id']) ? $_SESSION['id'] : 0;
$user_name = isset($_SESSION['name']) ? $_SESSION['name'] : 'Guest';

// Initialize session cart (optional)
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ✅ Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $qty = $_POST['qty'];
    $total = $price * $qty;

    // ✅ Insert into cart table (with user_id + product_id)
    $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, product_name, price, qty, total) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisdid", $user_id, $product_id, $name, $price, $qty, $total);

    if ($stmt->execute()) {
        header("Location: cart.php");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bakery Shop</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
  <div class="logo">Choc<img src="donut.jpg" alt="donut" class="donut">bytes</div>
  <nav>
      <ul>
          <li><a href="home.php">Home</a></li>
          <li><a href="about.php">About</a></li>
          <li><a href="shop.php">Shop</a></li>
          <li><a href="services.php">Services</a></li>
          <li><a href="contact.php">Contact</a></li>
          <li><a href="cart.php" class="cart-link">🛒</a></li>
          <li><a href="logout.php">Logout</a></li>
      </ul>
  </nav>
</header>

<?php
// 🧁 Function to display a product section
function displayCategory($conn, $categoryQuery, $title, $user_id) {
    echo "<h2 class='section-title'>{$title}</h2>";
    echo "<section class='shop-container' style='gap: 46px;'>";

    $result = $conn->query($categoryQuery);
    if ($result->num_rows > 0) {
        while ($product = $result->fetch_assoc()) {
            $size_query = "SELECT * FROM product_sizes WHERE product_id = " . $product['product_id'];
            $size_result = $conn->query($size_query);

            echo "
            <div class='product-card'>
              <img src='{$product['image']}' alt='{$product['name']}' class='product-image'>
              <div class='product-info'>
                <h3>{$product['name']}</h3>

                <form method='POST'>
                  <input type='hidden' name='product_id' value='{$product['product_id']}'>
                  <input type='hidden' name='name' value='{$product['name']}'>
                  <label>Quantity:</label>
                  <input type='number' name='qty' value='1' min='1' required><br><br>
                  <label>Choose Size:</label>
                  <select name='price' required>
            ";

            if ($size_result->num_rows > 0) {
                while ($size = $size_result->fetch_assoc()) {
                    echo "<option value='{$size['price']}'>{$size['size_label']} - ₹{$size['price']}/-</option>";
                }
            } else {
                echo "<option disabled>No sizes available</option>";
            }

            echo "
                  </select><br><br>
                  <button type='submit' name='add_to_cart' class='btn'>Add to Cart</button>
                </form>
              </div>
            </div>";
        }
    } else {
        echo "<p>No products found.</p>";
    }

    echo "</section>";
}

// 🧁 Display product categories
displayCategory($conn, "SELECT product_id, name, image FROM products WHERE category = 'cake'", "Cakes", $user_id);
displayCategory($conn, "SELECT product_id, name, image FROM products WHERE category = 'cookies'", "Cookies", $user_id);
displayCategory($conn, "SELECT product_id, name, image FROM products WHERE category IN ('cupcakes', 'cream puffs')", "Cupcakes & Cream Puffs", $user_id);
displayCategory($conn, "SELECT product_id, name, image FROM products WHERE category = 'other'", "Other", $user_id);

$conn->close();
?>

<footer>
  <p>© 2025 Chocobytes Bakery. All rights reserved.</p>
</footer>

</body>
</html>
