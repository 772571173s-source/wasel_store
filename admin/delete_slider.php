<?php
session_start();
include "../config/db.php";

// حماية
if($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'root'){
    die("❌ غير مصرح");
}

$id = $_GET['id'];

// جلب الصورة
$result = $conn->query("SELECT image FROM sliders WHERE id=$id");
$img = $result->fetch_assoc();

// حذف من المجلد
$file = "../assets/images/" . $img['image'];

if(file_exists($file)){
    unlink($file);
}

// حذف من القاعدة
$conn->query("DELETE FROM sliders WHERE id=$id");

// رجوع
header("Location: manage_slider.php");
exit();
?>