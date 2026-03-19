<?php 
require_once '../config/db.php';
require_once 'check_admin.php';

$lesson_id = $_GET['lesson_id'] ?? 0;

// Lấy tên bài học
$stmt = $conn->prepare("SELECT title FROM lessons WHERE id = ?");
$stmt->execute([$lesson_id]);
$lesson = $stmt->fetch();

if (!$lesson) { die("Bài học không tồn tại!"); }

// Lấy danh sách câu hỏi hiện có
$stmt = $conn->prepare("SELECT * FROM questions WHERE lesson_id = ?");
$stmt->execute([$lesson_id]);
$questions = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý câu hỏi - <?php echo $lesson['title']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="lessons.php">Bài học</a></li>
            <li class="breadcrumb-item active">Câu hỏi cho: <?php echo $lesson['title']; ?></li>
          </ol>
        </nav>

        <div class="card shadow mb-4">
            <div class="card-header bg-warning text-dark fw-bold">Thêm câu hỏi trắc nghiệm mới</div>
            <div class="card-body">
                <form action="process_question.php" method="POST">
                    <input type="hidden" name="lesson_id" value="<?php echo $lesson_id; ?>">
                    <div class="mb-3">
                        <label class="form-label">Nội dung câu hỏi</label>
                        <input type="text" name="question_text" class="form-control" placeholder="Ví dụ: 'Apple' nghĩa là gì?" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-2">A: <input type="text" name="a" class="form-control" required></div>
                        <div class="col-md-6 mb-2">B: <input type="text" name="b" class="form-control" required></div>
                        <div class="col-md-6 mb-2">C: <input type="text" name="c" class="form-control" required></div>
                        <div class="col-md-6 mb-2">D: <input type="text" name="d" class="form-control" required></div>
                    </div>
                    <div class="mt-3 w-25">
                        <label class="form-label fw-bold text-danger">Đáp án đúng</label>
                        <select name="correct" class="form-select">
                            <option value="A">A</option><option value="B">B</option>
                            <option value="C">C</option><option value="D">D</option>
                        </select>
                    </div>
                    <button type="submit" name="add_question" class="btn btn-success mt-3">Lưu câu hỏi</button>
                </form>
            </div>
        </div>

        <div class="table-responsive bg-white p-3 rounded shadow-sm">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Câu hỏi</th>
                        <th>Đáp án đúng</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($questions as $q): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($q['question_text']); ?></td>
                        <td><span class="badge bg-success"><?php echo $q['correct_option']; ?></span></td>
                        <td>
                            <a href="process_question.php?delete=<?php echo $q['id']; ?>&lesson_id=<?php echo $lesson_id; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Xóa câu hỏi này?')">Xóa</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>