<?php
// ไฟล์: delete_pdo.php
include 'db_connect_pdo.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: show_users_pdo.php");
exit;
?>