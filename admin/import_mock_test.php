<?php
require_once '../config/db.php';
session_start();

// 1. Kiểm tra quyền Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['csv_file'])) {
    $test_name = trim($_POST['test_name']);
    $duration = intval($_POST['duration'] ?? 60); // Lấy thời gian từ form, mặc định 60 phút
    $file = $_FILES['csv_file']['tmp_tmp_name'] ?? $_FILES['csv_file']['tmp_name'];

    if (empty($test_name) || !$file) {
        $_SESSION['msg'] = "Vui lòng nhập đầy đủ tên đề và chọn file!";
        header("Location: mock_test_mgr.php");
        exit();
    }

    try {
        $conn->beginTransaction();

        // 2. Tạo đề thi mới trong bảng mock_tests
        $stmt = $conn->prepare("INSERT INTO mock_tests (test_name, duration, created_at) VALUES (?, ?, NOW())");
        $stmt->execute([$test_name, $duration]);
        $test_id = $conn->lastInsertId();

        // 3. Đọc file CSV
        if (($handle = fopen($file, "r")) !== FALSE) {
            // Bỏ qua dòng tiêu đề đầu tiên nếu có (Uncomment nếu file bạn có header)
            // fgetcsv($handle, 1000, ","); 

            $sql_q = "INSERT INTO questions (test_id, question_text, option_a, option_b, option_c, option_d, correct_option, explanation) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt_q = $conn->prepare($sql_q);

            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                // Kiểm tra nếu dòng có ít nhất 6-7 cột dữ liệu
                if (count($data) >= 6) {
                    $question_text = $data[0];
                    $a = $data[1];
                    $b = $data[2];
                    $c = $data[3];
                    $d = $data[4];
                    $correct = strtoupper(trim($data[5])); // A, B, C hoặc D
                    $explanation = $data[6] ?? ''; // Giải thích (nếu có)

                    $stmt_q->execute([$test_id, $question_text, $a, $b, $c, $d, $correct, $explanation]);
                }
            }
            fclose($handle);
            
            $conn->commit();
            $_SESSION['msg'] = "Đã Import thành công đề: $test_name ($duration phút)";
        } else {
            throw new Exception("Không thể mở file CSV.");
        }

    } catch (Exception $e) {
        $conn->rollBack();
        $_SESSION['msg'] = "Lỗi hệ thống: " . $e->getMessage();
    }

    header("Location: mock_test_mgr.php");
    exit();
}