
<?php
session_start();

if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
    header("Location: admin_login.php");
    exit();
}

require_once "db.php";

function clean($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

// Delete customer
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_customer"])) {
    $id = (int) $_POST["customer_id"];

    $stmt = $conn->prepare("DELETE FROM customers WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: manage_customers.php");
    exit();
}

// Get customers
$result = $conn->query("SELECT * FROM customers ORDER BY id DESC");

// Get total customers
$countResult = $conn->query("SELECT COUNT(*) AS total FROM customers");
$countData = $countResult->fetch_assoc();
$totalCustomers = $countData["total"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customers | PRIVÉ</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #080808;
            color: #f5f0e8;
            font-family: Arial, sans-serif;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        h1 {
            color: #d4af70;
        }

        .top-links {
            margin-bottom: 25px;
        }

        .top-links a {
            color: #d4af70;
            text-decoration: none;
            margin-right: 20px;
        }

        .summary {
            background: #171717;
            border: 1px solid #b8955b;
            padding: 20px;
            margin-bottom: 25px;
            border-radius: 8px;
        }

        .summary h2 {
            color: #d4af70;
            margin: 0 0 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #171717;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #333;
        }

        th {
            color: #d4af70;
        }

        .view-button {
            display: inline-block;
            background: #d4af70;
            color: #080808;
            padding: 9px 13px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            font-size: 12px;
            margin-right: 5px;
        }

        .delete-button {
            background: #8b2525;
            color: white;
            padding: 9px 13px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }

        .empty {
            padding: 20px;
            color: #aaa;
        }

        @media (max-width: 700px) {
            body {
                padding: 15px;
            }

            table {
                font-size: 12px;
            }

            th, td {
                padding: 9px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="top-links">
        <a href="admin.php">ADMIN DASHBOARD</a>
        <a href="manage_listings.php">MANAGE LISTINGS</a>
        <a href="admin_logout.php">LOG OUT</a>
    </div>

    <h1>Manage Customers</h1>
    <p>View and manage registered PRIVÉ customers.</p>

    <div class="summary">
        <h2><?php echo $totalCustomers; ?></h2>
        <p>Total Registered Customers</p>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Customer Name</th>
            <th>Email Address</th>
            <th>Actions</th>
        </tr>

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($customer = $result->fetch_assoc()): ?>

                <tr>
                    <td><?php echo (int) $customer["id"]; ?></td>

                    <td><?php echo clean($customer["full_name"]); ?></td>

                    <td><?php echo clean($customer["email"]); ?></td>

                    <td>
                        <a class="view-button"
                           href="customer_details.php?id=<?php echo (int) $customer["id"]; ?>">
                            VIEW DETAILS
                        </a>

                        <form method="POST" style="display:inline;"
                              onsubmit="return confirm('Are you sure you want to delete this customer?');">

                            <input type="hidden" name="customer_id"
                                   value="<?php echo (int) $customer["id"]; ?>">

                            <button type="submit" name="delete_customer"
                                    class="delete-button">
                                DELETE
                            </button>
                        </form>
                    </td>
                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="4" class="empty">No customers have registered yet.</td>
            </tr>

        <?php endif; ?>

    </table>

</div>

</body>
</html>