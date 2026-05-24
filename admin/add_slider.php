<?php
session_start();
include "../config/db.php";

// حماية
if(!isset($_SESSION['role']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'root')){
    die("❌ غير مصرح");
}

// إضافة سلايدر
if(isset($_POST['add'])){

    $title = $_POST['title'];

    $img_name = time()."_".$_FILES['image']['name'];

    move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/".$img_name);

    $conn->query("
        INSERT INTO sliders (image, title)
        VALUES ('$img_name', '$title')
    ");

    echo "<div class='alert alert-success text-center'>✔ تم إضافة الصورة بنجاح</div>";
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>إضافة سلايدر</title>

    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">

    <style>
        body{
            background:#f5f7fb;
        }

        .box{
            background:#fff;
            padding:30px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.08);
        }

        .preview-img{
            width:100%;
            height:200px;
            object-fit:cover;
            border-radius:12px;
            display:none;
        }

        .btn{
            border-radius:12px;
        }
    </style>

</head>

<body>

<div class="container mt-5">

    <!-- 🔥 العنوان -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3>🖼️ إضافة صورة سلايدر</h3>

        <a href="manage_slider.php" class="btn btn-outline-dark">
            ⬅ إدارة السلايدر
        </a>

    </div>

    <div class="row justify-content-center">

        <div class="col-lg-6">

            <div class="box">

                <h5 class="text-center mb-4">رفع صورة جديدة</h5>

                <form method="POST" enctype="multipart/form-data">

                    <label class="form-label">عنوان الصورة</label>
                    <input type="text" name="title" class="form-control mb-3" 
                           placeholder="مثال: عروض الصيف 🔥">

                    <label class="form-label">اختر الصورة</label>
                    <input type="file" name="image" class="form-control mb-3" id="imgInput" required>

                    <!-- 🔥 preview -->
                    <img id="preview" class="preview-img mb-3">

                    <button name="add" class="btn btn-primary w-100">
                        ➕ إضافة للسلايدر
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<!-- 🔥 JavaScript Preview -->
<script>
document.getElementById("imgInput").onchange = function(e){
    let reader = new FileReader();
    reader.onload = function(){
        let img = document.getElementById("preview");
        img.src = reader.result;
        img.style.display = "block";
    }
    reader.readAsDataURL(e.target.files[0]);
};
</script>

</body>
</html>