<?php
// 1. Khởi động và cấu hình lỗi
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 2. Nạp thư viện Dompdf (Đường dẫn chuẩn theo ảnh của bạn)
$autoloadPath = 'libs/dompdf-3.1.4/dompdf/autoload.inc.php';

if (file_exists($autoloadPath)) {
    require_once $autoloadPath;
} else {
    die("Lỗi: Không tìm thấy file autoload.inc.php tại: " . $autoloadPath);
}

require_once 'config/db.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// 3. Kiểm tra quyền VIP/Admin
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['vip', 'admin'])) {
    echo "<script>alert('Tính năng này dành cho thành viên VIP!'); window.location.href='index.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'Thành viên VIP';

// 4. Lấy danh sách từ vựng đã lưu
try {
    $stmt = $conn->prepare("
        SELECT v.*, f.created_at as saved_at 
        FROM vocabulary v 
        JOIN favorites f ON v.id = f.vocab_id 
        WHERE f.user_id = ? 
        ORDER BY f.created_at DESC
    ");
    $stmt->execute([$user_id]);
    $favorites = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Lỗi truy vấn dữ liệu: " . $e->getMessage());
}

// 5. Nếu sổ tay trống
if (empty($favorites)) {
    echo "<script>alert('Sổ tay của bạn đang trống, không thể xuất PDF!'); window.location.href='my_favorites.php';</script>";
    exit;
}

// 6. Xây dựng nội dung HTML cho PDF
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body { font-family: "DejaVu Sans", sans-serif; font-size: 13px; color: #333; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 25px; border-bottom: 2px solid #ffc107; padding-bottom: 10px; }
        .title { color: #0d6efd; font-size: 22px; font-weight: bold; text-transform: uppercase; }
        .info { font-style: italic; color: #666; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background-color: #f2f2f2; color: #0d6efd; padding: 10px; border: 1px solid #ddd; text-align: left; }
        td { padding: 10px; border: 1px solid #ddd; vertical-align: top; }
        .word { font-weight: bold; color: #d63384; font-size: 15px; }
        .pron { color: #6c757d; font-style: italic; font-size: 12px; }
        .meaning { font-weight: bold; color: #198754; }
        .example { font-size: 12px; color: #444; border-left: 2px solid #eee; padding-left: 5px; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Sổ Tay Từ Vựng Cá Nhân</div>
        <div class="info">Học viên: ' . htmlspecialchars($user_name) . ' | Tổng số: ' . count($favorites) . ' từ | Ngày xuất: ' . date('d/m/Y H:i') . '</div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">STT</th>
                <th width="25%">Từ vựng / Phiên âm</th>
                <th width="30%">Nghĩa tiếng Việt</th>
                <th width="40%">Ví dụ minh họa</th>
            </tr>
        </thead>
        <tbody>';

foreach ($favorites as $index => $v) {
    $html .= '
            <tr>
                <td align="center">' . ($index + 1) . '</td>
                <td>
                    <span class="word">' . htmlspecialchars($v['word']) . '</span><br>
                    <span class="pron">/' . htmlspecialchars($v['pronunciation']) . '/</span>
                </td>
                <td><span class="meaning">' . htmlspecialchars($v['meaning']) . '</span></td>
                <td><div class="example">' . htmlspecialchars($v['example']) . '</div></td>
            </tr>';
}

$html .= '
        </tbody>
    </table>
    <div class="footer">
        <p>© English Master - Chúc bạn học tập hiệu quả mỗi ngày!</p>
    </div>
</body>
</html>';

// 7. Cấu hình và Render PDF
try {
    $options = new Options();
    $options->set('defaultFont', 'DejaVu Sans'); // Bắt buộc để hiển thị Tiếng Việt
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true); 

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    // 8. Xuất file (Xóa buffer để tránh lỗi dữ liệu rác)
    if (ob_get_length()) ob_end_clean();

    $dompdf->stream("So_Tay_Tu_Vung_VIP.pdf", array("Attachment" => 1));
    exit;

} catch (Exception $e) {
    die("Lỗi khi tạo PDF: " . $e->getMessage());
}