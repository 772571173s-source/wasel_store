<?php
session_start();
include "../config/db.php";

// حماية
if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'root'){
    die("❌ غير مصرح");
}

$id = $_GET['id'];
$product_id = $_GET['product_id'];

// جلب اسم الصورة
$result = $conn->query("SELECT image FROM product_images WHERE id=$id");
$img = $result->fetch_assoc();

// حذف من المجلد
$file = "../assets/images/" . $img['image'];

if(file_exists($file)){
    unlink($file);
}

// حذف من قاعدة البيانات
$conn->query("DELETE FROM product_images WHERE id=$id");

// رجوع
header("Location: edit_product.php?id=$product_id");
exit();
?>