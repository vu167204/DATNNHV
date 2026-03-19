<?php
require_once '../config/db.php';
session_start();

if (isset($_GET['id']) && isset($_GET['test_id'])) {
    $q_id = intval($_GET['id']);
    $test_id = intval($_GET['test_id']);

    try {
        $stmt = $conn->prepare("DELETE FROM questions WHERE id = ?");
        $stmt->execute([$q_id]);
        $_SESSION['msg'] = "Đã xóa 01 câu hỏi!";
    } catch (Exception $e) {
        $_SESSION['msg'] = "Lỗi khi xóa: " . $e->getMessage();
    }

    header("Location: mock_test_detail.php?id=" . $test_id);
    exit();
}