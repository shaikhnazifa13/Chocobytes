<?php
session_start();
include 'database.php';

// ✅ Redirect if not logged in
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['id'];

// 🗑️ Handle delete
if (isset($_GET['remove'])) {
    $cart_id = intval($_GET['remove']);
    $delete_query = "DELETE FROM cart WHERE cart_id = ? AND user_id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("ii", $cart_id, $user_id);
    $stmt->execute();
    $stmt->close();

    header("Location: cart.php");
    exit;
}

// 🛒 Fetch cart items for the logged-in user
$sql = "SELECT cart_id, product_name, price, qty, total FROM cart WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$total = 0;
$cart_items = [];
while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $total += $row['total'];
}

$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cart | ChocoBytes</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #fff5f7;
            margin: 0;
            padding: 0;
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 50px;
            background: #fff;
            border-bottom: 2px solid #f8d1dc;
        }
        .logo {
            font-size: 32px;
            font-weight: bold;
            color: #c94f7c;
            display: flex;
            align-items: center;
        }
        .logo img.donut {
            width: 30px; height: 30px; margin: 0 2px;
        }
        nav ul {
            display: flex; list-style: none; gap: 20px; margin: 0; padding: 0;
        }
        nav ul li a { text-decoration: none; color: #333; font-weight: 500; }
        nav ul li a:hover { color: #c94f7c; }
        h2 { text-align: center; color: #d35400; margin-top: 20px; }
        table {
            width: 80%; margin: 20px auto; border-collapse: collapse; background: #fff;
            border-radius: 10px; overflow: hidden;
        }
        th, td { padding: 10px; text-align: center; border: 1px solid #f3d6dc; }
        th { background: #f7b7c1; color: white; }
        .btn { padding: 6px 12px; background: #27ae60; color: white; text-decoration: none; border-radius: 4px; }
        .btn-remove { background: #e74c3c; }
        .total { text-align: center; margin-top: 20px; font-size: 20px; font-weight: bold; color: #c94f7c; }
        .checkout { text-align: center; margin-top: 20px; }
        .checkout .btn { background: #c94f7c; }
    </style>
</head>
<body>

<header>
    <div class="logo">
        Choc<img src="donut.jpg" alt="donut" class="donut"><span>bytes</span>
    </div>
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

<h2>🛒 Your Cart</h2>

<?php if (!empty($cart_items)): ?>
    <table>
        <tr>
            <th>Item</th>
            <th>Price (₹)</th>
            <th>Qty</th>
            <th>Subtotal (₹)</th>
            <th>Remove</th>
        </tr>
        <?php foreach ($cart_items as $item): ?>
        <tr>
            <td><?php echo htmlspecialchars($item['product_name']); ?></td>
            <td>₹<?php echo number_format($item['price'], 2); ?></td>
            <td><?php echo $item['qty']; ?></td>
            <td>₹<?php echo number_format($item['total'], 2); ?></td>
            <td>
                <a href="cart.php?remove=<?php echo $item['cart_id']; ?>" class="btn btn-remove">Remove</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="total">Total: ₹<?php echo number_format($total, 2); ?></div>

    <div class="checkout">
        <a href="checkout.php" class="btn">Proceed to Checkout</a>
    </div>

<?php else: ?>
    <p style="text-align:center;">Your cart is empty. <a href="shop.php">Go Shopping</a></p>
<?php endif; ?>

</body>
</html>
