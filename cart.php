<?php
require_once __DIR__ . "/includes/auth.php";

$cart = $_SESSION["cart"] ?? [];
$items = [];
$total = 0;
$message = clean_input($_GET["success"] ?? "");
$error = clean_input($_GET["error"] ?? "");

if ($cart) {
    $ids = array_map("intval", array_keys($cart));
    $id_list = implode(",", $ids);
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($id_list)");

    while ($product = mysqli_fetch_assoc($result)) {
        $quantity = min((int) $cart[$product["id"]], (int) $product["stock_quantity"]);
        $subtotal = $quantity * (float) $product["price"];
        $total += $subtotal;
        $items[] = [
            "product" => $product,
            "quantity" => $quantity,
            "subtotal" => $subtotal
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - KhetDekhiBazaar</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/auth.css">
</head>
<body>
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main class="shop-page">
    <div class="page-title">
        <h1>My Cart</h1>
        <p class="muted">Review your fresh produce before checkout.</p>
    </div>

    <?php if ($message): ?><p class="alert success"><?php echo $message; ?></p><?php endif; ?>
    <?php if ($error): ?><p class="alert error"><?php echo $error; ?></p><?php endif; ?>

    <?php if (!$items): ?>
        <section class="panel empty-panel">
            <h2>Your cart is empty</h2>
            <p class="muted">Add fruits and vegetables from the store.</p>
            <a class="button-link" href="index.php#products">Continue Shopping</a>
        </section>
    <?php else: ?>
        <section class="cart-layout">
            <div class="panel">
                <table>
                    <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th>Action</th></tr>
                    <?php foreach ($items as $item): $product = $item["product"]; ?>
                        <tr>
                            <td class="cart-product">
                                <img src="<?php echo htmlspecialchars($product["image"] ?: "images/apple.jpg"); ?>" alt="">
                                <span><?php echo htmlspecialchars($product["name"]); ?></span>
                            </td>
                            <td>Rs. <?php echo number_format($product["price"], 2); ?></td>
                            <td>
                                <form method="post" action="cart-update.php" class="qty-form">
                                    <input type="hidden" name="product_id" value="<?php echo $product["id"]; ?>">
                                    <input type="number" name="quantity" value="<?php echo $item["quantity"]; ?>" min="1" max="<?php echo $product["stock_quantity"]; ?>">
                                    <button type="submit">Update</button>
                                </form>
                            </td>
                            <td>Rs. <?php echo number_format($item["subtotal"], 2); ?></td>
                            <td><a class="danger-link" href="cart-remove.php?id=<?php echo $product["id"]; ?>">Remove</a></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>

            <aside class="summary-box">
                <h2>Order Summary</h2>
                <p><span>Total Items</span><strong><?php echo cart_count(); ?></strong></p>
                <p><span>Total</span><strong>Rs. <?php echo number_format($total, 2); ?></strong></p>
                <a class="button-link" href="checkout.php">Checkout</a>
                <a class="plain-link" href="index.php#products">Continue Shopping</a>
            </aside>
        </section>
    <?php endif; ?>
</main>
<script src="assets/auth.js"></script>
</body>
</html>
