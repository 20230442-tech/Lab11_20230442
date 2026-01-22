<?php
header('Content-Type: text/html; charset=utf-8');
require '../config/db.php';
require '../helpers/flash.php';

$keyword = $_GET['keyword'] ?? '';

$sql = "SELECT * FROM suppliers
        WHERE supplier_name LIKE :kw
           OR tax_code LIKE :kw
           OR phone LIKE :kw
        ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([':kw' => "%$keyword%"]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Nhà cung cấp</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
<h2>Quản lý Nhà cung cấp</h2>

<?php if ($msg = get_flash()): ?>
    <div class="flash"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<form method="get" class="search-bar">
    <input type="text" name="keyword"
           placeholder="Tên NCC / Mã số thuế / SĐT"
           value="<?= htmlspecialchars($keyword) ?>">
    <button type="submit">Tìm kiếm</button>
    <a href="create.php">➕ Thêm mới</a>
</form>

<table>
<tr>
    <th>ID</th>
    <th>Tên NCC</th>
    <th>MST</th>
    <th>Người liên hệ</th>
    <th>SĐT</th>
    <th>Trạng thái</th>
    <th>Hành động</th>
</tr>

<?php foreach ($data as $row): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['supplier_name']) ?></td>
    <td><?= htmlspecialchars($row['tax_code']) ?></td>
    <td><?= htmlspecialchars($row['contact_name']) ?></td>
    <td><?= htmlspecialchars($row['phone']) ?></td>
    <td>
        <?= $row['status']
            ? '<span class="status-active">Hoạt động</span>'
            : '<span class="status-inactive">Ngưng</span>' ?>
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
