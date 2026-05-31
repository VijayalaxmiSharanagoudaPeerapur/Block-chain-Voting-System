<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

$action = $_POST['action'] ?? '';

if ($action === 'add_student') {
    $usn = $_POST['usn'] ?? '';
    $name = $_POST['name'] ?? '';
    
    $students = json_decode(file_get_contents('../data/students.json'), true);
    $students[] = ["name" => $name, "usn" => $usn, "voted" => false];
    file_put_contents('../data/students.json', json_encode($students, JSON_PRETTY_PRINT));
    
    echo json_encode(["status" => "success", "message" => "Student added"]);
    exit;
}

if ($action === 'add_candidate') {
    $name = $_POST['name'] ?? '';
    $symbol = $_POST['symbol'] ?? '';
    $photo = "assets/default.png"; // Placeholder
    
    $candidates = json_decode(file_get_contents('../data/candidates.json'), true);
    $newId = count($candidates) + 1;
    $candidates[] = ["id" => $newId, "name" => $name, "symbol" => $symbol, "photo" => $photo];
    file_put_contents('../data/candidates.json', json_encode($candidates, JSON_PRETTY_PRINT));
    
    echo json_encode(["status" => "success", "message" => "Candidate added"]);
    exit;
}

if ($action === 'update_settings') {
    $endTime = $_POST['end_time'] ?? '';
    $status = $_POST['status'] ?? '';
    
    $settings = json_decode(file_get_contents('../data/settings.json'), true);
    if (!empty($endTime)) $settings['end_time'] = $endTime;
    if (!empty($status)) $settings['status'] = $status;
    
    file_put_contents('../data/settings.json', json_encode($settings, JSON_PRETTY_PRINT));
    echo json_encode(["status" => "success", "message" => "Settings updated"]);
    exit;
}

if ($action === 'delete_student') {
    $usn = $_POST['usn'] ?? '';
    $students = json_decode(file_get_contents('../data/students.json'), true);
    $students = array_values(array_filter($students, function($s) use ($usn) {
        return $s['usn'] !== $usn;
    }));
    file_put_contents('../data/students.json', json_encode($students, JSON_PRETTY_PRINT));
    echo json_encode(["status" => "success", "message" => "Student deleted"]);
    exit;
}

if ($action === 'delete_candidate') {
    $id = (int)($_POST['id'] ?? 0);
    $candidates = json_decode(file_get_contents('../data/candidates.json'), true);
    $candidates = array_values(array_filter($candidates, function($c) use ($id) {
        return (int)$c['id'] !== $id;
    }));
    file_put_contents('../data/candidates.json', json_encode($candidates, JSON_PRETTY_PRINT));
    echo json_encode(["status" => "success", "message" => "Candidate deleted"]);
    exit;
}

echo json_encode(["status" => "error", "message" => "Invalid action"]);
?>
