<?php
require '../db.php';
session_start();
header('Content-Type: application/json');

// Must be logged in
if (!isset($_SESSION["user_id"])) {
    echo json_encode(["success" => false, "message" => "You must login first."]);
    exit();
}

$user_id      = $_SESSION["user_id"];
$challenge_id = (int)($_POST["challenge_id"] ?? 0);
$flag         = trim($_POST["flag"] ?? "");

if (!$challenge_id || !$flag) {
    echo json_encode(["success" => false, "message" => "Missing data."]);
    exit();
}

// Get challenge from DB
$stmt = $pdo->prepare("SELECT * FROM challenges WHERE id = ?");
$stmt->execute([$challenge_id]);
$challenge = $stmt->fetch();

if (!$challenge) {
    echo json_encode(["success" => false, "message" => "Challenge not found."]);
    exit();
}

// Already solved?
$check = $pdo->prepare("SELECT id FROM submissions WHERE user_id = ? AND challenge_id = ? AND is_correct = 1");
$check->execute([$user_id, $challenge_id]);
if ($check->fetch()) {
    echo json_encode(["success" => false, "message" => "Already solved!"]);
    exit();
}

// Check flag
$is_correct = ($flag === $challenge["flag"]);

// Save submission
$stmt = $pdo->prepare("INSERT INTO submissions (user_id, challenge_id, flag_submitted, is_correct) VALUES (?, ?, ?, ?)");
$stmt->execute([$user_id, $challenge_id, $flag, $is_correct ? 1 : 0]);

// If correct add points
if ($is_correct) {
    $stmt = $pdo->prepare("UPDATE users SET score = score + ? WHERE id = ?");
    $stmt->execute([$challenge["points"], $user_id]);
    echo json_encode(["success" => true, "message" => "Correct! +" . $challenge["points"] . " points"]);
} else {
    echo json_encode(["success" => false, "message" => "Wrong flag. Try again!"]);
}
?>
