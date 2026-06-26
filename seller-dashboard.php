<?php
require_once __DIR__ . "/includes/auth.php";
require_seller();

$errors = [];
$success = "";
$seller_id = (int) $_SESSION["user_id"];
$flash_messages = get_flash_messages();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = clean_input($_POST["name"] ?? "");
    $category_id = (int) ($_POST["category_id"] ?? 0);
    $price = parse_positive_decimal($_POST["price"] ?? "");
    $stock_quantity = parse_non_negative_int($_POST["stock_quantity"] ?? "");
    $unit_type = clean_input($_POST["unit_type"] ?? "kg");
    $description = clean_input($_POST["description"] ?? "");
    $allowed_units = ["kg", "piece", "dozen", "bundle"];

    if ($name === "") {
        $errors[] = "Product name is required.";
    }

    if ($category_id <= 0) {
        $errors[] = "Please choose a category.";
    }

    if ($price === null) {
        $errors[] = "Price must be a valid number greater than zero.";
    }

    if ($stock_quantity === null || $stock_quantity <= 0) {
        $errors[] = "Stock quantity must be a whole number greater than zero.";
    }

    if (!in_array($unit_type, $allowed_units, true)) {
        $errors[] = "Please choose a valid unit type.";
    }

    if (!$errors) {
        $upload_error = null;
        $image_path = upload_public_product_image($_FILES["image"] ?? null, $upload_error);

        if ($upload_error) {
            $errors[] = $upload_error;
        }
    }

    if (!$errors) {
        $status = "Available";

        $stmt = mysqli_prepare($conn, "INSERT INTO products (seller_id, name, category_id, price, stock_quantity, unit_type, status, description, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "isidissss", $seller_id, $name, $category_id, $price, $stock_quantity, $unit_type, $status, $description, $image_path);

        if (mysqli_stmt_execute($stmt)) {
            set_flash("success", "Product published successfully and is now live.");
            header("Location: seller-products.php");
            exit;
        } else {
            $errors[] = "Product could not be saved. Please try again.";
        }
    }
}

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");

$stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total_products FROM products WHERE seller_id = ?");
mysqli_stmt_bind_param($stmt, "i", $seller_id);
mysqli_stmt_execute($stmt);
$stats = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Dashboard - KhetDekhiBazaar</title>
    <link rel="stylesheet" href="assets/auth.css">
</head>
<body>
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main class="page-wrap">
    <div class="page-title">
        <h1>Seller Dashboard</h1>
        <p class="muted">Add fresh products and keep track of the listings you have published.</p>
    </div>

    <?php foreach ($flash_messages as $message): ?><p class="alert <?php echo htmlspecialchars($message["type"]); ?>" data-toast><?php echo htmlspecialchars($message["message"]); ?></p><?php endforeach; ?>
    <?php if ($success): ?><p class="alert success" data-toast><?php echo $success; ?></p><?php endif; ?>
    <?php foreach ($errors as $error): ?><p class="alert error" data-toast><?php echo $error; ?></p><?php endforeach; ?>

    <section class="seller-layout">
        <div class="panel">
            <h2>Add Product</h2>
            <form method="post" enctype="multipart/form-data" data-validate-product>
                <label>Product Name</label>
                <input name="name" required>

                <label>Category</label>
                <select name="category_id" required>
                    <option value="">Select category</option>
                    <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?php echo $cat["id"]; ?>"><?php echo htmlspecialchars($cat["name"]); ?></option>
                    <?php endwhile; ?>
                </select>

                <label>Price</label>
                <input type="number" step="0.01" min="0.01" name="price" required>

                <label>Stock Quantity</label>
                <input type="number" min="1" name="stock_quantity" required>

                <label>Unit Type</label>
                <select name="unit_type">
                    <?php foreach (["kg", "piece", "dozen", "bundle"] as $unit): ?>
                        <option value="<?php echo $unit; ?>"><?php echo ucfirst($unit); ?></option>
                    <?php endforeach; ?>
                </select>

                <label>Description</label>
                <textarea name="description"></textarea>

                <label>Product Image</label>
                <input type="file" name="image" accept="image/*">

                <button type="submit">Publish Product</button>
            </form>
        </div>

        <div class="panel">
            <h2>Product Management</h2>
            <span class="stat"><?php echo (int) $stats["total_products"]; ?></span>
            <p class="muted">Products uploaded from your seller account.</p>
            <a class="button-link inline-action" href="seller-products.php">View My Products</a>
        </div>
    </section>
</main>
<script src="assets/auth.js"></script>
</body>
</html>
