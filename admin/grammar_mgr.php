<?php 
require_once '../config/db.php';
session_start();

// 1. Kiểm tra quyền Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php"); exit();
}

// 2. Xử lý Thêm/Sửa Chuyên đề
if (isset($_POST['save_grammar'])) {
    $id = $_POST['grammar_id'];
    $title = $_POST['title'];
    $content = $_POST['content'];

    if ($id) {
        $stmt = $conn->prepare("UPDATE grammar_lessons SET title = ?, content = ? WHERE id = ?");
        $stmt->execute([$title, $content, $id]);
        $msg = "Cập nhật thành công!";
    } else {
        $stmt = $conn->prepare("INSERT INTO grammar_lessons (title, content) VALUES (?, ?)");
        $stmt->execute([$title, $content]);
        $msg = "Thêm bài học mới thành công!";
    }
    header("Location: grammar_mgr.php?success=" . urlencode($msg)); exit();
}

// 3. Xử lý Xóa Chuyên đề
if (isset($_GET['delete'])) {
    $id_to_delete = $_GET['delete'];
    
    // Xóa các câu hỏi liên quan trước để tránh lỗi ràng buộc (nếu có)
    $stmt_q = $conn->prepare("DELETE FROM grammar_questions WHERE grammar_id = ?");
    $stmt_q->execute([$id_to_delete]);

    // Xóa bài học
    $stmt = $conn->prepare("DELETE FROM grammar_lessons WHERE id = ?");
    $stmt->execute([$id_to_delete]);
    
    header("Location: grammar_mgr.php?success=Da_xoa_bai_hoc"); exit();
}

// 4. Lấy danh sách bài học
$lessons = $conn->query("SELECT * FROM grammar_lessons ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Ngữ pháp - English Master</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .card { border: none; border-radius: 12px; }
        .table thead { background-color: #2c3e50; color: white; }
        .btn-quiz { background-color: #8e44ad; color: white; }
        .btn-quiz:hover { background-color: #7d3c98; color: white; }
        .sticky-form { position: sticky; top: 20px; }
    </style>
</head>
<body>

<div class="container-fluid py-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold"><i class="fas fa-graduation-cap text-primary me-2"></i>Quản lý Ngữ Pháp</h2>
                <p class="text-muted">Thêm, sửa nội dung bài học và các bài trắc nghiệm đi kèm.</p>
            </div>
            <a href="dashboard.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Quay lại Dashboard
            </a>
        </div>

        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> <?php echo htmlspecialchars($_GET['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm p-4 sticky-form">
                    <h5 class="fw-bold mb-3" id="form-title text-primary">Thêm bài học mới</h5>
                    <form method="POST">
                        <input type="hidden" name="grammar_id" id="grammar_id">
                        
                        <div class="mb-3">
                            <label class="form-label fw-600">Tiêu đề chuyên đề</label>
                            <input type="text" name="title" id="title" class="form-control" placeholder="Ví dụ: Thì Hiện tại đơn" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-600">Nội dung lý thuyết (Hỗ trợ HTML)</label>
                            <textarea name="content" id="content" class="form-control" rows="12" placeholder="Nhập nội dung bài học..." required></textarea>
                            <div class="form-text mt-2">
                                <small><i class="fas fa-info-circle me-1"></i>Mẹo: Bạn có thể dùng các thẻ &lt;b&gt;, &lt;i&gt;, &lt;br&gt; để định dạng văn bản.</small>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" name="save_grammar" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Lưu bài học
                            </button>
                            <button type="button" onclick="resetForm()" class="btn btn-light">
                                Hủy / Làm mới
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card shadow-sm overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-3" width="80">ID</th>
                                    <th>Tên bài học</th>
                                    <th class="text-center">Nội dung</th>
                                    <th class="text-end pe-3">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($lessons as $l): ?>
                                <tr>
                                    <td class="ps-3 text-muted">#<?php echo $l['id']; ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?php echo htmlspecialchars($l['title']); ?></div>
                                    </td>
                                    <td class="text-center text-muted small">
                                        <?php echo strlen(strip_tags($l['content'])) > 50 ? substr(strip_tags($l['content']), 0, 50)."..." : strip_tags($l['content']); ?>
                                    </td>
                                    <td class="text-end pe-3">
                                        <div class="btn-group">
                                            <a href="grammar_questions_mgr.php?grammar_id=<?php echo $l['id']; ?>" 
                                               class="btn btn-sm btn-quiz" title="Quản lý câu hỏi trắc nghiệm">
                                                <i class="fas fa-tasks"></i> Quiz
                                            </a>
                                            <button onclick="fillEdit(<?php echo $l['id']; ?>, '<?php echo addslashes($l['title']); ?>', `<?php echo addslashes($l['content']); ?>`)" 
                                                    class="btn btn-sm btn-warning" title="Sửa bài học">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="?delete=<?php echo $l['id']; ?>" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirm('CẢNH BÁO: Xóa bài học này sẽ xóa toàn bộ câu hỏi Quiz liên quan. Bạn có chắc không?')" 
                                               title="Xóa bài học">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(empty($lessons)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            <i class="fas fa-folder-open fa-3x mb-3"></i><br>
                                            Chưa có bài học ngữ pháp nào được tạo.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Hàm đưa dữ liệu từ bảng lên Form để sửa
function fillEdit(id, title, content) {
    document.getElementById('form-title').innerText = "Cập nhật bài học #" + id;
    document.getElementById('grammar_id').value = id;
    document.getElementById('title').value = title;
    document.getElementById('content').value = content;
    
    // Cuộn trang lên đầu form
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Hàm làm mới form
function resetForm() {
    document.getElementById('form-title').innerText = "Thêm bài học mới";
    document.getElementById('grammar_id').value = "";
    document.getElementById('title').value = "";
    document.getElementById('content').value = "";
}
</script>

</body>
</html>