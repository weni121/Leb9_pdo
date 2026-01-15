<?php
// --- เปิดโหมดแสดง Error ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// ------------------------

include 'db_connect_pdo.php';

// เช็คว่าเชื่อมต่อได้จริงไหม
if (!isset($pdo)) {
    die("Error: \$pdo connection failed. Check db_connect_pdo.php");
}

// ลอง Query ดู
$stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");

// ถ้า Query พัง (เช่น ไม่มีตาราง users) ให้แจ้งเตือน
if (!$stmt) {
    echo "SQL Error: ";
    print_r($pdo->errorInfo());
    die(); // หยุดทำงานทันที
}

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User List</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { background: #f4f6f9; padding-top: 40px; }
    .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
</style>
</head>
<body>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>User List</h2>
        <a href="form_pdo.php" class="btn btn-primary">+ Add New User</a>
    </div>

    <table class="table table-hover table-bordered">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Birthday</th>
                <th width="150">Action</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><?= htmlspecialchars($u['name']) ?></td>
                <td><?= htmlspecialchars($u['sex']) ?></td>
                <td><?= htmlspecialchars($u['phone']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['birthday']) ?></td>
                <td>
                    <a href="form_pdo.php?id=<?= $u['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="delete_pdo.php?id=<?= $u['id'] ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Confirm delete?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>