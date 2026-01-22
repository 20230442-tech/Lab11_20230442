<?php
header('Content-Type: text/html; charset=utf-8');
require '../config/db.php';
require '../helpers/flash.php';

$data = [
    'full_name'=>'','email'=>'','phone'=>'',
    'position'=>'','salary'=>'','status'=>'1'
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = array_map('trim', $_POST);

    if (strlen($data['full_name']) < 3) {
        $errors['full_name'] = 'Họ tên tối thiểu 3 ký tự';
    }

    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email không hợp lệ';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM employees WHERE email=?");
        $stmt->execute([$data['email']]);
        if ($stmt->fetch()) {
            $errors['email'] = 'Email đã tồn tại';
        }
    }

    if ($data['position'] === '') {
        $errors['position'] = 'Chức vụ bắt buộc';
    }

    if ($data['salary'] !== '' && (!is_numeric($data['salary']) || $data['salary'] < 0)) {
        $errors['salary'] = 'Lương phải ≥ 0';
    }

    if (!in_array($data['status'], ['0','1'])) {
        $errors['status'] = 'Trạng thái không hợp lệ';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "INSERT INTO employees
            (full_name,email,phone,position,salary,status,created_at)
            VALUES (?,?,?,?,?,?,NOW())"
        );
        $stmt->execute([
            $data['full_name'],$data['email'],$data['phone'],
            $data['position'],$data['salary'],$data['status']
        ]);

        set_flash('Thêm nhân viên thành công');
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Thêm nhân viên</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
<h2>Thêm nhân viên</h2>

<form method="post">

<div class="form-group">
<label>Họ tên</label>
<input name="full_name" value="<?= htmlspecialchars($data['full_name']) ?>">
<div class="error"><?= $errors['full_name'] ?? '' ?></div>
</div>

<div class="form-group">
<label>Email</label>
<input name="email" value="<?= htmlspecialchars($data['email']) ?>">
<div class="error"><?= $errors['email'] ?? '' ?></div>
</div>

<div class="form-group">
<label>SĐT</label>
<input name="phone" value="<?= htmlspecialchars($data['phone']) ?>">
</div>

<div class="form-group">
<label>Chức vụ</label>
<input name="position" value="<?= htmlspecialchars($data['position']) ?>">
<div class="error"><?= $errors['position'] ?? '' ?></div>
</div>

<div class="form-group">
<label>Lương</label>
<input name="salary" value="<?= htmlspecialchars($data['salary']) ?>">
<div class="error"><?= $errors['salary'] ?? '' ?></div>
</div>

<div class="form-group">
<label>Trạng thái</label>
<select name="status">
<option value="1" <?= $data['status']=='1'?'selected':'' ?>>Đang làm</option>
<option value="0" <?= $data['status']=='0'?'selected':'' ?>>Nghỉ</option>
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
