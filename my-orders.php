<?php
require_once __DIR__ . "/includes/auth_check.php";

$email = $_SESSION["user_email"];
$stmt = mysqli_prepare($conn, "SELECT orders.* FROM orders INNER JOIN customers ON orders.customer_id = customers.id WHERE customers.email = ? ORDER BY orders.id DESC");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$orders = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - KhetDekhiBazaar</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/auth.css">
</head>
<body>
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main class="shop-page">
    <div class="page-title">
        <h1>My Orders</h1>
        <p class="muted">Track your fresh grocery orders.</p>
    </div>
    <section class="panel">
        <table>
            <tr><th>Order</th><th>Total</th><th>Order Status</th><th>Payment</th><th>Date</th><th>Action</th></tr>
            <?php if (mysqli_num_rows($orders) === 0): ?>
                <tr><td colspan="6">No orders yet.</td></tr>
            <?php endif; ?>
            <?php while ($order = mysqli_fetch_assoc($orders)): ?>
                <tr>
                    <td>#<?php echo $order["id"]; ?></td>
                    <td>Rs. <?php echo number_format($order["total_amount"], 2); ?></td>
                    <td><?php echo htmlspecialchars($order["status"]); ?></td>
                    <td><?php echo htmlspecialchars($order["payment_method"]); ?> - <?php echo htmlspecialchars($order["payment_status"]); ?></td>
                    <td><?php echo $order["created_at"]; ?></td>
                    <td><a class="plain-link" href="order-details.php?id=<?php echo $order["id"]; ?>">View</a></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </section>
</main>
<script src="assets/auth.js"></script>
</body>
</html>
