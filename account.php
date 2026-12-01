
<?php
session_start();

if (!isset($_SESSION["customer_id"])) {
    header("Location: login.php");
    exit();
}

require_once "db.php";

$customerId = $_SESSION["customer_id"];
$customerName = $_SESSION["customer_name"];
$customerEmail = $_SESSION["customer_email"];

// Get customer enquiries
$stmt = $conn->prepare(
    "SELECT * FROM enquiries WHERE email = ? ORDER BY enquiry_date DESC"
);
$stmt->bind_param("s", $customerEmail);
$stmt->execute();
$enquiries = $stmt->get_result();
$enquiryCount = $enquiries->num_rows;

// Get wishlist count
$wishlistStmt = $conn->prepare(
    "SELECT COUNT(*) AS total FROM wishlist WHERE customer_id = ?"
);
$wishlistStmt->bind_param("i", $customerId);
$wishlistStmt->execute();
$wishlistCount = $wishlistStmt->get_result()->fetch_assoc()["total"];
$wishlistStmt->close();

// Get customer bookings
$bookingStmt = $conn->prepare(
    "SELECT * FROM bookings WHERE customer_id = ? ORDER BY booking_date_created DESC"
);
$bookingStmt->bind_param("i", $customerId);
$bookingStmt->execute();
$bookings = $bookingStmt->get_result();
$bookingCount = $bookings->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Account | PRIVÉ</title>

    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: #080808;
            color: #f5f0e6;
            font-family: Arial, sans-serif;
        }

        .account-container {
            max-width: 1150px;
            margin: 60px auto;
            padding: 25px;
        }

        .welcome-section {
            background: linear-gradient(120deg, #191714, #080808);
            border: 1px solid #9b804c;
            padding: 45px;
            margin-bottom: 30px;
        }

        .welcome-section h1 {
            color: #d6b66b;
            font-size: 34px;
            margin-bottom: 12px;
        }

        .welcome-section p {
            color: #aaa;
            line-height: 1.7;
        }

        .account-email {
            color: #d6b66b !important;
            margin-top: 10px;
        }

        .account-options {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }

        .option-card {
            background: #151515;
            border: 1px solid #383027;
            padding: 28px;
        }

        .option-card h3 {
            color: #d6b66b;
            margin-bottom: 12px;
        }

        .option-card p {
            color: #aaa;
            margin-bottom: 20px;
        }

        .option-card a {
            display: inline-block;
            color: #d6b66b;
            text-decoration: none;
            border: 1px solid #d6b66b;
            padding: 10px 18px;
        }

        .option-card a:hover {
            background: #d6b66b;
            color: #111;
        }

        .section-heading {
            color: #d6b66b;
            font-size: 25px;
            margin: 40px 0 20px;
        }

        .enquiry-card,
        .booking-card {
            background: #151515;
            border: 1px solid #383027;
            padding: 25px;
            margin-bottom: 15px;
        }

        .enquiry-card h3,
        .booking-card h3 {
            color: #d6b66b;
            margin-bottom: 12px;
        }

        .enquiry-card p,
        .booking-card p {
            color: #bbb;
            line-height: 1.8;
        }

        .status {
            display: inline-block;
            margin-top: 12px;
            padding: 7px 13px;
            background: #29251b;
            color: #d6b66b;
            font-size: 12px;
        }

        .empty-message {
            background: #151515;
            border: 1px solid #383027;
            padding: 25px;
            color: #aaa;
        }

        .account-footer {
            margin-top: 45px;
            padding: 25px 0;
            border-top: 1px solid #383027;
            text-align: center;
        }

        .account-footer a {
            color: #d6b66b;
            text-decoration: none;
            margin: 0 12px;
        }

        @media (max-width: 800px) {
            .account-options {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 650px) {
            .welcome-section {
                padding: 25px;
            }

            .welcome-section h1 {
                font-size: 27px;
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
        <a href="wishlist.php">Wishlist</a>
        <a href="logout.php">Log Out</a>
    </nav>
</header>

<main class="account-container">

    <section class="welcome-section">

        <h1>
            WELCOME, <?php echo htmlspecialchars(strtoupper($customerName)); ?>
        </h1>

        <p>
            Welcome to your personal PRIVÉ account.
            Manage your saved collections, bookings and enquiries.
        </p>

        <p class="account-email">
            <?php echo htmlspecialchars($customerEmail); ?>
        </p>

    </section>

    <div class="account-options">

        <div class="option-card">
            <h3>MY WISHLIST</h3>
            <p>You have <strong><?php echo $wishlistCount; ?></strong> saved item(s).</p>
            <a href="wishlist.php">VIEW WISHLIST</a>
        </div>

        <div class="option-card">
            <h3>MY ENQUIRIES</h3>
            <p>You have <strong><?php echo $enquiryCount; ?></strong> enquiry/enquiries.</p>
            <a href="#enquiries">VIEW ENQUIRIES</a>
        </div>

        <div class="option-card">
            <h3>MY BOOKINGS</h3>
            <p>You have <strong><?php echo $bookingCount; ?></strong> booking request(s).</p>
            <a href="#bookings">VIEW BOOKINGS</a>
        </div>

    </div>

    <h2 class="section-heading" id="bookings">MY BOOKINGS</h2>

    <?php if ($bookingCount > 0): ?>

        <?php while ($booking = $bookings->fetch_assoc()): ?>

            <div class="booking-card">

                <h3>
                    <?php echo htmlspecialchars($booking["product_name"]); ?>
                </h3>

                <p>
                    <strong>Booking Date:</strong>
                    <?php echo htmlspecialchars($booking["booking_date"]); ?>
                </p>

                <p>
                    <strong>Number of Guests:</strong>
                    <?php echo htmlspecialchars($booking["number_of_guests"]); ?>
                </p>

                <p>
                    <strong>Special Requests:</strong>
                    <?php echo htmlspecialchars($booking["special_requests"] ?: "None"); ?>
                </p>

                <span class="status">
                    STATUS: <?php echo htmlspecialchars($booking["status"]); ?>
                </span>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="empty-message">
            You have not made any booking requests yet.
        </div>

    <?php endif; ?>

    <h2 class="section-heading" id="enquiries">MY ENQUIRY HISTORY</h2>

    <?php if ($enquiryCount > 0): ?>

        <?php while ($enquiry = $enquiries->fetch_assoc()): ?>

            <div class="enquiry-card">

                <h3>
                    <?php echo htmlspecialchars($enquiry["product_name"]); ?>
                </h3>

                <p>
                    <strong>Enquiry Date:</strong>
                    <?php echo htmlspecialchars($enquiry["enquiry_date"]); ?>
                </p>

                <p>
                    <strong>Preferred Date:</strong>
                    <?php echo htmlspecialchars($enquiry["preferred_date"]); ?>
                </p>

                <p>
                    <strong>Message:</strong>
                    <?php echo htmlspecialchars($enquiry["message"]); ?>
                </p>

                <span class="status">
                    STATUS: <?php echo htmlspecialchars($enquiry["status"]); ?>
                </span>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="empty-message">
            You have not submitted any enquiries yet.
        </div>

    <?php endif; ?>

    <div class="account-footer">
        <a href="listings.php">EXPLORE COLLECTIONS</a>
        <a href="wishlist.php">MY WISHLIST</a>
        <a href="booking.php">MAKE A BOOKING</a>
        <a href="logout.php">LOG OUT</a>
    </div>

</main>

</body>
</html>