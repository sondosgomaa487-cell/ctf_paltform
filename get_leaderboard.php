<?php
require '../db.php';
header('Content-Type: application/json');

$stmt = $pdo->query("
    SELECT 
        u.id,
        u.username,
        u.score,
        COUNT(s.id) as solved_count
    FROM users u
    LEFT JOIN submissions s ON s.user_id = u.id AND s.is_correct = 1
    GROUP BY u.id
    ORDER BY u.score DESC
    LIMIT 50
");

$players = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode(["success" => true, "players" => $players]);
?>
