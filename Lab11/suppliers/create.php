<?php
header('Content-Type: text/html; charset=utf-8');
require '../config/db.php';
require '../helpers/flash.php';

$data = [
    'supplier_name'=>'','tax_code'=>'','contact_name'=>'',
    'phone'=>'','address'=>'','status'=>'1'
];
$errors = [];

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $data = array_map('trim', $_POST);

    if (strlen($data['supplier_name']) < 3) {
        $errors['supplier_name'] = 'Tên NCC tối thiểu 3 ký tự';
    }

    if ($data['tax_code'] !== '') {
        $stmt = $pdo->prepare("SELECT id FROM suppliers WHERE tax_code=?");
        $stmt->execute([$data['tax_code']]);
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

    if (!in_array($data['status'], ['0','1'])) {
        $errors['status'] = 'Trạng thái không hợp lệ';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "INSERT INTO suppliers
            (supplier_name,tax_code,contact_name,phone,address,status,created_at)
            VALUES (?,?,?,?,?,?,NOW())"
        );
        $stmt->execute([
            $data['supplier_name'],$data['tax_code'],$data['contact_name'],
            $data['phone'],$data['address'],$data['status']
        ]);

        set_flash('Thêm nhà cung cấp thành công');
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Thêm nhà cung cấp</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
<h2>Thêm nhà cung cấp</h2>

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
<option value="1" <?= $data['status']=='1'?'selected':'' ?>>Hoạt động</option>
<option value="0" <?= $data['status']=='0'?'selected':'' ?>>Ngưng</option>
</select>
</div>

<div class="form-actions">
<button>Save</button>
<a href="index.php">Back</a>
</div>

</form>
</div>
</body>
</html>
