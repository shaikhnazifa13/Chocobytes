<?php
// Sample products array (you can later fetch from DB)
$products = [
    ["name" => "Unicorn Cookie", "price" => "200/-", "img" => "cookies.jpg"],
    ["name" => "Pink Donuts", "price" => "150/-", "img" => "donuts.jpg"],
    ["name" => "Cream Puffs", "price" => "1 for Rs.30/-", "img" => "puffs.jpg"],
    ["name" => "Heart Cake", "price" => "750/- per kg", "img" => "heartcake.jpg"]
];
?>
<?php
session_start();
if (!isset($_SESSION['name'])) {
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CHOCOBYTES</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header -->
    <header>
    <div class="logo">Choc<img src="donut.jpg" alt="donut" class="donut">bytes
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
    <!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <!-- <h2>Welcome, <?php echo $_SESSION['name']; ?> 🎉</h2> -->
        <h1>What are you craving for today?</h1>
        <p><b>
            At Chocobytes, we offer a wide range of products, both sweet and savoury.  
            Our offerings include indulgent cakes and desserts, puffs and many more.
        </b></p>
    </div>
</section>


    <!-- Products -->
    <section class="products">
        <h2>Shop Our Customer's Favorites</h2>
        <div class="product-list">
            <?php foreach($products as $p): ?>
                <div class="product-card">
                    <img src="<?php echo $p['img']; ?>" alt="<?php echo $p['name']; ?>"onclick="window.location.href='shop.php'">
                    <h3><?php echo $p['name']; ?></h3>
                    <p><?php echo $p['price']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Mission -->
    <section class="mission">
        <h2>Our Mission</h2>
        <p>
            We aim to bring sweetness and joy into your life with our freshly baked treats.
            Quality, love, and creativity are at the heart of everything we do.
        </p>
        <button onclick="window.location.href='contact.php'">Contact Us</button>
    </section>

    <!-- Reviews -->
    <section class="reviews">
        <h2>Customer Reviews</h2>
        <div class="review-list">
            <div class="review">
                <p>"Absolutely love this bakery! The cupcakes are so moist and flavorful, and the donuts are just perfect. Every time I visit, I leave with a big smile. Highly recommend to anyone with a sweet tooth!"</p>
            </div>
            <div class="review">
                <p>"Chocobytes never disappoints! I tried their cookies and cream cake, and it was heavenly. Fresh ingredients, beautiful presentation, and amazing taste. Definitely my go-to place for celebrations."</p>
                
            </div>
            <div class="review">
                <p>"The muffins are a morning delight! Fresh, fluffy, and bursting with flavor. Paired with a cup of coffee, they make the perfect start to the day. Highly recommend!"</p>
           
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; <?php echo date("Y"); ?> chocobytes | All Rights Reserved</p>
    </footer>

</body>
</html>
