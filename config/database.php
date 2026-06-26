<?php
session_start();

$host = "127.0.0.1";
$user = "root";
$password = "";
$database = "fresh_ecom";

mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database connection failed. Please start MySQL in XAMPP and import database.sql in phpMyAdmin.");
}
?>
