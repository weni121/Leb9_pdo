<?php
include 'db_connect_pdo.php';

// ================== GET DATA ==================
$id = $_POST['id'] ?? null;
$name = trim($_POST['name'] ?? '');
$sex = $_POST['sex'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$birthday = $_POST['birthday'] ?? '';

// ================== VALIDATION ==================
if ($name === '') {
    die("Name is required");
}

if ($sex === '') {
    die("Gender is required");
}

// ================== SAVE ==================
if ($id) {
    $sql = "
        UPDATE users 
        SET name = :name,
            sex = :sex,
            phone = :phone,
            email = :email,
            birthday = :birthday
        WHERE id = :id
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name'     => $name,
        ':sex'      => $sex,
        ':phone'    => $phone,
        ':email'    => $email,
        ':birthday' => $birthday,
        ':id'       => $id
    ]);
} else {
    $sql = "
        INSERT INTO users (name, sex, phone, email, birthday)
        VALUES (:name, :sex, :phone, :email, :birthday)
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name'     => $name,
        ':sex'      => $sex,
        ':phone'    => $phone,
        ':email'    => $email,
        ':birthday' => $birthday
    ]);
}

// ================== REDIRECT ==================
header("Location: index_pdo.php");
exit;
