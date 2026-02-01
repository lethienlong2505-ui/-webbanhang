<?php
$conn = new mysqli("localhost", "root", "", "webbanhang");
if ($conn->connect_error) die("Lỗi kết nối");

// THÊM USER
if (isset($_POST['add'])) {
    $u = $_POST['username'];
    $f = $_POST['fullname'];
    $r = $_POST['role'];
    $conn->query("INSERT INTO users(username, fullname, role) VALUES ('$u','$f','$r')");
    header("Location: users.php");
}

// XÓA USER
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
    header("Location: users.php");
}

// SỬA USER
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $u = $_POST['username'];
    $f = $_POST['fullname'];
    $r = $_POST['role'];
    $conn->query("UPDATE users SET username='$u', fullname='$f', role='$r' WHERE id=$id");
    header("Location: users.php");
}

$users = $conn->query("SELECT * FROM users");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản lý người dùng</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
<div class="card">
<div class="card-header bg-primary text-white">
👤 Quản lý người dùng & phân quyền
</div>
<div class="card-body">

<!-- ADD -->
<form method="post" class="row g-2 mb-3">
    <div class="col-md-3"><input name="username" class="form-control" placeholder="Username" required></div>
    <div class="col-md-3"><input name="fullname" class="form-control" placeholder="Họ tên" required></div>
    <div class="col-md-3">
        <select name="role" class="form-select">
            <option>Admin</option>
            <option>Nhân viên</option>
        </select>
    </div>
    <div class="col-md-3">
        <button name="add" class="btn btn-success w-100">➕ Thêm</button>
    </div>
</form>

<!-- TABLE -->
<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
<th>Username</th>
<th>Họ tên</th>
<th>Quyền</th>
<th>Chức năng</th>
</tr>
</thead>
<tbody>
<?php while($row = $users->fetch_assoc()): ?>
<tr>
<form method="post">
<td>
<input type="hidden" name="id" value="<?= $row['id'] ?>">
<input name="username" class="form-control" value="<?= $row['username'] ?>">
</td>
<td><input name="fullname" class="form-control" value="<?= $row['fullname'] ?>"></td>
<td>
<select name="role" class="form-select">
<option <?= $row['role']=='Admin'?'selected':'' ?>>Admin</option>
<option <?= $row['role']=='Nhân viên'?'selected':'' ?>>Nhân viên</option>
</select>
</td>
<td>
<button name="update" class="btn btn-warning btn-sm">Sửa</button>
<a onclick="return confirm('Xóa user?')" 
   href="?delete=<?= $row['id'] ?>" 
   class="btn btn-danger btn-sm">Xóa</a>
</td>
</form>
</tr>
<?php endwhile; ?>
</tbody>
</table>

</div>
</div>
</div>
</body>
</html>
