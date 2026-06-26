<?php
require_once __DIR__ . "/includes/auth_check.php";

$order_id = (int) ($_GET["oid"] ?? 0);
$transaction_uuid = $_GET["uuid"] ?? "";

if ($order_id > 0 && $transaction_uuid !== "") {
    $stmt = mysqli_prepare($conn, "UPDATE orders INNER JOIN customers ON orders.customer_id = customers.id SET orders.payment_status = 'Failed' WHERE orders.id = ? AND orders.transaction_uuid = ? AND customers.email = ? AND orders.payment_method = 'eSewa' AND orders.payment_status = 'Pending'");
    mysqli_stmt_bind_param($stmt, "iss", $order_id, $transaction_uuid, $_SESSION["user_email"]);
    mysqli_stmt_execute($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed - KhetDekhiBazaar</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/auth.css">
</head>
<body>
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main class="auth-page">
    <section class="auth-card">
        <h1>Payment Not Completed</h1>
        <p class="muted">Your eSewa sandbox payment was cancelled, failed, or left pending. Your cart is still available if you want to try again.</p>
        <a class="button-link" href="checkout.php">Try Again</a>
        <?php if ($order_id): ?><a class="plain-link" href="order-details.php?id=<?php echo $order_id; ?>">View Order</a><?php endif; ?>
    </section>
</main>
</body>
</html>
