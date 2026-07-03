<?php
require '../db.php';

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title       = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $level       = $_POST["level"];
    $flag        = trim($_POST["flag"]);
    $points      = (int)$_POST["points"];
    $category    = trim($_POST["category"]);
    $lab_url     = trim($_POST["lab_url"]);

    try {
        $stmt = $pdo->prepare("INSERT INTO challenges 
            (title, description, level, flag, points, category, lab_url) 
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $level, $flag, $points, $category, $lab_url]);
        $success = "Challenge added successfully! ✅";
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

$challenges = $pdo->query("SELECT * FROM challenges ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Add Challenge</title>
    <style>
        body { background: #020617; color: #f8fafc; font-family: monospace; padding: 40px; }
        h2 { color: #06b6d4; }
        input, textarea, select { 
            width: 100%; padding: 10px; margin: 8px 0 16px; 
            background: #0f172a; border: 1px solid #06b6d4; 
            color: #fff; border-radius: 6px; font-family: monospace;
        }
        button { 
            background: #06b6d4; color: #000; padding: 12px 30px; 
            border: none; border-radius: 6px; cursor: pointer; 
            font-weight: bold; font-size: 16px;
        }
        .success { color: #10b981; margin-bottom: 16px; }
        .error   { color: #ef4444; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 40px; }
        th { background: #0f172a; color: #06b6d4; padding: 10px; text-align: left; }
        td { padding: 10px; border-bottom: 1px solid #1e293b; }
    </style>
</head>
<body>

<h2>⚡ Admin — Add Challenge</h2>

<?php if ($success) echo "<p class='success'>$success</p>"; ?>
<?php if ($error)   echo "<p class='error'>$error</p>"; ?>

<form method="POST">
    <label>Title</label>
    <input type="text" name="title" placeholder="Challenge Title" required>

    <label>Description</label>
    <textarea name="description" rows="3" placeholder="Challenge description..." required></textarea>

    <label>Category</label>
    <input type="text" name="category" placeholder="Web / Crypto / Forensics / Pwn">

    <label>Level</label>
    <select name="level">
        <option value="beginner">Beginner</option>
        <option value="intermediate">Intermediate</option>
        <option value="advanced">Advanced</option>
    </select>

    <label>Points</label>
    <input type="number" name="points" placeholder="100" required>

    <label>Flag</label>
    <input type="text" name="flag" placeholder="NEXUS{your_flag_here}" required>

    <label>Lab URL (رابط الكونتينر بتاع اللاب، مثال: http://localhost:5001)</label>
    <input type="text" name="lab_url" placeholder="http://localhost:5001">

    <button type="submit">Add Challenge</button>
</form>

<h2 style="margin-top:40px">📋 All Challenges</h2>
<table>
    <tr>
        <th>#</th><th>Title</th><th>Category</th><th>Level</th><th>Points</th><th>Flag</th><th>Lab URL</th>
    </tr>
    <?php foreach ($challenges as $c): ?>
    <tr>
        <td><?= $c['id'] ?></td>
        <td><?= htmlspecialchars($c['title']) ?></td>
        <td><?= htmlspecialchars($c['category'] ?? '-') ?></td>
        <td><?= $c['level'] ?></td>
        <td><?= $c['points'] ?></td>
        <td style="color:#06b6d4"><?= htmlspecialchars($c['flag']) ?></td>
        <td style="color:#10b981"><?= htmlspecialchars($c['lab_url'] ?? '-') ?></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
