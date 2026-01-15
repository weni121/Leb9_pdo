<?php

include 'db_connect_pdo.php';

$id = $_GET['id'] ?? null;
$data = ['name'=>'','sex'=>'','phone'=>'','email'=>'','birthday'=>''];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $fetchedUser = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($fetchedUser) {
        $data = $fetchedUser;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= $id ? 'Edit User' : 'Add User' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; padding-top: 40px; }
        .container { max-width: 600px; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="container">
    <h2 class="text-center mb-4"><?= $id ? 'Edit User' : 'Add User' ?></h2>

    <form method="post" action="save_pdo.php">
        <input type="hidden" name="id" value="<?= $id ?>">

        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($data['name']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Sex</label>
            <select name="sex" class="form-select" required>
                <option value="">-- Select --</option>
                <option value="Male" <?= $data['sex'] == 'Male' ? 'selected' : '' ?>>Male</option>
                <option value="Female" <?= $data['sex'] == 'Female' ? 'selected' : '' ?>>Female</option>
                <option value="Other" <?= $data['sex'] == 'Other' ? 'selected' : '' ?>>Other</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($data['phone']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($data['email']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Birthday</label>
            <input type="date" name="birthday" class="form-control" value="<?= htmlspecialchars($data['birthday']) ?>">
        </div>

        <div class="d-grid gap-2">
            <button class="btn btn-success">Save</button>
            <a href="show_users_pdo.php" class="btn btn-secondary">Back</a>
        </div>
    </form>
</div>
</body>
</html>