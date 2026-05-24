<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['driver_id'])){
    exit("❌ غير مصرح");
}

$order_id = intval($_POST['order_id']);
$status = $_POST['status'];
$driver_id = $_SESSION['driver_id'];

// تأكد أن الطلب تابع لهذا السائق
$conn->query("
    UPDATE orders 
    SET status='$status'
    WHERE id=$order_id AND delivery_id=$driver_id
");

echo "OK";