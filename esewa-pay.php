<?php
require_once __DIR__ . "/includes/auth_check.php";
require_once __DIR__ . "/config/esewa.php";

$order_id = (int) ($_GET["id"] ?? 0);

$stmt = mysqli_prepare($conn, "SELECT orders.* FROM orders INNER JOIN customers ON orders.customer_id = customers.id WHERE orders.id = ? AND customers.email = ?");
mysqli_stmt_bind_param($stmt, "is", $order_id, $_SESSION["user_email"]);
mysqli_stmt_execute($stmt);
$order = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$order || $order["payment_method"] !== "eSewa" || !in_array($order["payment_status"], ["Pending", "Failed"], true)) {
    header("Location: my-orders.php");
    exit;
}

if ($order["payment_status"] === "Failed") {
    $transaction_uuid = "KDB-" . time() . "-" . random_int(1000, 9999);
    $stmt = mysqli_prepare($conn, "UPDATE orders SET payment_status = 'Pending', transaction_uuid = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $transaction_uuid, $order_id);
    mysqli_stmt_execute($stmt);
    $order["payment_status"] = "Pending";
    $order["transaction_uuid"] = $transaction_uuid;
}

$amount = esewa_amount($order["total_amount"]);
$transaction_uuid = $order["transaction_uuid"];
$form_data = [
    "amount" => $amount,
    "tax_amount" => "0",
    "total_amount" => $amount,
    "transaction_uuid" => $transaction_uuid,
    "product_code" => ESEWA_PRODUCT_CODE,
    "product_service_charge" => "0",
    "product_delivery_charge" => "0",
    "success_url" => ESEWA_BASE_URL . "/esewa-success.php",
    "failure_url" => ESEWA_BASE_URL . "/esewa-failure.php?oid=" . $order_id . "&uuid=" . urlencode($transaction_uuid),
    "signed_field_names" => ESEWA_SIGNED_FIELDS
];
$form_data["signature"] = esewa_signature($form_data, ESEWA_SIGNED_FIELDS);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting to eSewa - KhetDekhiBazaar</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/auth.css">
</head>
<body>
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main class="auth-page">
    <section class="auth-card success-card">
        <h1>Opening eSewa</h1>
        <p class="muted">Please wait while we send your payment request to eSewa sandbox.</p>
        <form id="esewaForm" action="<?php echo htmlspecialchars(esewa_form_url()); ?>" method="post">
            <?php foreach ($form_data as $name => $value): ?>
                <input type="hidden" name="<?php echo htmlspecialchars($name); ?>" value="<?php echo htmlspecialchars($value); ?>">
            <?php endforeach; ?>
            <button type="submit">Continue to eSewa</button>
        </form>
    </section>
</main>
<script>
document.getElementById("esewaForm").submit();
</script>
</body>
</html>
