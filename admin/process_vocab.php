<?php
require_once '../config/db.php';
require_once 'check_admin.php';

if (isset($_POST['add_vocab'])) {
    $lesson_id = $_POST['lesson_id'];
    $word = $_POST['word'];
    $meaning = $_POST['meaning'];
    $pronunciation = $_POST['pronunciation'];
    $example = $_POST['example'];

    $stmt = $conn->prepare("INSERT INTO vocabulary (lesson_id, word, meaning, pronunciation, example) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$lesson_id, $word, $meaning, $pronunciation, $example]);
    header("Location: vocabulary.php?lesson_id=$lesson_id");
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $lesson_id = $_GET['lesson_id'];
    $stmt = $conn->prepare("DELETE FROM vocabulary WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: vocabulary.php?lesson_id=$lesson_id");
}
?>