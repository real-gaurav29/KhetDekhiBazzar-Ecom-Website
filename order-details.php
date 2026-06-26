<?php
require_once __DIR__ . "/includes/auth_check.php";

$order_id = (int) ($_GET["id"] ?? 0);
$email = $_SESSION["user_email"];

$stmt = mysqli_prepare($conn, "SELECT orders.*, customers.name, customers.phone, customers.address FROM orders INNER JOIN customers ON orders.customer_id = customers.id WHERE orders.id = ? AND customers.email = ?");
mysqli_stmt_bind_param($stmt, "is", $order_id, $email);
mysqli_stmt_execute($stmt);
$order = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$order) {
    header("Location: my-orders.php");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT order_items.*, products.name AS product_name, products.image FROM order_items LEFT JOIN products ON order_items.product_id = products.id WHERE order_items.order_id = ?");
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$items = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order #<?php echo $order_id; ?> - KhetDekhiBazaar</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/auth.css">
</head>
<body>
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main class="shop-page">
    <div class="page-title">
        <h1>Order #<?php echo $order["id"]; ?></h1>
        <p class="muted">Status: <?php echo htmlspecialchars($order["status"]); ?></p>
    </div>

    <section class="cart-layout">
        <div class="panel">
            <h2>Items</h2>
            <table>
                <tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr>
                <?php while ($item = mysqli_fetch_assoc($items)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item["product_name"] ?? "Product removed"); ?></td>
                        <td><?php echo $item["quantity"]; ?></td>
                        <td>Rs. <?php echo number_format($item["price"], 2); ?></td>
                        <td>Rs. <?php echo number_format($item["price"] * $item["quantity"], 2); ?></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <aside class="summary-box">
            <h2>Delivery</h2>
            <p><span>Name</span><strong><?php echo htmlspecialchars($order["name"]); ?></strong></p>
            <p><span>Phone</span><strong><?php echo htmlspecialchars($order["phone"]); ?></strong></p>
            <p><span>Address</span><strong><?php echo htmlspecialchars($order["address"]); ?></strong></p>
            <p><span>Payment</span><strong><?php echo htmlspecialchars($order["payment_method"]); ?> - <?php echo htmlspecialchars($order["payment_status"]); ?></strong></p>
            <?php if (!empty($order["esewa_ref_id"])): ?>
                <p><span>eSewa Ref</span><strong><?php echo htmlspecialchars($order["esewa_ref_id"]); ?></strong></p>
            <?php endif; ?>
            <?php if (!empty($order["khalti_ref_id"])): ?>
                <p><span>Khalti Ref</span><strong><?php echo htmlspecialchars($order["khalti_ref_id"]); ?></strong></p>
            <?php endif; ?>
            <p class="summary-total"><span>Total</span><strong>Rs. <?php echo number_format($order["total_amount"], 2); ?></strong></p>
            <?php if ($order["payment_method"] === "eSewa" && in_array($order["payment_status"], ["Pending", "Failed"], true)): ?>
                <a class="button-link" href="esewa-pay.php?id=<?php echo $order["id"]; ?>">Pay with eSewa</a>
            <?php endif; ?>
            <?php if ($order["payment_method"] === "Khalti" && in_array($order["payment_status"], ["Pending", "Failed"], true)): ?>
                <a class="button-link" href="khalti-pay.php?id=<?php echo $order["id"]; ?>">Pay with Khalti</a>
            <?php endif; ?>
        </aside>
    </section>
</main>
<script src="assets/auth.js"></script>
</body>
</html>
