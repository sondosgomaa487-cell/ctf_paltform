<?php
require '../db.php';
session_start();
header('Content-Type: application/json');

// Get all challenges WITHOUT the flag (security!)
$stmt = $pdo->query("SELECT id, title, description, level, points, category, lab_url FROM challenges ORDER BY id ASC");
$challenges = $stmt->fetchAll(PDO::FETCH_ASSOC);

// If logged in, mark which challenges this user already solved
$solvedIds = [];
if (isset($_SESSION["user_id"])) {
    $stmt2 = $pdo->prepare("SELECT challenge_id FROM submissions WHERE user_id = ? AND is_correct = 1");
    $stmt2->execute([$_SESSION["user_id"]]);
    $solvedIds = $stmt2->fetchAll(PDO::FETCH_COLUMN);
}

foreach ($challenges as &$c) {
    $c["solved"] = in_array($c["id"], $solvedIds);
}

echo json_encode([
    "success"    => true,
    "loggedIn"   => isset($_SESSION["user_id"]),
    "challenges" => $challenges
]);
?>
