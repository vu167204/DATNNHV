<?php
require_once 'config/db.php';
require_once 'includes/header.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

/**
 * CẬP NHẬT TRUY VẤN:
 * 1. Thêm điều kiện WHERE t.status = 1 để chỉ hiện đề thi đang kích hoạt.
 * 2. Sử dụng HAVING total_questions > 0 (tùy chọn) để ẩn các đề trống.
 */
$query = "
    SELECT t.*, COUNT(q.id) as total_questions 
    FROM mock_tests t 
    LEFT JOIN questions q ON t.id = q.test_id 
    WHERE t.status = 1
    GROUP BY t.id 
    HAVING total_questions > 0
    ORDER BY t.created_at DESC
";

try {
    $stmt = $conn->query($query);
    $tests = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Trường hợp bảng chưa có cột status, câu query trên sẽ lỗi. 
    // Ta fallback về query cũ để trang web không bị sập.
    $query_fallback = "
        SELECT t.*, COUNT(q.id) as total_questions 
        FROM mock_tests t 
        LEFT JOIN questions q ON t.id = q.test_id 
        GROUP BY t.id 
        ORDER BY t.created_at DESC
    ";
    $tests = $conn->query($query_fallback)->fetchAll(PDO::FETCH_ASSOC);
}
?>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    :root {
        --bg-lobby: #f8fafc;
        --primary-blue: #2563eb;
        --vip-gold: #f59e0b;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --card-white: #ffffff;
        --border-color: #e2e8f0;
    }

    body {
        background-color: var(--bg-lobby);
        color: var(--text-main);
        font-family: 'Inter', sans-serif;
    }

    /* Page Header */
    .lobby-header {
        background: white;
        padding: 60px 0;
        border-bottom: 1px solid var(--border-color);
        margin-bottom: 40px;
        background-image: radial-gradient(#e2e8f0 0.5px, transparent 0.5px);
        background-size: 20px 20px;
    }

    .vip-badge-premium {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #92400e;
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 800;
        font-size: 0.75rem;
        letter-spacing: 1px;
        border: 1px solid #fcd34d;
        display: inline-flex;
        align-items: center;
        box-shadow: 0 4px 6px -1px rgba(245, 158, 11, 0.1);
    }

    /* Exam Card Style */
    .exam-card {
        background: var(--card-white);
        border: 1px solid var(--border-color);
        border-radius: 24px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .exam-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
        border-color: var(--primary-blue);
    }

    /* Status Badges */
    .badge-info-soft {
        background: #eff6ff;
        color: var(--primary-blue);
        padding: 6px 14px;
        border-radius: 10px;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .badge-count-soft {
        background: #f1f5f9;
        color: var(--text-muted);
        padding: 6px 14px;
        border-radius: 10px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .test-title {
        color: var(--text-main);
        font-weight: 800;
        font-size: 1.35rem;
        margin-bottom: 15px;
        line-height: 1.4;
    }

    .test-desc {
        color: var(--text-muted);
        font-size: 0.95rem;
        line-height: 1.6;
    }

    /* Action Button */
    .btn-exam-action {
        background: var(--primary-blue);
        color: white;
        border: none;
        padding: 14px;
        border-radius: 14px;
        font-weight: 700;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.3s;
        font-size: 0.95rem;
        width: 100%;
    }

    .btn-exam-action:hover {
        background: #1d4ed8;
        color: white;
        box-shadow: 0 10px 20px -5px rgba(37, 99, 235, 0.4);
    }

    .icon-glow {
        color: var(--primary-blue);
        text-shadow: 0 0 15px rgba(37, 99, 235, 0.3);
    }

    .empty-state {
        text-align: center;
        padding: 100px 0;
        color: var(--text-muted);
    }
</style>

<div class="lobby-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center flex-wrap gap-3 mb-3">
                    <h2 class="fw-800 text-dark mb-0" style="font-weight: 800;">
                        <i class="fas fa-rocket icon-glow me-2"></i>Phòng Luyện Thi VIP
                    </h2>
                    <div class="vip-badge-premium">
                        <i class="fas fa-crown me-2"></i> KHÓA HỌC PREMIUM
                    </div>
                </div>
                <p class="text-muted fs-5 mb-0">Rèn luyện kỹ năng với hệ thống đề thi chuẩn cấu trúc, có giải thích chi tiết.</p>
            </div>
        </div>
    </div>
</div>

<div class="container pb-5">
    <?php if (empty($tests)): ?>
        <div class="empty-state">
            <i class="fas fa-box-open fa-4x mb-4 opacity-25"></i>
            <h3>Chưa có đề thi nào khả dụng</h3>
            <p>Vui lòng quay lại sau hoặc liên hệ quản trị viên.</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($tests as $test): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="exam-card">
                        <div class="p-4 d-flex flex-column h-100">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="badge-info-soft">
                                    <i class="far fa-clock me-1"></i> <?php echo $test['duration']; ?> phút
                                </div>
                                <div class="badge-count-soft">
                                    <i class="fas fa-list-ol me-1"></i> <?php echo $test['total_questions']; ?> câu hỏi
                                </div>
                            </div>

                            <h4 class="test-title"><?php echo htmlspecialchars($test['test_name']); ?></h4>
                            
                            <p class="test-desc mb-4 flex-grow-1 text-secondary">
                                <?php 
                                    $desc = $test['description'] ?? 'Đề thi tổng hợp kỹ năng, bám sát ma trận kiến thức mới nhất.';
                                    echo htmlspecialchars(mb_strimwidth($desc, 0, 120, "...")); 
                                ?>
                            </p>

                            <div class="pt-4 border-top border-light mt-auto">
                                <a href="vip_exam_start.php?id=<?php echo $test['id']; ?>" class="btn-exam-action">
                                    BẮT ĐẦU THI <i class="fas fa-chevron-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>