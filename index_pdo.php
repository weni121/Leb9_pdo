<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'db_connect_pdo.php';

$stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* ================= DELETE ================= */
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: index_pdo.php");
    exit;
}

/* ================= GET DATA FOR EDIT ================= */
$editUser = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editUser = $stmt->fetch(PDO::FETCH_ASSOC);
}

/* ================= SAVE (INSERT / UPDATE) ================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id       = $_POST['id'] ?? null;
    $name     = $_POST['name'];
    $sex      = $_POST['sex'];
    $phone    = $_POST['phone'];
    $email    = $_POST['email'];
    $birthday = $_POST['birthday'];

    if ($id) {
        // UPDATE
        $sql = "UPDATE users 
                SET name=?, sex=?, phone=?, email=?, birthday=?
                WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $sex, $phone, $email, $birthday, $id]);
    } else {
        // INSERT
        $sql = "INSERT INTO users (name, sex, phone, email, birthday)
                VALUES (?,?,?,?,?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $sex, $phone, $email, $birthday]);
    }

    header("Location: index_pdo.php");
    exit;
}

/* ================= SELECT ALL ================= */
$stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>PDO CRUD</title>

<style>
body {
    font-family: 'Segoe UI', Tahoma, sans-serif;
    background: #f4f6f9;
}
.container {
    width: 85%;
    margin: 40px auto;
}
h2 {
    text-align: center;
}
form {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,.1);
    margin-bottom: 30px;
}
input, select {
    width: 100%;
    padding: 10px;
    margin: 6px 0;
}
button {
    background: #4f46e5;
    color: #fff;
    border: none;
    padding: 10px 18px;
    border-radius: 6px;
    cursor: pointer;
}
table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    box-shadow: 0 4px 10px rgba(0,0,0,.1);
}
th {
    background: #4f46e5;
    color: #fff;
    padding: 12px;
}
td {
    padding: 10px;
    border-bottom: 1px solid #eee;
}
a {
    text-decoration: none;
    margin-right: 6px;
}
.edit { color: #f59e0b; }
.delete { color: #ef4444; }
</style>
</head>

<body>
<div class="container">

<h2><?= $editUser ? 'Edit User' : 'Add User' ?></h2>

<!-- ================= FORM ================= -->
<form method="post">
    <input type="hidden" name="id" value="<?= $editUser['id'] ?? '' ?>">

    <input type="text" name="name" placeholder="Name"
           value="<?= $editUser['name'] ?? '' ?>" required>

    <select name="sex" required>
        <option value="">Select Sex</option>
        <option value="Male"   <?= ($editUser['sex'] ?? '')=='Male'?'selected':'' ?>>Male</option>
        <option value="Female" <?= ($editUser['sex'] ?? '')=='Female'?'selected':'' ?>>Female</option>
    </select>

    <input type="text" name="phone" placeholder="Phone"
           value="<?= $editUser['phone'] ?? '' ?>">

    <input type="email" name="email" placeholder="Email"
           value="<?= $editUser['email'] ?? '' ?>">

    <input type="date" name="birthday"
           value="<?= $editUser['birthday'] ?? '' ?>">

    <button type="submit">Save</button>
</form>

<!-- ================= TABLE ================= -->
<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Sex</th>
    <th>Phone</th>
    <th>Email</th>
    <th>Birthday</th>
    <th>Action</th>
</tr>

<?php foreach ($users as $u): ?>
<tr>
    <td><?= $u['id'] ?></td>
    <td><?= $u['name'] ?></td>
    <td><?= $u['sex'] ?></td>
    <td><?= $u['phone'] ?></td>
    <td><?= $u['email'] ?></td>
    <td><?= $u['birthday'] ?></td>
    <td>
        <a href="?edit=<?= $u['id'] ?>" class="edit">Edit</a>
        <a href="?delete=<?= $u['id'] ?>"
           class="delete"
           onclick="return confirm('Delete this user?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

</div>
</body>
</html>
