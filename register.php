
<?php
require_once "db.php";

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirm_password"];

    if ($name == "" || $email == "" || $password == "") {
        $message = "Please complete all required fields.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $messageType = "error";

    } elseif (strlen($password) < 8) {
        $message = "Your password must be at least 8 characters.";
        $messageType = "error";

    } elseif ($password !== $confirmPassword) {
        $message = "Your passwords do not match.";
        $messageType = "error";

    } else {

        $check = $conn->prepare("SELECT id FROM customers WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "An account with this email already exists.";
            $messageType = "error";

        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO customers (full_name, email, password) VALUES (?, ?, ?)"
            );

            $stmt->bind_param("sss", $name, $email, $hashedPassword);

            if ($stmt->execute()) {
                $message = "Your account has been created successfully! You can now log in.";
                $messageType = "success";
            } else {
                $message = "Something went wrong. Please try again.";
                $messageType = "error";
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PRIVÉ | Create Account</title>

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
            max-width: 450px;
            margin: 60px auto;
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
            font-size: 18px;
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
            margin-top: 18px;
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
            outline: none;
        }

        input:focus {
            border-color: #d4af70;
        }

        button {
            width: 100%;
            padding: 15px;
            margin-top: 25px;
            background: #c9a45c;
            border: none;
            color: #000;
            font-weight: bold;
            letter-spacing: 2px;
            cursor: pointer;
        }

        .message {
            padding: 12px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 13px;
        }

        .success {
            background: #18351f;
            color: #9ee0a9;
        }

        .error {
            background: #421b1b;
            color: #ffaaaa;
        }

        .login {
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

    <h2>CREATE YOUR ACCOUNT</h2>

    <p class="description">
        Join PRIVÉ and explore a world of luxury.
    </p>

    <?php if ($message != ""): ?>
        <div class="message <?php echo $messageType; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="register.php">

        <label>Full Name</label>
        <input type="text" name="full_name"
               placeholder="Enter your full name" required>

        <label>Email Address</label>
        <input type="email" name="email"
               placeholder="Enter your email" required>

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Minimum 8 characters" required>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password"
               placeholder="Enter your password again" required>

        <button type="submit">CREATE ACCOUNT</button>

    </form>

    <p class="login">
        Already have an account?
        <a href="login.php">Log In</a>
    </p>

    <a class="back" href="index.php">← Back to Home</a>

</div>

</body>
</html>