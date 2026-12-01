
<?php
session_start();

require_once "db.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$product = $result->fetch_assoc();

$stmt->close();

if (!$product) {
    die("Sorry, this luxury listing could not be found. <a href='listings.php'>Return to Collections</a>");
}

function clean($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo clean($product["name"]); ?> | PRIVÉ</title>

    <link rel="stylesheet" href="style.css">

    <style>
        .details-page {
            padding: 65px 7%;
        }

        .details-container {
            max-width: 1100px;
            margin: auto;
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 45px;
            align-items: center;
        }

        .details-image img {
            width: 100%;
            height: 480px;
            object-fit: cover;
        }

        .details-info h1 {
            color: #d6b875;
            font-size: 38px;
            margin-bottom: 20px;
        }

        .details-category {
            color: #aaa;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 20px;
        }

        .details-description {
            color: #ccc;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .details-price {
            color: #d6b875;
            font-size: 27px;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .details-button {
            display: inline-block;
            padding: 14px 25px;
            background: #d6b875;
            color: #111;
            text-decoration: none;
            letter-spacing: 1px;
            margin: 5px 5px 5px 0;
            font-weight: bold;
        }

        .details-button:hover {
            background: #f0d99f;
        }

        .back-link {
            display: inline-block;
            color: #d6b875;
            margin-bottom: 30px;
            text-decoration: none;
        }

        @media (max-width: 800px) {
            .details-container {
                grid-template-columns: 1fr;
            }

            .details-image img {
                height: 320px;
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
    </nav>
</header>

<main class="details-page">

    <a href="listings.php" class="back-link">← BACK TO COLLECTIONS</a>

    <div class="details-container">

        <div class="details-image">
            <img
                src="<?php echo clean($product["image"]); ?>"
                alt="<?php echo clean($product["name"]); ?>"
            >
        </div>

        <div class="details-info">

            <p class="details-category">
                <?php echo clean($product["category"]); ?>
            </p>

            <h1><?php echo clean($product["name"]); ?></h1>

            <p class="details-description">
                <?php echo clean($product["description"]); ?>
            </p>

            <div class="details-price">
                <?php echo clean($product["price"]); ?>
            </div>

            <a
                href="enquiry.php?id=<?php echo (int)$product["id"]; ?>"
                class="details-button"
            >
                SEND AN ENQUIRY
            </a>

            <a
                href="<?php echo isset($_SESSION["customer_id"]) ? "wishlist.php?add=" . (int)$product["id"] : "login.php"; ?>"
                class="details-button"
            >
                ♡ SAVE TO WISHLIST
            </a>

            <a
                href="<?php echo isset($_SESSION["customer_id"]) ? "booking.php?id=" . (int)$product["id"] : "login.php"; ?>"
                class="details-button"
            >
                REQUEST A BOOKING
            </a>

        </div>

    </div>

</main>

<footer>
    <p>© 2026 PRIVÉ. THE ART OF LIVING LUXURIOUSLY.</p>
</footer>

</body>
</html>