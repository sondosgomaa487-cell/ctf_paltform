<?php
$host = "localhost";
$dbname = "ctf_platform";
$username = "root";
$password = "";  // باسورد الـ MySQL بتاعك

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );
    // لو في error يظهر بوضوح
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die(" error:     "  . $e->getMessage());
}
?>