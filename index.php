
<?php
session_start();
$isLoggedIn = isset($_SESSION["customer_id"]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRIVÉ | The Luxury Collection</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo">PRIVÉ<span>.</span></a>

    <nav>
        <a href="#home">Home</a>
        <a href="#collections">Collections</a>
        <a href="#featured">Featured</a>
        <a href="#about">About</a>
    </nav>

    <div style="display:flex; align-items:center; gap:15px; flex-wrap:wrap;">

        <?php if ($isLoggedIn): ?>

            <a href="account.php" class="nav-button">
                MY ACCOUNT
            </a>

            <a href="logout.php" style="color:#d4af70; text-decoration:none;">
                LOG OUT
            </a>

        <?php else: ?>

            <a href="login.php" style="color:#d4af70; text-decoration:none;">
                LOG IN
            </a>

            <a href="register.php" style="color:#d4af70; text-decoration:none;">
                SIGN UP
            </a>

        <?php endif; ?>

        <a href="listings.php" class="nav-button">EXPLORE</a>

    </div>
</header>

<section class="hero" id="home">
    <div class="hero-content">
        <p class="eyebrow">THE WORLD OF EXCLUSIVITY</p>
        <h1>THE ART OF<br><span>LIVING LUXURIOUSLY.</span></h1>
        <p class="hero-description">
            Discover a world where elegance meets extraordinary living.
            Explore exceptional cars, properties, yachts and exclusive experiences.
        </p>
        <a href="listings.php" class="gold-button">EXPLORE COLLECTIONS</a>
    </div>

    <div class="hero-bottom">
        <span>EST. 2026</span>
        <span>EXCLUSIVITY WITHOUT LIMITS</span>
    </div>
</section>

<section class="collections" id="collections">

    <div class="section-heading">
        <p class="eyebrow">EXPLORE THE EXTRAORDINARY</p>
        <h2>OUR COLLECTIONS</h2>
        <p>Everything exceptional, in one destination.</p>
    </div>

    <div class="category-grid">

        <a href="listings.php?category=cars" class="category-card">
            <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=800" alt="Luxury sports car">
            <div><h3>EXOTIC CARS</h3><span>DISCOVER MORE ↗</span></div>
        </a>

        <a href="listings.php?category=villas" class="category-card">
            <img src="https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=800" alt="Luxury villa">
            <div><h3>LUXURY VILLAS</h3><span>DISCOVER MORE ↗</span></div>
        </a>

        <a href="listings.php?category=yachts" class="category-card">
            <img src="https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?w=800" alt="Private yacht">
            <div><h3>PRIVATE YACHTS</h3><span>DISCOVER MORE ↗</span></div>
        </a>

        <a href="listings.php?category=jets" class="category-card">
            <img src="https://images.unsplash.com/photo-1540962351504-03099e0a754b?w=800" alt="Private jet">
            <div><h3>PRIVATE JETS</h3><span>DISCOVER MORE ↗</span></div>
        </a>

        <a href="listings.php?category=designer" class="category-card">
            <img src="https://images.unsplash.com/photo-1523170335258-f5ed11844a49?w=800" alt="Luxury watch">
            <div><h3>DESIGNER COLLECTIONS</h3><span>DISCOVER MORE ↗</span></div>
        </a>

        <a href="listings.php?category=experiences" class="category-card">
            <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=800" alt="Fine dining">
            <div><h3>EXCLUSIVE EXPERIENCES</h3><span>DISCOVER MORE ↗</span></div>
        </a>

    </div>
</section>

<section class="featured" id="featured">

    <div class="section-heading">
        <p class="eyebrow">HANDPICKED FOR YOU</p>
        <h2>THE EXCLUSIVE EDIT</h2>
        <p>A glimpse into extraordinary living.</p>
    </div>

    <div class="featured-grid">

        <div class="featured-item">
            <img src="https://images.unsplash.com/photo-1613977257363-707ba9348227?w=900" alt="Modern luxury estate">
            <p>PROPERTY COLLECTION</p>
            <h3>Exceptional Estates</h3>
        </div>

        <div class="featured-item">
            <img src="https://images.unsplash.com/photo-1511920170033-f8396924c348?w=900" alt="Elegant luxury lifestyle">
            <p>EXCLUSIVE LIVING</p>
            <h3>The Finer Details</h3>
        </div>

    </div>
</section>

<section class="about" id="about">

    <p class="eyebrow">WELCOME TO PRIVÉ</p>

    <h2>MORE THAN LUXURY.<br><span>IT'S A LIFESTYLE.</span></h2>

    <p>
        PRIVÉ brings the world's finest collections and experiences
        together in one destination. From extraordinary destinations
        to exceptional possessions, discover a different standard of living.
    </p>

    <a href="listings.php" class="gold-button">DISCOVER PRIVÉ</a>

</section>

<footer>

    <a href="#home" class="logo">PRIVÉ<span>.</span></a>

    <p>THE ART OF LIVING EXCLUSIVELY.</p>

    <p class="copyright">© 2026 PRIVÉ. ALL RIGHTS RESERVED.</p>

</footer>

<script src="script.js"></script>

</body>
</html>