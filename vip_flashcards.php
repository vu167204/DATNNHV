<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['vip', 'admin'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Lấy danh sách từ vựng từ sổ tay
$stmt = $conn->prepare("
    SELECT v.* FROM vocabulary v 
    JOIN favorites f ON v.id = f.vocab_id 
    WHERE f.user_id = ?
");
$stmt->execute([$user_id]);
$flashcards = $stmt->fetchAll();
?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

<style>
    :root {
        --primary-main: #4f46e5;
        --secondary-gold: #b45309;
        --bg-flashcard: #f8fafc;
        --card-white: #ffffff;
    }

    body { 
        background-color: var(--bg-flashcard); 
        color: #1e293b; 
        font-family: 'Plus Jakarta Sans', sans-serif; 
    }

    /* 3D Flashcard Logic */
    .flashcard-container {
        perspective: 2000px;
        width: 100%;
        max-width: 500px;
        height: 350px;
        margin: 0 auto;
        cursor: pointer;
    }

    .flashcard-inner {
        position: relative;
        width: 100%;
        height: 100%;
        transition: transform 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
        transform-style: preserve-3d;
    }

    .flashcard-inner.flipped { transform: rotateY(180deg); }

    .card-face {
        position: absolute;
        width: 100%;
        height: 100%;
        backface-visibility: hidden;
        border-radius: 32px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 40px;
        box-shadow: 0 10px 30px -5px rgba(0,0,0,0.05), 0 20px 25px -5px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
    }

    /* Mặt trước: English */
    .card-front {
        background: white;
        background-image: radial-gradient(#e2e8f0 1px, transparent 1px);
        background-size: 20px 20px;
    }

    /* Mặt sau: Meaning */
    .card-back {
        background: #fffcf0; /* Nền hơi vàng nhẹ cho mặt nghĩa */
        transform: rotateY(180deg);
        border-color: #fde68a;
    }

    .badge-lang {
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        padding: 6px 16px;
        border-radius: 50px;
        margin-bottom: 25px;
    }

    .badge-en { background: #eef2ff; color: #4f46e5; }
    .badge-vi { background: #fef3c7; color: #b45309; }

    /* Controls */
    .btn-nav-light {
        width: 55px; height: 55px;
        border-radius: 50%;
        background: white;
        border: 1px solid #e2e8f0;
        color: #64748b;
        transition: 0.3s;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
    }

    .btn-nav-light:hover:not(:disabled) {
        background: var(--primary-main);
        color: white;
        transform: translateY(-2px);
    }

    .btn-nav-light:disabled { opacity: 0.4; cursor: not-allowed; }

    .btn-voice-circle {
        width: 60px; height: 60px;
        border-radius: 50%;
        background: var(--primary-main);
        color: white;
        border: none;
        box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.4);
        transition: 0.2s;
        margin-top: 20px;
    }

    .btn-voice-circle:hover { transform: scale(1.1); background: #4338ca; }

    .progress-bar-container {
        width: 200px;
        height: 6px;
        background: #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        margin: 0 auto 20px;
    }

    #progress-fill {
        height: 100%;
        background: var(--primary-main);
        width: 0%;
        transition: width 0.4s ease;
    }
</style>

<div class="py-5">
    <div class="container text-center">
        <div class="mb-5">
            <h2 class="fw-800 text-dark mb-1">
                <i class="fas fa-layer-group text-primary me-2"></i>Flashcards Thông Minh
            </h2>
            <p class="text-muted">Chạm vào thẻ để lật mặt, nhấn mũi tên để chuyển từ.</p>
        </div>

        <?php if (count($flashcards) > 0): ?>
            <div id="flashcard-box">
                <div class="progress-bar-container">
                    <div id="progress-fill"></div>
                </div>

                <div class="flashcard-container" onclick="toggleFlip()">
                    <div class="flashcard-inner" id="card-inner">
                        <div class="card-face card-front">
                            <span class="badge-lang badge-en">English</span>
                            <h1 class="display-3 fw-800 text-dark mb-2" id="word-text">...</h1>
                            <p class="text-primary fs-4 fw-600 mb-4" id="pronunciation-text">/.../</p>
                            <button class="btn-voice-circle" onclick="event.stopPropagation(); playCurrentWord()">
                                <i class="fas fa-volume-up fa-lg"></i>
                            </button>
                        </div>
                        
                        <div class="card-face card-back">
                            <span class="badge-lang badge-vi">Meaning</span>
                            <h2 class="fw-800 text-dark mb-4" id="meaning-text">...</h2>
                            <div style="height: 2px; width: 40px; background: #fde68a; margin-bottom: 20px;"></div>
                            <p class="text-muted fs-5 fst-italic px-4" id="example-text">"..."</p>
                        </div>
                    </div>
                </div>

                <div class="mt-5 d-flex justify-content-center align-items-center gap-4">
                    <button class="btn-nav-light" onclick="prevCard()" id="btn-prev">
                        <i class="fas fa-arrow-left"></i>
                    </button>
                    
                    <div class="px-3 py-2 bg-white rounded-pill border shadow-sm fw-800 text-dark">
                        <span id="card-index">1</span> <span class="text-muted mx-1">/</span> <span class="text-muted"><?php echo count($flashcards); ?></span>
                    </div>

                    <button class="btn-nav-light" onclick="nextCard()" id="btn-next">
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        <?php else: ?>
            <div class="bg-white p-5 rounded-5 border border-dashed text-center mt-5">
                <div class="mb-4">
                    <i class="fas fa-clone fa-4x text-light"></i>
                </div>
                <h4 class="fw-700">Chưa có Flashcard nào</h4>
                <p class="text-muted mb-4">Hãy lưu những từ vựng bạn muốn học vào sổ tay VIP để luyện tập.</p>
                <a href="index.php" class="btn btn-primary rounded-pill px-5 fw-bold py-2">Quay lại bài học</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    const cards = <?php echo json_encode($flashcards); ?>;
    let currentIndex = 0;

    function toggleFlip() {
        document.getElementById('card-inner').classList.toggle('flipped');
    }

    function updateCard() {
        if (cards.length === 0) return;
        const card = cards[currentIndex];
        const total = cards.length;
        
        // Reset lật trước khi đổi nội dung
        document.getElementById('card-inner').classList.remove('flipped');

        // Cập nhật nội dung (delay nhẹ để mượt hơn khi đang lật lại)
        setTimeout(() => {
            document.getElementById('word-text').innerText = card.word;
            document.getElementById('pronunciation-text').innerText = '/' + card.pronunciation + '/';
            document.getElementById('meaning-text').innerText = card.meaning;
            document.getElementById('example-text').innerText = card.example ? `"${card.example}"` : "Chưa có ví dụ cho từ này.";
            document.getElementById('card-index').innerText = currentIndex + 1;
            
            // Cập nhật progress bar
            const progress = ((currentIndex + 1) / total) * 100;
            document.getElementById('progress-fill').style.width = progress + '%';
        }, 150);

        // Vô hiệu hóa nút
        document.getElementById('btn-prev').disabled = (currentIndex === 0);
        document.getElementById('btn-next').disabled = (currentIndex === total - 1);
    }

    function nextCard() {
        if (currentIndex < cards.length - 1) {
            currentIndex++;
            updateCard();
        }
    }

    function prevCard() {
        if (currentIndex > 0) {
            currentIndex--;
            updateCard();
        }
    }

    function playCurrentWord() {
        window.speechSynthesis.cancel();
        const msg = new SpeechSynthesisUtterance(cards[currentIndex].word);
        msg.lang = 'en-US';
        msg.rate = 0.8;
        window.speechSynthesis.speak(msg);
    }

    // Khởi tạo card đầu tiên
    updateCard();
</script>

<?php require_once 'includes/footer.php'; ?>