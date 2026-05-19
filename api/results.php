<?php
session_start();
header('Content-Type: application/json');

$settings = json_decode(file_get_contents('../data/settings.json'), true);
$blockchain = json_decode(file_get_contents('../data/blockchain.json'), true);
$students = json_decode(file_get_contents('../data/students.json'), true);
$candidates = json_decode(file_get_contents('../data/candidates.json'), true);

$genderMap = [];
foreach ($candidates as $c) {
    $genderMap[$c['name']] = $c['gender'] ?? 'Unknown';
}

// totalVotes is number of blocks - 1 (genesis) divided by 2 (since each student casts 2 votes now)
$totalBlocks = count($blockchain) - 1;
$totalVoters = $totalBlocks / 2;
$minVotes = $settings['min_votes'];
$endTime = strtotime($settings['end_time']);
$currentTime = time();

$isAdmin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

// Only show results if time is up OR min votes reached. Admin can view anytime.
if (!$isAdmin && $totalVoters < $minVotes && $currentTime < $endTime) {
    echo json_encode(["status" => "error", "message" => "Results Cannot Be Displayed until $minVotes students vote or time ends."]);
    exit;
}

// Calculate results
$boy_results = [];
$girl_results = [];

// Initialize all candidates with 0 votes
foreach ($candidates as $c) {
    if (isset($c['gender']) && $c['gender'] === 'M') {
        $boy_results[$c['name']] = 0;
    } elseif (isset($c['gender']) && $c['gender'] === 'F') {
        $girl_results[$c['name']] = 0;
    }
}

foreach ($blockchain as $block) {
    if ($block['index'] === 0) continue; // Skip genesis
    
    $candidate = $block['candidate'];
    $gender = $genderMap[$candidate] ?? 'Unknown';
    
    if ($gender === 'M') {
        $boy_results[$candidate]++;
    } elseif ($gender === 'F') {
        $girl_results[$candidate]++;
    }
}

arsort($boy_results); // Sort by votes
arsort($girl_results);

$winner_boy = key($boy_results) ?: 'No Votes';
$winner_boy_votes = current($boy_results) ?: 0;

$winner_girl = key($girl_results) ?: 'No Votes';
$winner_girl_votes = current($girl_results) ?: 0;

echo json_encode([
    "status" => "success",
    "total_voters" => $totalVoters,
    "winner_boy" => $winner_boy,
    "winner_boy_votes" => $winner_boy_votes,
    "winner_girl" => $winner_girl,
    "winner_girl_votes" => $winner_girl_votes,
    "boy_data" => $boy_results,
    "girl_data" => $girl_results
]);
?>
