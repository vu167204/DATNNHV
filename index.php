<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: landing.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : 'user';

// Xử lý tìm kiếm
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// --- PHẦN 1: TỪ VỰNG ---
$all_stmt = $conn->query("SELECT id FROM lessons ORDER BY CASE WHEN level = 'Easy' THEN 1 WHEN level = 'Medium' THEN 2 WHEN level = 'Hard' THEN 3 END ASC, id ASC");
$full_path = $all_stmt->fetchAll(PDO::FETCH_COLUMN);

$scores_stmt = $conn->prepare("SELECT lesson_id, MAX(score) as max_score FROM results WHERE user_id = ? GROUP BY lesson_id");
$scores_stmt->execute([$user_id]);
$user_scores = $scores_stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$stmt = $conn->prepare("SELECT DISTINCT * FROM lessons WHERE title LIKE ? OR description LIKE ?");
$stmt->execute(["%$search%", "%$search%"]);
$vocabulary_lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);

// --- PHẦN 2: NGỮ PHÁP ---
$g_all_stmt = $conn->query("SELECT id FROM grammar_lessons ORDER BY id ASC");
$g_full_path = $g_all_stmt->fetchAll(PDO::FETCH_COLUMN);

$g_scores_stmt = $conn->prepare("SELECT grammar_id, MAX(score) as max_score FROM grammar_results WHERE user_id = ? GROUP BY grammar_id");
$g_scores_stmt->execute([$user_id]);
$g_user_scores = $g_scores_stmt->fetchAll(PDO::FETCH_KEY_PAIR);

