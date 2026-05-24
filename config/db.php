<?php
// الاتصال بقاعدة البيانات لمتجر واصل

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "wasel_store";

// إنشاء الاتصال
$conn = new mysqli($host, $user, $pass, $dbname);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("❌ فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// ضبط الترميز لدعم اللغة العربية
$conn->set_charset("utf8mb4");
?>