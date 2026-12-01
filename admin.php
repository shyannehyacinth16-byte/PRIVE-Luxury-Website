
<?php
session_start();

if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
    header("Location: admin_login.php");
    exit();
}

require_once "db.php";

// Update enquiry status
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_enquiry"])) {

    $id = (int) $_POST["enquiry_id"];
    $status = $_POST["status"];

    $allowedStatuses = ["Pending", "Approved", "Rejected"];

    if (in_array($status, $allowedStatuses)) {
        $stmt = $conn->prepare("UPDATE enquiries SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: admin.php");
    exit();
}

// Update booking status
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_booking"])) {

    $id = (int) $_POST["booking_id"];
    $status = $_POST["status"];

    $allowedStatuses = ["Pending", "Approved", "Rejected"];

    if (in_array($status, $allowedStatuses)) {
        $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: admin.php");
    exit();
}

// Get all enquiries
$result = $conn->query(
    "SELECT * FROM enquiries ORDER BY enquiry_date DESC"
);

$totalEnquiries = $result->num_rows;

// Get all bookings
$bookingResult = $conn->query(
    "SELECT * FROM bookings ORDER BY booking_date_created DESC"
);

$totalBookings = $bookingResult->num_rows;

// Get total listings
$productResult = $conn->query("SELECT COUNT(*) AS total FROM products");
$productData = $productResult->fetch_assoc();
$totalListings = $productData["total"];

// Get total customers
$customerResult = $conn->query("SELECT COUNT(*) AS total FROM customers");
$customerData = $customerResult->fetch_assoc();
$totalCustomers = $customerData["total"];

