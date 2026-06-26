<?php
require_once __DIR__ . "/includes/auth.php";

$id = (int) ($_GET["id"] ?? 0);
$stmt = mysqli_prepare($conn, "SELECT products.*, categories.name AS category_name FROM products LEFT JOIN categories ON products.category_id = categories.id WHERE products.id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$product = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$product) {
    header("Location: index.php");
    exit;
}

$cart_success = $_SESSION["cart_success"] ?? "";
$cart_error = $_SESSION["cart_error"] ?? "";
unset($_SESSION["cart_success"], $_SESSION["cart_error"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product["name"]); ?> - KhetDekhiBazaar</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/auth.css">
</head>
<body>
<?php include __DIR__ . "/includes/navbar.php"; ?>
<?php if ($cart_success): ?><p class="floating-message success"><?php echo htmlspecialchars($cart_success); ?> <a href="cart.php">View Cart</a></p><?php endif; ?>
<?php if ($cart_error): ?><p class="floating-message error"><?php echo htmlspecialchars($cart_error); ?></p><?php endif; ?>
<main class="shop-page">
    <section class="product-detail">
        <img src="<?php echo htmlspecialchars($product["image"] ?: "images/apple.jpg"); ?>" alt="<?php echo htmlspecialchars($product["name"]); ?>">
        <div>
            <p class="muted"><?php echo htmlspecialchars($product["category_name"]); ?></p>
            <h1><?php echo htmlspecialchars($product["name"]); ?></h1>
            <p><?php echo htmlspecialchars($product["description"]); ?></p>
            <h2>Rs. <?php echo number_format($product["price"], 2); ?>/<?php echo htmlspecialchars($product["unit_type"]); ?></h2>
            <p class="stock-text">Stock: <?php echo $product["stock_quantity"]; ?> <?php echo htmlspecialchars($product["unit_type"]); ?></p>

            <?php if ($product["status"] === "Available" && (int) $product["stock_quantity"] > 0): ?>
                <form method="post" action="cart-add.php" class="detail-cart-form">
                    <input type="hidden" name="product_id" value="<?php echo $product["id"]; ?>">
                    <input type="hidden" name="return_url" value="product-details.php?id=<?php echo $product["id"]; ?>">
                    <label>Quantity</label>
                    <input type="number" name="quantity" value="1" min="1" max="<?php echo $product["stock_quantity"]; ?>">
                    <button type="submit">Add To Cart</button>
                </form>
            <?php else: ?>
                <p class="alert error">This product is currently out of stock.</p>
            <?php endif; ?>
        </div>
    </section>
</main>
<script src="assets/auth.js"></script>
</body>
</html>
