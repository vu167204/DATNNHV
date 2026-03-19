<?php 
require_once '../config/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php"); exit();
}

$grammar_id = $_GET['grammar_id'] ?? 0;

// Lấy thông tin bài học
$lesson = $conn->prepare("SELECT title FROM grammar_lessons WHERE id = ?");
$lesson->execute([$grammar_id]);
$lesson_info = $lesson->fetch();

if (!$lesson_info) { die("Bài học không tồn tại."); }

// 1. Xử lý Thêm/Sửa câu hỏi
if (isset($_POST['save_question'])) {
    $q_id = $_POST['q_id'];
    $question_text = $_POST['question_text']; // Đã đổi tên theo DB
    $opt_a = $_POST['option_a'];
    $opt_b = $_POST['option_b'];
    $opt_c = $_POST['option_c'];
    $opt_d = $_POST['option_d'];
    $correct = $_POST['correct_option'];

    if ($q_id) {
        // Cập nhật câu hỏi (Dùng cột question_text)
        $stmt = $conn->prepare("UPDATE grammar_questions SET question_text=?, option_a=?, option_b=?, option_c=?, option_d=?, correct_option=? WHERE id=?");
        $stmt->execute([$question_text, $opt_a, $opt_b, $opt_c, $opt_d, $correct, $q_id]);
    } else {
        // Thêm câu hỏi mới
        $stmt = $conn->prepare("INSERT INTO grammar_questions (grammar_id, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([$grammar_id, $question_text, $opt_a, $opt_b, $opt_c, $opt_d, $correct]);
    }
    header("Location: grammar_questions_mgr.php?grammar_id=$grammar_id"); exit();
}

// 2. Xử lý Xóa câu hỏi
if (isset($_GET['delete_q'])) {
    $stmt = $conn->prepare("DELETE FROM grammar_questions WHERE id = ?");
    $stmt->execute([$_GET['delete_q']]);
    header("Location: grammar_questions_mgr.php?grammar_id=$grammar_id"); exit();
}

$questions = $conn->prepare("SELECT * FROM grammar_questions WHERE grammar_id = ? ORDER BY id ASC");
$questions->execute([$grammar_id]);
$q_list = $questions->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Quiz: <?php echo $lesson_info['title']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Quiz: <span class="text-primary"><?php echo htmlspecialchars($lesson_info['title']); ?></span></h3>
        <div>
            <a href="grammar_mgr.php" class="btn btn-secondary me-2">Quay lại</a>
            <button class="btn btn-primary" onclick="resetQForm()" data-bs-toggle="modal" data-bs-target="#qModal">
                <i class="fas fa-plus"></i> Thêm câu hỏi
            </button>
        </div>
    </div>

    <div class="row">
        <?php foreach($q_list as $index => $q): ?>
        <div class="col-12 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h6 class="fw-bold">Câu <?php echo $index + 1; ?>: <?php echo htmlspecialchars($q['question_text']); ?></h6>
                        <div>
                            <button onclick='editQ(<?php echo json_encode($q); ?>)' class="btn btn-sm btn-outline-warning border-0" data-bs-toggle="modal" data-bs-target="#qModal"><i class="fas fa-edit"></i></button>
                            <a href="?grammar_id=<?php echo $grammar_id; ?>&delete_q=<?php echo $q['id']; ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Xóa câu hỏi?')"><i class="fas fa-trash"></i></a>
                        </div>
                    </div>
                    <div class="row g-2 mt-2 small">
                        <div class="col-md-6 <?php echo $q['correct_option']=='A'?'text-success fw-bold':''; ?>">A. <?php echo htmlspecialchars($q['option_a']); ?></div>
                        <div class="col-md-6 <?php echo $q['correct_option']=='B'?'text-success fw-bold':''; ?>">B. <?php echo htmlspecialchars($q['option_b']); ?></div>
                        <div class="col-md-6 <?php echo $q['correct_option']=='C'?'text-success fw-bold':''; ?>">C. <?php echo htmlspecialchars($q['option_c']); ?></div>
                        <div class="col-md-6 <?php echo $q['correct_option']=='D'?'text-success fw-bold':''; ?>">D. <?php echo htmlspecialchars($q['option_d']); ?></div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="modal fade" id="qModal" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="POST">
      <div class="modal-header">
        <h5 class="modal-title" id="mTitle">Câu hỏi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="q_id" id="q_id">
        <div class="mb-3">
            <label class="form-label fw-bold">Nội dung câu hỏi</label>
            <textarea name="question_text" id="q_text" class="form-control" required></textarea>
        </div>
        <div class="row">
            <div class="col-6 mb-2"><input type="text" name="option_a" id="oa" class="form-control" placeholder="Đáp án A" required></div>
            <div class="col-6 mb-2"><input type="text" name="option_b" id="ob" class="form-control" placeholder="Đáp án B" required></div>
            <div class="col-6 mb-2"><input type="text" name="option_c" id="oc" class="form-control" placeholder="Đáp án C" required></div>
            <div class="col-6 mb-2"><input type="text" name="option_d" id="od" class="form-control" placeholder="Đáp án D" required></div>
        </div>
        <select name="correct_option" id="ocorr" class="form-select mt-2">
            <option value="A">A</option><option value="B">B</option><option value="C">C</option><option value="D">D</option>
        </select>
      </div>
      <div class="modal-footer">
        <button type="submit" name="save_question" class="btn btn-primary">Lưu lại</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function editQ(data) {
    document.getElementById('mTitle').innerText = "Sửa câu hỏi #" + data.id;
    document.getElementById('q_id').value = data.id;
    document.getElementById('q_text').value = data.question_text; // Sửa ở đây
    document.getElementById('oa').value = data.option_a;
    document.getElementById('ob').value = data.option_b;
    document.getElementById('oc').value = data.option_c;
    document.getElementById('od').value = data.option_d;
    document.getElementById('ocorr').value = data.correct_option;
}
function resetQForm() {
    document.getElementById('mTitle').innerText = "Thêm câu hỏi";
    document.getElementById('q_id').value = "";
    document.getElementById('q_text').value = "";
    document.getElementById('oa').value = ""; document.getElementById('ob').value = "";
    document.getElementById('oc').value = ""; document.getElementById('od').value = "";
}
</script>
</body>
</html>