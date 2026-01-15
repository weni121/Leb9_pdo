<?php
include 'db_connect_pdo.php';

$id = $_GET['id'] ?? null;
$data = ['name'=>'','sex'=>'','phone'=>'','email'=>'','birthday'=>''];

if ($id) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
body {
    font-family: 'Segoe UI', Tahoma, sans-serif;
    background: #f4f6f9;
}

.container {
    width: 80%;
    margin: 40px auto;
}

h2 {
    text-align: center;
    margin-bottom: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    box-shadow: 0 4px 12px rgba(0,0,0,.1);
    border-radius: 10px;
    overflow: hidden;
}

th {
    background: #4f46e5;
    color: #fff;
    padding: 12px;
    text-align: left;
}

td {
    padding: 12px;
    border-bottom: 1px solid #eee;
}

tr:hover {
    background: #f1f5ff;
}

.action a {
    text-decoration: none;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 14px;
}

.btn-view {
    background: #22c55e;
    color: #fff;
}

.btn-edit {
    background: #f59e0b;
    color: #fff;
}

.btn-delete {
    background: #ef4444;
    color: #fff;
}
</style>
</head>
<body class="container mt-4">

<h2><?= $id ? 'Edit User' : 'Add User' ?></h2>

<form method="post" action="save.php">
    <input type="hidden" name="id" value="<?= $id ?>">

    <div class="mb-2">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required
               value="<?= $data['name'] ?>">
    </div>

    <div class="mb-2">
        <label class="form-label">Sex</label>

<!-- input ซ่อน เอาไว้ส่งค่าให้ save.php -->
<input type="hidden" name="sex" id="sex" value="<?= $data['sex'] ?>">

<div class="dropdown mb-2">
    <button class="btn btn-outline-secondary dropdown-toggle w-100 text-start"
            type="button"
            id="sexDropdown"
            data-bs-toggle="dropdown"
            aria-expanded="false">
        <?= $data['sex'] ? ucfirst($data['sex']) : '-- Select --' ?>
    </button>

    <ul class="dropdown-menu w-100">
        <li>
            <a class="dropdown-item" href="#"
               onclick="selectSex('male'); return false;">
               Male
            </a>
        </li>
        <li>
            <a class="dropdown-item" href="#"
               onclick="selectSex('female'); return false;">
               Female
            </a>
        </li>
        <li>
            <a class="dropdown-item" href="#"
               onclick="selectSex('other'); return false;">
               Other
            </a>
        </li>
    </ul>
</div>

    </div>

    <div class="mb-2">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control"
               value="<?= $data['phone'] ?>">
    </div>

    <div class="mb-2">
        <label>Email</label>
        <input type="email" name="email" class="form-control"
               value="<?= $data['email'] ?>">
    </div>

    <div class="mb-3">
        <label>Birthday</label>
        <input type="date" name="birthday" class="form-control"
               value="<?= $data['birthday'] ?>">
    </div>

    <button class="btn btn-success">Save</button>
    <a href="index.php" class="btn btn-secondary">Back</a>
</form>
<script>
function selectSex(value) {
    document.getElementById('sex').value = value;
    document.getElementById('sexDropdown').innerText =
        value.charAt(0).toUpperCase() + value.slice(1);
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>
