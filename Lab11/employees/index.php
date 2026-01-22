<?php
header('Content-Type: text/html; charset=utf-8');
require '../config/db.php';
require '../helpers/flash.php';

$keyword = $_GET['keyword'] ?? '';

$sql = "SELECT * FROM employees
        WHERE full_name LIKE :kw OR email LIKE :kw
        ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([':kw' => "%$keyword%"]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Nhân viên</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
<h2>Quản lý Nhân viên</h2>

<?php if ($msg = get_flash()): ?>
    <div class="flash"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<form method="get" class="search-bar">
    <input type="text" name="keyword"
           placeholder="Tìm theo tên hoặc email..."
           value="<?= htmlspecialchars($keyword) ?>">
    <button type="submit">Tìm kiếm</button>
    <a href="create.php">➕ Thêm mới</a>
</form>

<table>
<tr>
    <th>ID</th>
    <th>Họ tên</th>
    <th>Email</th>
    <th>Chức vụ</th>
    <th>Lương</th>
    <th>Trạng thái</th>
    <th>Hành động</th>
</tr>

<?php foreach ($data as $row): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['full_name']) ?></td>
    <td><?= htmlspecialchars($row['email']) ?></td>
    <td><?= htmlspecialchars($row['position']) ?></td>
    <td><?= number_format($row['salary']) ?></td>
    <td>
        <?= $row['status']
            ? '<span class="status-active">Đang làm</span>'
            : '<span class="status-inactive">Nghỉ</span>' ?>
    </td>
    <td class="actions">
        <a href="edit.php?id=<?= $row['id'] ?>">Sửa</a>
        <a class="delete"
           href="delete.php?id=<?= $row['id'] ?>"
           onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</a>
    </td>
</tr>
<?php endforeach; ?>

</table>
</div>
</body>
</html>
