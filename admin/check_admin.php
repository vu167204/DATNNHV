<?php
session_start();
// Nếu chưa đăng nhập HOẶC không phải là admin thì đá về trang chủ
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}
?>