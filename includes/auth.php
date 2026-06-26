<?php
require_once __DIR__ . "/../config/database.php";

function is_user_logged_in()
{
    return isset($_SESSION["user_id"]);
}

function is_seller()
{
    return is_user_logged_in() && ($_SESSION["user_role"] ?? "") === "seller";
}

function require_seller()
{
    require_user_login();

    if (!is_seller()) {
        header("Location: user-dashboard.php");
        exit;
    }
}

function require_user_login()
{
    if (!is_user_logged_in()) {
        $prefix = basename(dirname($_SERVER["SCRIPT_NAME"])) === "auth" ? "" : "auth/";
        header("Location: " . $prefix . "login.php");
        exit;
    }
}

function redirect_logged_in_user()
{
    if (is_user_logged_in()) {
        $prefix = basename(dirname($_SERVER["SCRIPT_NAME"])) === "auth" ? "../" : "";
        $dashboard = is_seller() ? "seller-dashboard.php" : "user-dashboard.php";
        header("Location: " . $prefix . $dashboard);
        exit;
    }
}

function clean_input($value)
{
    return htmlspecialchars(trim($value), ENT_QUOTES, "UTF-8");
}

function set_flash($type, $message)
{
    $_SESSION["flash_messages"][] = [
        "type" => $type,
        "message" => $message
    ];
}

function get_flash_messages()
{
    $messages = $_SESSION["flash_messages"] ?? [];
    unset($_SESSION["flash_messages"]);

    return $messages;
}

function parse_positive_decimal($value)
{
    $value = trim((string) $value);

    if ($value === "" || !is_numeric($value)) {
        return null;
    }

    $number = (float) $value;
    return $number > 0 ? $number : null;
}

function parse_non_negative_int($value)
{
    $value = trim((string) $value);

    if ($value === "" || filter_var($value, FILTER_VALIDATE_INT) === false) {
        return null;
    }

    $number = (int) $value;
    return $number >= 0 ? $number : null;
}

function cart_count()
{
    if (!isset($_SESSION["cart"])) {
        return 0;
    }

    return array_sum($_SESSION["cart"]);
}

function upload_public_product_image($file, &$error = null)
{
    if (!isset($file) || $file["error"] !== UPLOAD_ERR_OK) {
        if (isset($file) && $file["error"] !== UPLOAD_ERR_NO_FILE && $file["error"] !== UPLOAD_ERR_OK) {
            $error = "Error uploading image. Please choose a smaller valid image.";
        }
        return "";
    }

    if ($file["size"] > 2 * 1024 * 1024) {
        $error = "Image must be 2MB or smaller.";
        return "";
    }

    $allowed = ["jpg", "jpeg", "png", "webp"];
    $extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowed)) {
        $error = "Only JPG, PNG, and WEBP product images are allowed.";
        return "";
    }

    if (@getimagesize($file["tmp_name"]) === false) {
        $error = "Please upload a valid image file.";
        return "";
    }

    $upload_dir = __DIR__ . "/../uploads/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $file_name = "seller_product_" . time() . "_" . rand(1000, 9999) . "." . $extension;
    $target = $upload_dir . $file_name;

    if (move_uploaded_file($file["tmp_name"], $target)) {
        return "uploads/" . $file_name;
    }

    $error = "Error uploading image. Please try again.";
    return "";
}
?>
