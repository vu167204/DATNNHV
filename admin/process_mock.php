<?php
require_once '../config/db.php';
session_start();

// 1. Kiểm tra quyền Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Lấy hành động từ URL (action=edit hoặc action=delete)
$action = $_GET['action'] ?? '';

// --- TRƯỜNG HỢP: SỬA TÊN VÀ THỜI GIAN ĐỀ THI ---
if ($action == 'edit' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $test_id = intval($_POST['test_id']);
    $test_name = trim($_POST['test_name']);
    $duration = intval($_POST['duration']);

    if ($test_id > 0 && !empty($test_name)) {
        try {
            $stmt = $conn->prepare("UPDATE mock_tests SET test_name = ?, duration = ? WHERE id = ?");
            $stmt->execute([$test_name, $duration, $test_id]);
            $_SESSION['msg'] = "Cập nhật đề thi thành công!";
        } catch (Exception $e) {
            $_SESSION['msg'] = "Lỗi khi cập nhật: " . $e->getMessage();
        }
    } else {
        $_SESSION['msg'] = "Dữ liệu không hợp lệ!";
    }
    
    // Quay lại trang quản lý
    header("Location: mock_test_mgr.php");
    exit();
}

// --- TRƯỜNG HỢP: XÓA TOÀN BỘ ĐỀ THI ---
if ($action == 'delete' && isset($_GET['id'])) {
    $test_id = intval($_GET['id']);

    try {
        // Bắt đầu Transaction để đảm bảo an toàn dữ liệu
        $conn->beginTransaction();

        // 1. Xóa tất cả câu hỏi thuộc về đề này trước (để tránh lỗi ràng buộc)
        $stmt1 = $conn->prepare("DELETE FROM questions WHERE test_id = ?");
        $stmt1->execute([$test_id]);

        // 2. Xóa chính đề thi đó
        $stmt2 = $conn->prepare("DELETE FROM mock_tests WHERE id = ?");
        $stmt2->execute([$test_id]);

        $conn->commit();
        $_SESSION['msg'] = "Đã xóa đề thi và toàn bộ câu hỏi liên quan!";
    } catch (Exception $e) {
        $conn->rollBack();
        $_SESSION['msg'] = "Lỗi khi xóa: " . $e->getMessage();
    }

    header("Location: mock_test_mgr.php");
    exit();
}

// Nếu truy cập file này mà không có action hợp lệ
header("Location: mock_test_mgr.php");
exit();