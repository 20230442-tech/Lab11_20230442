<?php
header('Content-Type: text/html; charset=utf-8');
require '../config/db.php';
require '../helpers/flash.php';

/* ===== KHỞI TẠO BIẾN (RẤT QUAN TRỌNG) ===== */
$data = [
    'name' => '',
    'slug' => '',
    'description' => '',
    'status' => '1'
];

$errors = [];

/* ===== XỬ LÝ SUBMIT ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = array_map('trim', $_POST);

    // Validate name
    if ($data['name'] === '' || strlen($data['name']) < 3 || strlen($data['name']) > 100) {
        $errors['name'] = 'Tên danh mục bắt buộc, từ 3–100 ký tự';
    }

    // Validate slug
    if ($data['slug'] === '' || !preg_match('/^[a-z0-9-]+$/', $data['slug'])) {
        $errors['slug'] = 'Slug chỉ gồm a-z, 0-9 và dấu -';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM categories WHERE slug = ?");
        $stmt->execute([$data['slug']]);
        if ($stmt->fetch()) {
            $errors['slug'] = 'Slug đã tồn tại';
        }
    }

    // Validate status
    if (!in_array($data['status'], ['0', '1'])) {
        $errors['status'] = 'Trạng thái không hợp lệ';
    }

    // Insert nếu không có lỗi
    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "INSERT INTO categories (name, slug, description, status, created_at)
             VALUES (?, ?, ?, ?, NOW())"
        );
        $stmt->execute([
            $data['name'],
            $data['slug'],
            $data['description'],
            $data['status']
        ]);

        set_flash('Thêm danh mục thành công');
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Thêm danh mục</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
<h2>Thêm danh mục</h2>

<form method="post">

<div class="form-group">
    <label>Tên danh mục</label>
    <input type="text" name="name"
           value="<?= htmlspecialchars($data['name']) ?>">
    <?php if (!empty($errors['name'])): ?>
        <div class="error"><?= $errors['name'] ?></div>
    <?php endif; ?>
</div>

<div class="form-group">
    <label>Slug</label>
    <input type="text" name="slug"
           value="<?= htmlspecialchars($data['slug']) ?>">
    <?php if (!empty($errors['slug'])): ?>
        <div class="error"><?= $errors['slug'] ?></div>
    <?php endif; ?>
</div>

<div class="form-group">
    <label>Mô tả</label>
    <textarea name="description"><?= htmlspecialchars($data['description']) ?></textarea>
</div>

<div class="form-group">
    <label>Trạng thái</label>
    <select name="status">
        <option value="1" <?= $data['status']=='1'?'selected':'' ?>>Hiển thị</option>
        <option value="0" <?= $data['status']=='0'?'selected':'' ?>>Ẩn</option>
    </select>
    <?php if (!empty($errors['status'])): ?>
        <div class="error"><?= $errors['status'] ?></div>
    <?php endif; ?>
</div>

<div class="form-actions">
    <button type="submit">Save</button>
    <a href="index.php">Back</a>
</div>

</form>
</div>

</body>
</html>
