<?php 
require_once '../config/db.php';
session_start();

// 1. Kiểm tra quyền Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// 2. Lấy số liệu thống kê tổng quát
$count_users = $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
$count_lessons = $conn->query("SELECT COUNT(*) FROM lessons")->fetchColumn();
$count_vocab = $conn->query("SELECT COUNT(*) FROM vocabulary")->fetchColumn();

// --- Thống kê Ngữ pháp & Tổng lượt thi ---
$count_grammar = $conn->query("SELECT COUNT(*) FROM grammar_lessons")->fetchColumn() ?? 0;
$count_results = $conn->query("SELECT (SELECT COUNT(*) FROM results) + (SELECT COUNT(*) FROM grammar_results)")->fetchColumn() ?? 0;

// 3. Thống kê doanh thu
$total_revenue = $conn->query("SELECT SUM(amount) FROM transactions WHERE status = 'completed'")->fetchColumn() ?? 0;

// 4. Lấy dữ liệu người dùng mới nhất
$recent_users = $conn->query("SELECT username, email, role FROM users ORDER BY id DESC LIMIT 5")->fetchAll();

// --- Lấy danh sách ngữ pháp để hiển thị trong Modal ---
$grammar_list = $conn->query("SELECT id, title FROM grammar_lessons ORDER BY id DESC")->fetchAll();

