<?php
// 1. Khởi động Session an toàn
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Ngăn chặn hiện lỗi Warning/Notice (Dùng cho môi trường demo đồ án)
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

// 3. Logic xử lý tên hiển thị
$displayName = '';
if (isset($_SESSION['user_name'])) {
    $displayName = $_SESSION['user_name'];
} elseif (isset($_SESSION['username'])) {
    $displayName = $_SESSION['username'];
}

// Lấy role từ session (mặc định là user nếu chưa đăng nhập)
$userRole = isset($_SESSION['role']) ? $_SESSION['role'] : 'user';

// Tạo chữ cái đầu cho Avatar
$firstLetter = ($displayName !== '') ? strtoupper(substr($displayName, 0, 1)) : 'U';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VuEnglish - Học Tiếng Anh Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar { background: linear-gradient(135deg, #0d6efd 0%, #004dbb 100%); border-bottom: 3px solid #ffc107; }
        .navbar-brand { font-weight: 800; letter-spacing: 1px; }
        
        /* Style cho User Pill */
        .user-pill { 
            background: rgba(255, 255, 255, 0.2); 
            border-radius: 50px; 
            padding: 5px 15px; 
            color: white !important;
            transition: all 0.3s;
        }
        .user-pill:hover { background: rgba(255, 255, 255, 0.3); }
        
        .avatar-circle {
            width: 30px; height: 30px; background: white; color: #0d6efd;
            border-radius: 50%; display: inline-flex; align-items: center;
            justify-content: center; font-weight: bold; margin-right: 8px;
        }

        /* Huy hiệu VIP và Admin */
        .badge-vip { background: #ffc107; color: #000; font-weight: bold; }
        .badge-admin { background: #dc3545; color: #fff; font-weight: bold; }

        /* Hiệu ứng nhấp nháy cho nút Nâng cấp */
        @keyframes pulse-gold {
            0% { box-shadow: 0 0 0 0 rgba(255, 193, 7, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(255, 193, 7, 0); }
            100% { box-shadow: 0 0 0 0 rgba(255, 193, 7, 0); }
        }
        .btn-upgrade {
            animation: pulse-gold 2s infinite;
            font-weight: bold; border-radius: 50px;
        }

        .dropdown-menu { border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.2); border-radius: 12px; padding: 10px; min-width: 220px; }
        .dropdown-item { border-radius: 8px; padding: 8px 15px; margin: 2px 0; display: flex; align-items: center; }
        .dropdown-item i { width: 25px; }
        .vip-section-label { font-size: 0.7rem; font-weight: 800; color: #adb5bd; text-transform: uppercase; letter-spacing: 1px; padding: 10px 15px 5px; }
        
        /* Link VIP trên Nav */
        .nav-vip-link { color: #ffc107 !important; font-weight: bold; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="fas fa-graduation-cap me-2"></i>English<span class="text-warning">Master</span>
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php"><i class="fas fa-home me-1"></i> Trang chủ</a>
                </li>
                
                <?php if (in_array($userRole, ['vip', 'admin'])): ?>
                <li class="nav-item">
                    <a class="nav-link nav-vip-link" href="vip_exam_list.php">
                        <i class="fas fa-star me-1"></i> Phòng thi VIP
                    </a>
                </li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav align-items-center">
                <?php if (isset($_SESSION['user_id'])): ?>
                    
                    <?php if ($userRole === 'user'): ?>
                        <li class="nav-item me-3">
                            <a href="upgrade.php" class="btn btn-warning btn-sm btn-upgrade px-3">
                                <i class="fas fa-crown me-1"></i> Nâng cấp VIP
                            </a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle user-pill" href="#" id="userDrop" role="button" data-bs-toggle="dropdown">
                            <span class="avatar-circle"><?php echo $firstLetter; ?></span>
                            <?php echo htmlspecialchars($displayName); ?>
                            <?php if ($userRole === 'vip'): ?>
                                <i class="fas fa-crown text-warning ms-1"></i>
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end mt-2">
                            <li class="px-3 py-1">
                                <div class="d-flex align-items-center">
                                    <small class="text-muted me-2">Gói:</small>
                                    <?php 
                                        if($userRole === 'admin') echo '<span class="badge badge-admin">Quản trị</span>';
                                        elseif($userRole === 'vip') echo '<span class="badge badge-vip">VIP</span>';
                                        else echo '<span class="badge bg-secondary">Thành viên</span>';
                                    ?>
                                </div>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            
                            <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user-circle text-primary"></i> Trang cá nhân</a></li>

                            <?php if (in_array($userRole, ['vip', 'admin'])): ?>
                                <li class="vip-section-label">Đặc quyền VIP</li>
                                <li><a class="dropdown-item" href="vip_exam_list.php"><i class="fas fa-file-alt text-danger"></i> Luyện thi mô phỏng</a></li>
                                <li><a class="dropdown-item" href="my_favorites.php"><i class="fas fa-star text-warning"></i> Sổ tay từ vựng</a></li>
                                <li><a class="dropdown-item" href="vip_flashcards.php"><i class="fas fa-clone text-info"></i> Flashcards</a></li>
                            <?php endif; ?>

                            <?php if ($userRole === 'admin'): ?>
                                <li><hr class="dropdown-divider"></li>
                                <li class="vip-section-label">Quản lý</li>
                                <li><a class="dropdown-item text-danger fw-bold" href="admin/dashboard.php"><i class="fas fa-user-shield"></i> Trang Admin</a></li>
                            <?php endif; ?>
                            
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-muted" href="logout.php"><i class="fas fa-sign-out-alt"></i> Đăng xuất</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Đăng nhập</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-warning text-dark px-4 rounded-pill fw-bold ms-lg-2" href="register.php">Đăng ký</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5 min-vh-100">