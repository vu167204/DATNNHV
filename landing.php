<?php 
session_start();
// Nếu đã đăng nhập rồi thì vào thẳng trang chủ
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chào mừng bạn đến với English Master</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(rgba(13, 110, 253, 0.8), rgba(0, 77, 187, 0.9)), 
                        url('https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            height: 100vh;
            color: white;
            display: flex;
            align-items: center;
        }
        .feature-icon {
            font-size: 2.5rem;
            color: #0d6efd;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>

<header class="hero-section text-center">
    <div class="container">
        <h1 class="display-2 fw-bold mb-4">Làm chủ Tiếng Anh cùng <span class="text-warning">English Master</span></h1>
        <p class="lead mb-5 fs-3">Học từ vựng qua giọng nói, thi trắc nghiệm và theo dõi tiến độ một cách chuyên nghiệp.</p>
        <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
            <a href="login.php" class="btn btn-warning btn-lg px-5 fw-bold">Đăng nhập ngay</a>
            <a href="register.php" class="btn btn-outline-light btn-lg px-5">Đăng ký thành viên</a>
        </div>
    </div>
</header>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4">
                <i class="fas fa-microphone-alt feature-icon"></i>
                <h3>Luyện phát âm AI</h3>
                <p>Nhận diện giọng nói trực tiếp để sửa lỗi phát âm ngay lập tức.</p>
            </div>
            <div class="col-md-4">
                <i class="fas fa-tasks feature-icon"></i>
                <h3>Bài thi đa dạng</h3>
                <p>Hệ thống hàng trăm câu hỏi trắc nghiệm theo thang điểm 10.</p>
            </div>
            <div class="col-md-4">
                <i class="fas fa-chart-line feature-icon"></i>
                <h3>Theo dõi tiến độ</h3>
                <p>Trang cá nhân lưu trữ mọi kết quả và lịch sử học tập của bạn.</p>
            </div>
        </div>
    </div>
</section>

<footer class="py-5 bg-dark text-white">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h4 class="text-warning mb-4">Về chúng tôi</h4>
                <p>Hệ thống học tiếng Anh trực tuyến tối ưu cho sinh viên và người đi làm.</p>
            </div>
            <div class="col-md-6" id="contact">
                <h4 class="text-warning mb-4">Thông tin liên lạc</h4>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-phone-alt me-3"></i>Hotline: <strong>0898407438</strong></li>
                    <li class="mb-2"><i class="fas fa-envelope me-3"></i>Email: <strong>vuhoang16704@gmail.com</strong></li>
                    <li class="mb-2"><i class="fas fa-map-marker-alt me-3"></i>Địa chỉ: TP. Hồ Chí Minh, Việt Nam</li>
                </ul>
            </div>
        </div>
        <hr class="mt-4 border-secondary">
        <p class="text-center mb-0">&copy; 2026 English Master. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>