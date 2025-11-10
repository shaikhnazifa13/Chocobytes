<?php
session_start();
include 'database.php';

// ✅ Redirect if not logged in
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['id'];
$user_name = $_SESSION['name'];
$user_email = $_SESSION['email'];
$user_phone = $_SESSION['phone'];
$user_address = $_SESSION['address'];

// ✅ Update user info
if (isset($_POST['update_info'])) {
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $update = $conn->prepare("UPDATE users SET phone=?, address=? WHERE id=?");
    $update->bind_param("ssi", $phone, $address, $user_id);

    if ($update->execute()) {
        $_SESSION['phone'] = $phone;
        $_SESSION['address'] = $address;
        $msg = "✅ Details updated successfully!";
    } else {
        $msg = "⚠️ Update failed. Try again.";
    }
    $update->close();
}

// 🛒 Fetch cart items for this user
$sql = "SELECT product_name, price, qty, total FROM cart WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$cart_items = [];
$total = 0;
while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $total += $row['total'];
}
$stmt->close();

if (empty($cart_items)) {
    header("Location: shop.php");
    exit;
}

// ✅ Handle order placement
if (isset($_POST['place_order'])) {
    $payment_method = $_POST['payment'];

    // collect order details
    $item_names = [];
    $total_qty = 0;
    foreach ($cart_items as $item) {
        $item_names[] = $item['product_name'];
        $total_qty += $item['qty'];
    }
    $item_names_str = implode(", ", $item_names);

    // Insert order into 'orders' table
    $insert = $conn->prepare("INSERT INTO orders (user_id, items, total_qty, total_price, payment_method) VALUES (?, ?, ?, ?, ?)");
    $insert->bind_param("issds", $user_id, $item_names_str, $total_qty, $total, $payment_method);
    $insert->execute();
    $insert->close();

    // Clear cart
    $clear = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $clear->bind_param("i", $user_id);
    $clear->execute();
    $clear->close();

    $success_message = "🎉 Order placed successfully! Thank you for shopping with ChocoBytes.";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout | ChocoBytes</title>
    <style>
        body {font-family:'Poppins',sans-serif;background:#fff5f7;margin:0;padding:0;}
        header {display:flex;justify-content:space-between;align-items:center;padding:15px 50px;background:#fff;border-bottom:2px solid #f8d1dc;}
        .logo {font-size:32px;font-weight:bold;color:#c94f7c;display:flex;align-items:center;}
        .logo img.donut {width:30px;height:30px;margin:0 2px;}
        nav ul {display:flex;list-style:none;gap:20px;margin:0;padding:0;}
        nav ul li a {text-decoration:none;color:#333;font-weight:500;}
        nav ul li a:hover {color:#c94f7c;}
        h2 {text-align:center;color:#d35400;margin-top:30px;}
        .checkout-container {width:80%;margin:30px auto;display:flex;gap:40px;justify-content:center;flex-wrap:wrap;}
        .order-summary,.checkout-form {background:#fff;border:1px solid #f8d1dc;border-radius:10px;padding:25px;width:400px;box-shadow:0 2px 6px rgba(0,0,0,0.05);}
        .order-summary table {width:100%;border-collapse:collapse;}
        .order-summary th,.order-summary td {text-align:left;padding:8px;border-bottom:1px solid #f3d6dc;}
        .order-summary th {color:#c94f7c;}
        .total {font-weight:bold;color:#c94f7c;}
        .checkout-form label {display:block;margin-top:10px;font-weight:500;}
        .checkout-form input,.checkout-form select {width:100%;padding:8px;margin-top:5px;border-radius:6px;border:1px solid #f3d6dc;font-size:14px;}
        .btn {display:inline-block;margin-top:15px;padding:10px 20px;background:#c94f7c;color:white;border:none;border-radius:6px;cursor:pointer;font-size:16px;}
        .btn:hover {background:#a83e68;}
        .success {text-align:center;color:#27ae60;font-weight:bold;margin-top:20px;font-size:16px;}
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
        </ul>
    </nav>
</header>

<h2>🧾 Checkout</h2>

<?php if (!empty($success_message)): ?>
    <div class="success"><?php echo $success_message; ?></div>
<?php else: ?>
<div class="checkout-container">
    <div class="order-summary">
        <h3>Order Summary</h3>
        <table>
            <tr><th>Item</th><th>Qty</th><th>Price (₹)</th></tr>
            <?php foreach ($cart_items as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                    <td><?php echo $item['qty']; ?></td>
                    <td>₹<?php echo number_format($item['total'], 2); ?></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="2" class="total">Total</td>
                <td class="total">₹<?php echo number_format($total, 2); ?></td>
            </tr>
        </table>
    </div>

    <div class="checkout-form">
        <h3>Billing Details</h3>
        <form method="POST">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($user_id); ?>">

            <label>Full Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($user_name); ?>" readonly>

            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user_email); ?>" readonly>

            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($user_phone); ?>" required>

            <label>Address</label>
            <textarea name="address" required><?php echo htmlspecialchars($user_address); ?></textarea>

            <button type="submit" name="update_info" class="btn">Update Info</button>
            <?php if (!empty($msg)) echo "<p class='success'>$msg</p>"; ?>
        </form>

        <form method="POST">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($user_id); ?>">
            <input type="hidden" name="name" value="<?php echo htmlspecialchars($user_name); ?>">
            <input type="hidden" name="email" value="<?php echo htmlspecialchars($user_email); ?>">
            <input type="hidden" name="phone" value="<?php echo htmlspecialchars($user_phone); ?>">
            <textarea name="address" style="display:none;"><?php echo htmlspecialchars($user_address); ?></textarea>

            <label>Payment Method</label>
            <select name="payment" required>
                <option value="">-- Select Payment Method --</option>
                <option>Cash on Delivery</option>
                <option>UPI</option>
                <option>Credit/Debit Card</option>
            </select>

            <button type="submit" name="place_order" class="btn">Place Order</button>
        </form>
    </div>
</div>
<?php endif; ?>

</body>
</html>
