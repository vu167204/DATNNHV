<?php
require_once 'config/db.php';
require_once 'includes/header.php';

// 1. Kiểm tra quyền VIP
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['vip', 'admin'])) {
    echo "<script>alert('Tính năng này dành cho VIP!'); window.location.href='index.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];

// 2. Lấy 10 từ ngẫu nhiên từ sổ tay của User
$stmt = $conn->prepare("
    SELECT v.* FROM vocabulary v 
    JOIN favorites f ON v.id = f.vocab_id 
    WHERE f.user_id = ? 
    ORDER BY RAND() LIMIT 10
");
$stmt->execute([$user_id]);
$quiz_data = $stmt->fetchAll();

// 3. Nếu sổ tay ít hơn 4 từ thì không đủ để tạo trắc nghiệm (4 đáp án)
if (count($quiz_data) < 4) {
    echo "<div class='container mt-5 text-center'>
            <div class='alert alert-info'>
                <i class='fas fa-info-circle me-2'></i>
                Bạn cần lưu ít nhất 4 từ vào sổ tay để có thể làm trắc nghiệm. 
                Hiện tại bạn mới có " . count($quiz_data) . " từ.
            </div>
            <a href='my_favorites.php' class='btn btn-primary rounded-pill'>Quay lại sổ tay</a>
          </div>";
    require_once 'includes/footer.php';
    exit;
}
?>

<div class="container mt-4">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-success"><i class="fas fa-tasks me-2"></i>Trắc nghiệm VIP</h2>
        <p class="text-muted">Ôn tập lại những từ vựng khó bạn đã lưu</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div id="quiz-container" class="card border-0 shadow-lg p-4">
                <div class="progress mb-4" style="height: 10px;">
                    <div id="progress-bar" class="progress-bar bg-success" role="progressbar" style="width: 0%"></div>
                </div>

                <div id="question-box">
                    <h3 class="text-center mb-4" id="question-text"></h3>
                    <div class="row g-3" id="options-container">
                        </div>
                </div>

                <div id="result-box" class="text-center d-none">
                    <h2 class="fw-bold mb-3">Hoàn thành!</h2>
                    <div class="display-3 text-primary mb-3"><span id="score">0</span>/10</div>
                    <p id="feedback-text"></p>
                    <button class="btn btn-success rounded-pill px-5" onclick="location.reload()">
                        Làm lại lượt mới
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const allVocab = <?php echo json_encode($quiz_data); ?>;
    let currentQuestion = 0;
    let score = 0;

    function loadQuestion() {
        const vocab = allVocab[currentQuestion];
        const questionText = document.getElementById('question-text');
        const optionsContainer = document.getElementById('options-container');
        const progressBar = document.getElementById('progress-bar');

        // Cập nhật tiến độ
        progressBar.style.width = ((currentQuestion / allVocab.length) * 100) + '%';
        questionText.innerHTML = `Nghĩa của từ <b class="text-primary">"${vocab.word}"</b> là gì?`;
        optionsContainer.innerHTML = '';

        // Tạo mảng đáp án (1 đúng + 3 sai ngẫu nhiên từ danh sách)
        let options = [vocab.meaning];
        let otherMeanings = allVocab
            .filter(v => v.meaning !== vocab.meaning)
            .map(v => v.meaning);
        
        // Trộn đáp án sai
        otherMeanings.sort(() => 0.5 - Math.random());
        options = options.concat(otherMeanings.slice(0, 3));
        options.sort(() => 0.5 - Math.random()); // Trộn tất cả

        options.forEach(opt => {
            const btn = document.createElement('div');
            btn.className = 'col-md-6';
            btn.innerHTML = `
                <button class="btn btn-outline-dark w-100 py-3 rounded-3 shadow-sm option-btn" 
                        onclick="checkAnswer(this, '${opt.replace(/'/g, "\\'")}', '${vocab.meaning.replace(/'/g, "\\")}')">
                    ${opt}
                </button>
            `;
            optionsContainer.appendChild(btn);
        });
    }

    function checkAnswer(btn, selected, correct) {
        // Vô hiệu hóa các nút khác
        const btns = document.querySelectorAll('.option-btn');
        btns.forEach(b => b.disabled = true);

        if (selected === correct) {
            btn.classList.replace('btn-outline-dark', 'btn-success');
            score++;
        } else {
            btn.classList.replace('btn-outline-dark', 'btn-danger');
            // Show đáp án đúng
            btns.forEach(b => {
                if (b.innerText.trim() === correct) b.classList.replace('btn-outline-dark', 'btn-success');
            });
        }

        setTimeout(() => {
            currentQuestion++;
            if (currentQuestion < allVocab.length) {
                loadQuestion();
            } else {
                showResult();
            }
        }, 1500);
    }

    function showResult() {
        document.getElementById('question-box').classList.add('d-none');
        document.getElementById('progress-bar').parentElement.classList.add('d-none');
        document.getElementById('result-box').classList.remove('d-none');
        document.getElementById('score').innerText = score;
        
        const feedback = document.getElementById('feedback-text');
        if (score === 10) feedback.innerText = "Tuyệt vời! Bạn đã thuộc hết từ vựng rồi.";
        else if (score >= 7) feedback.innerText = "Khá lắm! Cố gắng luyện tập thêm nhé.";
        else feedback.innerText = "Bạn nên xem lại sổ tay để ghi nhớ kỹ hơn.";
    }

    loadQuestion();
</script>

<style>
    .option-btn { transition: all 0.2s; font-weight: 500; }
    .option-btn:hover { transform: translateY(-2px); background-color: #f8f9fa; }
    #quiz-container { border-top: 5px solid #198754 !important; }
</style>

<?php require_once 'includes/footer.php'; ?>