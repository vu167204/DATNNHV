<?php 
require_once 'config/db.php';
require_once 'includes/header.php'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user_id'];

// --- 1. THỐNG KÊ TỪ VỰNG ---
$total_vocab = $conn->query("SELECT COUNT(*) FROM lessons")->fetchColumn();
$stmt_vocab_done = $conn->prepare("SELECT COUNT(DISTINCT lesson_id) FROM results WHERE user_id = ? AND score >= 5");
$stmt_vocab_done->execute([$user_id]);
$vocab_done = $stmt_vocab_done->fetchColumn();
$vocab_percent = ($total_vocab > 0) ? round(($vocab_done / $total_vocab) * 100) : 0;

// --- 2. THỐNG KÊ NGỮ PHÁP ---
$total_grammar = $conn->query("SELECT COUNT(*) FROM grammar_lessons")->fetchColumn();
$stmt_grammar_done = $conn->prepare("SELECT COUNT(DISTINCT grammar_id) FROM grammar_results WHERE user_id = ? AND score >= 5");
$stmt_grammar_done->execute([$user_id]);
$grammar_done = $stmt_grammar_done->fetchColumn();
$grammar_percent = ($total_grammar > 0) ? round(($grammar_done / $total_grammar) * 100) : 0;

// --- 3. THỐNG KÊ KẾT QUẢ THI ---
$total_mock = $conn->query("SELECT COUNT(*) FROM mock_tests")->fetchColumn();
$stmt_mock_done = $conn->prepare("SELECT COUNT(DISTINCT test_id) FROM mock_test_results WHERE user_id = ?");
$stmt_mock_done->execute([$user_id]);
$mock_done = $stmt_mock_done->fetchColumn();
$mock_percent = ($total_mock > 0) ? round(($mock_done / $total_mock) * 100) : 0;

// --- 4. DỮ LIỆU BIỂU ĐỒ (LẤY 6 BÀI GẦN NHẤT) ---
$sql_chart = "
    (SELECT l.title COLLATE utf8mb4_unicode_ci AS title, r.score, r.created_at, 'vocab' as type 
     FROM results r 
     JOIN lessons l ON r.lesson_id = l.id 
     WHERE r.user_id = ?)
    UNION
    (SELECT g.title COLLATE utf8mb4_unicode_ci AS title, gr.score, gr.created_at, 'grammar' as type 
     FROM grammar_results gr 
     JOIN grammar_lessons g ON gr.grammar_id = g.id 
     WHERE gr.user_id = ?)
    UNION
    (SELECT mt.test_name COLLATE utf8mb4_unicode_ci AS title, mtr.score, mtr.created_at, 'mock' as type 
     FROM mock_test_results mtr 
     JOIN mock_tests mt ON mtr.test_id = mt.id 
     WHERE mtr.user_id = ?)
    ORDER BY created_at DESC 
    LIMIT 6
";

$stmt_chart = $conn->prepare($sql_chart);
$stmt_chart->execute([$user_id, $user_id, $user_id]);
$chart_rows = array_reverse($stmt_chart->fetchAll());

$labels = []; $scores = []; $bg_colors = []; $border_colors = [];

foreach($chart_rows as $r) {
    $labels[] = mb_strimwidth($r['title'], 0, 12, "..."); 
    $scores[] = $r['score'];
    
    // Ưu tiên màu Đỏ cho điểm yếu dưới 5
    if ($r['score'] < 5) {
        $bg_colors[] = '#fee2e2'; 
        $border_colors[] = '#ef4444';
    } 
    // Phân loại màu theo loại hình học tập
    else if ($r['type'] == 'mock') {
        $bg_colors[] = '#dcfce7'; // Xanh lá cho Mock Test
        $border_colors[] = '#22c55e';
    } else if ($r['type'] == 'grammar') {
        $bg_colors[] = '#f3e8ff'; // Tím cho Ngữ pháp
        $border_colors[] = '#a855f7';
    } else {
        $bg_colors[] = '#dbeafe'; // Xanh dương cho Từ vựng
        $border_colors[] = '#3b82f6';
    }
}

