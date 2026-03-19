<?php
require_once '../config/db.php';
require_once 'check_admin.php';

// Xử lý thêm bài học
if (isset($_POST['add_lesson'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO lessons (title, description) VALUES (?, ?)");
    $stmt->execute([$title, $desc]);
    header("Location: lessons.php");
}

// Xử lý xóa bài học
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM lessons WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: lessons.php");
}
?>