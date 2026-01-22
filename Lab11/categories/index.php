<?php
header('Content-Type: text/html; charset=utf-8');
require '../config/db.php';
require '../helpers/flash.php';

$keyword = $_GET['keyword'] ?? '';

$sql = "SELECT * FROM categories
        WHERE name LIKE :kw OR slug LIKE :kw
        ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([':kw' => "%$keyword%"]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Lab11 - Danh mục</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">

<h2>Quản lý Danh mục</h2>

<?php if ($msg = get_flash()): ?>
    <div class="flash"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<form method="get" class="search-bar">
    <input type="text" name="keyword" placeholder="Nhập tên hoặc slug..."
           value="<?= htmlspecialchars($keyword) ?>">
    <button type="submit">Tìm kiếm</button>
    <a href="create.php">➕ Thêm mới</a>
</form>

<table>
<tr>
    <th>ID</th>
    <th>Tên</th>
    <th>Slug</th>
    <th>Trạng thái</th>
    <th>Hành động</th>
</tr>

<?php foreach ($data as $row): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['slug']) ?></td>
    <td>
        <?php if ($row['status']): ?>
            <span class="status-active">Hiển thị</span>
        <?php else: ?>
            <span class="status-inactive">Ẩn</span>
        <?php endif; ?>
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
