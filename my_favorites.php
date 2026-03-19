<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

// 1. Kiểm tra đăng nhập và quyền (VIP hoặc Admin)
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['vip', 'admin'])) {
    echo "<script>alert('Tính năng này chỉ dành cho thành viên VIP!'); window.location.href='index.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];

// 2. Lấy danh sách từ vựng đã lưu
try {
    $stmt = $conn->prepare("
        SELECT v.*, f.created_at as saved_at 
        FROM vocabulary v 
        JOIN favorites f ON v.id = f.vocab_id 
        WHERE f.user_id = ? 
        ORDER BY f.created_at DESC
    ");
    $stmt->execute([$user_id]);
    $favorites = $stmt->fetchAll();
} catch (PDOException $e) {
    $favorites = [];
}
?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    :root {
        --primary-indigo: #4f46e5;
        --secondary-cyan: #06b6d4;
        --bg-light: #f8fafc;
        --card-white: #ffffff;
        --text-dark: #1e293b;
        --text-muted: #64748b;
        --danger-soft: #fef2f2;
    }

    body {
        background-color: var(--bg-light);
        color: var(--text-dark);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* Notebook Header */
    .notebook-header {
        background: white;
        border-bottom: 1px solid #e2e8f0;
        padding: 40px 0;
        margin-bottom: 40px;
    }

    /* Vocabulary Card Light */
    .vocab-card {
        background: var(--card-white);
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    .vocab-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        border-color: var(--primary-indigo);
    }

    .example-box {
        background: #f1f5f9;
        border-left: 4px solid var(--secondary-cyan);
        padding: 15px;
        border-radius: 12px;
    }

    /* Buttons Style */
    .btn-vip-action {
        background: var(--primary-indigo);
        color: white;
        border: none;
        font-weight: 700;
        padding: 12px 25px;
        border-radius: 50px;
        transition: 0.3s;
    }

    .btn-vip-action:hover {
        background: #4338ca;
        box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.4);
        color: white;
    }

    .btn-voice {
        width: 45px; height: 45px;
        border-radius: 14px;
        background: #eef2ff;
        border: none;
        color: var(--primary-indigo);
        display: flex; align-items: center; justify-content: center;
        transition: 0.2s;
    }

    .btn-voice:hover {
        background: var(--primary-indigo);
        color: white;
    }

    .stat-pill {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 600;
    }

    .animate-float {
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }
</style>

<div class="notebook-header">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-2">
                        <li class="breadcrumb-item small"><a href="index.php">Trang chủ</a></li>
                        <li class="breadcrumb-item active small" aria-current="page">Sổ tay VIP</li>
                    </ol>
                </nav>
                <h1 class="fw-800 text-dark mb-0">
                    <i class="fas fa-bookmark text-primary me-2 animate-float"></i>Sổ tay từ vựng VIP
                </h1>
                <p class="text-muted mt-2">Nơi lưu trữ và rèn luyện những từ vựng tinh hoa của bạn.</p>
            </div>
            
            <div class="d-flex align-items-center gap-3 mt-3 mt-md-0">
                <?php if (count($favorites) > 0): ?>
                    <a href="vip_flashcards.php" class="btn btn-vip-action shadow-sm">
                        <i class="fas fa-layer-group me-2"></i>Học Flashcard
                    </a>
                    <a href="export_pdf.php" class="btn btn-outline-dark rounded-pill px-4 fw-bold">
                        <i class="fas fa-file-pdf me-2"></i>PDF
                    </a>
                <?php endif; ?>
                
                <div class="stat-pill">
                    <span class="text-primary fw-800" id="fav-count"><?php echo count($favorites); ?></span> 
                    <span class="text-muted ms-1">từ</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container pb-5">
    <?php if (count($favorites) > 0): ?>
        <div class="row g-4" id="fav-container">
            <?php foreach ($favorites as $v): ?>
                <div class="col-lg-6" id="vocab-card-<?php echo $v['id']; ?>">
                    <div class="vocab-card h-100 p-4">
                        <div class="d-flex justify-content-between">
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-baseline gap-2 mb-1">
                                    <h2 class="fw-800 text-dark mb-0"><?php echo htmlspecialchars($v['word'] ?? ''); ?></h2>
                                    <span class="text-primary fw-600">/<?php echo htmlspecialchars($v['pronunciation'] ?? ''); ?>/</span>
                                </div>
                                
                                <h5 class="text-secondary fw-700 mb-3"><?php echo htmlspecialchars($v['meaning'] ?? ''); ?></h5>
                                
                                <?php if (!empty($v['example'])): ?>
                                    <div class="example-box mb-3">
                                        <p class="text-dark mb-0 fst-italic fw-500">
                                            "<?php echo htmlspecialchars($v['example']); ?>"
                                        </p>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="small text-muted">
                                    <i class="far fa-clock me-1"></i> 
                                    Đã lưu ngày: <?php echo !empty($v['saved_at']) ? date('d/m/Y', strtotime($v['saved_at'])) : 'N/A'; ?>
                                </div>
                            </div>

                            <div class="d-flex flex-column align-items-center gap-3 ms-3">
                                <button class="btn-voice" onclick="speak('<?php echo addslashes($v['word'] ?? ''); ?>')" title="Nghe phát âm">
                                    <i class="fas fa-volume-up fa-lg"></i>
                                </button>
                                
                                <button class="btn btn-link text-danger p-0 mt-auto text-decoration-none small fw-600" 
                                        onclick="confirmToggle(<?php echo $v['id']; ?>)">
                                    <i class="fas fa-trash-alt me-1"></i> Bỏ lưu
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5 bg-white rounded-5 border border-dashed p-5 mt-4">
            <div class="mb-4">
                <i class="fas fa-feather fa-4x text-light"></i>
            </div>
            <h3 class="fw-800">Chưa có từ vựng nào</h3>
            <p class="text-muted mb-4 max-w-500 mx-auto">Cuốn sổ tay của bạn đang đợi những từ vựng đầu tiên. Hãy bắt đầu lưu lại những từ mới khi học tập nhé!</p>
            <a href="index.php" class="btn btn-vip-action px-5">Khám phá từ mới ngay</a>
        </div>
    <?php endif; ?>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
function confirmToggle(vocabId) {
    if(confirm('Bạn muốn bỏ lưu từ này khỏi sổ tay?')) {
        toggleFavorite(vocabId);
    }
}

function toggleFavorite(vocabId) {
    $.ajax({
        url: 'ajax_favorite.php',
        type: 'POST',
        data: { vocab_id: vocabId },
        dataType: 'json',
        success: function(res) {
            if(res.success) {
                $(`#vocab-card-${vocabId}`).fadeOut(400, function() {
                    $(this).remove();
                    let currentCount = parseInt($('#fav-count').text());
                    let newCount = currentCount - 1;
                    $('#fav-count').text(newCount);
                    if(newCount === 0) location.reload();
                });
            } else {
                alert('Lỗi: ' + res.message);
            }
        },
        error: function() { alert('Lỗi kết nối máy chủ!'); }
    });
}

function speak(text) {
    window.speechSynthesis.cancel();
    const msg = new SpeechSynthesisUtterance(text);
    msg.lang = 'en-US';
    msg.rate = 0.85;
    window.speechSynthesis.speak(msg);
}
</script>

<?php require_once 'includes/footer.php'; ?>