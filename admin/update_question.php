<?php
require_once '../config/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['q_id'])) {
    $q_id = intval($_POST['q_id']);
    $test_id = intval($_POST['test_id']);
    $question_text = trim($_POST['question_text']);
    $a = trim($_POST['option_a']);
    $b = trim($_POST['option_b']);
    $c = trim($_POST['option_c']);
    $d = trim($_POST['option_d']);
    $correct = $_POST['correct_option'];

    try {
        $sql = "UPDATE questions SET 
                question_text = ?, 
                option_a = ?, 
                option_b = ?, 
                option_c = ?, 
                option_d = ?, 
                correct_option = ? 
                WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$question_text, $a, $b, $c, $d, $correct, $q_id]);

        $_SESSION['msg'] = "Cập nhật câu hỏi thành công!";
    } catch (Exception $e) {
        $_SESSION['msg'] = "Lỗi: " . $e->getMessage();
    }
    
    // Quay lại trang chi tiết của đề đó
    header("Location: mock_test_detail.php?id=" . $test_id);
    exit();
}