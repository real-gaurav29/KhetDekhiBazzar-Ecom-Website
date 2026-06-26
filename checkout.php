<?php
require_once __DIR__ . "/includes/auth_check.php";
require_once __DIR__ . "/config/esewa.php";
require_once __DIR__ . "/config/khalti.php";

$cart = $_SESSION["cart"] ?? [];
$items = [];
$total = 0;
$errors = [];

if (!$cart) {
    header("Location: cart.php");
    exit;
}

$ids = array_map("intval", array_keys($cart));
$id_list = implode(",", $ids);
$products = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($id_list)");

while ($product = mysqli_fetch_assoc($products)) {
    $quantity = (int) $cart[$product["id"]];

    if ($product["status"] !== "Available" || (int) $product["stock_quantity"] <= 0) {
        $errors[] = $product["name"] . " is out of stock.";
        continue;
    }

    if ($quantity > (int) $product["stock_quantity"]) {
        $quantity = (int) $product["stock_quantity"];
        $_SESSION["cart"][$product["id"]] = $quantity;
        $errors[] = $product["name"] . " quantity was adjusted to available stock.";
    }

    $subtotal = $quantity * (float) $product["price"];
    $total += $subtotal;
    $items[] = ["product" => $product, "quantity" => $quantity, "subtotal" => $subtotal];
}

$stmt = mysqli_prepare($conn, "SELECT full_name, email, phone FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $_SESSION["user_id"]);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$address = "";
$payment_method = "COD";

if ($_SERVER["REQUEST_METHOD"] === "POST" && !$errors) {
    $name = clean_input($_POST["name"] ?? "");
    $phone = clean_input($_POST["phone"] ?? "");
    $address = clean_input($_POST["address"] ?? "");
    $payment_method = $_POST["payment_method"] ?? "COD";

    if ($name === "" || $phone === "" || $address === "") {
        $errors[] = "Please fill in all delivery details.";
    }

    if (!in_array($payment_method, ["COD", "eSewa", "Khalti"], true)) {
        $errors[] = "Please choose a valid payment method.";
    }

    if (!$errors) {
        mysqli_begin_transaction($conn);

        try {
            $email = $user["email"];
            $stmt = mysqli_prepare($conn, "SELECT id FROM customers WHERE email = ? LIMIT 1");
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $customer = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

            if ($customer) {
                $customer_id = (int) $customer["id"];
                $stmt = mysqli_prepare($conn, "UPDATE customers SET name = ?, phone = ?, address = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "sssi", $name, $phone, $address, $customer_id);
                mysqli_stmt_execute($stmt);
            } else {
                $stmt = mysqli_prepare($conn, "INSERT INTO customers (name, email, phone, address) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $phone, $address);
                mysqli_stmt_execute($stmt);
                $customer_id = mysqli_insert_id($conn);
            }

            $is_online_payment = in_array($payment_method, ["eSewa", "Khalti"], true);
            $order_status = $is_online_payment ? "Pending Payment" : "Pending";
            $payment_status = $is_online_payment ? "Pending" : "Unpaid";
            $transaction_uuid = $is_online_payment ? "KDB-" . time() . "-" . random_int(1000, 9999) : null;

            $stmt = mysqli_prepare($conn, "INSERT INTO orders (customer_id, total_amount, status, payment_method, payment_status, transaction_uuid) VALUES (?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "idssss", $customer_id, $total, $order_status, $payment_method, $payment_status, $transaction_uuid);
            mysqli_stmt_execute($stmt);
            $order_id = mysqli_insert_id($conn);

            foreach ($items as $item) {
                $product = $item["product"];
                $quantity = $item["quantity"];
                $price = $product["price"];
                $product_id = $product["id"];

                $stmt = mysqli_prepare($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "iiid", $order_id, $product_id, $quantity, $price);
                mysqli_stmt_execute($stmt);

                if ($payment_method === "COD") {
                    $stmt = mysqli_prepare($conn, "UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ? AND stock_quantity >= ?");
                    mysqli_stmt_bind_param($stmt, "iii", $quantity, $product_id, $quantity);
                    mysqli_stmt_execute($stmt);

                    mysqli_query($conn, "UPDATE products SET status = 'Out of Stock' WHERE stock_quantity <= 0");
                }
            }

            mysqli_commit($conn);

            if ($payment_method === "eSewa") {
                header("Location: esewa-pay.php?id=" . $order_id);
                exit;
            }

            if ($payment_method === "Khalti") {
                header("Location: khalti-pay.php?id=" . $order_id);
                exit;
            }

            unset($_SESSION["cart"]);
            header("Location: order-success.php?id=" . $order_id);
            exit;
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $errors[] = "Order could not be placed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - KhetDekhiBazaar</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/auth.css">
</head>
<body>
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main class="shop-page">
    <div class="page-title">
        <h1>Checkout</h1>
        <p class="muted">Confirm your delivery details and place your order.</p>
    </div>

    <?php foreach ($errors as $error): ?><p class="alert error"><?php echo htmlspecialchars($error); ?></p><?php endforeach; ?>

    <section class="cart-layout">
        <div class="panel">
            <h2>Delivery Details</h2>
            <form method="post">
                <label>Full Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($user["full_name"]); ?>" required>
                <label>Phone</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($user["phone"]); ?>" required>
                <label>Delivery Address</label>
                <textarea name="address" required><?php echo htmlspecialchars($address); ?></textarea>
                <label>Payment Method</label>
                <div class="payment-options">
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="COD" <?php echo $payment_method === "COD" ? "checked" : ""; ?>>
                        <span class="payment-mark">Rs</span>
                        <span><strong>Cash on Delivery</strong><small>Pay in cash when your fresh order arrives.</small></span>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="eSewa" <?php echo $payment_method === "eSewa" ? "checked" : ""; ?>>
                        <span class="payment-mark esewa-mark">eS</span>
                        <span><strong>eSewa Sandbox</strong><small>Use the official eSewa test wallet and token.</small></span>
                    </label>
                    <label class="payment-option">
                        <input type="radio" name="payment_method" value="Khalti" <?php echo $payment_method === "Khalti" ? "checked" : ""; ?>>
                        <span class="payment-mark khalti-mark">Kh</span>
                        <span><strong>Khalti Sandbox</strong><small>Pay through Khalti test checkout.</small></span>
                    </label>
                </div>
                <button type="submit">Place Order</button>
            </form>
        </div>

        <aside class="summary-box">
            <h2>Cart Summary</h2>
            <?php foreach ($items as $item): ?>
                <p><span><?php echo htmlspecialchars($item["product"]["name"]); ?> x <?php echo $item["quantity"]; ?></span><strong>Rs. <?php echo number_format($item["subtotal"], 2); ?></strong></p>
            <?php endforeach; ?>
            <p class="summary-total"><span>Total</span><strong>Rs. <?php echo number_format($total, 2); ?></strong></p>
        </aside>
    </section>
</main>
<script src="assets/auth.js"></script>
</body>
</html>
