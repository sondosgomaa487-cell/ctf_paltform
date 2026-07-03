<?php
require '../db.php';
session_start();
header('Content-Type: application/json');

// Total users
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

// Total challenges
$totalChallenges = $pdo->query("SELECT COUNT(*) FROM challenges")->fetchColumn();

// Total correct submissions
$totalSolves = $pdo->query("SELECT COUNT(*) FROM submissions WHERE is_correct = 1")->fetchColumn();

// Top 7 players
$stmt = $pdo->query("SELECT username, score FROM users ORDER BY score DESC LIMIT 7");
$topPlayers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Recent correct submissions (live activity)
$stmt2 = $pdo->query("
    SELECT u.username, c.title, s.submitted_at
    FROM submissions s
    JOIN users u ON u.id = s.user_id
    JOIN challenges c ON c.id = s.challenge_id
    WHERE s.is_correct = 1
    ORDER BY s.submitted_at DESC
    LIMIT 5
");
$recentActivity = $stmt2->fetchAll(PDO::FETCH_ASSOC);

// Current user progress (if logged in)
$userProgress = null;
if (isset($_SESSION["user_id"])) {
    $uid = $_SESSION["user_id"];
    $stmt3 = $pdo->prepare("SELECT score FROM users WHERE id = ?");
    $stmt3->execute([$uid]);
    $userScore = $stmt3->fetchColumn();

    $stmt4 = $pdo->prepare("SELECT COUNT(*) FROM submissions WHERE user_id = ? AND is_correct = 1");
    $stmt4->execute([$uid]);
    $userSolved = $stmt4->fetchColumn();

    $userProgress = [
        "score"  => $userScore,
        "solved" => $userSolved,
        "total"  => $totalChallenges
    ];
}

echo json_encode([
    "success"        => true,
    "totalUsers"     => $totalUsers,
    "totalChallenges"=> $totalChallenges,
    "totalSolves"    => $totalSolves,
    "topPlayers"     => $topPlayers,
    "recentActivity" => $recentActivity,
    "userProgress"   => $userProgress
]);
?>
