<?php
session_start();
include "../config/db.php";

// لازم يكون مسجل دخول
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$product_id = $_GET['id'];

// التحقق إذا المنتج موجود بالسلة
$check = $conn->query("
    SELECT * FROM cart 
    WHERE user_id=$user_id AND product_id=$product_id
");

if($check->num_rows > 0){
    // إذا موجود نزيد الكمية
    $conn->query("
        UPDATE cart 
        SET quantity = quantity + 1 
        WHERE user_id=$user_id AND product_id=$product_id
    ");
} else {
    // إضافة جديد
    $conn->query("
        INSERT INTO cart (user_id, product_id, quantity)
        VALUES ($user_id, $product_id, 1)
    ");
}

header("Location: cart.php");
exit();
?>