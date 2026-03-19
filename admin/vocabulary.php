<?php 
require_once '../config/db.php';
require_once 'check_admin.php';

$lesson_id = $_GET['lesson_id'] ?? 0;

// Lấy tên bài học để hiển thị
$stmt = $conn->prepare("SELECT title FROM lessons WHERE id = ?");
$stmt->execute([$lesson_id]);
$lesson = $stmt->fetch();

if (!$lesson) { die("Bài học không tồn tại!"); }

// Lấy danh sách từ vựng của bài học này
$stmt = $conn->prepare("SELECT * FROM vocabulary WHERE lesson_id = ?");
$stmt->execute([$lesson_id]);
$vocabs = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý từ vựng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="lessons.php">Bài học</a></li>
            <li class="breadcrumb-item active"><?php echo $lesson['title']; ?></li>
          </ol>
        </nav>

        <div class="card shadow mb-4">
            <div class="card-header bg-info text-white">Thêm từ vựng mới</div>
            <div class="card-body">
                <form action="process_vocab.php" method="POST" class="row g-3">
                    <input type="hidden" name="lesson_id" value="<?php echo $lesson_id; ?>">
                    <div class="col-md-3">
                        <input type="text" name="word" class="form-control" placeholder="Từ tiếng Anh (VD: Hello)" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="meaning" class="form-control" placeholder="Nghĩa tiếng Việt" required>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="pronunciation" class="form-control" placeholder="Phiên âm">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="example" class="form-control" placeholder="Ví dụ">
                    </div>
                    <div class="col-md-1">
                        <button type="submit" name="add_vocab" class="btn btn-primary">Thêm</button>
                    </div>
                </form>
            </div>
        </div>

        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>Từ</th>
                    <th>Phiên âm</th>
                    <th>Nghĩa</th>
                    <th>Ví dụ</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($vocabs as $v): ?>
                <tr>
                    <td><strong><?php echo $v['word']; ?></strong></td>
                    <td><?php echo $v['pronunciation']; ?></td>
                    <td><?php echo $v['meaning']; ?></td>
                    <td><?php echo $v['example']; ?></td>
                    <td>
                        <a href="process_vocab.php?delete=<?php echo $v['id']; ?>&lesson_id=<?php echo $lesson_id; ?>" class="btn btn-danger btn-sm">Xóa</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>