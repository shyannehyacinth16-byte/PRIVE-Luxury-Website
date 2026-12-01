<?php
session_start();

$adminPassword = "Welcome123!";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST["password"] === $adminPassword) {
        $_SESSION["admin_logged_in"] = true;
        header("Location: admin.php");
        exit();
    } else {
        $error = "Incorrect password. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PRIVÉ Admin Login</title>
    <style>
        body {
            background: #080808;
            color: white;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-box {
            background: #151515;
            padding: 40px;
            width: 320px;
            text-align: center;
            border: 1px solid #c9a45c;
        }

        h2 {
            color: #d4af70;
            letter-spacing: 4px;
        }

        input {
            width: 90%;
            padding: 12px;
            margin: 15px 0;
        }

        button {
            background: #c9a45c;
            border: none;
            padding: 12px 25px;
            cursor: pointer;
            font-weight: bold;
        }

        p {
            color: #ff7777;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>PRIVÉ</h2>
    <h3>ADMIN LOGIN</h3>

    <?php if ($error != ""): ?>
        <p><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="password" name="password"
               placeholder="Enter admin password" required>
        <br>
        <button type="submit">LOGIN</button>
    </form>
</div>

</body>
</html>