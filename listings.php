
<?php
session_start();

require_once "db.php";

// Get all luxury listings from the database
$result = $conn->query("SELECT * FROM products ORDER BY id ASC");

if (!$result) {
    die("Unable to load listings: " . $conn->error);
}

$products = [];

while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Collections | PRIVÉ</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .listing-page {
            padding: 65px 7%;
        }

        .listing-heading {
            text-align: center;
            margin-bottom: 40px;
        }

        .listing-heading h1 {
            color: #d6b875;
            font-size: 42px;
            letter-spacing: 5px;
        }

        .listing-heading p {
            color: #aaa;
            margin-top: 12px;
        }

        .filter-buttons {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 40px;
        }

        .filter-buttons button {
            background: transparent;
            color: #d6b875;
            border: 1px solid #d6b875;
            padding: 11px 22px;
            cursor: pointer;
            letter-spacing: 1px;
        }

        .filter-buttons button:hover,
        .filter-buttons button.active {
            background: #d6b875;
            color: #111;
        }

        .listing-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .listing-card {
            background: #171717;
            border: 1px solid #333;
            overflow: hidden;
            transition: 0.3s;
        }

        .listing-card:hover {
            transform: translateY(-7px);
            border-color: #d6b875;
        }

        .listing-card img {
            width: 100%;
            height: 230px;
            object-fit: cover;
        }

        .listing-info {
            padding: 22px;
        }

        .listing-info h2 {
            color: #fff;
            font-size: 20px;
            margin-bottom: 12px;
        }

        .listing-info p {
            color: #aaa;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .listing-price {
            color: #d6b875;
            font-size: 19px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        .listing-button {
            display: inline-block;
            padding: 11px 20px;
            border: 1px solid #d6b875;
            color: #d6b875;
            text-decoration: none;
            letter-spacing: 1px;
            font-size: 12px;
            margin: 4px 5px 4px 0;
        }

        .listing-button:hover {
            background: #d6b875;
            color: #111;
        }

        .wishlist-button {
            border-color: #aaa;
            color: #eee;
        }

        .wishlist-button:hover {
            background: #d6b875;
            border-color: #d6b875;
            color: #111;
        }

        .empty-listings {
            text-align: center;
            color: #aaa;
            padding: 50px 20px;
            grid-column: 1 / -1;
        }

        @media (max-width: 900px) {
            .listing-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .listing-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <a href="index.php" class="logo">PRIVÉ<span>.</span></a>

    <nav>
        <a href="index.php">Home</a>
        <a href="listings.php">Collections</a>
        <a href="wishlist.php">My Wishlist</a>
        <a href="index.php#about">About</a>
    </nav>
</header>

<main class="listing-page">

    <div class="listing-heading">
        <h1>THE COLLECTION</h1>
        <p>Discover a world of exceptional luxury.</p>
    </div>

    <div class="filter-buttons">
        <button class="active" onclick="filterProducts('all', this)">All Collections</button>
        <button onclick="filterProducts('cars', this)">Cars</button>
        <button onclick="filterProducts('villas', this)">Villas</button>
        <button onclick="filterProducts('yachts', this)">Yachts</button>
        <button onclick="filterProducts('jets', this)">Jets</button>
        <button onclick="filterProducts('designer', this)">Designer</button>
        <button onclick="filterProducts('experiences', this)">Experiences</button>
    </div>

    <div class="listing-grid">

        <?php if (count($products) > 0): ?>

            <?php foreach ($products as $product): ?>

                <div class="listing-card"
                     data-category="<?php echo htmlspecialchars($product['category']); ?>">

                    <img
                        src="<?php echo htmlspecialchars($product['image']); ?>"
                        alt="<?php echo htmlspecialchars($product['name']); ?>"
                    >

                    <div class="listing-info">

                        <h2>
                            <?php echo htmlspecialchars($product['name']); ?>
                        </h2>

                        <p>
                            <?php echo htmlspecialchars($product['description']); ?>
                        </p>

                        <div class="listing-price">
                            <?php echo htmlspecialchars($product['price']); ?>
                        </div>

                        <a
                            href="details.php?id=<?php echo (int)$product['id']; ?>"
                            class="listing-button"
                        >
                            VIEW DETAILS
                        </a>

                        <a
                            href="<?php echo isset($_SESSION['customer_id']) ? 'wishlist.php?add=' . (int)$product['id'] : 'login.php'; ?>"
                            class="listing-button wishlist-button"
                        >
                            ♡ SAVE TO WISHLIST
                        </a>

                    </div>
                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="empty-listings">
                <h2>No listings available yet.</h2>
            </div>

        <?php endif; ?>

    </div>

</main>

<footer>
    <p>© 2026 PRIVÉ. THE ART OF LIVING LUXURIOUSLY.</p>
</footer>

<script>
function filterProducts(category, button) {

    const cards = document.querySelectorAll('.listing-card');
    const buttons = document.querySelectorAll('.filter-buttons button');

    buttons.forEach(btn => btn.classList.remove('active'));

    button.classList.add('active');

    cards.forEach(card => {

        if (category === 'all' || card.dataset.category === category) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }

    });
}
</script>

</body>
</html>