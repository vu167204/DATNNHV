<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

// 1. Lấy ID bài học từ URL
$grammar_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

// 2. Truy vấn chi tiết bài học
$stmt = $conn->prepare("SELECT * FROM grammar_lessons WHERE id = ?");
$stmt->execute([$grammar_id]);
$lesson = $stmt->fetch(PDO::FETCH_ASSOC);

// 3. Kiểm tra nếu không tồn tại bài học
if (!$lesson) {
    echo "
    <div class='container mt-5 text-center'>
        <div class='error-card p-5 d-inline-block shadow-sm rounded-4 bg-white'>
            <h3 class='text-dark mb-4'>🚀 Bài học không tồn tại!</h3>
            <a href='index.php' class='btn btn-primary rounded-pill px-4'>Quay lại trang chủ</a>
        </div>
    </div>";
    require_once 'includes/footer.php';
    exit();
}

// 4. Kiểm tra quyền truy cập VIP
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : 'user';
if ($lesson['is_vip'] && $user_role !== 'vip' && $user_role !== 'admin') {
    echo "<script>window.location.href='upgrade.php';</script>";
    exit();
}

// 5. KIỂM TRA ĐIỀU KIỆN MỞ KHÓA (Phải đạt >= 7 điểm bài trước)
$stmt_prev = $conn->prepare("SELECT id, title FROM grammar_lessons WHERE id < ? ORDER BY id DESC LIMIT 1");
$stmt_prev->execute([$grammar_id]);
$prev_lesson = $stmt_prev->fetch();

if ($prev_lesson && $user_role !== 'admin' && $user_role !== 'vip') {
    $prev_id = $prev_lesson['id'];
    
    // --- SỬA LỖI TẠI ĐÂY: Đổi 'quiz_results' -> 'grammar_results' và 'lesson_id' -> 'grammar_id' ---
    $stmt_check = $conn->prepare("SELECT MAX(score) as high_score FROM grammar_results WHERE user_id = ? AND grammar_id = ?");
    $stmt_check->execute([$user_id, $prev_id]);
    $progress = $stmt_check->fetch();

    if (!$progress || $progress['high_score'] < 7) {
        ?>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-7 text-center">
                    <div class="article-card p-5 border-0 shadow-lg bg-white" style="border-top: 6px solid #ef4444 !important;">
                        <div class="mb-4">
                            <span class="fa-stack fa-4x">
                                <i class="fas fa-circle fa-stack-2x text-light"></i>
                                <i class="fas fa-lock fa-stack-1x text-danger"></i>
                            </span>
                        </div>
                        <h2 class="fw-800 text-dark mb-3">Nội dung này đang bị khóa!</h2>
                        <p class="text-muted fs-5 mb-4">
                            Để học bài <b>"<?php echo htmlspecialchars($lesson['title']); ?>"</b>, 
                            bạn cần hoàn thành bài tập của bài trước (<i><?php echo htmlspecialchars($prev_lesson['title']); ?></i>) 
                            với số điểm tối thiểu là <strong>7/10</strong>.
                        </p>
                        <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                            <a href="grammar_detail.php?id=<?php echo $prev_id; ?>" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-sm">
                                <i class="fas fa-arrow-left me-2"></i> Quay lại học bài trước
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        require_once 'includes/footer.php';
        exit();
    }
}
?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    :root {
        --bg-body: #f8fafc;
        --article-bg: #ffffff;
        --primary-blue: #4f46e5;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --border-color: #f1f5f9;
    }
    body { background-color: var(--bg-body); color: var(--text-main); font-family: 'Plus Jakarta Sans', sans-serif; line-height: 1.8; }
    .fw-800 { font-weight: 800; }
    .article-card { background: var(--article-bg); border: 1px solid #e2e8f0; border-radius: 32px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.04); }
    .grammar-header { border-bottom: 2px dashed var(--border-color); padding-bottom: 35px; margin-bottom: 45px; }
    .topic-label { background: #eef2ff; color: var(--primary-blue); font-weight: 800; font-size: 12px; text-transform: uppercase; }
    .summary-box { background: #f8fafc; border-left: 6px solid var(--primary-blue); padding: 25px; color: #475569; font-style: italic; font-size: 1.15rem; border-radius: 12px; }
    .grammar-body { font-size: 1.15rem; color: #334155; }
    .grammar-body h3 { color: var(--text-main); font-weight: 800; margin-top: 2rem; margin-bottom: 1rem; display: flex; align-items: center; }
    .grammar-body h3::before { content: ""; width: 12px; height: 12px; background: var(--primary-blue); border-radius: 3px; margin-right: 12px; }
    .btn-action-primary { background: var(--primary-blue); color: white !important; font-weight: 800; padding: 18px 40px; border-radius: 50px; text-decoration: none; transition: 0.3s; box-shadow: 0 10px 20px rgba(79, 70, 229, 0.2); }
    .btn-action-primary:hover { transform: translateY(-3px); box-shadow: 0 15px 25px rgba(79, 70, 229, 0.3); }
</style>

<div class="grammar-wrapper py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <article class="article-card p-4 p-md-5">
                    <div class="grammar-header text-center">
                        <span class="badge topic-label px-4 py-2 rounded-pill mb-3">
                            <i class="fas fa-graduation-cap me-2"></i>Grammar Lesson
                        </span>
                        <h1 class="display-5 fw-800 text-dark mb-4"><?php echo htmlspecialchars($lesson['title']); ?></h1>
                        <div class="summary-box mx-auto" style="max-width: 800px;">
                            <?php echo htmlspecialchars($lesson['summary']); ?>
                        </div>
                    </div>

                    <div class="grammar-body mb-5">
                        <?php echo $lesson['content']; ?>
                    </div>

                    <div class="mt-5 pt-5 border-top text-center">
                        <div class="d-flex flex-column flex-md-row justify-content-center align-items-center gap-4">
                            <a href="index.php" class="text-decoration-none text-muted fw-bold">
                                <i class="fas fa-chevron-left me-2"></i> Quay lại danh sách
                            </a>
                            <a href="grammar_quiz.php?grammar_id=<?php echo $lesson['id']; ?>" class="btn-action-primary">
                                LÀM BÀI TẬP KIỂM TRA <i class="fas fa-chevron-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>