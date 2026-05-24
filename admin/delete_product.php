<?php
session_start();
include "../config/db.php";
include "../includes/log.php";

// 🔒 حماية
if(!isset($_SESSION['role']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'root')){
    die("❌ غير مصرح");
}

// 🔥 تأكيد id
$id = intval($_GET['id'] ?? 0);

if($id <= 0){
    die("❌ رقم المنتج غير صحيح");
}

// 🔥 جلب المنتج قبل الحذف (مهم للـ log)
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

if(!$product){
    die("❌ المنتج غير موجود");
}

// 🔥 حذف المنتج
$conn->query("DELETE FROM products WHERE id=$id");

// 🔥 تسجيل العملية في السجل
log_action($conn, $_SESSION['user_id'],
"حذف منتج:
الاسم: {$product['name']}
السعر: {$product['price']}"
);

// 🔥 رجوع
header("Location: manage_products.php");
exit();
?>