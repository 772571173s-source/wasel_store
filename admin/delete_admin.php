<?php
session_start();
include "../config/db.php";

if($_SESSION['role'] != 'root'){
    die("❌ غير مصرح");
}

$id = $_GET['id'];

$conn->query("DELETE FROM users WHERE id=$id");

header("Location: manage_admins.php");
exit();
?>