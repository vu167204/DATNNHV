<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// 1. Nạp thư viện dựa theo cấu trúc thư mục trong ảnh của bạn
require_once 'libs/src/Exception.php';
require_once 'libs/src/PHPMailer.php';
require_once 'libs/src/SMTP.php';
require_once 'config/db.php';

// 2. Lấy danh sách người dùng VIP
$stmt_users = $conn->prepare("SELECT id, fullname, email FROM users WHERE role = 'vip'");
$stmt_users->execute();
$users = $stmt_users->fetchAll(PDO::FETCH_ASSOC);

if (empty($users)) {
    die("Không có người dùng VIP nào để gửi mail.");
}

foreach ($users as $user) {
    // 3. Lấy 5 từ ngẫu nhiên trong sổ tay cá nhân của họ
    $stmt_vocab = $conn->prepare("
        SELECT v.word, v.meaning, v.example 
        FROM vocabulary v 
        JOIN favorites f ON v.id = f.vocab_id 
        WHERE f.user_id = ? 
        ORDER BY RAND() LIMIT 5
    ");
    $stmt_vocab->execute([$user['id']]);
    $vocabs = $stmt_vocab->fetchAll(PDO::FETCH_ASSOC);

    // Chỉ gửi nếu họ có lưu từ vựng
    if (!empty($vocabs)) {
        sendReminderEmail($user['email'], $user['fullname'], $vocabs);
    }
}

function sendReminderEmail($toEmail, $userName, $vocabs) {
    $mail = new PHPMailer(true);
    try {
        // Cấu hình SMTP Gmail
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        // QUAN TRỌNG: Thay bằng thông tin thật của bạn
        $mail->Username   = 'your_email@gmail.com'; 
        $mail->Password   = 'abcd efgh ijkl mnop'; // Mật khẩu ứng dụng 16 ký tự
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom('your_email@gmail.com', 'English Master');
        $mail->addAddress($toEmail, $userName);

        $mail->isHTML(true);
        $mail->Subject = "Daily Review: 5 từ vựng hôm nay dành cho $userName";

        // Giao diện nội dung Email
        $htmlContent = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: auto; border: 1px solid #eee; padding: 20px;'>
            <h2 style='color: #0d6efd; text-align: center;'>Chào $userName!</h2>
            <p style='text-align: center;'>Đã đến giờ ôn tập 5 từ vựng ngẫu nhiên từ sổ tay của bạn rồi.</p>
            <hr style='border: 0; border-top: 1px solid #eee;'>";

        foreach ($vocabs as $v) {
            $htmlContent .= "
            <div style='margin-bottom: 15px;'>
                <b style='color: #d63384; font-size: 18px;'>{$v['word']}</b>: <span style='color: #198754;'>{$v['meaning']}</span><br>
                <i style='color: #666; font-size: 13px;'>Ví dụ: " . ($v['example'] ?? 'Chưa có ví dụ') . "</i>
            </div>";
        }

        $htmlContent .= "
            <hr style='border: 0; border-top: 1px solid #eee;'>
            <p style='text-align: center;'>
                <a href='http://localhost/DATN/' style='background: #0d6efd; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Vào học ngay</a>
            </p>
        </div>";

        $mail->Body = $htmlContent;
        $mail->send();
        echo "Thành công: Đã gửi mail nhắc nhở tới $toEmail<br>";
    } catch (Exception $e) {
        echo "Lỗi: Không thể gửi mail tới $toEmail. Mailer Error: {$mail->ErrorInfo}<br>";
    }
}