function clean($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PRIVÉ | Admin Dashboard</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #090909;
            color: #f5f0e8;
            font-family: Arial, sans-serif;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            border-bottom: 1px solid #8d7040;
            padding-bottom: 20px;
        }

        h1 {
            color: #d4af70;
            letter-spacing: 4px;
            margin: 0;
        }

        .subtitle {
            color: #aaa;
            margin-top: 10px;
        }

        .header-links {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .header-button {
            background: #c9a45c;
            color: #000;
            padding: 12px 18px;
            text-decoration: none;
            font-weight: bold;
        }

        .header-button:hover {
            background: #e5c783;
        }

        .summary-container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin: 30px 0;
        }

        .summary {
            background: #171717;
            border: 1px solid #705a35;
            padding: 25px;
            width: 220px;
        }

        .summary h2 {
            color: #d4af70;
            font-size: 35px;
            margin: 10px 0;
        }

        .summary p {
            color: #aaa;
        }

        h2.section-title {
            color: #d4af70;
            margin-top: 45px;
        }

        .table-container {
            overflow-x: auto;
            background: #151515;
            border: 1px solid #443820;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        th {
            background: #c9a45c;
            color: #080808;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #333;
            color: #ddd;
            vertical-align: top;
        }

        tr:hover {
            background: #202020;
        }

        select {
            padding: 9px;
            background: #222;
            color: white;
            border: 1px solid #c9a45c;
        }

        button {
            display: block;
            margin-top: 8px;
            padding: 9px 12px;
            background: #c9a45c;
            color: #000;
            border: none;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #e5c783;
        }

        .empty {
            padding: 30px;
            text-align: center;
            color: #aaa;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<header>
    <div>
        <h1>PRIVÉ</h1>
        <p class="subtitle">Administration Dashboard</p>
    </div>

    <div class="header-links">

        <a class="header-button" href="manage_listings.php">
            MANAGE LISTINGS
        </a>

        <a class="header-button" href="manage_customers.php">
            MANAGE CUSTOMERS
        </a>

        <a class="header-button" href="admin_logout.php">
            LOG OUT
        </a>

    </div>
</header>

<!-- Dashboard Summary -->

<div class="summary-container">

    <div class="summary">
        <p>TOTAL ENQUIRIES</p>
        <h2><?php echo $totalEnquiries; ?></h2>
    </div>

    <div class="summary">
        <p>TOTAL BOOKINGS</p>
        <h2><?php echo $totalBookings; ?></h2>
    </div>

    <div class="summary">
        <p>TOTAL LISTINGS</p>
        <h2><?php echo $totalListings; ?></h2>
    </div>

    <div class="summary">
        <p>TOTAL CUSTOMERS</p>
        <h2><?php echo $totalCustomers; ?></h2>
    </div>

</div>

<!-- CUSTOMER ENQUIRIES -->

<h2 class="section-title">Customer Enquiries</h2>

<div class="table-container">

    <?php if ($totalEnquiries > 0): ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Luxury Item</th>
                    <th>Preferred Date</th>
                    <th>Message</th>
                    <th>Date Received</th>
                    <th>Status</th>
                    <th>Update</th>
                </tr>
            </thead>

            <tbody>

                <?php while ($row = $result->fetch_assoc()): ?>

                    <tr>
                        <td><?php echo clean($row["id"]); ?></td>
                        <td><?php echo clean($row["customer_name"]); ?></td>
                        <td><?php echo clean($row["email"]); ?></td>
                        <td><?php echo clean($row["phone"]); ?></td>
                        <td><?php echo clean($row["product_name"]); ?></td>
                        <td><?php echo clean($row["preferred_date"]); ?></td>
                        <td><?php echo nl2br(clean($row["message"])); ?></td>
                        <td><?php echo clean($row["enquiry_date"]); ?></td>
                        <td><?php echo clean($row["status"]); ?></td>

                        <td>
                            <form method="POST" action="admin.php">

                                <input type="hidden" name="enquiry_id"
                                       value="<?php echo clean($row["id"]); ?>">

                                <select name="status">
                                    <option value="Pending" <?php if ($row["status"] == "Pending") echo "selected"; ?>>
                                        Pending
                                    </option>

                                    <option value="Approved" <?php if ($row["status"] == "Approved") echo "selected"; ?>>
                                        Approved
                                    </option>

                                    <option value="Rejected" <?php if ($row["status"] == "Rejected") echo "selected"; ?>>
                                        Rejected
                                    </option>
                                </select>

                                <button type="submit" name="update_enquiry">
                                    UPDATE
                                </button>

                            </form>
                        </td>
                    </tr>

                <?php endwhile; ?>

            </tbody>
        </table>

    <?php else: ?>

        <div class="empty">
            <h3>No enquiries have been submitted yet.</h3>
            <p>Customer enquiries will appear here.</p>
        </div>

    <?php endif; ?>

</div>

<!-- CUSTOMER BOOKINGS -->

<h2 class="section-title">Customer Bookings</h2>

<div class="table-container">

    <?php if ($totalBookings > 0): ?>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Luxury Item</th>
                    <th>Booking Date</th>
                    <th>Guests</th>
                    <th>Special Requests</th>
                    <th>Date Submitted</th>
                    <th>Status</th>
                    <th>Update</th>
                </tr>
            </thead>

            <tbody>

                <?php while ($row = $bookingResult->fetch_assoc()): ?>

                    <tr>
                        <td><?php echo clean($row["id"]); ?></td>
                        <td><?php echo clean($row["customer_name"]); ?></td>
                        <td><?php echo clean($row["email"]); ?></td>
                        <td><?php echo clean($row["product_name"]); ?></td>
                        <td><?php echo clean($row["booking_date"]); ?></td>
                        <td><?php echo clean($row["number_of_guests"]); ?></td>
                        <td><?php echo nl2br(clean($row["special_requests"])); ?></td>
                        <td><?php echo clean($row["booking_date_created"]); ?></td>
                        <td><?php echo clean($row["status"]); ?></td>

                        <td>
                            <form method="POST" action="admin.php">

                                <input type="hidden" name="booking_id"
                                       value="<?php echo clean($row["id"]); ?>">

                                <select name="status">
                                    <option value="Pending" <?php if ($row["status"] == "Pending") echo "selected"; ?>>
                                        Pending
                                    </option>

                                    <option value="Approved" <?php if ($row["status"] == "Approved") echo "selected"; ?>>
                                        Approved
                                    </option>

                                    <option value="Rejected" <?php if ($row["status"] == "Rejected") echo "selected"; ?>>
                                        Rejected
                                    </option>
                                </select>

                                <button type="submit" name="update_booking">
                                    UPDATE
                                </button>

                            </form>
                        </td>
                    </tr>

                <?php endwhile; ?>

            </tbody>
        </table>

    <?php else: ?>

        <div class="empty">
            <h3>No bookings have been submitted yet.</h3>
            <p>Customer bookings will appear here.</p>
        </div>

    <?php endif; ?>

</div>

</body>
</html>