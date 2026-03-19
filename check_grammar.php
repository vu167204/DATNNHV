<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

// 1. Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 2. Kiểm tra dữ liệu POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['grammar_id'])) {
    header("Location: index.php");
    exit();
}

$grammar_id = intval($_POST['grammar_id']);

// 3. Lấy thông tin bài học và danh sách câu hỏi
$stmt = $conn->prepare("SELECT * FROM grammar_questions WHERE grammar_id = ?");
$stmt->execute([$grammar_id]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$lesson_stmt = $conn->prepare("SELECT title FROM grammar_lessons WHERE id = ?");
$lesson_stmt->execute([$grammar_id]);
$lesson = $lesson_stmt->fetch(PDO::FETCH_ASSOC);
$lesson_title = $lesson ? $lesson['title'] : "Bài học ngữ pháp";

// 4. Xử lý chấm điểm
$total_questions = count($questions);
$correct_count = 0;
$user_results = []; // Mảng lưu chi tiết để hiển thị

foreach ($questions as $q) {
    // Lấy đáp án người dùng chọn từ POST (dạng q_1, q_2...)
    $user_ans = isset($_POST['q_' . $q['id']]) ? strtoupper($_POST['q_' . $q['id']]) : '';
    $correct_ans = strtoupper($q['correct_option']);
    
    $is_correct = ($user_ans === $correct_ans);
    if ($is_correct) {
        $correct_count++;
    }

    // Lưu chi tiết để hiển thị bên dưới
    $user_results[] = [
        'question' => $q['question_text'],
        'options' => [
            'A' => $q['option_a'],
            'B' => $q['option_b'],
            'C' => $q['option_c'],
            'D' => $q['option_d']
        ],
        'user_ans' => $user_ans,
        'correct_ans' => $correct_ans,
        'is_correct' => $is_correct,
        'explanation' => $q['explanation']
    ];
}

// Tính điểm thang 10
$score = ($total_questions > 0) ? round(($correct_count / $total_questions) * 10, 1) : 0;

// 5. Lưu kết quả vào Database (grammar_results)
// Kiểm tra xem user đã làm bài này chưa để update điểm cao nhất hoặc insert mới
$check_stmt = $conn->prepare("SELECT id, score FROM grammar_results WHERE user_id = ? AND grammar_id = ?");
$check_stmt->execute([$user_id, $grammar_id]);
$existing_result = $check_stmt->fetch(PDO::FETCH_ASSOC);

if ($existing_result) {
    // Nếu điểm mới cao hơn điểm cũ thì cập nhật
    if ($score > $existing_result['score']) {
        $update_stmt = $conn->prepare("UPDATE grammar_results SET score = ?, created_at = NOW() WHERE id = ?");
        $update_stmt->execute([$score, $existing_result['id']]);
    }
} else {
    // Insert mới
    $insert_stmt = $conn->prepare("INSERT INTO grammar_results (user_id, grammar_id, score) VALUES (?, ?, ?)");
    $insert_stmt->execute([$user_id, $grammar_id, $score]);
}

// Xác định màu sắc và lời khen dựa trên điểm số
if ($score == 10) {
    $msg = "Xuất sắc! Bạn là bậc thầy ngữ pháp! 🏆";
    $color_class = "text-success";
} elseif ($score >= 8) {
    $msg = "Làm tốt lắm! Kiến thức rất vững! 🔥";
    $color_class = "text-info";
} elseif ($score >= 5) {
    $msg = "Khá tốt, nhưng cần ôn tập thêm nhé. 💪";
    $color_class = "text-warning";
} else {
    $msg = "Đừng nản lòng! Hãy xem lại lý thuyết và thử lại. 📚";
    $color_class = "text-danger";
}
?>

<div class="result-wrapper py-5">
    <div class="container">
        <div class="text-center mb-5 animate-slide-down">
            <div class="glass-header d-inline-block p-5">
                <h5 class="text-white-50 mb-3">KẾT QUẢ BÀI HỌC: <span class="text-white fw-bold"><?php echo htmlspecialchars($lesson_title); ?></span></h5>
                <h1 class="display-1 fw-bold <?php echo $color_class; ?> mb-2 score-text"><?php echo $score; ?>/10</h1>
                <p class="fs-4 text-white mb-4"><?php echo $msg; ?></p>
                
                <div class="d-flex justify-content-center gap-3">
                    <a href="grammar_quiz.php?grammar_id=<?php echo $grammar_id; ?>" class="btn btn-outline-light rounded-pill px-4">
                        <i class="fas fa-redo me-2"></i>Làm lại
                    </a>
                    <a href="index.php" class="btn btn-info rounded-pill px-4 fw-bold">
                        <i class="fas fa-home me-2"></i>Về trang chủ
                    </a>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h4 class="text-white mb-4 border-start border-4 border-info ps-3">Chi tiết câu trả lời</h4>
                
                <?php foreach ($user_results as $index => $res): ?>
                    <div class="glass-card mb-4 p-4 animate-fade-in" style="animation-delay: <?php echo $index * 0.1; ?>s">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="badge <?php echo $res['is_correct'] ? 'bg-success' : 'bg-danger'; ?> px-3 py-2 rounded-pill">
                                Câu <?php echo $index + 1; ?>
                            </span>
                            <?php if($res['is_correct']): ?>
                                <span class="text-success fw-bold"><i class="fas fa-check-circle me-1"></i> Chính xác</span>
                            <?php else: ?>
                                <span class="text-danger fw-bold"><i class="fas fa-times-circle me-1"></i> Sai rồi</span>
                            <?php endif; ?>
                        </div>

                        <h5 class="text-white mb-3 fw-bold"><?php echo htmlspecialchars($res['question']); ?></h5>

                        <div class="options-review mb-3">
                            <?php foreach ($res['options'] as $key => $opt_text): 
                                // Logic tô màu đáp án
                                $class = "opt-normal"; // Mặc định
                                
                                // Nếu đây là đáp án ĐÚNG
                                if ($key === $res['correct_ans']) {
                                    $class = "opt-correct"; 
                                }
                                // Nếu đây là đáp án user chọn SAI
                                elseif ($key === $res['user_ans'] && !$res['is_correct']) {
                                    $class = "opt-wrong";
                                }
                                // User chọn đúng thì nó rơi vào case opt-correct ở trên rồi
                            ?>
                                <div class="p-3 mb-2 rounded border <?php echo $class; ?>">
                                    <span class="fw-bold me-2"><?php echo $key; ?>.</span> 
                                    <?php echo htmlspecialchars($opt_text); ?>
                                    
                                    <?php if($class === 'opt-correct'): ?>
                                        <i class="fas fa-check float-end mt-1"></i>
                                    <?php elseif($class === 'opt-wrong'): ?>
                                        <i class="fas fa-times float-end mt-1"></i>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <?php if (!empty($res['explanation'])): ?>
                            <div class="alert bg-info bg-opacity-10 border-info border-opacity-25 text-info mt-3">
                                <i class="fas fa-lightbulb me-2 text-warning"></i>
                                <strong>Giải thích:</strong> <?php echo htmlspecialchars($res['explanation']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<style>
    body { background-color: #050a18; color: #fff; font-family: 'Inter', sans-serif; }
    
    .glass-header {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(20px);
        border-radius: 30px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 15px 40px rgba(0,0,0,0.4);
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.02);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
    }

    .score-text {
        text-shadow: 0 0 20px currentColor;
    }

    /* Styles cho đáp án trong phần xem lại */
    .opt-normal {
        background: rgba(255, 255, 255, 0.02);
        border-color: rgba(255, 255, 255, 0.1) !important;
        color: rgba(255, 255, 255, 0.6);
    }

    .opt-correct {
        background: rgba(46, 204, 113, 0.15) !important;
        border-color: #2ecc71 !important;
        color: #2ecc71;
        font-weight: 600;
    }

    .opt-wrong {
        background: rgba(231, 76, 60, 0.15) !important;
        border-color: #e74c3c !important;
        color: #e74c3c;
        opacity: 0.8;
    }

    .animate-slide-down { animation: slideDown 0.8s ease-out; }
    .animate-fade-in { animation: fadeIn 0.6s ease-out forwards; opacity: 0; }
    
    @keyframes slideDown { from { transform: translateY(-30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
    @keyframes fadeIn { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
</style>

<?php require_once 'includes/footer.php'; ?>