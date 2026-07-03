<?php
require '../db.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION["user_id"])) {
    echo json_encode(["success" => false, "message" => "Not logged in."]);
    exit();
}

$user_id = $_SESSION["user_id"];

// User data
$stmt = $pdo->prepare("SELECT id, username, email, score FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Solved challenges count
$stmt2 = $pdo->prepare("SELECT COUNT(*) as solved FROM submissions WHERE user_id = ? AND is_correct = 1");
$stmt2->execute([$user_id]);
$solved = $stmt2->fetch(PDO::FETCH_ASSOC)['solved'];

// User rank
$stmt3 = $pdo->query("SELECT id FROM users ORDER BY score DESC");
$allUsers = $stmt3->fetchAll(PDO::FETCH_COLUMN);
$rank = array_search($user_id, $allUsers) + 1;

// Total challenges
$totalChallenges = $pdo->query("SELECT COUNT(*) FROM challenges")->fetchColumn();

echo json_encode([
    "success"  => true,
    "username" => $user['username'],
    "email"    => $user['email'],
    "score"    => $user['score'],
    "solved"   => $solved,
    "total"    => $totalChallenges,
    "rank"     => $rank
]);
?>
