
<?php
session_start();
require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT id, full_name, email, password FROM customers WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $customer = $result->fetch_assoc();

        if (password_verify($password, $customer["password"])) {

            session_regenerate_id(true);

            $_SESSION["customer_id"] = $customer["id"];
            $_SESSION["customer_name"] = $customer["full_name"];
            $_SESSION["customer_email"] = $customer["email"];

            header("Location: account.php");
            exit();

        } else {
            $message = "Incorrect email or password.";
        }

    } else {
        $message = "Incorrect email or password.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PRIVÉ | Customer Login</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #090909;
            color: #f5f0e8;
            font-family: Arial, sans-serif;
        }

        .container {
            width: 90%;
            max-width: 430px;
            margin: 80px auto;
            padding: 40px;
            background: #151515;
            border: 1px solid #80663d;
        }

        .logo {
            text-align: center;
            color: #d4af70;
            letter-spacing: 7px;
            font-size: 30px;
        }

        h2 {
            text-align: center;
            font-size: 19px;
            letter-spacing: 3px;
            margin-top: 35px;
        }

        .description {
            text-align: center;
            color: #aaa;
            font-size: 14px;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin-top: 20px;
            margin-bottom: 8px;
            color: #d4af70;
            font-size: 13px;
        }

        input {
            width: 100%;
            padding: 13px;
            background: #222;
            border: 1px solid #444;
            color: white;
        }

        input:focus {
            outline: none;
            border-color: #d4af70;
        }

        button {
            width: 100%;
            padding: 15px;
            margin-top: 28px;
            background: #c9a45c;
            border: none;
            color: #000;
            font-weight: bold;
            letter-spacing: 2px;
            cursor: pointer;
        }

        .message {
            background: #421b1b;
            color: #ffaaaa;
            padding: 12px;
            text-align: center;
            font-size: 13px;
        }

        .register {
            text-align: center;
            margin-top: 25px;
            color: #aaa;
            font-size: 13px;
        }

        a {
            color: #d4af70;
            text-decoration: none;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #aaa;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="logo">PRIVÉ</div>

    <h2>WELCOME BACK</h2>

    <p class="description">
        Log in to your PRIVÉ account.
    </p>

    <?php if ($message != ""): ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="login.php">

        <label>Email Address</label>
        <input type="email" name="email"
               placeholder="Enter your email" required>

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Enter your password" required>

        <button type="submit">LOG IN</button>

    </form>

    <p class="register">
        Don't have an account?
        <a href="register.php">Create Account</a>
    </p>

    <a class="back" href="index.php">← Back to Home</a>

</div>

</body>
</html>