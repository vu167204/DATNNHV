<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_payment'])) {
    $user_id = $_SESSION['user_id'];
    $amount = $_POST['amount'];
    $trans_code = $_POST['transaction_code'];

    try {
        // 1. Lưu giao dịch vào bảng history (để admin đối soát sau này)
        $stmt = $conn->prepare("INSERT INTO transactions (user_id, amount, status, transaction_code) VALUES (?, ?, 'completed', ?)");
        $stmt->execute([$user_id, $amount, $trans_code]);

        // 2. Cập nhật role của user trong bảng users thành 'vip'
        $update_stmt = $conn->prepare("UPDATE users SET role = 'vip' WHERE id = ?");
        $update_stmt->execute([$user_id]);

        // 3. QUAN TRỌNG NHẤT: Cập nhật SESSION ngay lập tức
        $_SESSION['role'] = 'vip';

        // 4. Thông báo thành công
        echo "<script>
                alert('Thanh toán thành công! Chúc mừng bạn đã trở thành VIP.');
                window.location.href = 'index.php';
              </script>";
        exit();

    } catch (PDOException $e) {
        echo "Lỗi hệ thống: " . $e->getMessage();
    }
} else {
    header("Location: upgrade.php");
}
?>