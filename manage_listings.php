
<?php
session_start();

if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
    header("Location: admin_login.php");
    exit();
}

require_once "db.php";

$message = "";

// Delete a listing
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_listing"])) {

    $id = (int) $_POST["product_id"];

    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: manage_listings.php?deleted=1");
    exit();
}

// Add or update a listing
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["save_listing"])) {

    $id = (int) ($_POST["product_id"] ?? 0);
    $name = trim($_POST["name"]);
    $category = $_POST["category"];
    $price = trim($_POST["price"]);
    $image = trim($_POST["image"]);
    $description = trim($_POST["description"]);

    $allowedCategories = [
        "cars", "villas", "yachts", "jets", "designer", "experiences"
    ];

    if (
        $name === "" ||
        $price === "" ||
        $image === "" ||
        $description === "" ||
        !in_array($category, $allowedCategories)
    ) {
        $message = "Please complete all fields correctly.";
    } else {

        if ($id > 0) {

            $stmt = $conn->prepare(
                "UPDATE products
                 SET name = ?, category = ?, price = ?, image = ?, description = ?
                 WHERE id = ?"
            );

            $stmt->bind_param(
                "sssssi",
                $name,
                $category,
                $price,
                $image,
                $description,
                $id
            );

            $stmt->execute();
            $stmt->close();

            header("Location: manage_listings.php?updated=1");
            exit();

        } else {

            $stmt = $conn->prepare(
                "INSERT INTO products (name, category, price, image, description)
                 VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssss",
                $name,
                $category,
                $price,
                $image,
                $description
            );

            $stmt->execute();
            $stmt->close();

            header("Location: manage_listings.php?added=1");
            exit();
        }
    }
}

// Get listing to edit
$editProduct = null;

if (isset($_GET["edit"])) {

    $id = (int) $_GET["edit"];

    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editProduct = $stmt->get_result()->fetch_assoc();

    $stmt->close();
}

// Get all listings
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");

function clean($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

if (isset($_GET["added"])) {
    $message = "New listing added successfully!";
} elseif (isset($_GET["updated"])) {
    $message = "Listing updated successfully!";
} elseif (isset($_GET["deleted"])) {
    $message = "Listing deleted successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Listings | PRIVÉ</title>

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

        .top-link {
            display: inline-block;
            background: #c9a45c;
            color: #000;
            padding: 12px 18px;
            text-decoration: none;
            font-weight: bold;
            margin: 4px;
        }

        .section-title {
            color: #d4af70;
            margin-top: 35px;
        }

        .message {
            background: #202018;
            border: 1px solid #c9a45c;
            color: #e6c783;
            padding: 15px;
            margin-top: 25px;
        }

        .form-container {
            background: #151515;
            border: 1px solid #705a35;
            padding: 25px;
            max-width: 750px;
            margin-top: 20px;
        }

        label {
            display: block;
            color: #d4af70;
            margin: 18px 0 8px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            background: #222;
            color: white;
            border: 1px solid #705a35;
            font-size: 15px;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        button {
            background: #c9a45c;
            color: #000;
            border: none;
            padding: 12px 20px;
            margin-top: 20px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover, .top-link:hover {
            background: #e5c783;
        }

        .cancel-link {
            color: #aaa;
            margin-left: 15px;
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
            min-width: 850px;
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
            vertical-align: middle;
        }

        td img {
            width: 90px;
            height: 65px;
            object-fit: cover;
        }

        .action-link {
            color: #d4af70;
            text-decoration: none;
            margin-right: 12px;
        }

        .delete-button {
            background: #8b2929;
            color: white;
            padding: 8px 12px;
            margin: 0;
        }

        .delete-button:hover {
            background: #b33b3b;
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
        <p class="subtitle">Manage Luxury Listings</p>
    </div>

    <div>
        <a href="admin.php" class="top-link">ADMIN DASHBOARD</a>
        <a href="admin_logout.php" class="top-link">LOG OUT</a>
    </div>
</header>

<?php if ($message !== ""): ?>
    <div class="message">
        <?php echo clean($message); ?>
    </div>
<?php endif; ?>

<h2 class="section-title">
    <?php echo $editProduct ? "Edit Listing" : "Add New Listing"; ?>
</h2>

<div class="form-container">

    <form method="POST" action="manage_listings.php">

        <input
            type="hidden"
            name="product_id"
            value="<?php echo clean($editProduct["id"] ?? "0"); ?>"
        >

        <label>Listing Name</label>
        <input
            type="text"
            name="name"
            required
            value="<?php echo clean($editProduct["name"] ?? ""); ?>"
            placeholder="Example: Lamborghini Urus"
        >

        <label>Category</label>
        <select name="category" required>
            <option value="">Choose a category</option>

            <?php
            $categories = [
                "cars" => "Cars",
                "villas" => "Villas",
                "yachts" => "Yachts",
                "jets" => "Jets",
                "designer" => "Designer",
                "experiences" => "Experiences"
            ];

            foreach ($categories as $value => $label):
            ?>

                <option
                    value="<?php echo $value; ?>"
                    <?php if (($editProduct["category"] ?? "") == $value) echo "selected"; ?>
                >
                    <?php echo $label; ?>
                </option>

            <?php endforeach; ?>

        </select>

        <label>Price</label>
        <input
            type="text"
            name="price"
            required
            value="<?php echo clean($editProduct["price"] ?? ""); ?>"
            placeholder="Example: XCD $500,000"
        >

        <label>Image URL</label>
        <input
            type="url"
            name="image"
            required
            value="<?php echo clean($editProduct["image"] ?? ""); ?>"
            placeholder="Paste the image URL here"
        >

        <label>Description</label>
        <textarea
            name="description"
            required
            placeholder="Write a description of the luxury item"
        ><?php echo clean($editProduct["description"] ?? ""); ?></textarea>

        <button type="submit" name="save_listing">
            <?php echo $editProduct ? "SAVE CHANGES" : "ADD LISTING"; ?>
        </button>

        <?php if ($editProduct): ?>
            <a href="manage_listings.php" class="cancel-link">Cancel</a>
        <?php endif; ?>

    </form>

</div>

<h2 class="section-title">All Luxury Listings</h2>

<div class="table-container">

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            <?php if ($result->num_rows > 0): ?>

                <?php while ($row = $result->fetch_assoc()): ?>

                    <tr>
                        <td><?php echo clean($row["id"]); ?></td>

                        <td>
                            <img
                                src="<?php echo clean($row["image"]); ?>"
                                alt="<?php echo clean($row["name"]); ?>"
                            >
                        </td>

                        <td><?php echo clean($row["name"]); ?></td>

                        <td><?php echo clean($row["category"]); ?></td>

                        <td><?php echo clean($row["price"]); ?></td>

                        <td>
                            <a
                                href="manage_listings.php?edit=<?php echo (int)$row["id"]; ?>"
                                class="action-link"
                            >
                                EDIT
                            </a>

                            <form
                                method="POST"
                                action="manage_listings.php"
                                onsubmit="return confirm('Are you sure you want to delete this listing?');"
                            >
                                <input
                                    type="hidden"
                                    name="product_id"
                                    value="<?php echo (int)$row["id"]; ?>"
                                >

                                <button
                                    type="submit"
                                    name="delete_listing"
                                    class="delete-button"
                                >
                                    DELETE
                                </button>
                            </form>
                        </td>
                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="6">No listings found.</td>
                </tr>

            <?php endif; ?>

        </tbody>
    </table>

</div>

</body>
</html>