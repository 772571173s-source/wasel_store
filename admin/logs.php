<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'root'){
    die("❌ غير مصرح");
}

$logs = $conn->query("
    SELECT logs.*, users.name 
    FROM logs
    JOIN users ON logs.user_id = users.id
    ORDER BY logs.id DESC
");
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>سجل العمليات</title>

<link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">

<style>
body{
    background: linear-gradient(135deg, #eef2f7, #f8f9fb);
}

.header{
    font-weight:bold;
}

.box{
    background:#fff;
    padding:25px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

.table th{
    background:#f1f3f5;
}

.badge-user{
    background:#e9ecef;
    padding:6px 10px;
    border-radius:10px;
}

.log-add{
    color:#198754;
    font-weight:bold;
}

.log-delete{
    color:#dc3545;
    font-weight:bold;
}

.log-update{
    color:#0d6efd;
    font-weight:bold;
}

.time{
    font-size:13px;
    color:#6c757d;
}
</style>

</head>

<body>

<div class="container mt-5">

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="header">📜 سجل العمليات</h2>

    <a href="index.php" class="btn btn-outline-dark">
        ⬅ لوحة التحكم
    </a>

</div>

<div class="box">

<table class="table table-hover align-middle text-center">

<thead>
<tr>
    <th>#</th>
    <th>المستخدم</th>
    <th>العملية</th>
    <th>الوقت</th>
</tr>
</thead>

<tbody>

<?php while($l = $logs->fetch_assoc()): ?>

<tr>

<td class="fw-bold">#<?php echo $l['id']; ?></td>

<td>
    <span class="badge-user">
        👤 <?php echo $l['name']; ?>
    </span>
</td>

<td>

<?php
$action = $l['action'];

if(str_contains($action, 'إضافة')){
    echo "<span class='log-add'>➕ $action</span>";
}elseif(str_contains($action, 'حذف')){
    echo "<span class='log-delete'>🗑 $action</span>";
}elseif(str_contains($action, 'تعديل')){
    echo "<span class='log-update'>✏️ $action</span>";
}else{
    echo $action;
}
?>

</td>

<td class="time">
    ⏱ <?php echo $l['created_at']; ?>
</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

</body>
</html>