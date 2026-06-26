<?php
require_once __DIR__ . "/includes/auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$product_id = (int) ($_POST["product_id"] ?? 0);
$quantity = max(1, (int) ($_POST["quantity"] ?? 1));
$return_url = $_POST["return_url"] ?? "index.php#products";

// Keep redirects inside this project only.
if (strpos($return_url, "http://") === 0 || strpos($return_url, "https://") === 0) {
    $return_url = "index.php#products";
}

$stmt = mysqli_prepare($conn, "SELECT stock_quantity, status FROM products WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$product = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$product || $product["status"] !== "Available" || (int) $product["stock_quantity"] <= 0) {
    $_SESSION["cart_error"] = "Product is not available.";
    header("Location: " . $return_url);
    exit;
}

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

$current_quantity = $_SESSION["cart"][$product_id] ?? 0;
$new_quantity = min($current_quantity + $quantity, (int) $product["stock_quantity"]);
$_SESSION["cart"][$product_id] = $new_quantity;
$_SESSION["cart_success"] = "Product added to cart.";

header("Location: " . $return_url);
exit;
?>
