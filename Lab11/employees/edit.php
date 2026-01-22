<?php
header('Content-Type: text/html; charset=utf-8');
require '../config/db.php';
require '../helpers/flash.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM employees WHERE id=?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) die('Không tồn tại');

$errors = [];

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $data = array_merge($data, $_POST);

    if (strlen($data['full_name']) < 3)
        $errors['full_name']='Họ tên tối thiểu 3 ký tự';

    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL))
        $errors['email']='Email không hợp lệ';
    else {
        $stmt=$pdo->prepare(
            "SELECT id FROM employees WHERE email=? AND id<>?"
        );
        $stmt->execute([$data['email'],$id]);
        if ($stmt->fetch()) $errors['email']='Email đã tồn tại';
    }

    if (empty($errors)) {
        $stmt=$pdo->prepare(
            "UPDATE employees SET
            full_name=?,email=?,phone=?,position=?,salary=?,status=?,
            updated_at=NOW() WHERE id=?"
        );
        $stmt->execute([
            $data['full_name'],$data['email'],$data['phone'],
            $data['position'],$data['salary'],$data['status'],$id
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
<title>Sửa nhân viên</title>
<link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container">
<h2>Sửa nhân viên</h2>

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
</div>

<div class="form-group">
<label>Lương</label>
<input name="salary" value="<?= htmlspecialchars($data['salary']) ?>">
</div>

<div class="form-group">
<label>Trạng thái</label>
<select name="status">
<option value="1" <?= $data['status']?'selected':'' ?>>Đang làm</option>
<option value="0" <?= !$data['status']?'selected':'' ?>>Nghỉ</option>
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
