<?php
require_once 'config/db.php';
session_start();

// Thiết lập Header để trình duyệt hiểu đây là phản hồi JSON
header('Content-Type: application/json');

// Kiểm tra nếu người dùng đã đăng nhập
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Bạn chưa đăng nhập']);
    exit;
}

// 1. Lấy dữ liệu JSON từ yêu cầu gửi đến (Raw POST data)
$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true); // Giải mã JSON thành mảng PHP

if ($data) {
    $user_id = $_SESSION['user_id'];
    $vocab_id = $data['vocab_id'];
    $recognized_text = $data['recognized_text'];
    $is_correct = $data['is_correct'] ? 1 : 0;

    try {
        // 2. Lưu vào Database
        $sql = "INSERT INTO pronunciation_logs (user_id, vocab_id, recognized_text, is_correct) 
                VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$user_id, $vocab_id, $recognized_text, $is_correct]);

        // 3. Trả về phản hồi JSON thành công
        echo json_encode(['status' => 'success', 'message' => 'Đã lưu lịch sử']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}
?>