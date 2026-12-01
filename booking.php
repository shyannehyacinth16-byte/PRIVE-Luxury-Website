
<?php
session_start();

if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit();
}

require_once "db.php";

// Get all listings from the database
$products = [];

$result = $conn->query("SELECT id, name FROM products ORDER BY id ASC");

while ($row = $result->fetch_assoc()) {
    $products[$row["id"]] = $row["name"];
}

$productId = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $productId = (int) $_POST["product_id"];
    $bookingDate = $_POST["booking_date"];
    $guests = (int) $_POST["guests"];
    $requests = trim($_POST["special_requests"]);

    if (!isset($products[$productId])) {
        $message = "Please select a valid item.";

    } elseif (empty($bookingDate) || $bookingDate < date("Y-m-d")) {
        $message = "Please select a valid future date.";

    } elseif ($guests < 1 || $guests > 100) {
        $message = "Please enter a number of guests between 1 and 100.";

    } else {

        $customerId = $_SESSION["customer_id"];
        $customerName = $_SESSION["customer_name"];
        $email = $_SESSION["customer_email"];
        $productName = $products[$productId];

        $stmt = $conn->prepare(
            "INSERT INTO bookings
            (customer_id, customer_name, email, product_id,
            product_name, booking_date, number_of_guests, special_requests)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ississis",
            $customerId,
            $customerName,
            $email,
            $productId,
            $productName,
            $bookingDate,
            $guests,
            $requests
        );

        if ($stmt->execute()) {
            header("Location: account.php?booking=success");
            exit();
        } else {
            $message = "Something went wrong. Please try again.";
        }

        $stmt->close();
    }
}

// Check that the selected item still exists
if ($productId && !isset($products[$productId])) {
    $productId = 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Request a Booking | PRIVÉ</title>

    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: #080808;
            color: #f5f0e6;
            font-family: Arial, sans-serif;
        }

        .booking-container {
            max-width: 650px;
            margin: 65px auto;
            padding: 35px;
            background: #151515;
            border: 1px solid #9b804c;
        }

        .booking-container h1 {
            color: #d6b66b;
            text-align: center;
            margin-bottom: 12px;
            letter-spacing: 3px;
        }

        .booking-container > p {
            color: #aaa;
            text-align: center;
            margin-bottom: 30px;
        }

        .booking-container label {
            display: block;
            margin: 18px 0 8px;
            color: #d6b66b;
        }

        .booking-container input,
        .booking-container select,
        .booking-container textarea {
            width: 100%;
            padding: 13px;
            background: #080808;
            border: 1px solid #51442d;
            color: white;
            box-sizing: border-box;
        }

        .booking-container textarea {
            min-height: 110px;
            resize: vertical;
        }

        .booking-container button {
            width: 100%;
            padding: 15px;
            margin-top: 25px;
            background: #d6b66b;
            border: none;
            color: #111;
            font-weight: bold;
            letter-spacing: 2px;
            cursor: pointer;
        }

        .booking-container button:hover {
            background: #f0d596;
        }

        .booking-message {
            color: #ff9999;
            text-align: center;
            margin-bottom: 15px;
        }

        .booking-back {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #d6b66b;
            text-decoration: none;
        }
    </style>
</head>

<body>

<header class="header">
    <a href="index.php" class="logo">PRIVÉ<span>.</span></a>

    <nav>
        <a href="index.php">Home</a>
        <a href="listings.php">Collections</a>
        <a href="account.php">My Account</a>
    </nav>
</header>

<div class="booking-container">

    <h1>REQUEST A BOOKING</h1>

    <p>Begin your next exclusive experience with PRIVÉ.</p>

    <?php if ($message): ?>
        <div class="booking-message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="booking.php">

        <label>Select Item or Experience</label>

        <select name="product_id" required>

            <option value="">Choose an item</option>

            <?php foreach ($products as $id => $name): ?>

                <option
                    value="<?php echo $id; ?>"
                    <?php echo ($productId === $id) ? "selected" : ""; ?>
                >
                    <?php echo htmlspecialchars($name); ?>
                </option>

            <?php endforeach; ?>

        </select>

        <label>Preferred Booking Date</label>

        <input
            type="date"
            name="booking_date"
            min="<?php echo date('Y-m-d'); ?>"
            required
        >

        <label>Number of Guests</label>

        <input
            type="number"
            name="guests"
            min="1"
            max="100"
            value="1"
            required
        >

        <label>Special Requests</label>

        <textarea
            name="special_requests"
            placeholder="Tell us about any special arrangements..."
        ></textarea>

        <button type="submit">SUBMIT BOOKING REQUEST</button>

    </form>

    <a href="listings.php" class="booking-back">
        ← BACK TO COLLECTIONS
    </a>

</div>

</body>
</html>