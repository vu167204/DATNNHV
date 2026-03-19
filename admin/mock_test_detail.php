<?php 
require_once '../config/db.php';
session_start();

$test_id = $_GET['id'] ?? 0;
// Lấy thông tin đề
$test = $conn->prepare("SELECT * FROM mock_tests WHERE id = ?");
$test->execute([$test_id]);
$test_info = $test->fetch();

// Lấy danh sách câu hỏi
$questions = $conn->prepare("SELECT * FROM questions WHERE test_id = ?");
$questions->execute([$test_id]);
$all_q = $questions->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết câu hỏi - <?php echo $test_info['test_name']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between mb-4">
        <h4>Đề: <?php echo $test_info['test_name']; ?></h4>
        <a href="mock_test_mgr.php" class="btn btn-outline-secondary">Quay lại danh sách đề</a>
    </div>

    <?php foreach($all_q as $index => $q): ?>
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <form action="update_question.php" method="POST">
                <input type="hidden" name="q_id" value="<?php echo $q['id']; ?>">
                <input type="hidden" name="test_id" value="<?php echo $test_id; ?>">
                
                <div class="mb-2">
                    <label class="fw-bold">Câu <?php echo $index + 1; ?>:</label>
                    <textarea name="question_text" class="form-control" rows="2"><?php echo htmlspecialchars($q['question_text']); ?></textarea>
                </div>
                
                <div class="row g-2">
                    <div class="col-md-3">A: <input type="text" name="option_a" class="form-control form-control-sm" value="<?php echo htmlspecialchars($q['option_a']); ?>"></div>
                    <div class="col-md-3">B: <input type="text" name="option_b" class="form-control form-control-sm" value="<?php echo htmlspecialchars($q['option_b']); ?>"></div>
                    <div class="col-md-3">C: <input type="text" name="option_c" class="form-control form-control-sm" value="<?php echo htmlspecialchars($q['option_c']); ?>"></div>
                    <div class="col-md-3">D: <input type="text" name="option_d" class="form-control form-control-sm" value="<?php echo htmlspecialchars($q['option_d']); ?>"></div>
                </div>

                <div class="mt-3 d-flex justify-content-between align-items-center">
                    <div>
                        <span class="me-2">Đáp án đúng:</span>
                        <select name="correct_option" class="form-select d-inline-block w-auto">
                            <?php foreach(['A','B','C','D'] as $opt): ?>
                                <option value="<?php echo $opt; ?>" <?php echo ($q['correct_option'] == $opt) ? 'selected' : ''; ?>><?php echo $opt; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-success btn-sm">Lưu câu này</button>
                        <a href="delete_question.php?id=<?php echo $q['id']; ?>&test_id=<?php echo $test_id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa câu hỏi này?')">Xóa câu</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <?php endforeach; ?>
</div>
</body>
</html>