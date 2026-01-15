<?php
$host = "localhost";
$dbname = "it67040233121";
$user = "it67040233121";
$pass = "R1X8V3T6";  

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $pass
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    die("DB ERROR: " . $e->getMessage());
}
?>