<?php
include('database.php'); // include your DB connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    // Insert into database
    $query = "INSERT INTO contact_us (name, email, phone, message) 
              VALUES ('$name', '$email', '$phone', '$message')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('✅ Message sent successfully!'); window.location='contact.php';</script>";
    } else {
        echo "<script>alert('❌ Failed to send message. Please try again.'); window.location='contact.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | ChocoBytes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header -->
    <header>
        <div class="logo">
            Choc <img src="donut.jpg" alt="donut" class="donut"> bytes
        </div>
        <nav>
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="contact.php" class="active">Contact</a></li>
                <li><a href="cart.php" class="cart-link">🛒</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <!-- Contact Section -->
    <section class="contact">
        <h2>Get in Touch</h2>
        <p>We’d love to hear from you! Reach out for custom orders, feedback, or just to say hello.</p>

        <div class="contact-container">
            <!-- Contact Info -->
            <div class="contact-info">
                <h3>Contact Details</h3>
                <p><b>📍 Address:</b> ChocoBytes Bakery, Baroda, India</p>
                <p><b>☎️ Phone:</b> Nazifa: +91 70435 32405</p>
                <p><b>☎️ Phone:</b> Mishkaat: +91 63526 43207</p>
                <p><b>📧 Email:</b> hello@chocobytes.com</p>
            </div>

            <!-- Contact Form -->
            <div class="contact-form">
                <h3>Send Us a Message</h3>
                <form action="" method="POST">
                    <input type="text" name="name" placeholder="Your Name" required>
                    <input type="email" name="email" placeholder="Your Email" required>
                    <input type="text" name="phone" placeholder="Your Phone (optional)">
                    <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
                    <button type="submit">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; <?php echo date("Y"); ?> ChocoBytes | All Rights Reserved</p>
    </footer>

</body>
</html>
