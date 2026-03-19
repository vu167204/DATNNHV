<?php
require_once 'config/db.php';
require_once 'includes/header.php';

// 1. Kiểm tra ID đề thi
if (!isset($_GET['id'])) {
    header("Location: vip_exam_list.php");
    exit();
}

$test_id = $_GET['id'];

// 2. Lấy thông tin đề thi
$stmt_test = $conn->prepare("SELECT * FROM mock_tests WHERE id = ?");
$stmt_test->execute([$test_id]);
$test = $stmt_test->fetch();

// 3. Lấy danh sách câu hỏi
$stmt_ques = $conn->prepare("SELECT id, question_text, option_a, option_b, option_c, option_d FROM questions WHERE test_id = ?");
$stmt_ques->execute([$test_id]);
$questions = $stmt_ques->fetchAll();

if (!$test || count($questions) == 0) {
    echo "<div class='container mt-5 text-center'><div class='alert bg-white shadow-sm border-0 p-5 rounded-4'>⚠️ Đề thi chưa sẵn sàng hoặc không tồn tại. <br><a href='index.php' class='btn btn-primary mt-3'>Quay lại</a></div></div>";
    exit();
}
?>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    :root {
        --bg-workspace: #f4f7fa;
        --primary-blue: #2563eb;
        --danger-red: #ef4444;
        --text-dark: #1e293b;
        --card-bg: #ffffff;
        --border-color: #e2e8f0;
    }

    body { background-color: var(--bg-workspace); color: var(--text-dark); font-family: 'Inter', sans-serif; }

    /* Layout Components */
    .glass-container {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 24px;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
    }

    .sidebar-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.04);
    }

    /* Question Styling */
    .question-number {
        background: var(--primary-blue);
        color: #ffffff;
        width: 38px; height: 38px;
        display: flex; align-items: center; justify-content: center;
        border-radius: 10px;
        font-weight: 800;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.2);
    }

    .custom-option { display: block; width: 100%; cursor: pointer; margin-bottom: 12px; }
    .custom-option input { display: none; }

    .option-box {
        display: flex; align-items: center;
        padding: 18px 22px;
        background: #f8fafc;
        border: 2px solid #f1f5f9;
        border-radius: 16px;
        transition: all 0.2s;
    }

    .option-letter {
        width: 30px; height: 30px;
        border: 1px solid var(--border-color);
        background: white;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin-right: 15px;
        font-weight: 700;
        color: var(--text-muted);
        font-size: 0.85rem;
    }

    .custom-option:hover .option-box { background: #f1f5f9; }

    .custom-option input:checked + .option-box {
        background: #eff6ff;
        border-color: var(--primary-blue);
    }

    .custom-option input:checked + .option-box .option-letter {
        background: var(--primary-blue);
        color: white;
        border-color: var(--primary-blue);
    }

    /* Timer & Progress */
    #timer { color: var(--danger-red); font-variant-numeric: tabular-nums; }
    
    .progress-track {
        height: 8px;
        background: #f1f5f9;
        border-radius: 10px;
        overflow: hidden;
    }

    .progress-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, var(--primary-blue), #60a5fa);
        transition: width 1s linear;
    }

    /* Navigation Dots */
    .q-nav-dot {
        width: 38px; height: 38px;
        background: white;
        border: 1.5px solid var(--border-color);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
        color: var(--text-muted);
        text-decoration: none;
    }

    .q-nav-dot.answered {
        background: #dcfce7;
        color: #166534;
        border-color: #86efac;
    }

    .q-nav-dot:hover { border-color: var(--primary-blue); color: var(--primary-blue); }

    /* Submit Button */
    .btn-submit-exam {
        width: 100%;
        padding: 20px;
        background: var(--primary-blue);
        color: white;
        border: none;
        border-radius: 50px;
        font-weight: 800;
        box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2);
        transition: 0.3s;
    }

    .btn-submit-exam:hover {
        transform: translateY(-3px);
        background: #1d4ed8;
        box-shadow: 0 15px 30px rgba(37, 99, 235, 0.3);
    }

    .sticky-sidebar { top: 20px; }
</style>

