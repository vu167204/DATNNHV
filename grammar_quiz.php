<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

// 1. Lấy grammar_id từ URL và ép kiểu thành số nguyên để bảo mật
$grammar_id = isset($_GET['grammar_id']) ? intval($_GET['grammar_id']) : 0;

// 2. Truy vấn lấy câu hỏi
$stmt = $conn->prepare("SELECT * FROM grammar_questions WHERE grammar_id = ?");
$stmt->execute([$grammar_id]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. Lấy thông tin bài học
$lesson_stmt = $conn->prepare("SELECT title FROM grammar_lessons WHERE id = ?");
$lesson_stmt->execute([$grammar_id]);
$lesson_info = $lesson_stmt->fetch(PDO::FETCH_ASSOC);
$lesson_title = $lesson_info ? $lesson_info['title'] : "Bài học ngữ pháp";

// 4. Xử lý trường hợp không có câu hỏi
if (!$questions) {
    echo "
    <div class='container mt-5 text-center'>
        <div class='alert border-0 shadow-sm bg-white p-5 rounded-4 animate-fade-in'>
            <i class='fas fa-ghost mb-3 d-block text-muted' style='font-size: 3rem;'></i>
            <h4 class='text-dark fw-bold'>Chưa có câu hỏi nào!</h4>
            <p class='text-muted'>Nội dung kiểm tra cho bài học này đang được cập nhật.</p>
            <a href='index.php' class='btn btn-primary mt-3 rounded-pill px-4'>Quay lại trang chủ</a>
        </div>
    </div>";
    require_once 'includes/footer.php';
    exit;
}
?>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    :root {
        --bg-quiz: #f0f4f8;
        --card-white: #ffffff;
        --primary-blue: #2563eb;
        --text-dark: #1e293b;
        --text-muted: #64748b;
        --border-light: #e2e8f0;
    }

    body { 
        background-color: var(--bg-quiz); 
        color: var(--text-dark); 
        font-family: 'Inter', sans-serif;
    }

    /* Header Quiz */
    .quiz-header-card {
        background: var(--card-white);
        border-radius: 20px;
        border: 1px solid var(--border-light);
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
    }

    .quiz-badge {
        background: #eff6ff;
        color: var(--primary-blue);
        padding: 6px 16px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.85rem;
    }

    /* Question Card */
    .question-card {
        background: var(--card-white);
        border-radius: 24px;
        border: 1px solid var(--border-light);
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.04);
        transition: transform 0.3s ease;
    }

    .q-number {
        background: var(--primary-blue);
        color: white;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-weight: 800;
        font-size: 0.9rem;
    }

    /* Options Custom Style */
    .option-label {
        display: flex;
        align-items: center;
        padding: 16px 20px;
        background: #f8fafc;
        border: 2px solid #f1f5f9;
        border-radius: 16px;
        color: var(--text-dark);
        cursor: pointer;
        transition: all 0.2s ease;
        font-weight: 500;
    }

    .option-label:hover {
        background: #f1f5f9;
        border-color: var(--border-light);
    }

    .opt-prefix {
        width: 28px;
        height: 28px;
        background: white;
        border: 1px solid var(--border-light);
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
        font-weight: 700;
        color: var(--text-muted);
        font-size: 0.8rem;
    }

    /* Checked State */
    .btn-check:checked + .option-label {
        background: #eff6ff;
        border-color: var(--primary-blue);
        color: var(--primary-blue);
    }

    .btn-check:checked + .option-label .opt-prefix {
        background: var(--primary-blue);
        color: white;
        border-color: var(--primary-blue);
    }

    /* Submit Button */
    .btn-submit-quiz {
        background: var(--primary-blue);
        color: white;
        border: none;
        padding: 18px 60px;
        border-radius: 50px;
        font-weight: 800;
        letter-spacing: 0.5px;
        box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2);
        transition: 0.3s;
    }

    .btn-submit-quiz:hover {
        background: #1d4ed8;
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(37, 99, 235, 0.3);
        color: white;
    }

    /* Progress bar (tùy chọn thêm) */
    .quiz-progress {
        height: 6px;
        background: #e2e8f0;
        border-radius: 10px;
        margin-top: 20px;
    }

    .animate-fade-in {
        animation: fadeInUp 0.5s ease forwards;
        opacity: 0;
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="quiz-wrapper py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <div class="quiz-header-card p-4 mb-5 animate-fade-in">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="quiz-badge"><i class="fas fa-tasks me-2"></i>Grammar Practice</span>
                        <span class="text-muted small fw-bold"><?php echo count($questions); ?> Questions</span>
                    </div>
                    <h2 class="text-dark fw-bold mb-0"><?php echo htmlspecialchars($lesson_title); ?></h2>
                    <div class="quiz-progress">
                        <div class="progress-bar bg-primary" style="width: 10%; border-radius: 10px;"></div>
                    </div>
                </div>

                <form action="check_grammar.php" method="POST" id="grammarQuizForm">
                    <input type="hidden" name="grammar_id" value="<?php echo $grammar_id; ?>">
                    
                    <?php foreach ($questions as $index => $q): ?>
                        <div class="question-card p-4 p-md-5 mb-4 animate-fade-in" style="animation-delay: <?php echo $index * 0.1; ?>s">
                            <div class="d-flex align-items-start mb-4">
                                <span class="q-number me-3"><?php echo $index + 1; ?></span>
                                <h5 class="text-dark fw-bold lh-base mb-0">
                                    <?php echo htmlspecialchars($q['question_text']); ?>
                                </h5>
                            </div>
                            
                            <div class="row g-3">
                                <?php foreach (['a', 'b', 'c', 'd'] as $opt): ?>
                                    <div class="col-12">
                                        <input class="btn-check" type="radio" 
                                               name="q_<?php echo $q['id']; ?>" 
                                               value="<?php echo strtoupper($opt); ?>" 
                                               id="gq_<?php echo $q['id']; ?>_<?php echo $opt; ?>" required>
                                        
                                        <label class="option-label w-100" for="gq_<?php echo $q['id']; ?>_<?php echo $opt; ?>">
                                            <span class="opt-prefix"><?php echo strtoupper($opt); ?></span>
                                            <span><?php echo htmlspecialchars($q['option_'.$opt]); ?></span>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <div class="text-center mt-5 mb-5 pt-3">
                        <button type="submit" class="btn-submit-quiz">
                            NỘP BÀI VÀ XEM KẾT QUẢ <i class="fas fa-check-double ms-2"></i>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>