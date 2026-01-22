<?php
header('Content-Type: text/html; charset=utf-8');
require '../config/db.php';
require '../helpers/flash.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    die('Danh mục không tồn tại');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = array_merge($data, $_POST);

    if (strlen($data['name']) < 3) {
        $errors['name'] = 'Tên tối thiểu 3 ký tự';
    }

    if (!preg_match('/^[a-z0-9-]+$/', $data['slug'])) {
        $errors['slug'] = 'Slug không hợp lệ';
    } else {
        $stmt = $pdo->prepare(
            "SELECT id FROM categories WHERE slug = ? AND id <> ?"
        );
        $stmt->execute([$data['slug'], $id]);
        if ($stmt->fetch()) {
            $errors['slug'] = 'Slug đã tồn tại';
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "UPDATE categories
             SET name=?, slug=?, description=?, status=?, updated_at=NOW()
             WHERE id=?"
        );
        $stmt->execute([
            $data['name'],
            $data['slug'],
            $data['description'],
            $data['status'],
            $id
        ]);

        set_flash('Cập nhật thành công');
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Sửa danh mục</title>
</head>
<body>

<h2>Sửa danh mục</h2>

<form method="post">
Tên:<br>
<input name="name" value="<?= htmlspecialchars($data['name']) ?>">
<p style="color:red"><?= $errors['name'] ?? '' ?></p>

Slug:<br>
<input name="slug" value="<?= htmlspecialchars($data['slug']) ?>">
<p style="color:red"><?= $errors['slug'] ?? '' ?></p>

Mô tả:<br>
<textarea name="description"><?= htmlspecialchars($data['description']) ?></textarea>

<br>Trạng thái:
<select name="status">
    <option value="1" <?= $data['status']?'selected':'' ?>>Hiển thị</option>
    <option value="0" <?= !$data['status']?'selected':'' ?>>Ẩn</option>
</select>

<br><br>
<button>Cập nhật</button>
<a href="index.php">Quay lại</a>
</form>

</body>
</html>