<div class="exam-workspace py-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="glass-container p-4 p-md-5 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-5 pb-3 border-bottom">
                        <div>
                            <span class="text-primary fw-bold small text-uppercase tracking-wider">MOCK TEST SYSTEM</span>
                            <h3 class="fw-800 text-dark mb-0 mt-1"><?php echo htmlspecialchars($test['test_name']); ?></h3>
                        </div>
                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold">
                            <i class="fas fa-crown me-1"></i> VIP EXAM
                        </span>
                    </div>

                    <form id="examForm" action="process_exam.php" method="POST">
                        <input type="hidden" name="test_id" value="<?php echo $test_id; ?>">
                        
                        <?php foreach ($questions as $index => $q): ?>
                            <div class="question-block mb-5 pb-4 border-bottom border-light" id="q-<?php echo $q['id']; ?>">
                                <div class="d-flex mb-4">
                                    <span class="question-number me-3"><?php echo $index + 1; ?></span>
                                    <h5 class="text-dark fw-bold lh-base mt-1"><?php echo htmlspecialchars($q['question_text']); ?></h5>
                                </div>
                                
                                <div class="options-list ps-md-5">
                                    <?php foreach (['a', 'b', 'c', 'd'] as $opt): ?>
                                        <label class="custom-option">
                                            <input type="radio" name="answer[<?php echo $q['id']; ?>]" value="<?php echo strtoupper($opt); ?>" required>
                                            <span class="option-box">
                                                <span class="option-letter"><?php echo strtoupper($opt); ?></span>
                                                <span class="option-val fw-500"><?php echo htmlspecialchars($q['option_'.$opt]); ?></span>
                                            </span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <button type="submit" class="btn-submit-exam">
                            HOÀN THÀNH VÀ NỘP BÀI NGAY <i class="fas fa-paper-plane ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="sticky-top sticky-sidebar">
                    <div class="sidebar-card p-4 text-center">
                        <h6 class="text-muted text-uppercase fw-800 small mb-3">Thời gian còn lại</h6>
                        <div id="timer" class="display-4 fw-800 mb-3">--:--</div>
                        
                        <div class="progress-track mb-4">
                            <div id="timerBar" class="progress-bar-fill" style="width: 100%"></div>
                        </div>

                        <div class="divider border-top my-4"></div>

                        <div class="exam-info text-start mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Tổng số câu hỏi:</span>
                                <span class="text-dark fw-bold"><?php echo count($questions); ?> câu</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Trạng thái:</span>
                                <span class="text-success fw-bold"><i class="fas fa-spinner fa-spin me-1"></i> Đang thi</span>
                            </div>
                        </div>

                        <div class="navigation-panel text-start">
                            <p class="text-dark fw-800 small mb-3">Bảng điều hướng câu hỏi:</p>
                            <div class="d-flex flex-wrap gap-2">
                                <?php foreach ($questions as $index => $q): ?>
                                    <a href="#q-<?php echo $q['id']; ?>" class="q-nav-dot" id="nav-q-<?php echo $q['id']; ?>">
                                        <?php echo $index + 1; ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3 p-3 bg-primary bg-opacity-10 rounded-4 border border-primary border-opacity-20">
                        <p class="small text-primary mb-0"><i class="fas fa-info-circle me-2"></i>Hệ thống tự động nộp bài khi hết thời gian.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. Countdown Logic
    let totalSeconds = <?php echo $test['duration'] * 60; ?>;
    let initialSeconds = totalSeconds;
    const timerDisplay = document.getElementById('timer');
    const timerBar = document.getElementById('timerBar');

    const countdown = setInterval(() => {
        let minutes = Math.floor(totalSeconds / 60);
        let seconds = totalSeconds % 60;

        timerDisplay.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        
        let percentage = (totalSeconds / initialSeconds) * 100;
        timerBar.style.width = percentage + "%";

        // Cảnh báo khi dưới 1 phút
        if(totalSeconds < 60) {
            timerDisplay.classList.add('animate-pulse');
        }

        if (totalSeconds <= 0) {
            clearInterval(countdown);
            window.onbeforeunload = null;
            document.getElementById('examForm').submit();
        }
        totalSeconds--;
    }, 1000);

    // 2. Navigation "Answered" State
    document.querySelectorAll('input[type="radio"]').forEach(radio => {
        radio.addEventListener('change', (e) => {
            // Lấy id câu hỏi từ thuộc tính name: answer[123]
            const name = e.target.name;
            const qId = name.substring(name.indexOf("[") + 1, name.indexOf("]"));
            const navDot = document.getElementById('nav-q-' + qId);
            if(navDot) navDot.classList.add('answered');
        });
    });

    // 3. Security & Anti-lost
    window.onbeforeunload = function() {
        return "Bạn có chắc muốn rời đi? Mọi dữ liệu bài làm sẽ bị mất!";
    };

    document.getElementById('examForm').onsubmit = function() {
        window.onbeforeunload = null;
    };
</script>

<?php require_once 'includes/footer.php'; ?>