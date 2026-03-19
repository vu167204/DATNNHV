<?php
require_once '../config/db.php';
require_once 'check_admin.php';

// Thêm câu hỏi
if (isset($_POST['add_question'])) {
    $lesson_id = $_POST['lesson_id'];
    $question_text = $_POST['question_text'];
    $a = $_POST['a'];
    $b = $_POST['b'];
    $c = $_POST['c'];
    $d = $_POST['d'];
    $correct = $_POST['correct'];

    $sql = "INSERT INTO questions (lesson_id, question_text, option_a, option_b, option_c, option_d, correct_option) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$lesson_id, $question_text, $a, $b, $c, $d, $correct]);
    
    header("Location: questions.php?lesson_id=$lesson_id");
}

// Xóa câu hỏi
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $lesson_id = $_GET['lesson_id'];
    
    $stmt = $conn->prepare("DELETE FROM questions WHERE id = ?");
    $stmt->execute([$id]);
    
    header("Location: questions.php?lesson_id=$lesson_id");
}
?>