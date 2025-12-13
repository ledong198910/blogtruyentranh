<?php
// =======================
// CONFIG KẾT NỐI DATABASE
// =======================

$DB_HOST = "localhost";
$DB_USER = "root";      // mặc định XAMPP
$DB_PASS = "";          // mặc định XAMPP
$DB_NAME = "blogtruyen"; // tên database của bạn

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// =======================
// SESSION
// =======================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
