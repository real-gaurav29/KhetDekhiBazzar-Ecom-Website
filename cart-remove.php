<?php
require_once __DIR__ . "/includes/auth.php";

$product_id = (int) ($_GET["id"] ?? 0);

if (isset($_SESSION["cart"][$product_id])) {
    unset($_SESSION["cart"][$product_id]);
}

header("Location: cart.php");
exit;
?>
