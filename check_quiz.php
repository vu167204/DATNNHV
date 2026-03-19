<?php
require_once 'config/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lesson_id = $_POST['lesson_id'];
    $user_id = $_SESSION['user_id'];

    // Lấy đáp án đúng từ DB
    $stmt = $conn->prepare("SELECT id, correct_option FROM questions WHERE lesson_id = ?");
    $stmt->execute([$lesson_id]);
    $questions = $stmt->fetchAll();

    $total_questions = count($questions);
    $correct_answers = 0;

    foreach ($questions as $q) {
        $input_name = 'q_' . $q['id'];
        if (isset($_POST[$input_name]) && $_POST[$input_name] === $q['correct_option']) {
            $correct_answers++;
        }
    }

    // Tính điểm trên thang 10
    $score = ($correct_answers / $total_questions) * 10;

    // Lưu kết quả vào bảng results
    $stmt_save = $conn->prepare("INSERT INTO results (user_id, lesson_id, score) VALUES (?, ?, ?)");
    $stmt_save->execute([$user_id, $lesson_id, $score]);

    // Hiển thị thông báo kết quả
    echo "<script>
        alert('Chúc mừng! Bạn đã hoàn thành bài thi.\\nSố câu đúng: $correct_answers/$total_questions\\nĐiểm số: $score/10');
        window.location.href = 'index.php';
    </script>";
}
?>