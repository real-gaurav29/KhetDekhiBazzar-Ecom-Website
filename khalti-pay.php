<?php
require_once __DIR__ . "/includes/auth_check.php";
require_once __DIR__ . "/config/khalti.php";

$order_id = (int) ($_GET["id"] ?? 0);
$error = "";

$stmt = mysqli_prepare($conn, "SELECT orders.*, customers.name, customers.email, customers.phone FROM orders INNER JOIN customers ON orders.customer_id = customers.id WHERE orders.id = ? AND customers.email = ?");
mysqli_stmt_bind_param($stmt, "is", $order_id, $_SESSION["user_email"]);
mysqli_stmt_execute($stmt);
$order = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$order || $order["payment_method"] !== "Khalti" || !in_array($order["payment_status"], ["Pending", "Failed"], true)) {
    header("Location: my-orders.php");
    exit;
}

if (!khalti_is_configured()) {
    $error = "Khalti sandbox secret key is not configured. Add it in config/khalti.php first.";
} else {
    if ($order["payment_status"] === "Failed") {
        $transaction_uuid = "KDB-" . time() . "-" . random_int(1000, 9999);
        $stmt = mysqli_prepare($conn, "UPDATE orders SET payment_status = 'Pending', transaction_uuid = ?, khalti_pidx = NULL, khalti_ref_id = NULL WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $transaction_uuid, $order_id);
        mysqli_stmt_execute($stmt);
        $order["transaction_uuid"] = $transaction_uuid;
    }

    $payload = [
        "return_url" => KHALTI_BASE_URL . "/khalti-success.php",
        "website_url" => KHALTI_BASE_URL,
        "amount" => khalti_amount_paisa($order["total_amount"]),
        "purchase_order_id" => $order["transaction_uuid"],
        "purchase_order_name" => "KhetDekhiBazaar Order #" . $order_id,
        "customer_info" => [
            "name" => $order["name"],
            "email" => $order["email"],
            "phone" => $order["phone"]
        ]
    ];

    $result = khalti_initiate_payment($payload);

    if ($result["ok"] && !empty($result["data"]["payment_url"]) && !empty($result["data"]["pidx"])) {
        $pidx = $result["data"]["pidx"];
        $stmt = mysqli_prepare($conn, "UPDATE orders SET khalti_pidx = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $pidx, $order_id);
        mysqli_stmt_execute($stmt);
        header("Location: " . $result["data"]["payment_url"]);
        exit;
    }

    $error = $result["error"] ?: "Khalti payment could not be started.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khalti Payment - KhetDekhiBazaar</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/auth.css">
</head>
<body>
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main class="auth-page">
    <section class="auth-card">
        <h1>Khalti Payment</h1>
        <p class="alert error"><?php echo htmlspecialchars($error); ?></p>
        <a class="button-link" href="order-details.php?id=<?php echo $order_id; ?>">View Order</a>
        <a class="plain-link" href="checkout.php">Back to Checkout</a>
    </section>
</main>
</body>
</html>
