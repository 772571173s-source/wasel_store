<?php
session_start();
include "../config/db.php";

$id = $_GET['id'];

// تغيير الحالة
$conn->query("
    UPDATE orders 
    SET status = 'completed' 
    WHERE id = $id
");

header("Location: reports.php");
exit();
?>