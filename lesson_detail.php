<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: landing.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : 'user';

// 1. Lấy ID bài học
$lesson_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 2. Lấy thông tin bài học
$stmt_lesson = $conn->prepare("SELECT * FROM lessons WHERE id = ?");
$stmt_lesson->execute([$lesson_id]);
$lesson = $stmt_lesson->fetch();

if (!$lesson) {
    echo "<div class='container mt-5 text-center'><div class='alert alert-warning border-0 shadow-sm'>⚠️ Bài học không tồn tại!</div><a href='index.php' class='btn btn-primary rounded-pill px-4'>Quay lại danh sách</a></div>";
    require_once 'includes/footer.php';
    exit;
}

// 3. Lấy từ vựng
$sql_vocab = "SELECT v.*, 
             (SELECT COUNT(*) FROM favorites f WHERE f.vocab_id = v.id AND f.user_id = ?) as is_fav
             FROM vocabulary v WHERE v.lesson_id = ?";
$stmt_vocab = $conn->prepare($sql_vocab);
$stmt_vocab->execute([$user_id, $lesson_id]);
$vocabs = $stmt_vocab->fetchAll();
?>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
    :root {
        --bg-body: #f8fafc;
        --card-bg: #ffffff;
        --primary-blue: #2563eb;
        --text-dark: #1e293b;
        --text-muted: #64748b;
        --border-color: #e2e8f0;
        --accent-gold: #f59e0b;
        --success-green: #22c55e;
        --danger-red: #ef4444;
    }

    body { 
        background-color: var(--bg-body); 
        color: var(--text-dark); 
        font-family: 'Inter', sans-serif;
    }

    /* Header Section */
    .lesson-header {
        background: white;
        padding: 60px 0 40px 0;
        border-bottom: 1px solid var(--border-color);
        margin-bottom: 40px;
    }
    .level-badge {
        background: #eff6ff;
        color: var(--primary-blue);
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Vocab Card Style */
    .vocab-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        transition: all 0.3s ease;
        height: 100%;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .vocab-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 20px -5px rgba(0,0,0,0.1);
        border-color: var(--primary-blue);
    }

    .word-title {
        color: var(--primary-blue);
        font-weight: 800;
        font-size: 1.75rem;
    }

    .pronunciation {
        color: var(--text-muted);
        font-family: 'Lucida Sans', sans-serif;
        font-size: 0.95rem;
    }

    /* Action Buttons */
    .btn-tool {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
        font-size: 1.1rem;
    }
    .btn-tool.audio { background: #eff6ff; color: var(--primary-blue); }
    .btn-tool.audio:hover { background: var(--primary-blue); color: white; }
    
    .btn-tool.mic { background: #fff1f2; color: var(--danger-red); }
    .btn-tool.mic:hover { background: var(--danger-red); color: white; }

    .mic-active { 
        animation: pulse-mic 1.2s infinite; 
        background-color: var(--danger-red) !important; 
        color: white !important; 
    }
    @keyframes pulse-mic {
        0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); }
        70% { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
        100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
    }

    .btn-fav { background: transparent; border: none; cursor: pointer; padding: 0; }
    .star-icon { color: #cbd5e1; font-size: 1.5rem; transition: 0.2s; }
    .star-icon.fas { color: var(--accent-gold); }

    /* Example Box */
    .example-box {
        background: #f8fafc;
        border-left: 4px solid var(--border-color);
        padding: 12px 16px;
        border-radius: 0 12px 12px 0;
    }

    /* Feedback */
    .feedback-toast {
        padding: 10px 15px;
        border-radius: 12px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-top: 15px;
    }
    .success-voice { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .fail-voice { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

    /* Final CTA */
    .btn-quiz-cta {
        display: inline-block;
        padding: 16px 40px;
        background: var(--primary-blue);
        color: white !important;
        border-radius: 50px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);
        transition: 0.3s;
    }
    .btn-quiz-cta:hover {
        transform: translateY(-2px) scale(1.02);
        background: #1d4ed8;
        box-shadow: 0 20px 25px -5px rgba(37, 99, 235, 0.4);
    }
</style>

<div class="lesson-header">
    <div class="container text-center">
        <span class="badge level-badge mb-3 px-3 py-2 rounded-pill"><?php echo htmlspecialchars($lesson['level']); ?> Level</span>
        <h1 class="display-5 fw-bold text-dark mb-3"><?php echo htmlspecialchars($lesson['title']); ?></h1>
        <p class="text-muted fs-5 mx-auto" style="max-width: 800px;"><?php echo htmlspecialchars($lesson['description']); ?></p>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        <?php foreach ($vocabs as $v): ?>
            <div class="col-lg-6">
                <div class="vocab-card p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="d-flex align-items-center gap-3">
                                <h2 class="word-title mb-0"><?php echo htmlspecialchars($v['word']); ?></h2>
                                <button class="btn-fav" onclick="handleFavorite(this, <?php echo $v['id']; ?>)">
                                    <i class="<?php echo ($v['is_fav'] > 0) ? 'fas' : 'far'; ?> fa-star star-icon"></i>
                                </button>
                            </div>
                            <div class="pronunciation mt-1">/<?php echo htmlspecialchars($v['pronunciation']); ?>/</div>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn-tool audio" onclick="playTTS('<?php echo addslashes($v['word']); ?>')" title="Nghe phát âm">
                                <i class="fas fa-volume-up"></i>
                            </button>
                            <button id="mic-btn-<?php echo $v['id']; ?>" class="btn-tool mic" 
                                    onclick="startRecognition('<?php echo addslashes($v['word']); ?>', <?php echo $v['id']; ?>)" title="Luyện đọc">
                                <i class="fas fa-microphone"></i>
                            </button>
                        </div>
                    </div>

                    <div class="meaning-section mb-3">
                        <small class="text-uppercase fw-bold text-muted" style="font-size: 10px; letter-spacing: 0.5px;">Nghĩa của từ</small>
                        <h5 class="fw-bold mt-1"><?php echo htmlspecialchars($v['meaning']); ?></h5>
                    </div>

                    <div class="example-box">
                        <small class="text-muted d-block mb-1" style="font-size: 11px;">Ví dụ:</small>
                        <p class="mb-0 fst-italic text-dark">"<?php echo htmlspecialchars($v['example']); ?>"</p>
                    </div>

                    <div id="feedback-<?php echo $v['id']; ?>" class="feedback-toast d-none"></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="text-center mt-5 pt-4">
        <a href="quiz.php?lesson_id=<?php echo $lesson_id; ?>" class="btn-quiz-cta">
            BẮT ĐẦU KIỂM TRA NGAY <i class="fas fa-arrow-right ms-2"></i>
        </a>
    </div>
</div>

<script>
// Xử lý Favorite
function handleFavorite(btn, vocabId) {
    const icon = $(btn).find('i');
    $.ajax({
        url: 'ajax_favorite.php',
        method: 'POST',
        data: { vocab_id: vocabId },
        dataType: 'json',
        success: function(res) {
            if(res.success) {
                if(res.action === 'added') {
                    icon.removeClass('far').addClass('fas');
                } else {
                    icon.removeClass('fas').addClass('far');
                }
            }
        }
    });
}

// Máy đọc TTS
function playTTS(text) {
    window.speechSynthesis.cancel();
    const msg = new SpeechSynthesisUtterance(text);
    msg.lang = 'en-US';
    msg.rate = 0.85; // Đọc chậm một chút để người học dễ nghe
    window.speechSynthesis.speak(msg);
}

// Nhận diện giọng nói
function startRecognition(targetWord, vocabId) {
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    if (!SpeechRecognition) return alert("Trình duyệt của bạn không hỗ trợ tính năng này.");

    const recognition = new SpeechRecognition();
    recognition.lang = 'en-US';
    const feedback = document.getElementById('feedback-' + vocabId);
    const micBtn = document.getElementById('mic-btn-' + vocabId);

    feedback.className = 'feedback-toast alert-light border d-block';
    feedback.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Đang nghe...';
    micBtn.classList.add('mic-active');

    recognition.start();

    recognition.onresult = function(event) {
        const transcript = event.results[0][0].transcript.toLowerCase().trim();
        const target = targetWord.toLowerCase().trim();
        const isCorrect = (transcript === target || transcript.includes(target));

        feedback.className = isCorrect ? 'feedback-toast success-voice d-block' : 'feedback-toast fail-voice d-block';
        feedback.innerHTML = isCorrect ? 
            `<i class="fas fa-check-circle me-2"></i> Chính xác! (${transcript})` : 
            `<i class="fas fa-times-circle me-2"></i> Chưa đúng. Bạn đọc là: "${transcript}"`;
        
        // Log kết quả (nếu có API lưu log)
        fetch('save_pronunciation_log.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ vocab_id: vocabId, recognized_text: transcript, is_correct: isCorrect })
        });
    };

    recognition.onspeechend = () => { 
        recognition.stop(); 
        micBtn.classList.remove('mic-active'); 
    };
    
    recognition.onerror = () => { 
        feedback.className = 'feedback-toast fail-voice d-block';
        feedback.innerHTML = "Lỗi kết nối hoặc micro, hãy thử lại!"; 
        micBtn.classList.remove('mic-active'); 
    };
}
</script>

<?php require_once 'includes/footer.php'; ?>