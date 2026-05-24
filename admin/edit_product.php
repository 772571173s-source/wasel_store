<?php
session_start();
include "../config/db.php";
include "../includes/log.php";

// 🔒 حماية
if(!isset($_SESSION['role']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'root')){
    die("❌ غير مصرح");
}

$id = intval($_GET['id'] ?? 0);

// جلب المنتج
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

if(!$product){
    die("❌ المنتج غير موجود");
}

$msg = "";

// تحديث البيانات
if(isset($_POST['update'])){

    // 🔥 جلب البيانات القديمة (مهم)
    $old = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $price = floatval($_POST['price']);

    if($name && $price){

        $conn->query("
            UPDATE products 
            SET name='$name', description='$desc', price='$price'
            WHERE id=$id
        ");

        // رفع صور جديدة
        if(!empty($_FILES['images']['name'][0])){
            foreach($_FILES['images']['tmp_name'] as $key => $tmp){

                $img_name = time()."_".$_FILES['images']['name'][$key];
                move_uploaded_file($tmp, "../assets/images/".$img_name);

                $conn->query("
                    INSERT INTO product_images (product_id, image)
                    VALUES ($id, '$img_name')
                ");
            }
        }

        // 🔥 تسجيل قبل وبعد التعديل
        log_action($conn, $_SESSION['user_id'], 
        "تعديل المنتج:
        الاسم: {$old['name']} → $name
        السعر: {$old['price']} → $price"
        );

        $msg = "✔ تم تحديث المنتج بنجاح";
    } else {
        $msg = "❌ يرجى إدخال البيانات المطلوبة";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تعديل المنتج</title>

<link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">

<style>
body{
    background: linear-gradient(135deg, #eef2f7, #f8f9fb);
}

.page-title{
    font-weight:bold;
}

.box{
    background:#fff;
    padding:25px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

.img-card{
    border-radius:15px;
    overflow:hidden;
    position:relative;
    transition:0.3s;
}

.img-card:hover{
    transform:translateY(-5px);
}

.img-card img{
    width:100%;
    height:160px;
    object-fit:cover;
}

.delete-btn{
    position:absolute;
    bottom:0;
    width:100%;
    border-radius:0;
}

input, textarea{
    border-radius:10px !important;
}

.btn{
    border-radius:12px;
}
</style>

</head>

<body>

<div class="container mt-5">

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="page-title">✏️ تعديل المنتج</h2>

    <a href="manage_products.php" class="btn btn-outline-dark">
        ⬅ العودة للمنتجات
    </a>

</div>

<?php if($msg): ?>
    <div class="alert alert-info text-center">
        <?php echo $msg; ?>
    </div>
<?php endif; ?>

<div class="row g-4">

<div class="col-lg-5">

<div class="box">

<form method="POST" enctype="multipart/form-data">

<label>📦 اسم المنتج</label>
<input type="text" name="name" class="form-control mb-3"
value="<?php echo $product['name']; ?>">

<label>📝 الوصف</label>
<textarea name="description" class="form-control mb-3"><?php echo $product['description']; ?></textarea>

<label>💰 السعر</label>
<input type="number" name="price" class="form-control mb-3"
value="<?php echo $product['price']; ?>">

<label>📷 إضافة صور</label>
<input type="file" name="images[]" multiple class="form-control mb-3">

<button name="update" class="btn btn-success w-100">
✔ حفظ التعديلات
</button>

</form>

</div>
</div>

<div class="col-lg-7">

<div class="box">

<h5>📷 الصور الحالية</h5>

<div class="row g-3">

<?php
$images = $conn->query("SELECT * FROM product_images WHERE product_id=$id");
while($img = $images->fetch_assoc()):
?>

<div class="col-md-4">

<div class="img-card shadow-sm">

<img src="../assets/images/<?php echo $img['image']; ?>">

<a href="delete_image.php?id=<?php echo $img['id']; ?>&product_id=<?php echo $id; ?>" 
class="btn btn-danger btn-sm delete-btn"
onclick="return confirm('حذف الصورة؟')">
🗑 حذف
</a>

</div>

</div>

<?php endwhile; ?>

</div>

</div>
</div>

</div>

</div>

</body>
</html>