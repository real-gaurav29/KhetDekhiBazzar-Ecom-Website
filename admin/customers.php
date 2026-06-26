<?php
$page_title = "Customers";
require_once __DIR__ . "/includes/config.php";
require_login();

$view_id = (int) ($_GET["view"] ?? 0);
$customer = null;
$customer_orders = null;

if ($view_id > 0) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM customers WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $view_id);
    mysqli_stmt_execute($stmt);
    $customer = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    $stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE customer_id = ? ORDER BY id DESC");
    mysqli_stmt_bind_param($stmt, "i", $view_id);
    mysqli_stmt_execute($stmt);
    $customer_orders = mysqli_stmt_get_result($stmt);
}

$customers = mysqli_query($conn, "SELECT customers.*, COUNT(orders.id) AS order_count FROM customers LEFT JOIN orders ON customers.id = orders.customer_id GROUP BY customers.id ORDER BY customers.name");

require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/includes/sidebar.php";
?>
<div class="page-head"><h1>Customer Management</h1></div>
<section class="customer-layout">
    <div class="table-box">
        <div class="table-scroll">
            <table class="customers-table">
                <tr><th>Name</th><th>Email</th><th>Phone</th><th>Orders</th><th>Action</th></tr>
                <?php while ($row = mysqli_fetch_assoc($customers)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row["name"]); ?></td>
                        <td><?php echo htmlspecialchars($row["email"]); ?></td>
                        <td><?php echo htmlspecialchars($row["phone"]); ?></td>
                        <td><?php echo $row["order_count"]; ?></td>
                        <td><a class="btn small secondary" href="customers.php?view=<?php echo $row["id"]; ?>">History</a></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

    <div class="form-box customer-history-box">
        <h2>Order History</h2>
        <?php if ($customer): ?>
            <div class="customer-summary">
                <p><strong><?php echo htmlspecialchars($customer["name"]); ?></strong></p>
                <p><?php echo htmlspecialchars($customer["email"]); ?></p>
                <p><?php echo htmlspecialchars($customer["phone"]); ?></p>
            </div>
            <div class="table-scroll">
                <table class="customer-orders-table">
                    <tr><th>Order</th><th>Total</th><th>Status</th><th>Payment</th><th>Date</th></tr>
                    <?php while ($order = mysqli_fetch_assoc($customer_orders)): ?>
                        <tr>
                            <td>#<?php echo $order["id"]; ?></td>
                            <td>Rs. <?php echo number_format($order["total_amount"], 2); ?></td>
                            <td><?php echo htmlspecialchars($order["status"]); ?></td>
                            <td><?php echo htmlspecialchars($order["payment_method"]); ?> - <?php echo htmlspecialchars($order["payment_status"]); ?></td>
                            <td><?php echo $order["created_at"]; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            </div>
        <?php else: ?>
            <p class="muted">Choose a customer to view order history.</p>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
