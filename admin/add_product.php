<?php
session_start();
include "../config/db.php";
include "../includes/log.php";

// 🔒 حماية
if(!isset($_SESSION['user_id']) || 
   ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'root')){
    die("❌ غير مصرح");
}

$msg = "";

if(isset($_POST['add'])){

    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $price = floatval($_POST['price']);

    if($name && $price){

        $conn->query("
            INSERT INTO products (name, description, price)
            VALUES ('$name','$desc','$price')
        ");

        $product_id = $conn->insert_id;

        if(!empty($_FILES['images']['name'][0])){

            foreach($_FILES['images']['tmp_name'] as $key => $tmp){

                $img_name = time()."_".$_FILES['images']['name'][$key];
                move_uploaded_file($tmp, "../assets/images/".$img_name);

                $conn->query("
                    INSERT INTO product_images (product_id, image)
                    VALUES ($product_id, '$img_name')
                ");
            }
        }

        log_action($conn, $_SESSION['user_id'], "إضافة منتج: $name");

        $msg = "✔ تم إضافة المنتج بنجاح";
    } else {
        $msg = "❌ أدخل البيانات المطلوبة";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>إضافة منتج</title>

<link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
body{
    background: linear-gradient(135deg,#eef2f7,#f5f7fb);
}

/* الكارد الرئيسي */
.glass-card{
    max-width:650px;
    margin:60px auto;
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(10px);
    border-radius:20px;
    padding:30px;
    box-shadow:0 20px 50px rgba(0,0,0,0.08);
}

/* العنوان */
.title{
    text-align:center;
    font-weight:bold;
    margin-bottom:25px;
}

/* الحقول */
.form-control{
    border-radius:12px;
    padding:12px;
}

/* زر رئيسي */
.btn-main{
    background: linear-gradient(135deg,#28a745,#20c997);
    color:#fff;
    border:none;
    padding:12px;
    font-size:16px;
    border-radius:12px;
    width:100%;
    transition:0.3s;
}

.btn-main:hover{
    transform:scale(1.02);
    opacity:0.95;
}

/* زر رجوع */
.btn-back{
    border-radius:12px;
    width:100%;
}

/* رسالة */
.alert{
    border-radius:12px;
    text-align:center;
}
</style>

</head>

<body>

<div class="container">

<div class="glass-card">

    <h3 class="title">
        🛍️ إضافة منتج جديد
    </h3>

    <?php if($msg): ?>
        <div class="alert alert-info">
            <?php echo $msg; ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-2">
            <label>📦 اسم المنتج</label>
            <input type="text" name="name" class="form-control" placeholder="مثال: آيفون 15">
        </div>

        <div class="mb-2">
            <label>📝 وصف المنتج</label>
            <textarea name="description" class="form-control" rows="4"></textarea>
        </div>

        <div class="mb-2">
            <label>💰 السعر</label>
            <input type="number" name="price" class="form-control">
        </div>

        <div class="mb-3">
            <label>🖼️ صور المنتج</label>
            <input type="file" name="images[]" class="form-control" multiple>
        </div>

        <button name="add" class="btn-main">
            ✔ إضافة المنتج
        </button>

        <a href="index.php" class="btn btn-outline-dark btn-back mt-2">
            ⬅ الرجوع للوحة التحكم
        </a>

    </form>

</div>

</div>

</body>
</html>