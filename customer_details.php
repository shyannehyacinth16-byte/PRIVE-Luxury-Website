
<?php
session_start();

if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
    header("Location: admin_login.php");
    exit();
}

require_once "db.php";

$customerId = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

// Get customer information
$stmt = $conn->prepare(
    "SELECT id, full_name, email FROM customers WHERE id = ?"
);

$stmt->bind_param("i", $customerId);
$stmt->execute();

$customerResult = $stmt->get_result();
$customer = $customerResult->fetch_assoc();

$stmt->close();

if (!$customer) {
    die("Customer not found. <a href='manage_customers.php'>Go back</a>");
}

// Get customer's bookings
$bookingStmt = $conn->prepare(
    "SELECT * FROM bookings WHERE customer_id = ? ORDER BY booking_date_created DESC"
);

$bookingStmt->bind_param("i", $customerId);
$bookingStmt->execute();

$bookings = $bookingStmt->get_result();

// Get customer's enquiries using their email
$enquiryStmt = $conn->prepare(
    "SELECT * FROM enquiries WHERE email = ? ORDER BY enquiry_date DESC"
);

$enquiryStmt->bind_param("s", $customer["email"]);
$enquiryStmt->execute();

$enquiries = $enquiryStmt->get_result();

function clean($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Details | PRIVÉ</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #080808;
            color: #f5f0e6;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
        }

        h1, h2 {
            color: #d6b66b;
            letter-spacing: 2px;
        }

        .customer-card {
            background: #151515;
            border: 1px solid #80663d;
            padding: 25px;
            margin-bottom: 35px;
        }

        .customer-card p {
            color: #ddd;
            line-height: 1.8;
        }

        .table-container {
            overflow-x: auto;
            margin-bottom: 40px;
        }

        table {
            width: 100%;
            min-width: 750px;
            border-collapse: collapse;
            background: #151515;
        }

        th {
            background: #c9a45c;
            color: #080808;
            padding: 14px;
            text-align: left;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #333;
            color: #ddd;
        }

        .empty {
            background: #151515;
            padding: 20px;
            color: #aaa;
        }

        .back-button {
            display: inline-block;
            padding: 12px 20px;
            background: #d6b66b;
            color: #111;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>CUSTOMER DETAILS</h1>

    <div class="customer-card">

        <h2><?php echo clean($customer["full_name"]); ?></h2>

        <p>
            <strong>Customer ID:</strong>
            <?php echo clean($customer["id"]); ?>
        </p>

        <p>
            <strong>Email Address:</strong>
            <?php echo clean($customer["email"]); ?>
        </p>

    </div>

    <!-- BOOKING HISTORY -->

    <h2>BOOKING HISTORY</h2>

    <div class="table-container">

        <?php if ($bookings->num_rows > 0): ?>

            <table>
                <tr>
                    <th>Item</th>
                    <th>Booking Date</th>
                    <th>Guests</th>
                    <th>Status</th>
                    <th>Date Submitted</th>
                </tr>

                <?php while ($booking = $bookings->fetch_assoc()): ?>

                    <tr>
                        <td><?php echo clean($booking["product_name"]); ?></td>
                        <td><?php echo clean($booking["booking_date"]); ?></td>
                        <td><?php echo clean($booking["number_of_guests"]); ?></td>
                        <td><?php echo clean($booking["status"]); ?></td>
                        <td><?php echo clean($booking["booking_date_created"]); ?></td>
                    </tr>

                <?php endwhile; ?>

            </table>

        <?php else: ?>

            <div class="empty">
                This customer has not made any bookings yet.
            </div>

        <?php endif; ?>

    </div>

    <!-- ENQUIRY HISTORY -->

    <h2>ENQUIRY HISTORY</h2>

    <div class="table-container">

        <?php if ($enquiries->num_rows > 0): ?>

            <table>
                <tr>
                    <th>Item</th>
                    <th>Phone</th>
                    <th>Preferred Date</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Date Received</th>
                </tr>

                <?php while ($enquiry = $enquiries->fetch_assoc()): ?>

                    <tr>
                        <td><?php echo clean($enquiry["product_name"]); ?></td>
                        <td><?php echo clean($enquiry["phone"]); ?></td>
                        <td><?php echo clean($enquiry["preferred_date"]); ?></td>
                        <td><?php echo nl2br(clean($enquiry["message"])); ?></td>
                        <td><?php echo clean($enquiry["status"]); ?></td>
                        <td><?php echo clean($enquiry["enquiry_date"]); ?></td>
                    </tr>

                <?php endwhile; ?>

            </table>

        <?php else: ?>

            <div class="empty">
                This customer has not submitted any enquiries yet.
            </div>

        <?php endif; ?>

    </div>

    <a href="manage_customers.php" class="back-button">
        ← BACK TO CUSTOMERS
    </a>

</div>

</body>
</html>