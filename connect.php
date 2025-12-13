<?php
// ==========================
// DATABASE CONFIG
// ==========================

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "blogtruyen";  // đổi tên DB nếu khác

// ==========================
// CONNECT MYSQL
// ==========================

$db = new mysqli($host, $user, $pass, $dbname);

// Nếu lỗi -> dừng chương trình và báo lỗi
if ($db->connect_errno) {
    die("Lỗi kết nối MySQL: " . $db->connect_error);
}

// Set UTF8
$db->set_charset("utf8mb4");

// ==========================
// USE $db ở các file khác
// ==========================
?>
