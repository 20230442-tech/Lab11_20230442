<?php
header('Content-Type: text/html; charset=utf-8');
require '../config/db.php';
require '../helpers/flash.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM suppliers WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$data) die('Không tồn tại');

$errors = [];

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $data = array_merge($data, $_POST);

    if (strlen($data['supplier_name']) < 3) {
        $errors['supplier_name'] = 'Tên NCC tối thiểu 3 ký tự';
    }

    if ($data['tax_code'] !== '') {
        $stmt = $pdo->prepare(
            "SELECT id FROM suppliers WHERE tax_code=? AND id<>?"
        );
        $stmt->execute([$data['tax_code'],$id]);
        if ($stmt->fetch()) {
            $errors['tax_code'] = 'Mã số thuế đã tồn tại';
        }
    }

    if ($data['phone'] !== '' &&
        (!ctype_digit($data['phone']) ||
         strlen($data['phone']) < 9 ||
         strlen($data['phone']) > 12)) {
        $errors['phone'] = 'SĐT phải 9–12 chữ số';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "UPDATE suppliers SET
            supplier_name=?,tax_code=?,contact_name=?,phone=?,address=?,status=?,
            updated_at=NOW() WHERE id=?"
        );
        $stmt->execute([
            $data['supplier_name'],$data['tax_code'],$data['contact_name'],
            $data['phone'],$data['address'],$data['status'],$id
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
<title>Sửa nhà cung cấp</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
<h2>Sửa nhà cung cấp</h2>

<form method="post">

<div class="form-group">
<label>Tên nhà cung cấp</label>
<input name="supplier_name" value="<?= htmlspecialchars($data['supplier_name']) ?>">
<div class="error"><?= $errors['supplier_name'] ?? '' ?></div>
</div>

<div class="form-group">
<label>Mã số thuế</label>
<input name="tax_code" value="<?= htmlspecialchars($data['tax_code']) ?>">
<div class="error"><?= $errors['tax_code'] ?? '' ?></div>
</div>

<div class="form-group">
<label>Người liên hệ</label>
<input name="contact_name" value="<?= htmlspecialchars($data['contact_name']) ?>">
</div>

<div class="form-group">
<label>SĐT</label>
<input name="phone" value="<?= htmlspecialchars($data['phone']) ?>">
<div class="error"><?= $errors['phone'] ?? '' ?></div>
</div>

<div class="form-group">
<label>Địa chỉ</label>
<input name="address" value="<?= htmlspecialchars($data['address']) ?>">
</div>

<div class="form-group">
<label>Trạng thái</label>
<select name="status">
<option value="1" <?= $data['status']?'selected':'' ?>>Hoạt động</option>
<option value="0" <?= !$data['status']?'selected':'' ?>>Ngưng</option>
</select>
</div>

<div class="form-actions">
<button>Update</button>
<a href="index.php">Back</a>
</div>

</form>
</div>
</body>
</html>
