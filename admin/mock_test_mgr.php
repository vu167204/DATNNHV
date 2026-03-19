<?php 
require_once '../config/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$query = "SELECT mt.*, (SELECT COUNT(*) FROM questions q WHERE q.test_id = mt.id) as total_questions 
          FROM mock_tests mt ORDER BY mt.id DESC";
$mock_tests = $conn->query($query)->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Đề thi - English Master</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root { --primary-dark: #2c3e50; }
        body { background-color: #f8f9fa; }
        .card { border: none; border-radius: 15px; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); }
        .table thead { background-color: var(--primary-dark); color: white; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fas fa-vial me-2 text-primary"></i>Quản lý Đề Mock Test</h2>
        <a href="dashboard.php" class="btn btn-secondary rounded-pill"><i class="fas fa-arrow-left me-2"></i>Quay lại</a>
    </div>

    <div class="card overflow-hidden">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Tên đề thi</th>
                        <th>Thời gian</th>
                        <th>Số câu</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($mock_tests as $test): ?>
                    <tr>
                        <td class="ps-4">#<?php echo $test['id']; ?></td>
                        <td><span class="fw-bold"><?php echo htmlspecialchars($test['test_name']); ?></span></td>
                        <td><span class="badge bg-dark"><?php echo $test['duration']; ?> phút</span></td>
                        <td><span class="badge bg-info text-dark"><?php echo $test['total_questions']; ?> câu</span></td>
                        <td class="text-center">
                            <a href="mock_test_detail.php?id=<?php echo $test['id']; ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i> Câu hỏi
                            </a>
                            <button onclick="openEditModal('<?php echo $test['id']; ?>', '<?php echo addslashes($test['test_name']); ?>', '<?php echo $test['duration']; ?>')" 
                                    class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Sửa đề
                            </button>
                            <a href="process_mock.php?action=delete&id=<?php echo $test['id']; ?>" 
                               class="btn btn-sm btn-danger" onclick="return confirm('Xóa toàn bộ đề này?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="editMockModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="process_mock.php?action=edit" method="POST" class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Cập nhật thông tin đề thi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" name="test_id" id="edit_id">
                <div class="mb-3">
                    <label class="form-label fw-bold">Tên đề thi</label>
                    <input type="text" name="test_name" id="edit_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Thời gian làm bài (phút)</label>
                    <input type="number" name="duration" id="edit_duration" class="form-control" min="1" required>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="submit" class="btn btn-primary px-4">Lưu thay đổi</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function openEditModal(id, name, duration) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_duration').value = duration;
    new bootstrap.Modal(document.getElementById('editMockModal')).show();
}
</script>
</body>
</html>