// --- 5. LỊCH SỬ PHÁT ÂM ---
$stmt_voice = $conn->prepare("
    SELECT p.is_correct, v.word FROM pronunciation_logs p 
    JOIN vocabulary v ON p.vocab_id = v.id 
    WHERE p.user_id = ? ORDER BY p.created_at DESC LIMIT 5
");
$stmt_voice->execute([$user_id]);
$voice_logs = $stmt_voice->fetchAll();
?>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    :root {
        --primary: #2563eb;
        --secondary: #7c3aed;
        --bg-dashboard: #f8fafc;
        --card-white: #ffffff;
        --text-main: #1e293b;
        --text-muted: #64748b;
    }

    body { background-color: var(--bg-dashboard); color: var(--text-main); font-family: 'Inter', sans-serif; }

    .dashboard-card {
        background: var(--card-white);
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        transition: transform 0.2s;
    }

    .progress-ring {
        width: 75px; height: 75px;
        border-radius: 50%;
        background: radial-gradient(closest-side, white 79%, transparent 80% 100%),
                    conic-gradient(var(--c) calc(var(--p) * 1%), #f1f5f9 0);
        display: flex; align-items: center; justify-content: center;
        box-shadow: inset 0 0 10px rgba(0,0,0,0.02);
    }
    .progress-value { font-weight: 800; font-size: 0.9rem; color: var(--text-main); }

    .voice-item {
        padding: 12px;
        border-radius: 12px;
        background: #f8fafc;
        margin-bottom: 10px;
        border: 1px solid #f1f5f9;
    }

    .dot-legend { width: 10px; height: 10px; border-radius: 50%; display: inline-block; margin-right: 6px; }
</style>

<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-5">
        <div>
            <h2 class="fw-800 text-dark mb-1">
                <i class="fas fa-chart-line text-primary me-2"></i>Hồ Sơ Học Tập
            </h2>
            <p class="text-muted mb-0">Theo dõi tiến độ và hiệu suất học tập của bạn.</p>
        </div>
        <div class="badge bg-white border text-muted px-3 py-2 rounded-pill shadow-sm">
            Học viên: <strong>#<?php echo $user_id; ?></strong>
        </div>
    </div>
    
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="dashboard-card p-4 mb-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-primary fw-800 small mb-1">TỪ VỰNG</h6>
                        <h3 class="fw-800 mb-0"><?php echo $vocab_done; ?> <span class="text-muted fs-6">/ <?php echo $total_vocab; ?></span></h3>
                        <small class="text-muted">Bài đã vượt qua</small>
                    </div>
                    <div class="progress-ring" style="--p: <?php echo $vocab_percent; ?>; --c: var(--primary);">
                        <div class="progress-value"><?php echo $vocab_percent; ?>%</div>
                    </div>
                </div>
            </div>

            <div class="dashboard-card p-4 mb-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-secondary fw-800 small mb-1">NGỮ PHÁP</h6>
                        <h3 class="fw-800 mb-0"><?php echo $grammar_done; ?> <span class="text-muted fs-6">/ <?php echo $total_grammar; ?></span></h3>
                        <small class="text-muted">Chuyên đề hoàn thành</small>
                    </div>
                    <div class="progress-ring" style="--p: <?php echo $grammar_percent; ?>; --c: var(--secondary);">
                        <div class="progress-value"><?php echo $grammar_percent; ?>%</div>
                    </div>
                </div>
            </div>

            <div class="dashboard-card p-4 mb-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-success fw-800 small mb-1">KẾT QUẢ THI</h6>
                        <h3 class="fw-800 mb-0"><?php echo $mock_done; ?> <span class="text-muted fs-6">/ <?php echo $total_mock; ?></span></h3>
                        <small class="text-muted">Bài thi đã thực hiện</small>
                    </div>
                    <div class="progress-ring" style="--p: <?php echo $mock_percent; ?>; --c: #22c55e;">
                        <div class="progress-value"><?php echo $mock_percent; ?>%</div>
                    </div>
                </div>
            </div>

            <div class="dashboard-card p-4">
                <h6 class="fw-800 text-dark mb-4 border-bottom pb-3">
                    <i class="fas fa-microphone-alt me-2 text-warning"></i>Phát âm gần đây
                </h6>
                <div class="voice-logs">
                    <?php foreach($voice_logs as $log): ?>
                        <div class="d-flex justify-content-between align-items-center voice-item">
                            <span class="fw-600"><?php echo htmlspecialchars($log['word']); ?></span>
                            <?php if($log['is_correct']): ?>
                                <span class="badge bg-success-subtle text-success rounded-circle p-1"><i class="fas fa-check small"></i></span>
                            <?php else: ?>
                                <span class="badge bg-danger-subtle text-danger rounded-circle p-1"><i class="fas fa-times small"></i></span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                    <?php if(empty($voice_logs)): ?>
                        <div class="text-center py-4 text-muted small italic">Chưa có dữ liệu ghi âm</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="dashboard-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-800 text-dark mb-0">Hoạt động 6 bài gần nhất</h5>
                    <div class="d-flex gap-3 small fw-600">
                        <span><span class="dot-legend" style="background: #3b82f6;"></span>Từ vựng</span>
                        <span><span class="dot-legend" style="background: #a855f7;"></span>Ngữ pháp</span>
                        <span><span class="dot-legend" style="background: #22c55e;"></span>Kết quả thi</span>
                        <span><span class="dot-legend" style="background: #ef4444;"></span>Điểm yếu</span>
                    </div>
                </div>
                
                <div class="chart-container" style="position: relative; height: 380px;">
                    <canvas id="mixedChart"></canvas>
                </div>

                <div class="mt-4 p-3 bg-light rounded-3 text-center border">
                    <p class="text-muted small mb-0 fst-italic">
                        Dữ liệu được cập nhật tự động sau mỗi lần bạn hoàn thành bài kiểm tra hoặc chuyên đề.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('mixedChart').getContext('2d');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
            label: 'Điểm số',
            data: <?php echo json_encode($scores); ?>,
            backgroundColor: <?php echo json_encode($bg_colors); ?>,
            borderColor: <?php echo json_encode($border_colors); ?>,
            borderWidth: 2,
            borderRadius: 10,
            barThickness: 40,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1e293b',
                padding: 12,
                cornerRadius: 8,
                callbacks: {
                    label: function(context) { return ' Điểm: ' + context.raw + '/10'; }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                max: 10,
                grid: { color: '#f1f5f9' },
                ticks: { color: '#94a3b8', font: { weight: '600' } }
            },
            x: {
                grid: { display: false },
                ticks: { color: '#64748b', font: { weight: '600' } }
            }
        },
        animation: { duration: 1000, easing: 'easeOutQuart' }
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>