<?php
$host = 'localhost';
$dbname = 'tienganh_db'; // Tên database bạn đã tạo
$username = 'root';
$password = ''; // Mặc định XAMPP là rỗng

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Kết nối thành công!"; 
} catch(PDOException $e) {
    die("Lỗi kết nối: " . $e->getMessage());
}
?>