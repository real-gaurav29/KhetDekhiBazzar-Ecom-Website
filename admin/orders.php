<?php
$page_title = "Orders";
require_once __DIR__ . "/includes/config.php";
require_login();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int) $_POST["order_id"];
    $status = $_POST["status"];
    $stmt = mysqli_prepare($conn, "UPDATE orders SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $status, $id);
    mysqli_stmt_execute($stmt);
    header("Location: orders.php?view=" . $id);
    exit;
}

$search = trim($_GET["search"] ?? "");
$view_id = (int) ($_GET["view"] ?? 0);
$order_details = null;
$order_items = null;

if ($view_id > 0) {
    $stmt = mysqli_prepare($conn, "SELECT orders.*, customers.name AS customer_name, customers.email, customers.phone, customers.address FROM orders LEFT JOIN customers ON orders.customer_id = customers.id WHERE orders.id = ?");
    mysqli_stmt_bind_param($stmt, "i", $view_id);
    mysqli_stmt_execute($stmt);
    $order_details = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    $stmt = mysqli_prepare($conn, "SELECT order_items.*, products.name AS product_name FROM order_items LEFT JOIN products ON order_items.product_id = products.id WHERE order_items.order_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $view_id);
    mysqli_stmt_execute($stmt);
    $order_items = mysqli_stmt_get_result($stmt);
}

$query = "SELECT orders.*, customers.name AS customer_name FROM orders LEFT JOIN customers ON orders.customer_id = customers.id WHERE 1";

if ($search !== "") {
    $order_id = (int) $search;
    $safe_search = mysqli_real_escape_string($conn, $search);
    $query .= " AND (orders.id = $order_id OR customers.name LIKE '%$safe_search%' OR orders.status LIKE '%$safe_search%')";
}

$query .= " ORDER BY orders.id DESC";
$orders = mysqli_query($conn, $query);

require_once __DIR__ . "/includes/header.php";
require_once __DIR__ . "/includes/sidebar.php";
?>
<div class="page-head"><h1>Order Management</h1></div>
<section class="orders-layout">
    <div class="table-box">
        <form class="filters orders-search" method="get">
            <input name="search" placeholder="Search orders..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
        </form>
        <div class="table-scroll">
            <table class="orders-table">
                <tr><th>Order</th><th>Customer</th><th>Total</th><th>Order Status</th><th>Payment</th><th>Action</th></tr>
                <?php while ($order = mysqli_fetch_assoc($orders)): ?>
                    <tr>
                        <td>#<?php echo $order["id"]; ?></td>
                        <td><?php echo htmlspecialchars($order["customer_name"] ?? "Guest"); ?></td>
                        <td>Rs. <?php echo number_format($order["total_amount"], 2); ?></td>
                        <td><?php echo htmlspecialchars($order["status"]); ?></td>
                        <td><?php echo htmlspecialchars($order["payment_method"]); ?> - <?php echo htmlspecialchars($order["payment_status"]); ?></td>
                        <td><a class="btn small secondary" href="orders.php?view=<?php echo $order["id"]; ?>">View</a></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

    <div class="form-box order-details-box">
        <h2>Order Details</h2>
        <?php if ($order_details): ?>
            <p><strong>Order:</strong> #<?php echo $order_details["id"]; ?></p>
            <p><strong>Customer:</strong> <?php echo htmlspecialchars($order_details["customer_name"] ?? "Guest"); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($order_details["phone"] ?? ""); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($order_details["address"] ?? ""); ?></p>
            <p><strong>Total:</strong> Rs. <?php echo number_format($order_details["total_amount"], 2); ?></p>
            <p><strong>Payment:</strong> <?php echo htmlspecialchars($order_details["payment_method"]); ?> - <?php echo htmlspecialchars($order_details["payment_status"]); ?></p>
            <?php if (!empty($order_details["transaction_uuid"])): ?><p><strong>Transaction UUID:</strong> <?php echo htmlspecialchars($order_details["transaction_uuid"]); ?></p><?php endif; ?>
            <?php if (!empty($order_details["esewa_ref_id"])): ?><p><strong>eSewa Ref:</strong> <?php echo htmlspecialchars($order_details["esewa_ref_id"]); ?></p><?php endif; ?>
            <?php if (!empty($order_details["khalti_pidx"])): ?><p><strong>Khalti PIDX:</strong> <?php echo htmlspecialchars($order_details["khalti_pidx"]); ?></p><?php endif; ?>
            <?php if (!empty($order_details["khalti_ref_id"])): ?><p><strong>Khalti Ref:</strong> <?php echo htmlspecialchars($order_details["khalti_ref_id"]); ?></p><?php endif; ?>

            <form method="post">
                <input type="hidden" name="order_id" value="<?php echo $order_details["id"]; ?>">
                <label>Update Status</label>
                <select name="status">
                    <?php foreach (["Pending Payment", "Pending", "Confirmed", "Out for Delivery", "Delivered", "Cancelled"] as $status): ?>
                        <option value="<?php echo $status; ?>" <?php echo $order_details["status"] === $status ? "selected" : ""; ?>><?php echo $status; ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Update Order</button>
            </form>

            <h3>Items</h3>
            <table>
                <tr><th>Product</th><th>Qty</th><th>Price</th></tr>
                <?php while ($item = mysqli_fetch_assoc($order_items)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item["product_name"]); ?></td>
                        <td><?php echo $item["quantity"]; ?></td>
                        <td>Rs. <?php echo number_format($item["price"], 2); ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p class="muted">Select an order to view full details.</p>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
