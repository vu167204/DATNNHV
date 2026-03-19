<?php
require_once 'config/db.php';
require_once 'includes/header.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['test_id'])) {
    header("Location: vip_exam_list.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$test_id = $_POST['test_id'];
$user_answers = isset($_POST['answer']) ? $_POST['answer'] : [];

// 2. Lấy đáp án đúng và chi tiết câu hỏi
$stmt = $conn->prepare("SELECT id, correct_option, explanation, question_text FROM questions WHERE test_id = ?");
$stmt->execute([$test_id]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_questions = count($questions);
$correct_count = 0;
$results_detail = [];

foreach ($questions as $q) {
    $q_id = $q['id'];
    $user_choice = isset($user_answers[$q_id]) ? $user_answers[$q_id] : 'N/A';
    $is_correct = ($user_choice === $q['correct_option']);
    if ($is_correct) $correct_count++;

    $results_detail[] = [
        'question' => $q['question_text'],
        'user_choice' => $user_choice,
        'correct_option' => $q['correct_option'],
        'explanation' => $q['explanation'],
        'is_correct' => $is_correct
    ];
}

$score = ($total_questions > 0) ? ($correct_count / $total_questions) * 10 : 0;
$percentage = ($total_questions > 0) ? round(($correct_count / $total_questions) * 100) : 0;

// --- PHẦN SỬA ĐỔI: Lưu vào bảng mock_test_results ---
try {
    // Sửa tên bảng từ exam_results thành mock_test_results và khớp thứ tự các cột của bạn
    $stmt_save = $conn->prepare("INSERT INTO mock_test_results (user_id, test_id, score, total_questions, correct_answers) VALUES (?, ?, ?, ?, ?)");
    $stmt_save->execute([$user_id, $test_id, $score, $total_questions, $correct_count]);
} catch (PDOException $e) {
    // Để trống để tránh hiện lỗi SQL ra màn hình người dùng
}
// --- KẾT THÚC PHẦN SỬA ---
?>

<style>
    :root {
        --primary-color: #4361ee;
        --success-color: #2ec4b6;
        --danger-color: #e71d36;
        --warning-color: #ff9f1c;
        --bg-light: #f8f9fc;
    }

    body { 
        background-color: var(--bg-light); 
        color: #2b2d42; 
        font-family: 'Segoe UI', Roboto, sans-serif;
    }
    
    /* Header Result Card */
    .result-header-card {
        background: white;
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    .score-display {
        background: linear-gradient(135deg, var(--primary-color), #4895ef);
        color: white;
        padding: 40px;
        border-radius: 20px;
    }

    .score-circle {
        width: 150px;
        height: 150px;
        background: rgba(255,255,255,0.2);
        border: 5px solid rgba(255,255,255,0.3);
        border-radius: 50%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }

    .score-number { font-size: 3.5rem; font-weight: 800; line-height: 1; }
    .score-text { font-size: 0.8rem; font-weight: 600; opacity: 0.8; }

    /* Stat Boxes */
    .stat-card {
        background: #f1f4ff;
        border-radius: 15px;
        padding: 20px;
        border: 1px solid rgba(67, 97, 238, 0.1);
        text-align: center;
    }

    /* Question Cards */
    .question-result-card {
        background: white;
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        margin-bottom: 25px;
        border-left: 6px solid #ddd;
        transition: transform 0.2s;
    }

    .question-result-card:hover { transform: translateY(-3px); }
    .card-correct { border-left-color: var(--success-color); }
    .card-wrong { border-left-color: var(--danger-color); }

    .badge-result {
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.8rem;
    }

    .choice-box {
        padding: 15px;
        border-radius: 12px;
        margin-top: 10px;
        border: 1px solid #edf2f7;
    }

    .explanation-section {
        background: #fffdf5;
        border-left: 4px solid var(--warning-color);
        padding: 15px;
        border-radius: 0 10px 10px 0;
        margin-top: 15px;
    }

    .btn-action {
        padding: 12px 25px;
        border-radius: 12px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-main { background-color: var(--primary-color); color: white; border: none; }
    .btn-main:hover { background-color: #3046c4; box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3); }

    .btn-outline { border: 2px solid var(--primary-color); color: var(--primary-color); background: transparent; }
    .btn-outline:hover { background: var(--primary-color); color: white; }

    @media print {
        .btn-action, .header, nav { display: none; }
        body { background: white; }
    }
</style>

<div class="container py-5">
    <div class="result-header-card p-4 p-md-5 mb-5">
        <div class="row align-items-center">
            <div class="col-lg-5 mb-4 mb-lg-0">
                <div class="score-display text-center">
                    <div class="score-circle mb-3">
                        <span class="score-number"><?php echo number_format($score, 1); ?></span>
                        <span class="score-text">ĐIỂM</span>
                    </div>
                    <h4 class="fw-bold mt-3">Hoàn thành bài thi!</h4>
                    <p class="mb-0 opacity-75">Hệ thống đã ghi nhận kết quả của bạn.</p>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="px-md-4">
                    <h3 class="fw-bold mb-4 text-dark">Thống kê chi tiết</h3>
                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <div class="stat-card">
                                <h2 class="fw-bold text-primary mb-0"><?php echo $correct_count; ?></h2>
                                <p class="text-muted small mb-0">Câu trả lời đúng</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-card">
                                <h2 class="fw-bold text-success mb-0"><?php echo $percentage; ?>%</h2>
                                <p class="text-muted small mb-0">Tỷ lệ chính xác</p>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 justify-content-center justify-content-lg-start">
                        <a href="vip_exam_list.php" class="btn btn-action btn-outline text-decoration-none">
                            <i class="fas fa-redo me-2"></i>Làm đề khác
                        </a>
                        <button onclick="window.print()" class="btn btn-action btn-main">
                            <i class="fas fa-print me-2"></i>In kết quả
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex align-items-center mb-4">
                <div style="width: 5px; height: 25px; background: var(--primary-color); border-radius: 10px;" class="me-3"></div>
                <h4 class="fw-bold mb-0">Review đáp án</h4>
            </div>

            <?php foreach ($results_detail as $index => $res): ?>
                <div class="card question-result-card <?php echo $res['is_correct'] ? 'card-correct' : 'card-wrong'; ?>">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-bold text-muted small">CÂU HỎI <?php echo $index + 1; ?></span>
                            <?php if($res['is_correct']): ?>
                                <span class="badge-result bg-success text-white"><i class="fas fa-check me-1"></i> Đúng</span>
                            <?php else: ?>
                                <span class="badge-result bg-danger text-white"><i class="fas fa-times me-1"></i> Sai</span>
                            <?php endif; ?>
                        </div>

                        <h5 class="fw-bold mb-4" style="line-height: 1.6;"><?php echo htmlspecialchars($res['question']); ?></h5>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="choice-box bg-light">
                                    <span class="d-block small text-muted">Lựa chọn của bạn:</span>
                                    <span class="fw-bold <?php echo $res['is_correct'] ? 'text-success' : 'text-danger'; ?>">
                                        <?php echo $res['user_choice']; ?>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="choice-box bg-white border-primary border-opacity-25">
                                    <span class="d-block small text-muted">Đáp án chính xác:</span>
                                    <span class="fw-bold text-primary"><?php echo $res['correct_option']; ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="explanation-section mt-4">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-lightbulb text-warning me-2"></i>
                                <span class="fw-bold text-dark small">GIẢI THÍCH CHI TIẾT</span>
                            </div>
                            <?php if ($_SESSION['role'] === 'vip' || $_SESSION['role'] === 'admin'): ?>
                                <p class="mb-0 text-muted small" style="line-height: 1.7;">
                                    <?php echo nl2br(htmlspecialchars($res['explanation'])); ?>
                                </p>
                            <?php else: ?>
                                <div class="text-center py-2">
                                    <p class="text-muted small mb-1 italic">Vui lòng nâng cấp VIP để xem giải thích chi tiết.</p>
                                    <a href="upgrade.php" class="text-primary text-decoration-none small fw-bold">Nâng cấp ngay <i class="fas fa-chevron-right ms-1"></i></a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>