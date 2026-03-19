<?php
require_once '../config/db.php';
session_start();

// 1. Kiểm tra quyền Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$msg = "";

// 2. Xử lý cập nhật Quyền hạn (Role)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_role'])) {
    $target_user_id = $_POST['user_id'];
    $new_role = $_POST['role'];
    
    // Lấy thông tin role cũ để so sánh
    $stmt_old = $conn->prepare("SELECT role FROM users WHERE id = ?");
    $stmt_old->execute([$target_user_id]);
    $old_role = $stmt_old->fetchColumn();

    if ($target_user_id == $_SESSION['user_id'] && $new_role !== 'admin') {
        $msg = "<div class='alert alert-warning'>Bạn không thể tự hạ quyền Admin của chính mình!</div>";
    } else {
        try {
            $conn->beginTransaction(); // Bắt đầu transaction để đảm bảo cả 2 lệnh cùng thành công

            // Cập nhật role
            $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
            $stmt->execute([$new_role, $target_user_id]);

            // NẾU CHUYỂN TỪ USER THƯỜNG LÊN VIP: Tự tính thêm tiền vào doanh thu
            // NẾU CHUYỂN TỪ USER THƯỜNG LÊN VIP: Tự tính thêm 50,000đ vào doanh thu
            if ($old_role !== 'vip' && $new_role === 'vip') {
                $amount = 50000; // Đã sửa thành 50,000đ theo yêu cầu của bạn
                $trans_code = "ADMIN_UPGRADE_" . time(); // Mã giao dịch để dễ phân biệt
    
                $stmt_pay = $conn->prepare("INSERT INTO transactions (user_id, amount, transaction_code, status) VALUES (?, ?, ?, 'completed')");
                $stmt_pay->execute([$target_user_id, $amount, $trans_code]);
    
                $msg = "<div class='alert alert-success'>Thành công: Đã nâng cấp lên VIP và ghi nhận +50,000đ vào hệ thống!</div>";
            }

            $conn->commit();
        } catch (Exception $e) {
            $conn->rollBack();
            $msg = "<div class='alert alert-danger'>Lỗi: " . $e->getMessage() . "</div>";
        }
    }
}

// 3. Lấy danh sách người dùng
$users = $conn->query("SELECT * FROM users ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý người dùng - Admin Master</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; }
        .card { border: none; border-radius: 15px; }
        .user-avatar { width: 35px; height: 35px; background: #0d6efd; color: white; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%; font-weight: bold; margin-right: 10px; }
        .badge-vip { background-color: #f1c40f; color: #000; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php"><i class="fas fa-user-shield me-2 text-warning"></i>ADMIN PANEL</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="dashboard.php"><i class="fas fa-arrow-left me-1"></i> Quay lại Dashboard</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold">Quản lý người dùng & Phân quyền</h2>
            <p class="text-muted small">* Khi nâng cấp người dùng lên <b>VIP</b>, hệ thống sẽ tự động ghi nhận doanh thu 200,000đ.</p>
        </div>
    </div>

    <?php echo $msg; ?>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Người dùng</th>
                            <th>Email</th>
                            <th>Vai trò</th>
                            <th>Cấp quyền mới</th>
                            <th class="text-center">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $user): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar"><?php echo strtoupper(substr($user['username'], 0, 1)); ?></div>
                                    <div>
                                        <div class="fw-bold"><?php echo htmlspecialchars($user['username']); ?></div>
                                        <small class="text-muted">#<?php echo $user['id']; ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td>
                                <?php if($user['role'] == 'admin'): ?>
                                    <span class="badge bg-danger rounded-pill">ADMIN</span>
                                <?php elseif($user['role'] == 'vip'): ?>
                                    <span class="badge badge-vip rounded-pill">VIP MEMBER</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary rounded-pill">USER</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form action="" method="POST" class="d-flex gap-2">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <select name="role" class="form-select form-select-sm" style="width: 120px;">
                                        <option value="user" <?php echo ($user['role'] == 'user') ? 'selected' : ''; ?>>User</option>
                                        <option value="vip" <?php echo ($user['role'] == 'vip') ? 'selected' : ''; ?>>VIP</option>
                                        <option value="admin" <?php echo ($user['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                                    </select>
                            </td>
                            <td class="text-center">
                                    <button type="submit" name="update_role" class="btn btn-dark btn-sm px-3">
                                        <i class="fas fa-sync-alt me-1"></i> Cập nhật
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>