// --- Lấy danh sách Mock Test ---
$mock_tests = $conn->query("SELECT * FROM mock_tests ORDER BY id DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống Quản trị - English Master</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root { --sidebar-width: 260px; --primary-dark: #2c3e50; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { width: var(--sidebar-width); height: 100vh; position: fixed; background: var(--primary-dark); color: white; z-index: 1000; }
        .sidebar .nav-link { color: rgba(255,255,255,0.7); border-radius: 8px; margin: 4px 15px; padding: 12px 15px; transition: 0.3s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #34495e; color: #f1c40f; }
        .main-content { margin-left: var(--sidebar-width); padding: 30px; }
        .stat-card { border: none; border-radius: 15px; overflow: hidden; transition: transform 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .icon-box { width: 55px; height: 55px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .bg-gradient-revenue { background: linear-gradient(45deg, #2ecc71, #27ae60); color: white; }
        .bg-gradient-grammar { background: linear-gradient(45deg, #9b59b6, #8e44ad); color: white; }
    </style>
</head>
<body>

<?php if(isset($_SESSION['msg'])): ?>
    <script>alert("<?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?>");</script>
<?php endif; ?>

<div class="sidebar d-flex flex-column p-3">
    <div class="text-center mb-4 mt-2">
        <h4 class="fw-bold text-warning"><i class="fas fa-user-shield me-2"></i>ADMIN PANEL</h4>
    </div>
    <hr class="text-secondary">
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item"><a href="dashboard.php" class="nav-link active"><i class="fas fa-chart-line me-2"></i> Tổng quan</a></li>
        <li><a href="users.php" class="nav-link"><i class="fas fa-users me-2"></i> Quản lý người dùng</a></li>
        <li><a href="lessons.php" class="nav-link"><i class="fas fa-book me-2"></i> Quản lý Từ vựng</a></li>
        <li><a href="grammar_mgr.php" class="nav-link"><i class="fas fa-graduation-cap me-2"></i> Quản lý Ngữ pháp</a></li>
        <li><a href="mock_test_mgr.php" class="nav-link"><i class="fas fa-vial me-2"></i> Quản lý Mock Test</a></li>
        <li><a href="transactions.php" class="nav-link"><i class="fas fa-money-bill-wave me-2"></i> Quản lý doanh thu</a></li>
        <li class="mt-4"><small class="text-muted ms-3 text-uppercase">Hệ thống</small></li>
        <li><a href="../index.php" class="nav-link"><i class="fas fa-external-link-alt me-2"></i> Xem trang chính</a></li>
    </ul>
    <hr class="text-secondary">
    <a href="../logout.php" class="btn btn-outline-danger border-0 w-100 py-2"><i class="fas fa-sign-out-alt me-2"></i> Đăng xuất</a>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Bảng điều khiển</h2>
            <p class="text-muted">Chào mừng trở lại, Admin!</p>
        </div>
        <div class="text-end">
            <span class="badge bg-white text-dark shadow-sm p-2 px-3 border">
                <i class="far fa-calendar-alt me-2 text-primary"></i><?php echo date('d/m/Y'); ?>
            </span>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card stat-card shadow-sm border-0 bg-gradient-revenue h-100">
                <div class="card-body">
                    <p class="mb-1 opacity-75 small uppercase">Tổng doanh thu</p>
                    <h2 class="fw-bold mb-0"><?php echo number_format($total_revenue); ?>đ</h2>
                    <i class="fas fa-coins position-absolute end-0 bottom-0 m-3 opacity-25 fa-3x"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card shadow-sm border-0 bg-gradient-grammar h-100">
                <div class="card-body">
                    <p class="mb-1 opacity-75 small uppercase">Bài học Ngữ pháp</p>
                    <h2 class="fw-bold mb-0"><?php echo $count_grammar; ?></h2>
                    <i class="fas fa-pen-nib position-absolute end-0 bottom-0 m-3 opacity-25 fa-3x"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card shadow-sm p-3 bg-white h-100 border-start border-primary border-4">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-primary bg-opacity-10 text-primary"><i class="fas fa-users"></i></div>
                    <div class="ms-3"><p class="text-muted mb-0 small">Người dùng</p><h3 class="mb-0 fw-bold"><?php echo $count_users; ?></h3></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card shadow-sm p-3 bg-white h-100 border-start border-danger border-4">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-danger bg-opacity-10 text-danger"><i class="fas fa-check-double"></i></div>
                    <div class="ms-3"><p class="text-muted mb-0 small">Lượt hoàn thành</p><h3 class="mb-0 fw-bold"><?php echo $count_results; ?></h3></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-user-clock me-2 text-primary"></i>Đăng ký gần đây</h5>
                    <a href="users.php" class="btn btn-sm btn-outline-primary rounded-pill">Tất cả</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="bg-light">
                                <tr><th class="ps-4">Người dùng</th><th>Vai trò</th><th class="text-end pe-4">Thao tác</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach($recent_users as $u): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-secondary bg-opacity-10 rounded-circle p-2 me-2 text-center" style="width:35px"><i class="fas fa-user text-secondary"></i></div>
                                            <div><div class="fw-bold"><?php echo $u['username']; ?></div><div class="small text-muted"><?php echo $u['email']; ?></div></div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $u['role'] == 'admin' ? 'bg-danger' : ($u['role'] == 'vip' ? 'bg-warning text-dark' : 'bg-info'); ?> rounded-pill">
                                            <?php echo strtoupper($u['role']); ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4"><a href="users.php?edit=<?php echo $u['username']; ?>" class="btn btn-sm btn-light border"><i class="fas fa-edit"></i></a></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-tasks me-2 text-info"></i>Đề Mock Test mới nhất</h5>
                    <a href="mock_test_mgr.php" class="btn btn-sm btn-outline-info rounded-pill">Quản lý tất cả</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">ID</th>
                                    <th>Tên đề thi</th>
                                    <th class="text-end pe-4">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($mock_tests as $mt): ?>
                                <tr>
                                    <td class="ps-4 text-muted">#<?php echo $mt['id']; ?></td>
                                    <td><div class="fw-bold text-dark"><?php echo $mt['test_name']; ?></div></td>
                                    <td class="text-end pe-4">
                                        <a href="mock_test_detail.php?id=<?php echo $mt['id']; ?>" class="btn btn-sm btn-outline-primary border-0" title="Sửa câu hỏi"><i class="fas fa-eye"></i></a>
                                        <a href="process_mock.php?action=delete&id=<?php echo $mt['id']; ?>" onclick="return confirm('Xóa đề này sẽ mất toàn bộ câu hỏi liên quan?')" class="btn btn-sm btn-outline-danger border-0"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
                <h5 class="fw-bold text-dark mb-4 border-bottom pb-2">Thao tác nhanh</h5>
                <div class="d-grid gap-3">
                    <button type="button" class="btn btn-outline-primary text-start py-3 px-3 rounded-3" data-bs-toggle="modal" data-bs-target="#importModal">
                        <div class="d-flex align-items-center"><i class="fas fa-file-csv fa-lg me-3"></i><div><div class="fw-bold">Nhập câu hỏi Ngữ pháp</div><small class="text-muted">Dành cho Grammar</small></div></div>
                    </button>

                    <button type="button" class="btn btn-outline-info text-start py-3 px-3 rounded-3" data-bs-toggle="modal" data-bs-target="#importMockModal">
                        <div class="d-flex align-items-center"><i class="fas fa-tasks fa-lg me-3"></i><div><div class="fw-bold">Nhập đề Mock Test</div><small class="text-muted">Dành cho Đề thi thử</small></div></div>
                    </button>
                    
                    <a href="grammar_mgr.php" class="btn btn-outline-success text-start py-3 px-3 rounded-3"><div class="d-flex align-items-center"><i class="fas fa-plus-circle fa-lg me-3"></i><div><div class="fw-bold">Thêm Ngữ Pháp</div><small class="text-muted">Tạo chuyên đề học mới</small></div></div></a>
                    <a href="mock_test_mgr.php" class="btn btn-outline-warning text-start py-3 px-3 rounded-3"><div class="d-flex align-items-center"><i class="fas fa-edit fa-lg me-3"></i><div><div class="fw-bold">Quản lý Đề thi</div><small class="text-muted">Sửa/Xóa câu hỏi Mock Test</small></div></div></a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="import_grammar.php" method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-file-import me-2"></i>Nhập câu hỏi Ngữ pháp</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-bold">Chọn bài học</label>
                    <select name="grammar_id" class="form-select" required>
                        <?php foreach($grammar_list as $g): ?>
                            <option value="<?php echo $g['id']; ?>"><?php echo $g['title']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Chọn file .csv</label>
                    <input type="file" name="csv_file" class="form-control" accept=".csv" required>
                </div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-primary px-4">Bắt đầu Import</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="importMockModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="import_mock_test.php" method="POST" enctype="multipart/form-data" class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-file-import me-2"></i>Nhập đề Mock Test mới</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-bold">Tiêu đề đề thi</label>
                    <input type="text" name="test_name" class="form-control" placeholder="Ví dụ: Đề thi thử VIP số 01" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Thời gian làm bài (phút)</label>
                    <input type="number" name="duration" class="form-control" value="60" min="1" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Chọn file CSV câu hỏi</label>
                    <input type="file" name="csv_file" class="form-control" accept=".csv" required>
                </div>
                <div class="alert alert-warning py-2 small">
                    <i class="fas fa-exclamation-triangle me-1"></i> File CSV: Câu hỏi, A, B, C, D, Đáp án, Giải thích.
                </div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-info text-white px-4 fw-bold">TIẾN HÀNH IMPORT</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>