$g_stmt = $conn->prepare("SELECT DISTINCT * FROM grammar_lessons WHERE title LIKE ? OR summary LIKE ? ORDER BY id ASC");
$g_stmt->execute(["%$search%", "%$search%"]);
$grammar_lessons = $g_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    :root {
        --primary: #4361ee;
        --vip: #f59e0b;
        --bg: #f8fafc;
        /* Màu cho độ khó */
        --easy-color: #10b981; /* Xanh lá */
        --medium-color: #f59e0b; /* Vàng cam */
        --hard-color: #ef4444; /* Đỏ */
    }

    body { background-color: var(--bg); font-family: 'Plus Jakarta Sans', sans-serif; }

    .vip-banner { 
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white; padding: 8px 20px; border-radius: 50px;
        font-weight: 700; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    }

    .lesson-card {
        background: white; border: 1px solid #edf2f7; border-radius: 24px;
        padding: 24px; transition: all 0.3s ease;
        height: 100%; display: flex; flex-direction: column; position: relative;
    }
    .lesson-card:hover:not(.is-locked) { transform: translateY(-8px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); }

    .is-locked { opacity: 0.7; filter: grayscale(0.5); }
    
    /* CSS cho Badge độ khó */
    .badge-level {
        padding: 5px 15px; border-radius: 50px; font-weight: 700; font-size: 0.75rem; text-transform: uppercase;
    }
    .level-easy { background: #ecfdf5; color: var(--easy-color); border: 1px solid #10b9814d; }
    .level-medium { background: #fffbeb; color: var(--medium-color); border: 1px solid #f59e0b4d; }
    .level-hard { background: #fef2f2; color: var(--hard-color); border: 1px solid #ef44444d; }

    .lock-overlay {
        position: absolute; inset: 0; background: rgba(255, 255, 255, 0.5);
        backdrop-filter: blur(4px); z-index: 5; border-radius: 24px;
        display: flex; align-items: center; justify-content: center; flex-direction: column;
    }

    .btn-main { background: var(--primary); color: white; border-radius: 14px; padding: 12px; font-weight: 700; border: none; transition: 0.3s; }
    .btn-main:hover:not(.disabled) { background: #3f37c9; color: white; }

    .search-box { background: white; border-radius: 18px; border: 1px solid #e2e8f0; padding: 8px 20px; }
</style>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-800 mb-3">Lộ Trình Học Tập</h1>
        <?php if($user_role === 'vip' || $user_role === 'admin'): ?>
            <div class="vip-banner"><i class="fas fa-crown"></i> THÀNH VIÊN VIP - UNLOCKED</div>
        <?php else: ?>
            <p class="text-muted">Đạt <span class="text-primary fw-bold">7.0 điểm</span> để mở khóa bài tiếp theo</p>
        <?php endif; ?>
    </div>

    <div class="row justify-content-center mb-5">
        <div class="col-md-6">
            <form action="" method="GET" class="search-box d-flex align-items-center">
                <input type="text" name="search" class="form-control border-0 shadow-none" placeholder="Tìm kiếm bài học..." value="<?= htmlspecialchars($search) ?>">
                <button class="btn btn-main px-4 ms-2">Tìm</button>
            </form>
        </div>
    </div>

    <ul class="nav nav-pills justify-content-center mb-5 gap-3" role="tablist">
        <li class="nav-item"><button class="nav-link active rounded-pill px-4 fw-bold" data-bs-toggle="pill" data-bs-target="#tab-vocab">Từ Vựng</button></li>
        <li class="nav-item"><button class="nav-link rounded-pill px-4 fw-bold" data-bs-toggle="pill" data-bs-target="#tab-grammar">Ngữ Pháp</button></li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="tab-vocab">
            <div class="row g-4">
                <?php foreach ($vocabulary_lessons as $lesson): 
                    $idx = array_search($lesson['id'], $full_path);
                    $unlocked = ($user_role === 'vip' || $user_role === 'admin' || $idx === 0 || (isset($full_path[$idx-1]) && ($user_scores[$full_path[$idx-1]] ?? 0) >= 7));
                    
                    // Xác định Class màu cho Level
                    $level_class = 'level-' . strtolower($lesson['level']);
                ?>
                <div class="col-lg-4 col-md-6">
                    <div class="lesson-card <?= !$unlocked ? 'is-locked' : '' ?>">
                        <?php if(!$unlocked): ?>
                            <div class="lock-overlay">
                                <i class="fas fa-lock fa-2x text-danger mb-2"></i>
                                <span class="fw-bold text-dark small">Khóa bài học</span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge-level <?= $level_class ?>"><?= $lesson['level'] ?></span>
                            <?php if(isset($user_scores[$lesson['id']])): ?>
                                <small class="fw-bold text-primary"><?= $user_scores[$lesson['id']]; ?>đ</small>
                            <?php endif; ?>
                        </div>
                        
                        <h5 class="fw-bold mb-2"><?= htmlspecialchars($lesson['title']) ?></h5>
                        <p class="text-muted small flex-grow-1"><?= mb_strimwidth($lesson['description'], 0, 90, "...") ?></p>
                        
                        <a href="<?= $unlocked ? 'lesson_detail.php?id='.$lesson['id'] : '#' ?>" class="btn btn-main mt-3 <?= !$unlocked ? 'disabled' : '' ?>">
                            <?= $unlocked ? 'Vào học ngay' : 'Đạt 7đ bài trước' ?>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-grammar">
            <div class="row g-4">
                <?php foreach ($grammar_lessons as $g): 
                    $g_idx = array_search($g['id'], $g_full_path);
                    $g_unlocked = ($user_role === 'vip' || $user_role === 'admin' || $g_idx === 0 || (isset($g_full_path[$g_idx-1]) && ($g_user_scores[$g_full_path[$g_idx-1]] ?? 0) >= 7));
                ?>
                <div class="col-md-6">
                    <div class="lesson-card <?= !$g_unlocked ? 'is-locked' : '' ?>">
                        <?php if(!$g_unlocked): ?>
                            <div class="lock-overlay">
                                <i class="fas fa-lock fa-2x text-danger mb-2"></i>
                                <span class="fw-bold text-dark small">Nâng VIP hoặc đạt 7đ bài trước</span>
                            </div>
                        <?php endif; ?>

                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="p-3 bg-light rounded-4 text-primary"><i class="fas fa-book-open"></i></div>
                            <div>
                                <h6 class="fw-bold mb-0"><?= htmlspecialchars($g['title']) ?></h6>
                                <small class="text-muted">Grammar Lesson</small>
                            </div>
                        </div>
                        <p class="text-muted small mb-4"><?= htmlspecialchars($g['summary']) ?></p>

                        <div class="d-flex gap-2">
                            <a href="<?= $g_unlocked ? 'grammar_detail.php?id='.$g['id'] : '#' ?>" class="btn btn-outline-primary w-100 rounded-pill fw-bold <?= !$g_unlocked ? 'disabled' : ''; ?>">Xem bài</a>
                            <a href="<?= $g_unlocked ? 'grammar_quiz.php?grammar_id='.$g['id'] : '#' ?>" class="btn btn-main w-100 rounded-pill <?= !$g_unlocked ? 'disabled' : ''; ?>">Làm Quiz</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>