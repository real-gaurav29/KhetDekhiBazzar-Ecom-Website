<?php
require_once __DIR__ . "/includes/auth.php";
require_seller();

$seller_id = (int) $_SESSION["user_id"];
$errors = [];
$success = "";
$flash_messages = get_flash_messages();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $product_id = (int) ($_POST["product_id"] ?? 0);
    $price = parse_positive_decimal($_POST["price"] ?? "");
    $stock_quantity = parse_non_negative_int($_POST["stock_quantity"] ?? "");

    if ($product_id <= 0) {
        $errors[] = "Invalid product selected.";
    }

    if ($price === null) {
        $errors[] = "Price must be a valid number greater than zero.";
    }

    if ($stock_quantity === null) {
        $errors[] = "Quantity must be a whole number and cannot be negative.";
    }

    if (!$errors) {
        $stmt = mysqli_prepare($conn, "SELECT id, image FROM products WHERE id = ? AND seller_id = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "ii", $product_id, $seller_id);
        mysqli_stmt_execute($stmt);
        $product = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if (!$product) {
            $errors[] = "You can only edit products you uploaded.";
        } else {
            $upload_error = null;
            $image_path = upload_public_product_image($_FILES["image"] ?? null, $upload_error);

            if ($upload_error) {
                $errors[] = $upload_error;
            }
        }

        if (!$errors) {
            $status = $stock_quantity > 0 ? "Available" : "Out of Stock";

            if ($image_path) {
                $stmt = mysqli_prepare($conn, "UPDATE products SET price = ?, stock_quantity = ?, status = ?, image = ? WHERE id = ? AND seller_id = ?");
                mysqli_stmt_bind_param($stmt, "dissii", $price, $stock_quantity, $status, $image_path, $product_id, $seller_id);
            } else {
                $stmt = mysqli_prepare($conn, "UPDATE products SET price = ?, stock_quantity = ?, status = ? WHERE id = ? AND seller_id = ?");
                mysqli_stmt_bind_param($stmt, "disii", $price, $stock_quantity, $status, $product_id, $seller_id);
            }

            if (mysqli_stmt_execute($stmt)) {
                set_flash("success", "Product updated successfully.");
                header("Location: seller-products.php");
                exit;
            } else {
                $errors[] = "Product could not be updated. Please try again.";
            }
        }
    }
}

$stmt = mysqli_prepare($conn, "SELECT products.*, categories.name AS category_name FROM products LEFT JOIN categories ON products.category_id = categories.id WHERE products.seller_id = ? ORDER BY products.id DESC");
mysqli_stmt_bind_param($stmt, "i", $seller_id);
mysqli_stmt_execute($stmt);
$products = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Products - KhetDekhiBazaar</title>
    <link rel="stylesheet" href="assets/auth.css">
</head>
<body>
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main class="page-wrap">
    <div class="page-title">
        <h1>My Products</h1>
        <p class="muted">All products uploaded from your seller account.</p>
    </div>

    <?php foreach ($flash_messages as $message): ?><p class="alert <?php echo htmlspecialchars($message["type"]); ?>" data-toast><?php echo htmlspecialchars($message["message"]); ?></p><?php endforeach; ?>
    <?php if ($success): ?><p class="alert success" data-toast><?php echo $success; ?></p><?php endif; ?>
    <?php foreach ($errors as $error): ?><p class="alert error" data-toast><?php echo $error; ?></p><?php endforeach; ?>

    <section class="seller-products-grid">
        <?php if (mysqli_num_rows($products) === 0): ?>
            <div class="panel empty-panel">
                <h2>You haven't listed any products yet!</h2>
                <p class="muted">Click here to add your first product.</p>
                <a class="button-link" href="seller-dashboard.php">Add First Product</a>
            </div>
        <?php endif; ?>

        <?php if (mysqli_num_rows($products) > 0): ?>
            <?php while ($product = mysqli_fetch_assoc($products)): ?>
                <article class="product-manage-card">
                    <img class="product-manage-thumb" src="<?php echo htmlspecialchars($product["image"] ?: "images/apple.jpg"); ?>" alt="<?php echo htmlspecialchars($product["name"]); ?>">
                    <div class="product-manage-body">
                        <div class="product-manage-head">
                            <div>
                                <h2><?php echo htmlspecialchars($product["name"]); ?></h2>
                                <p><?php echo htmlspecialchars($product["category_name"] ?? "Uncategorized"); ?> | <?php echo htmlspecialchars($product["status"]); ?></p>
                            </div>
                            <span>Rs. <?php echo number_format($product["price"], 2); ?></span>
                        </div>

                        <form class="product-edit-form" method="post" enctype="multipart/form-data" data-validate-product>
                            <input type="hidden" name="product_id" value="<?php echo $product["id"]; ?>">

                            <div class="form-field">
                                <label>Price</label>
                                <input type="number" step="0.01" min="0.01" name="price" value="<?php echo htmlspecialchars($product["price"]); ?>" required>
                            </div>

                            <div class="form-field">
                                <label>Available Quantity</label>
                                <input type="number" min="0" name="stock_quantity" value="<?php echo (int) $product["stock_quantity"]; ?>" required>
                            </div>

                            <div class="form-field">
                                <label>Replace Image</label>
                                <input type="file" name="image" accept="image/*">
                            </div>

                            <button type="submit">Update Product</button>
                        </form>
                    </div>
                </article>
            <?php endwhile; ?>
        <?php endif; ?>
        <a class="button-link inline-action" href="seller-dashboard.php">Add Another Product</a>
    </section>
</main>
<script src="assets/auth.js"></script>
</body>
</html>
