<?php
// ไฟล์: save_pdo.php
include 'db_connect_pdo.php';

$id = $_POST['id'] ?? null;
$name = trim($_POST['name'] ?? '');
$sex = $_POST['sex'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$birthday = $_POST['birthday'] ?? '';

if ($name === '') die("Name is required");

if ($id) {
    // Update Data
    $sql = "UPDATE users SET name=?, sex=?, phone=?, email=?, birthday=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $sex, $phone, $email, $birthday, $id]);
} else {
    // Insert New Data
    $sql = "INSERT INTO users (name, sex, phone, email, birthday) VALUES (?,?,?,?,?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $sex, $phone, $email, $birthday]);
}


header("Location: show_users_pdo.php");
exit;
?>