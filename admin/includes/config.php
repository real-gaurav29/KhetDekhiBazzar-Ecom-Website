<?php
session_start();

$host = "127.0.0.1";
$user = "root";
$password = "";
$database = "fresh_ecom";

mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database connection failed. Please start MySQL in XAMPP and make sure the database 'fresh_ecom' exists in phpMyAdmin.");
}

function is_logged_in()
{
    return isset($_SESSION["admin_id"]);
}

function require_login()
{
    if (!is_logged_in()) {
        header("Location: login.php");
        exit;
    }
}

function upload_product_image($file)
{
    if (!isset($file) || $file["error"] !== UPLOAD_ERR_OK) {
        return "";
    }

    $allowed = ["jpg", "jpeg", "png", "webp"];
    $extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowed)) {
        return "";
    }

    $file_name = "product_" . time() . "_" . rand(1000, 9999) . "." . $extension;
    $target = __DIR__ . "/../../uploads/" . $file_name;

    if (move_uploaded_file($file["tmp_name"], $target)) {
        return "uploads/" . $file_name;
    }

    return "";
}
?>
