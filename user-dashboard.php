<?php
require_once __DIR__ . "/includes/auth_check.php";

$user_email = $_SESSION["user_email"];
$stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total_orders FROM orders INNER JOIN customers ON orders.customer_id = customers.id WHERE customers.email = ?");
mysqli_stmt_bind_param($stmt, "s", $user_email);
mysqli_stmt_execute($stmt);
$stats = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$stmt = mysqli_prepare($conn, "SELECT orders.* FROM orders INNER JOIN customers ON orders.customer_id = customers.id WHERE customers.email = ? ORDER BY orders.id DESC LIMIT 5");
mysqli_stmt_bind_param($stmt, "s", $user_email);
mysqli_stmt_execute($stmt);
$orders = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - KhetDekhiBazaar</title>
    <link rel="stylesheet" href="assets/auth.css">
</head>
<body>
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main class="page-wrap">
    <div class="page-title">
        <h1>Hello, <?php echo htmlspecialchars($_SESSION["user_name"]); ?></h1>
        <p class="muted">View your account, recent orders, and fresh grocery activity.</p>
    </div>

    <section class="dashboard-grid">
        <div class="info-card">
            <span class="stat"><?php echo $stats["total_orders"]; ?></span>
            <p>Total Orders</p>
        </div>
        <div class="info-card">
            <span class="stat">Fresh</span>
            <p>Grocery Account</p>
        </div>
    </section>

    <section class="panel">
        <h2>Recent Orders</h2>
        <table>
            <tr><th>Order</th><th>Total</th><th>Status</th><th>Date</th><th>Action</th></tr>
            <?php if (mysqli_num_rows($orders) === 0): ?>
                <tr><td colspan="5">No orders yet.</td></tr>
            <?php endif; ?>
            <?php while ($order = mysqli_fetch_assoc($orders)): ?>
                <tr>
                    <td>#<?php echo $order["id"]; ?></td>
                    <td>Rs. <?php echo number_format($order["total_amount"], 2); ?></td>
                    <td><?php echo htmlspecialchars($order["status"]); ?></td>
                    <td><?php echo $order["created_at"]; ?></td>
                    <td><a class="plain-link" href="order-details.php?id=<?php echo $order["id"]; ?>">View</a></td>
                </tr>
            <?php endwhile; ?>
        </table>
        <a class="button-link inline-action" href="my-orders.php">View All Orders</a>
    </section>
</main>
<script src="assets/auth.js"></script>
</body>
</html>
