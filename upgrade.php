<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

// Giữ nguyên logic kiểm tra VIP
if (isset($_SESSION['role']) && ($_SESSION['role'] === 'vip' || $_SESSION['role'] === 'admin')) {
    echo "
    <div class='container py-5 mt-5'>
        <div class='glass-container p-5 text-center mx-auto animate-fade-in' style='max-width: 600px;'>
            <div class='icon-circle-success mb-4'>
                <i class='fas fa-crown fa-3x text-warning'></i>
            </div>
            <h2 class='text-white fw-bold mb-3'>Bạn Đã Là Thành Viên VIP!</h2>
            <p class='text-white-50 mb-4'>Cảm ơn bạn đã đồng hành cùng chúng tôi. Hãy khám phá ngay kho bài học không giới hạn.</p>
            <a href='index.php' class='btn-upgrade-neon px-5 py-3 text-decoration-none d-inline-block'>VÀO HỌC NGAY</a>
        </div>
    </div>";
    require_once 'includes/footer.php';
    exit();
}
?>

<div class="upgrade-wrapper py-5">
    <div class="container">
        <div class="text-center mb-5 animate-slide-up">
            <h1 class="display-4 fw-bold text-white mb-2">Nâng Cấp Tài Khoản</h1>
            <p class="text-white-50 fs-5">Mở khóa toàn bộ tiềm năng học tập của bạn</p>
        </div>

        <div class="row justify-content-center align-items-stretch g-4">
            <div class="col-md-5 col-lg-4">
                <div class="glass-card h-100 p-4 d-flex flex-column">
                    <div class="text-center mb-4">
                        <span class="badge bg-secondary bg-opacity-25 text-white-50 px-3 py-2 rounded-pill mb-3">BASIC</span>
                        <h4 class="text-white-50">Thành viên Thường</h4>
                        <div class="price-tag text-white mt-2">0đ</div>
                    </div>
                    
                    <ul class="list-unstyled flex-grow-1 my-4">
                        <li class="mb-3 text-white-50"><i class="fas fa-check text-info me-2 small"></i> Học bài cơ bản</li>
                        <li class="mb-3 text-white-50"><i class="fas fa-check text-info me-2 small"></i> Làm Quiz giới hạn</li>
                        <li class="mb-3 text-white-50 opacity-50"><i class="fas fa-times me-2 small"></i> Mở khóa lộ trình</li>
                        <li class="mb-3 text-white-50 opacity-50"><i class="fas fa-times me-2 small"></i> Sổ tay từ vựng</li>
                    </ul>

                    <button class="btn btn-outline-secondary w-100 rounded-pill py-3 disabled border-dashed" style="color: #6c757d !important;">ĐANG SỬ DỤNG</button>
                </div>
            </div>

            <div class="col-md-5 col-lg-4">
                <div class="glass-card vip-featured h-100 p-4 d-flex flex-column">
                    <div class="vip-ribbon">PHỔ BIẾN NHẤT</div>
                    <div class="text-center mb-4">
                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mb-3">VIP MEMBER</span>
                        <h4 class="text-white fw-bold">Thành viên VIP</h4>
                        <div class="price-tag text-info mt-2">50.000đ</div>
                        <p class="text-white-50 small mt-1">Dùng trọn đời</p>
                    </div>

                    <ul class="list-unstyled flex-grow-1 my-4">
                        <li class="mb-3 text-white"><i class="fas fa-check-circle text-info me-2"></i> Mở khóa TOÀN BỘ bài học</li>
                        <li class="mb-3 text-white"><i class="fas fa-check-circle text-info me-2"></i> Bỏ qua điều kiện điểm số</li>
                        <li class="mb-3 text-white"><i class="fas fa-check-circle text-info me-2"></i> Lưu từ vựng yêu thích</li>
                        <li class="mb-3 text-white"><i class="fas fa-check-circle text-info me-2"></i> Huy hiệu VIP đẳng cấp</li>
                    </ul>

                    <button type="button" class="btn-upgrade-neon w-100 border-0" data-bs-toggle="modal" data-bs-target="#paymentModal">
                        NÂNG CẤP NGAY <i class="fas fa-rocket ms-2"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-modal">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title text-white fw-bold">Thông Tin Thanh Toán</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-4">
                <p class="text-white-50 small mb-4">Quét mã QR hoặc chuyển khoản theo thông tin:</p>
                
                <div class="qr-container mb-4">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=MB_0000123456789_VIP_<?php echo $_SESSION['username']; ?>" class="img-fluid rounded-3 shadow">
                </div>
                
                <div class="bg-white bg-opacity-5 p-3 rounded-4 text-start mb-4 border border-white border-opacity-10">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-white-50 small">Ngân hàng:</span>
                        <span class="text-white fw-bold">MB Bank</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-white-50 small">Số tài khoản:</span>
                        <span class="text-info fw-bold">0000123456789</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-white-50 small">Chủ tài khoản:</span>
                        <span class="text-white">ADMIN WEB</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-white-50 small">Số tiền:</span>
                        <span class="text-danger fw-bold">50,000đ</span>
                    </div>
                    <div class="d-flex justify-content-between mt-2 pt-2 border-top border-white border-opacity-10">
                        <span class="text-white-50 small">Nội dung CK:</span>
                        <span class="text-warning fw-bold text-uppercase">VIP <?php echo $_SESSION['username']; ?></span>
                    </div>
                </div>

                <hr class="border-white border-opacity-10">
                
                <form action="process_payment.php" method="POST">
                    <div class="mb-3 text-start">
                        <label class="form-label small text-white-50">Nhập mã giao dịch (FTxxxxxxxx)</label>
                        <input type="text" name="transaction_code" class="glass-input w-100" placeholder="Ví dụ: FT12345678" required>
                    </div>
                    <input type="hidden" name="amount" value="50000">
                    <button type="submit" name="confirm_payment" class="btn-upgrade-neon w-100 border-0 py-3">
                        <i class="fas fa-check-circle me-2"></i> XÁC NHẬN CHUYỂN TIỀN
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    body { background-color: #050a18; }
    
    /* Hiệu ứng Kính Glassmorphism */
    .glass-card {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 24px;
        position: relative;
        overflow: hidden;
        transition: transform 0.3s ease;
    }

    .glass-container {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 30px;
    }

    /* Gói VIP nổi bật */
    .vip-featured {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid #00f2fe;
        box-shadow: 0 0 30px rgba(0, 242, 254, 0.15);
        transform: scale(1.05);
        z-index: 10;
    }

    .price-tag { font-size: 2.8rem; font-weight: 800; }

    /* Nút bấm Neon */
    .btn-upgrade-neon {
        background: linear-gradient(90deg, #00f2fe, #00d2ff);
        color: #050a18 !important;
        padding: 15px;
        border-radius: 15px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: 0.3s;
        box-shadow: 0 10px 20px rgba(0, 242, 254, 0.3);
    }
    .btn-upgrade-neon:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(0, 242, 254, 0.5);
    }

    /* Nhãn Ribbon */
    .vip-ribbon {
        position: absolute;
        top: 20px; right: -35px;
        background: #ffc107;
        color: #050a18;
        padding: 5px 40px;
        transform: rotate(45deg);
        font-size: 0.7rem;
        font-weight: 800;
    }

    /* Modal Styling */
    .glass-modal { background: rgba(10, 20, 45, 0.95); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 28px; }
    
    .glass-input {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 12px 18px;
        border-radius: 12px;
        color: #fff;
        outline: none;
    }
    .glass-input:focus { border-color: #00f2fe; }

    /* Animations */
    .animate-slide-up { animation: slideUp 0.8s ease-out; }
    @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

    .border-dashed { border-style: dashed !important; }
</style>

<?php require_once 'includes/footer.php'; ?>