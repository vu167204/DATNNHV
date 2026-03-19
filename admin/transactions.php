<?php
require_once '../config/db.php';
session_start();

// 1. Kiểm tra quyền Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// 2. Lấy danh sách giao dịch
$stmt = $conn->query("
    SELECT t.*, u.username, u.email 
    FROM transactions t 
    JOIN users u ON t.user_id = u.id 
    ORDER BY t.created_at DESC
");
$transactions = $stmt->fetchAll();

// 3. Tính tổng doanh thu
$stmt_total = $conn->query("SELECT SUM(amount) FROM transactions WHERE status = 'completed'");
$total_revenue = $stmt_total->fetchColumn();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Giao dịch - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">
            <i class="fas fa-chart-pie me-2 text-warning"></i>ADMIN FINANCE
        </a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="dashboard.php">Quay lại Dashboard</a>
        </div>
    </div>
</nav>

<div class="container">
    <!-- Thẻ thống kê doanh thu -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-success text-white shadow-sm border-0">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase opacity-75">Tổng Doanh Thu</h6>
                        <h2 class="fw-bold mb-0"><?php echo number_format($total_revenue ?? 0); ?>đ</h2>
                    </div>
                    <i class="fas fa-coins fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-primary text-white shadow-sm border-0">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-uppercase opacity-75">Số lượt nạp</h6>
                        <h2 class="fw-bold mb-0"><?php echo count($transactions); ?></h2>
                    </div>
                    <i class="fas fa-receipt fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Bảng danh sách giao dịch -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold text-primary mb-0"><i class="fas fa-history me-2"></i>Lịch sử giao dịch</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Mã GD</th>
                            <th>Người dùng</th>
                            <th>Số tiền</th>
                            <th>Trạng thái</th>
                            <th>Ngày nạp</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($transactions as $t): ?>
                        <tr>
                            <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($t['transaction_code']); ?></span></td>
                            <td>
                                <strong><?php echo htmlspecialchars($t['username']); ?></strong><br>
                                <small class="text-muted"><?php echo htmlspecialchars($t['email']); ?></small>
                            </td>
                            <td class="fw-bold text-success">
                                +<?php echo number_format($t['amount']); ?>đ
                            </td>
                            <td>
                                <?php if($t['status'] == 'completed'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">Thành công</span>
                                <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill">Thất bại</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted small">
                                <?php echo date('d/m/Y H:i', strtotime($t['created_at'])); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>