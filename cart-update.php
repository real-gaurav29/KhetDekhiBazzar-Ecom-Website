<?php
require_once __DIR__ . "/includes/auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cart.php");
    exit;
}

$product_id = (int) ($_POST["product_id"] ?? 0);
$quantity = (int) ($_POST["quantity"] ?? 1);

if (!isset($_SESSION["cart"][$product_id])) {
    header("Location: cart.php");
    exit;
}

if ($quantity <= 0) {
    unset($_SESSION["cart"][$product_id]);
} else {
    $stmt = mysqli_prepare($conn, "SELECT stock_quantity FROM products WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "i", $product_id);
    mysqli_stmt_execute($stmt);
    $product = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    $_SESSION["cart"][$product_id] = min($quantity, (int) $product["stock_quantity"]);
}

header("Location: cart.php");
exit;
?>
