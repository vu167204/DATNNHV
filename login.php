<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Kiểm tra mật khẩu
    if ($user && password_verify($password, $user['password'])) {
        // Lưu session đầy đủ các quyền
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role']; // Sẽ nhận giá trị: 'user', 'vip', hoặc 'admin'

        // Logic chuyển hướng
        if ($user['role'] == 'admin') {
            header("Location: admin/dashboard.php"); 
        } else {
            // Cả 'user' và 'vip' đều về trang chủ index.php
            header("Location: index.php"); 
        }
        exit;
    } else {
        $error = "Email hoặc mật khẩu không chính xác!";
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-4 rounded-top-4">
                    <h3 class="mb-0 fw-bold">Chào Mừng Trở Lại</h3>
                    <p class="small mb-0 opacity-75">Đăng nhập để tiếp tục hành trình học tập</p>
                </div>
                <div class="card-body p-4">
                    <?php if($error): ?>
                        <div class="alert alert-danger border-0 small rounded-3"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Địa chỉ Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                                <input type="email" name="email" class="form-control border-start-0 bg-light" placeholder="name@example.com" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold small">Mật khẩu</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" name="password" class="form-control border-start-0 bg-light" placeholder="••••••••" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-pill shadow-sm">
                            Đăng Nhập <i class="fas fa-sign-in-alt ms-2"></i>
                        </button>
                    </form>
                </div>
                <div class="card-footer bg-white text-center py-3 rounded-bottom-4 border-top-0">
                    Chưa có tài khoản? <a href="register.php" class="text-primary fw-bold text-decoration-none">Đăng ký ngay</a>
                </div>
            </div>
            
            <div class="text-center mt-4 text-muted small">
                <p><i class="fas fa-crown text-warning"></i> Nâng cấp lên <strong>VIP</strong> để mở khóa toàn bộ lộ trình!</p>
            </div>
        </div>
    </div>
</div>

<style>
    body { background-color: #f8f9fa; }
    .rounded-4 { border-radius: 1rem !important; }
    .rounded-top-4 { border-top-left-radius: 1rem !important; border-top-right-radius: 1rem !important; }
    .rounded-bottom-4 { border-bottom-left-radius: 1rem !important; border-bottom-right-radius: 1rem !important; }
    .form-control:focus { box-shadow: none; border-color: #0d6efd; }
    .btn-primary { background: linear-gradient(45deg, #0d6efd, #004fb1); border: none; }
</style>

<?php require_once 'includes/footer.php'; ?>