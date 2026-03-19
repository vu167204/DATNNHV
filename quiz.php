<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

$lesson_id = isset($_GET['lesson_id']) ? intval($_GET['lesson_id']) : 0;

// Lấy danh sách câu hỏi
$stmt = $conn->prepare("SELECT * FROM questions WHERE lesson_id = ?");
$stmt->execute([$lesson_id]);
$questions = $stmt->fetchAll();

if (!$questions) {
    echo "<div class='container mt-5 text-center'><div class='alert bg-white shadow-sm text-secondary border-0 p-5 rounded-5'>🚀 Bài học này chưa có câu hỏi trắc nghiệm! Hãy quay lại sau nhé.</div></div>";
    exit;
}
?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<div class="quiz-wrapper py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="glass-container p-4 mb-5 d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="text-dark fw-800 mb-1">
                            <i class="fas fa-tasks text-primary me-2"></i>Luyện Tập Trắc Nghiệm
                        </h2>
                        <p class="text-muted mb-0 small">Chọn đáp án đúng nhất để kiểm tra kiến thức của bạn.</p>
                    </div>
                    <div class="quiz-badge">
                        <?php echo count($questions); ?> Câu hỏi
                    </div>
                </div>

                <form action="check_quiz.php" method="POST" id="quizForm">
                    <input type="hidden" name="lesson_id" value="<?php echo $lesson_id; ?>">
                    
                    <?php foreach ($questions as $index => $q): ?>
                        <div class="glass-card mb-4 animate-fade-in" style="animation-delay: <?php echo $index * 0.1; ?>s">
                            <div class="p-4 p-md-5">
                                <div class="d-flex align-items-start mb-4">
                                    <span class="q-index me-3"><?php echo $index + 1; ?></span>
                                    <h5 class="text-dark fw-700 lh-base mb-0">
                                        <?php echo htmlspecialchars($q['question_text']); ?>
                                    </h5>
                                </div>
                                
                                <div class="options-grid">
                                    <?php foreach (['a', 'b', 'c', 'd'] as $opt): ?>
                                        <div class="option-item mb-3">
                                            <input class="btn-check" type="radio" 
                                                   name="q_<?php echo $q['id']; ?>" 
                                                   value="<?php echo strtoupper($opt); ?>" 
                                                   id="q<?php echo $q['id'].$opt; ?>" required>
                                            <label class="btn-option w-100" for="q<?php echo $q['id'].$opt; ?>">
                                                <span class="opt-letter"><?php echo strtoupper($opt); ?></span>
                                                <span class="opt-text"><?php echo htmlspecialchars($q['option_'.$opt]); ?></span>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <div class="text-center mt-5 mb-5">
                        <button type="submit" class="btn-quiz-submit">
                            HOÀN THÀNH BÀI TẬP <i class="fas fa-paper-plane ms-2"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* Tổng thể Light Mode */
    body { 
        background-color: #f8fafc; /* Nền xám xanh cực nhẹ */
        color: #1e293b; 
        font-family: 'Plus Jakarta Sans', sans-serif; 
    }

    /* Glass Effects được chỉnh lại cho nền sáng */
    .glass-container {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    .glass-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 30px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.04);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .glass-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.06);
    }

    /* Chỉ số câu hỏi */
    .q-index {
        background: #eef2ff; /* Xanh Indigo nhạt */
        color: #4f46e5;
        min-width: 36px; height: 36px;
        display: flex; align-items: center; justify-content: center;
        border-radius: 12px; font-weight: 800; font-size: 0.95rem;
    }

    .quiz-badge {
        background: #f0fdf4; /* Xanh lá nhạt */
        color: #16a34a;
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.85rem;
        border: 1px solid #dcfce7;
    }

    /* Custom Radio Buttons (Đáp án) */
    .btn-option {
        display: flex;
        align-items: center;
        padding: 20px 24px;
        background: #ffffff;
        border: 2px solid #f1f5f9;
        border-radius: 20px;
        color: #475569;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        text-align: left;
    }

    .opt-letter {
        width: 32px; height: 32px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        margin-right: 18px;
        font-weight: 700;
        font-size: 0.85rem;
        color: #64748b;
        transition: all 0.2s;
    }

    .btn-option:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #1e293b;
        transform: translateX(8px); /* Hiệu ứng đẩy nhẹ sang phải */
    }

    /* Khi được chọn */
    .btn-check:checked + .btn-option {
        background: #f5f3ff; /* Indigo rất nhạt */
        border-color: #4f46e5;
        color: #4f46e5;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.1);
    }

    .btn-check:checked + .btn-option .opt-letter {
        background: #4f46e5;
        color: #ffffff;
        border-color: #4f46e5;
    }

    /* Nút Submit */
    .btn-quiz-submit {
        background: #4f46e5;
        color: #ffffff;
        border: none;
        padding: 22px 55px;
        border-radius: 50px;
        font-weight: 800;
        letter-spacing: 0.5px;
        box-shadow: 0 10px 25px rgba(79, 70, 229, 0.3);
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .btn-quiz-submit:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: 0 20px 30px rgba(79, 70, 229, 0.4);
        color: #fff;
    }

    /* Tiện ích bổ sung */
    .fw-800 { font-weight: 800; }
    .fw-700 { font-weight: 700; }

    /* Animations */
    .animate-fade-in {
        animation: fadeIn 0.6s ease forwards;
        opacity: 0;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(25px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .glass-card { border-radius: 20px; }
        .btn-option { padding: 15px 18px; }
    }
</style>

<script>
    // Giữ nguyên JS của bạn, chỉ thêm hiệu ứng loading cho đẹp
    document.getElementById('quizForm').onsubmit = function() {
        const btn = this.querySelector('.btn-quiz-submit');
        btn.innerHTML = '<i class="fas fa-circle-notch fa-spin me-2"></i> ĐANG CHẤM ĐIỂM...';
        btn.style.opacity = '0.8';
        btn.style.pointerEvents = 'none';
    };
</script>

<?php require_once 'includes/footer.php'; ?>