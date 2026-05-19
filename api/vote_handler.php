<?php
session_start();
require_once 'blockchain.php';
header('Content-Type: application/json');

if (!isset($_SESSION['student_usn'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized. Please log in."]);
    exit;
}

$usn = $_SESSION['student_usn'];
$candidateBoy = $_POST['candidate_boy'] ?? '';
$candidateGirl = $_POST['candidate_girl'] ?? '';

if (empty($candidateBoy) || empty($candidateGirl)) {
    echo json_encode(["status" => "error", "message" => "Both a boy and a girl candidate must be selected."]);
    exit;
}

// Check if already voted
$studentsFile = '../data/students.json';
$students = json_decode(file_get_contents($studentsFile), true);
foreach ($students as $student) {
    if ($student['usn'] === $usn && isset($student['voted']) && $student['voted'] === true) {
        echo json_encode(["status" => "error", "message" => "ERROR: You Have Already Voted"]);
        exit;
    }
}

// Check time constraints
$settings = json_decode(file_get_contents('../data/settings.json'), true);
$endTime = strtotime($settings['end_time']);
if (time() > $endTime || $settings['status'] !== 'active') {
    echo json_encode(["status" => "error", "message" => "Voting Closed"]);
    exit;
}

// Cast Votes
$bc = new Blockchain();
$bc->addVote($usn, $candidateBoy);
// Note: addVote marks the student as voted. We need to make sure the second vote doesn't get blocked.
// Actually, addVote marks student as voted *after* adding the vote.
// But we just checked if they already voted in the loop above.
// Calling addVote twice will mark them voted twice, which is fine (it just overwrites true with true).
$bc->addVote($usn, $candidateGirl);

$_SESSION['voted'] = true;

echo json_encode(["status" => "success", "message" => "Votes successfully cast securely on the blockchain."]);
?>
