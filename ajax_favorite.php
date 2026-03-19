<?php
session_start();
// Thiết lập header trả về JSON ngay từ đầu
header('Content-Type: application/json'); 

require_once 'config/db.php';

// 1. Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập để thực hiện chức năng này']);
    exit;
}

$user_id = $_SESSION['user_id'];
// Lấy vocab_id từ request POST
$vocab_id = isset($_POST['vocab_id']) ? intval($_POST['vocab_id']) : 0;

if ($vocab_id > 0) {
    try {
        // 2. Kiểm tra xem từ vựng này đã có trong danh sách yêu thích chưa
        $check = $conn->prepare("SELECT id FROM favorites WHERE user_id = ? AND vocab_id = ?");
        $check->execute([$user_id, $vocab_id]);
        $row = $check->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            // TRƯỜNG HỢP 1: Đã tồn tại -> Thực hiện XÓA (Bỏ yêu thích)
            $stmt = $conn->prepare("DELETE FROM favorites WHERE user_id = ? AND vocab_id = ?");
            $stmt->execute([$user_id, $vocab_id]);
            
            echo json_encode([
                'success' => true, 
                'action' => 'removed',
                'message' => 'Đã xóa khỏi sổ tay'
            ]);
        } else {
            // TRƯỜNG HỢP 2: Chưa có -> Thực hiện THÊM (Yêu thích)
            $stmt = $conn->prepare("INSERT INTO favorites (user_id, vocab_id) VALUES (?, ?)");
            $stmt->execute([$user_id, $vocab_id]);
            
            echo json_encode([
                'success' => true, 
                'action' => 'added',
                'message' => 'Đã lưu vào sổ tay'
            ]);
        }
    } catch (PDOException $e) {
        // Trả về lỗi nếu database có vấn đề
        echo json_encode(['success' => false, 'message' => 'Lỗi database: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'ID từ vựng không hợp lệ']);
}