<?php
require_once __DIR__ . "/includes/auth_check.php";
$order_id = (int) ($_GET["id"] ?? 0);

$stmt = mysqli_prepare($conn, "SELECT orders.id, orders.payment_method, orders.payment_status FROM orders INNER JOIN customers ON orders.customer_id = customers.id WHERE orders.id = ? AND customers.email = ?");
mysqli_stmt_bind_param($stmt, "is", $order_id, $_SESSION["user_email"]);
mysqli_stmt_execute($stmt);
$order = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$order) {
    header("Location: my-orders.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Placed - KhetDekhiBazaar</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/auth.css">
</head>
<body>
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main class="auth-page">
    <section class="auth-card success-card">
        <h1>Order Placed</h1>
        <p class="muted">Thank you. Your order has been sent to the admin team.</p>
        <p class="order-number">Order #<?php echo $order_id; ?></p>
        <p class="muted">Payment: <?php echo htmlspecialchars($order["payment_method"]); ?> - <?php echo htmlspecialchars($order["payment_status"]); ?></p>
        <a class="button-link" href="order-details.php?id=<?php echo $order_id; ?>">View Order</a>
        <a class="plain-link" href="index.php#products">Continue Shopping</a>
    </section>
</main>
<script src="assets/auth.js"></script>
</body>
</html>
