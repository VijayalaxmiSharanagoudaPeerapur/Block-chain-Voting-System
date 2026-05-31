<?php
session_start();
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

if ($action === 'student_login') {
    $usn = $_POST['usn'] ?? '';
    $name = $_POST['name'] ?? '';

    $students = json_decode(file_get_contents('../data/students.json'), true);
    
    $validUser = false;
    $hasVoted = false;
    foreach ($students as $student) {
        if ($student['usn'] === $usn && strtolower(trim($student['name'])) === strtolower(trim($name))) {
            $validUser = true;
            $hasVoted = $student['voted'] ?? false;
            if (!$hasVoted) {
                $_SESSION['student_usn'] = $student['usn'];
                $_SESSION['student_name'] = $student['name'];
                $_SESSION['voted'] = false;
            }
            break;
        }
    }

    if ($validUser) {
        if ($hasVoted) {
            echo json_encode(["status" => "error", "message" => "ALREADY VOTED"]);
        } else {
            echo json_encode(["status" => "success", "message" => "Login successful"]);

        }
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid Name or USN"]);
    }
    exit;
}

if ($action === 'admin_login') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $settings = json_decode(file_get_contents('../data/settings.json'), true);
    
    if ($settings['admin_username'] === $username && $settings['admin_password'] === $password) {
        $_SESSION['admin_logged_in'] = true;
        echo json_encode(["status" => "success", "message" => "Admin Login successful"]);
        
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid Admin Credentials"]);

    }
    exit;
}

if ($action === 'logout') {
    session_destroy();
    echo json_encode(["status" => "success", "message" => "Logged out"]);
    exit;
}

echo json_encode(["status" => "error", "message" => "Invalid action"]);
?>
