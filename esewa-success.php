<?php
require_once __DIR__ . "/includes/auth_check.php";
require_once __DIR__ . "/config/esewa.php";

$error = "";
$order_id = 0;
$data = esewa_decode_response($_GET["data"] ?? "");

if (!$data || !esewa_verify_response_signature($data)) {
    $error = "Payment response could not be verified.";
} elseif (($data["status"] ?? "") !== "COMPLETE" || ($data["product_code"] ?? "") !== ESEWA_PRODUCT_CODE) {
    $error = "Payment was not completed.";
} else {
    $transaction_uuid = $data["transaction_uuid"] ?? "";
    $total_amount = (float) str_replace(",", "", $data["total_amount"] ?? 0);
    $transaction_code = $data["transaction_code"] ?? "";

    $stmt = mysqli_prepare($conn, "SELECT orders.* FROM orders INNER JOIN customers ON orders.customer_id = customers.id WHERE orders.transaction_uuid = ? AND customers.email = ?");
    mysqli_stmt_bind_param($stmt, "ss", $transaction_uuid, $_SESSION["user_email"]);
    mysqli_stmt_execute($stmt);
    $order = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if (!$order || $order["payment_method"] !== "eSewa") {
        $error = "Order for this payment was not found.";
    } elseif (esewa_amount($order["total_amount"]) !== esewa_amount($total_amount)) {
        $error = "Payment amount does not match the order total.";
    } else {
        $order_id = (int) $order["id"];

        if ($order["payment_status"] === "Paid") {
            header("Location: order-success.php?id=" . $order_id);
            exit;
        }

        $status_check = esewa_check_status($transaction_uuid, $order["total_amount"]);
        if ($status_check && (($status_check["status"] ?? "") !== "COMPLETE")) {
            $error = "eSewa has not confirmed this transaction yet.";
        } else {
            if ($transaction_code === "" && $status_check && !empty($status_check["ref_id"])) {
                $transaction_code = $status_check["ref_id"];
            }

            mysqli_begin_transaction($conn);

            try {
                $stmt = mysqli_prepare($conn, "SELECT order_items.*, products.stock_quantity FROM order_items INNER JOIN products ON order_items.product_id = products.id WHERE order_items.order_id = ?");
                mysqli_stmt_bind_param($stmt, "i", $order_id);
                mysqli_stmt_execute($stmt);
                $items = mysqli_stmt_get_result($stmt);

                $stock_ok = true;
                $order_items = [];

                while ($item = mysqli_fetch_assoc($items)) {
                    $order_items[] = $item;
                    if ((int) $item["stock_quantity"] < (int) $item["quantity"]) {
                        $stock_ok = false;
                    }
                }

                if ($stock_ok) {
                    foreach ($order_items as $item) {
                        $quantity = (int) $item["quantity"];
                        $product_id = (int) $item["product_id"];
                        $stmt = mysqli_prepare($conn, "UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ? AND stock_quantity >= ?");
                        mysqli_stmt_bind_param($stmt, "iii", $quantity, $product_id, $quantity);
                        mysqli_stmt_execute($stmt);
                    }

                    mysqli_query($conn, "UPDATE products SET status = 'Out of Stock' WHERE stock_quantity <= 0");
                    $payment_status = "Paid";
                    $order_status = "Confirmed";
                } else {
                    $payment_status = "Paid - Stock Review";
                    $order_status = "Pending";
                }

                $stmt = mysqli_prepare($conn, "UPDATE orders SET payment_status = ?, esewa_ref_id = ?, status = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "sssi", $payment_status, $transaction_code, $order_status, $order_id);
                mysqli_stmt_execute($stmt);

                mysqli_commit($conn);
                unset($_SESSION["cart"]);

                if ($payment_status === "Paid") {
                    header("Location: order-success.php?id=" . $order_id);
                    exit;
                }

                $error = "Payment succeeded, but stock needs admin review before confirmation.";
            } catch (Exception $e) {
                mysqli_rollback($conn);
                $error = "Payment was received, but the order could not be finalized. Please contact support.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eSewa Payment - KhetDekhiBazaar</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/auth.css">
</head>
<body>
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main class="auth-page">
    <section class="auth-card">
        <h1>eSewa Payment</h1>
        <p class="alert error"><?php echo htmlspecialchars($error); ?></p>
        <?php if ($order_id): ?>
            <a class="button-link" href="order-details.php?id=<?php echo $order_id; ?>">View Order</a>
        <?php endif; ?>
        <a class="plain-link" href="cart.php">Back to Cart</a>
    </section>
</main>
</body>
</html>
