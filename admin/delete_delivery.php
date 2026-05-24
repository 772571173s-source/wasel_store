<?php
session_start();
include "../config/db.php";

// 🔒 حماية (فقط root)
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'root'){
    die("❌ غير مصرح");
}

// التأكد من وجود ID
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    die("❌ رقم السائق غير صحيح");
}

$id = intval($_GET['id']);

// التأكد أن السائق موجود
$check = $conn->query("SELECT * FROM delivery_men WHERE id = $id");

if($check->num_rows == 0){
    die("❌ السائق غير موجود");
}

// فك ربط الطلبات من السائق
$conn->query("
    UPDATE orders 
    SET delivery_id = NULL 
    WHERE delivery_id = $id
");

// حذف السائق
$conn->query("DELETE FROM delivery_men WHERE id = $id");

// 🔥 الرجوع لصفحة إدارة السائقين
echo "<script>
    alert('✔ تم حذف السائق بنجاح');
    window.location='manage_delivery.php';
</script>";
exit();
?>