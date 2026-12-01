
<?php
session_start();

if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit();
}

require_once "db.php";

$customerId = (int) $_SESSION["customer_id"];

// Add item to wishlist
if (isset($_GET["add"])) {

    $productId = (int) $_GET["add"];

    $check = $conn->prepare("SELECT id FROM products WHERE id = ?");
    $check->bind_param("i", $productId);
    $check->execute();

    $productExists = $check->get_result()->num_rows > 0;
    $check->close();

    if ($productExists) {
        $stmt = $conn->prepare(
            "INSERT IGNORE INTO wishlist (customer_id, product_id)
             VALUES (?, ?)"
        );

        $stmt->bind_param("ii", $customerId, $productId);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: wishlist.php");
    exit();
}

// Remove item from wishlist
if (isset($_GET["remove"])) {

    $productId = (int) $_GET["remove"];

    $stmt = $conn->prepare(
        "DELETE FROM wishlist
         WHERE customer_id = ? AND product_id = ?"
    );

    $stmt->bind_param("ii", $customerId, $productId);
    $stmt->execute();
    $stmt->close();

    header("Location: wishlist.php");
    exit();
}

// Get saved products directly from the database
$stmt = $conn->prepare(
    "SELECT products.id, products.name, products.price,
            products.image, products.description
     FROM wishlist
     INNER JOIN products
     ON wishlist.product_id = products.id
     WHERE wishlist.customer_id = ?
     ORDER BY wishlist.date_added DESC"
);

$stmt->bind_param("i", $customerId);
$stmt->execute();

$result = $stmt->get_result();

$savedItems = [];

while ($row = $result->fetch_assoc()) {
    $savedItems[] = $row;
}

$stmt->close();

function clean($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Wishlist | PRIVÉ</title>

    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: #080808;
            color: #f5f0e6;
            font-family: Arial, sans-serif;
        }

        .wishlist-container {
            max-width: 1100px;
            margin: 70px auto;
            padding: 25px;
        }

        .wishlist-container h1 {
            color: #d6b66b;
            font-size: 38px;
            margin-bottom: 10px;
        }

        .wishlist-subtitle {
            color: #aaa;
            margin-bottom: 35px;
        }

        .wishlist-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .wishlist-card {
            background: #151515;
            border: 1px solid #383027;
            overflow: hidden;
        }

        .wishlist-card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
        }

        .wishlist-info {
            padding: 22px;
        }

        .wishlist-card h3 {
            color: #d6b66b;
            margin-bottom: 15px;
        }

        .wishlist-price {
            color: #eee;
            margin-bottom: 20px;
        }

        .wishlist-card a {
            display: inline-block;
            margin: 5px 10px 5px 0;
            color: #d6b66b;
            text-decoration: none;
        }

        .wishlist-card a:hover {
            color: white;
        }

        .empty-wishlist {
            color: #aaa;
            background: #151515;
            padding: 30px;
            border: 1px solid #383027;
        }

        .back-link {
            display: inline-block;
            margin-top: 30px;
            color: #d6b66b;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="wishlist-container">

    <h1>MY WISHLIST</h1>

    <p class="wishlist-subtitle">
        Your collection of saved luxury experiences and items.
    </p>

    <?php if (count($savedItems) > 0): ?>

        <div class="wishlist-grid">

            <?php foreach ($savedItems as $product): ?>

                <div class="wishlist-card">

                    <img
                        src="<?php echo clean($product["image"]); ?>"
                        alt="<?php echo clean($product["name"]); ?>"
                    >

                    <div class="wishlist-info">

                        <h3><?php echo clean($product["name"]); ?></h3>

                        <p class="wishlist-price">
                            <?php echo clean($product["price"]); ?>
                        </p>

                        <a href="details.php?id=<?php echo (int)$product["id"]; ?>">
                            VIEW DETAILS
                        </a>

                        <a href="wishlist.php?remove=<?php echo (int)$product["id"]; ?>">
                            REMOVE
                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="empty-wishlist">
            <h3>Your wishlist is empty.</h3>
            <p>Browse our collections and save the items you love.</p>
        </div>

    <?php endif; ?>

    <a href="listings.php" class="back-link">
        ← EXPLORE COLLECTIONS
    </a>

</div>

</body>
</html>