<?php
$page_title = "Dashboard";
require_once __DIR__ . "/includes/config.php";
require_login();

$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM products"))["total"];
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders"))["total"];
$total_customers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM customers"))["total"];
$low_stock = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM products WHERE stock_quantity <= 5"))["total"];
$recent_orders = mysqli_query($conn, "SELECT orders.*, customers.name AS customer_name FROM orders LEFT JOIN customers ON orders.customer_id = customers.id ORDER BY orders.id DESC LIMIT 5");
$stock_alerts = mysqli_query($conn, "SELECT name, stock_quantity, unit_type FROM products WHERE stock_quantity <= 5 ORDER BY stock_quantity ASC LIMIT 6");

require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/includes/sidebar.php";
?>
<div class="page-head" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1>Dashboard</h1>
        <span class="muted">Welcome, <?php echo htmlspecialchars($_SESSION["admin_username"]); ?></span>
    </div>
    
    <div>
        <a href="logout.php" onclick="return confirmLogout(event);" class="btn-logout" style="color: #ff4d4d; text-decoration: none; font-weight: bold; padding: 8px 12px; border: 1px solid #ff4d4d; border-radius: 4px;">Logout</a>
    
    </div>
</div>

<section class="grid stats-grid">
    <div class="card"><p class="stat-number"><?php echo $total_products; ?></p><p>Total Products</p></div>
    <div class="card"><p class="stat-number"><?php echo $total_orders; ?></p><p>Total Orders</p></div>
    <div class="card"><p class="stat-number"><?php echo $total_customers; ?></p><p>Total Customers</p></div>
    <div class="card"><p class="stat-number"><?php echo $low_stock; ?></p><p>Low Stock Products</p></div>
</section>

<section class="two-col">
    <div class="table-box">
        <h2>Stock Warnings</h2>
        <table>
            <tr><th>Product</th><th>Stock</th></tr>
            <?php while ($item = mysqli_fetch_assoc($stock_alerts)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item["name"]); ?></td>
                    <td><span class="badge <?php echo $item["stock_quantity"] == 0 ? "stop" : "warn"; ?>"><?php echo $item["stock_quantity"] . " " . htmlspecialchars($item["unit_type"]); ?></span></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <div class="table-box">
        <h2>Recent Orders</h2>
        <table>
            <tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th>Payment</th></tr>
            <?php while ($order = mysqli_fetch_assoc($recent_orders)): ?>
                <tr>
                    <td>#<?php echo $order["id"]; ?></td>
                    <td><?php echo htmlspecialchars($order["customer_name"] ?? "Guest"); ?></td>
                    <td>Rs. <?php echo number_format($order["total_amount"], 2); ?></td>
                    <td><?php echo htmlspecialchars($order["status"]); ?></td>
                    <td><?php echo htmlspecialchars($order["payment_method"]); ?> - <?php echo htmlspecialchars($order["payment_status"]); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</section>



<?php require_once __DIR__ . "/includes/footer.php"; ?>