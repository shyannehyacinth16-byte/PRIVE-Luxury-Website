
<?php
session_start();
require_once "db.php";

// Get the selected product
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$product) {
    die("Invalid listing. <a href='listings.php'>Return to collections</a>");
}

$success = false;
$error = "";

// Submit enquiry
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $date = trim($_POST["date"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if ($name === "" || $email === "" || $phone === "" || $date === "") {
        $error = "Please complete all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif ($date < date("Y-m-d")) {
        $error = "Please select today or a future date.";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO enquiries
            (customer_name, email, phone, product_name, preferred_date, message)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssssss",
            $name,
            $email,
            $phone,
            $product["name"],
            $date,
            $message
        );

        if ($stmt->execute()) {
            $success = true;
        } else {
            $error = "Something went wrong. Please try again.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Private Enquiry | PRIVÉ</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .enquiry-container {
            max-width: 750px;
            margin: 60px auto;
            padding: 35px;
            background: #171717;
            border: 1px solid #393327;
        }

        .enquiry-heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .enquiry-heading h1 {
            color: #d6b875;
            letter-spacing: 4px;
            font-size: 32px;
        }

        .enquiry-heading p {
            color: #aaa;
            margin-top: 12px;
        }

        .selected-product {
            padding: 20px;
            margin-bottom: 25px;
            border: 1px solid #d6b875;
            color: #d6b875;
        }

        .selected-product h3 {
            color: white;
            margin-bottom: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #d6b875;
            margin-bottom: 8px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 13px;
            background: #101010;
            border: 1px solid #444;
            color: white;
            font-size: 15px;
            box-sizing: border-box;
        }

        .form-group textarea {
            height: 120px;
            resize: vertical;
        }

        .submit-enquiry {
            width: 100%;
            padding: 15px;
            background: #d6b875;
            color: #111;
            border: none;
            font-weight: bold;
            letter-spacing: 2px;
            cursor: pointer;
        }

        .submit-enquiry:hover {
            background: #f0d99d;
        }

        .success-message {
            background: #173d27;
            color: #a7e5b9;
            padding: 20px;
            margin-bottom: 20px;
        }

        .error-message {
            background: #4a2020;
            color: #ffb5b5;
            padding: 18px;
            margin-bottom: 20px;
        }

        .back-link {
            display: inline-block;
            color: #d6b875;
            margin: 25px 7%;
            text-decoration: none;
        }

        @media(max-width: 600px) {
            .enquiry-container {
                margin: 25px 15px;
                padding: 20px;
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
        <a href="index.php#about">About</a>
    </nav>
</header>

<a href="details.php?id=<?php echo $id; ?>" class="back-link">
    ← BACK TO DETAILS
</a>

<div class="enquiry-container">

    <div class="enquiry-heading">
        <h1>PRIVATE ENQUIRY</h1>
        <p>Tell us how we can assist with your luxury experience.</p>
    </div>

    <div class="selected-product">
        <h3><?php echo htmlspecialchars($product["name"]); ?></h3>
        <strong><?php echo htmlspecialchars($product["price"]); ?></strong>
    </div>

    <?php if ($success): ?>

        <div class="success-message">
            <h3>Thank you for your enquiry!</h3>
            <p>Your enquiry has been successfully saved.</p>
            <p>Our team will review your request.</p>
        </div>

        <a href="listings.php" class="submit-enquiry"
           style="display:block;text-align:center;text-decoration:none;box-sizing:border-box;">
            RETURN TO COLLECTIONS
        </a>

    <?php else: ?>

        <?php if ($error !== ""): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="name"
                       placeholder="Enter your full name" required>
            </div>

            <div class="form-group">
                <label>Email Address *</label>
                <input type="email" name="email"
                       placeholder="Enter your email address" required>
            </div>

            <div class="form-group">
                <label>Phone Number *</label>
                <input type="tel" name="phone"
                       placeholder="Enter your phone number" required>
            </div>

            <div class="form-group">
                <label>Preferred Date *</label>
                <input type="date" name="date"
                       min="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="form-group">
                <label>Additional Message</label>
                <textarea name="message"
                          placeholder="Tell us about any special requests..."></textarea>
            </div>

            <button type="submit" class="submit-enquiry">
                SUBMIT ENQUIRY
            </button>

        </form>

    <?php endif; ?>

</div>

<footer>
    <p>© 2026 PRIVÉ. THE ART OF LIVING LUXURIOUSLY.</p>
</footer>

</body>
</html>