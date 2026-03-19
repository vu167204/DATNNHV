<?php 
require_once '../config/db.php';
require_once 'check_admin.php';

// Xử lý lấy danh sách bài học
$stmt = $conn->query("SELECT * FROM lessons ORDER BY id DESC");
$lessons = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý bài học | Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .table-container { background: white; border-radius: 10px; padding: 20px; box-shadow: 0 0 15px rgba(0,0,0,0.05); }
        .btn-action { margin-right: 5px; }
    </style>
</head>
<body class="bg-light">

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 bg-dark text-white min-vh-100 p-3">
            <h4 class="text-center text-primary mb-4">ADMIN</h4>
            <ul class="nav flex-column">
                <li class="nav-item mb-2"><a class="nav-link text-white" href="dashboard.php"><i class="fas fa-chart-line me-2"></i>Dashboard</a></li>
                <li class="nav-item mb-2"><a class="nav-link text-primary fw-bold" href="lessons.php"><i class="fas fa-book me-2"></i>Bài học</a></li>
                <li class="nav-item mb-2"><a class="nav-link text-white" href="../index.php"><i class="fas fa-home me-2"></i>Về trang chủ</a></li>
            </ul>
        </div>

        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-edit me-2 text-primary"></i>Quản lý bài học</h2>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addLessonModal">
                    <i class="fas fa-plus me-1"></i> Thêm bài học mới
                </button>
            </div>

            <div class="table-container">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">ID</th>
                            <th width="25%">Tên bài học</th>
                            <th width="35%">Mô tả</th>
                            <th width="35%" class="text-center">Quản lý nội dung & Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lessons as $l): ?>
                        <tr>
                            <td><?php echo $l['id']; ?></td>
                            <td class="fw-bold text-dark"><?php echo htmlspecialchars($l['title']); ?></td>
                            <td class="text-muted"><?php echo htmlspecialchars($l['description']); ?></td>
                            <td class="text-center">
                                <a href="vocabulary.php?lesson_id=<?php echo $l['id']; ?>" class="btn btn-info btn-sm text-white btn-action shadow-sm">
                                    <i class="fas fa-list"></i> Từ vựng
                                </a>
                                <a href="questions.php?lesson_id=<?php echo $l['id']; ?>" class="btn btn-warning btn-sm text-white btn-action shadow-sm">
                                    <i class="fas fa-question-circle"></i> Câu hỏi
                                </a>
                                <a href="process_lesson.php?delete=<?php echo $l['id']; ?>" 
                                   class="btn btn-danger btn-sm btn-action shadow-sm" 
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa bài học này? Mọi từ vựng và câu hỏi liên quan sẽ bị mất!')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (count($lessons) == 0): ?>
                            <tr><td colspan="4" class="text-center">Chưa có bài học nào. Hãy thêm mới!</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addLessonModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form action="process_lesson.php" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Thêm bài học mới</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <label class="form-label">Tiêu đề bài học</label>
            <input type="text" name="title" class="form-control" placeholder="Ví dụ: Động vật hoang dã" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mô tả bài học</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Mô tả ngắn gọn về nội dung..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
        <button type="submit" name="add_lesson" class="btn btn-primary">Lưu bài học</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>