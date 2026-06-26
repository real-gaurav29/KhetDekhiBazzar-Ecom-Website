<?php
require_once __DIR__ . "/includes/auth_check.php";

$pidx = $_GET["pidx"] ?? "";
$order_id = 0;

if ($pidx !== "") {
    $stmt = mysqli_prepare($conn, "SELECT orders.id FROM orders INNER JOIN customers ON orders.customer_id = customers.id WHERE orders.khalti_pidx = ? AND customers.email = ? AND orders.payment_method = 'Khalti'");
    mysqli_stmt_bind_param($stmt, "ss", $pidx, $_SESSION["user_email"]);
    mysqli_stmt_execute($stmt);
    $order = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($order) {
        $order_id = (int) $order["id"];
        $stmt = mysqli_prepare($conn, "UPDATE orders SET payment_status = 'Failed' WHERE id = ? AND payment_status = 'Pending'");
        mysqli_stmt_bind_param($stmt, "i", $order_id);
        mysqli_stmt_execute($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khalti Payment Failed - KhetDekhiBazaar</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/auth.css">
</head>
<body>
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main class="auth-page">
    <section class="auth-card">
        <h1>Payment Not Completed</h1>
        <p class="muted">Your Khalti payment was cancelled, failed, or left pending. Your cart is still available if you want to try again.</p>
        <a class="button-link" href="checkout.php">Try Again</a>
        <?php if ($order_id): ?><a class="plain-link" href="order-details.php?id=<?php echo $order_id; ?>">View Order</a><?php endif; ?>
    </section>
</main>
</body>
</html>
