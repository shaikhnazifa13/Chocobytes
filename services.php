<?php
// services.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services | ChocoBytes</title>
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
                <li><a href="services.php" class="active">Services</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="cart.php" class="cart-link">🛒</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <!-- Services Section -->
    <section class="services">
        <div class="overlay"></div>
        <div class="services-content">
            <h2>Our Services</h2>
            <div class="service-list">
                <div class="service">
                    <h3>🎂 Custom Cakes</h3>
                    <p>Order personalized cakes for birthdays, weddings, and special occasions.</p>
                </div>
                <div class="service">
                    <h3>🚚 Online Ordering & Delivery</h3>
                    <p>Get fresh treats delivered right to your doorstep.</p>
                </div>
                <div class="service">
                    <h3>🍪 Event Catering</h3>
                    <p>Make your events sweeter with our cupcakes, cookies, and desserts.</p>
                </div>
                <div class="service">
                    <h3>🎁 Gift Hampers</h3>
                    <p>Surprise your loved ones with sweet hampers and festive boxes.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; <?php echo date("Y"); ?> chocobytes | All Rights Reserved</p>
    </footer>
    

</body>
</html>
