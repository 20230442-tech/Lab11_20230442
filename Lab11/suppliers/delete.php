<?php
require '../config/db.php';
require '../helpers/flash.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("DELETE FROM suppliers WHERE id=?");
$stmt->execute([$id]);

set_flash('Đã xóa nhà cung cấp');
header('Location: index.php');
    