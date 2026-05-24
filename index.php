<?php
include "config/db.php";
include "includes/header.php";
include "includes/navbar.php";
?>

<style>
body{
    background: #104b66;
}

/* ===== SLIDER ===== */
#mainSlider{
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 40px;
}

#mainSlider img{
    height: 420px;
    object-fit: cover;
    filter: brightness(0.95);
}

.carousel-caption{
    background: rgba(0,0,0,0.45);
    backdrop-filter: blur(6px);
    border-radius: 12px;
}

/* ===== PAGE TITLE ===== */
.page-title{
    font-weight: 800;
    text-align: center;
    margin: 40px 0;
    color: #000000;
}

/* ===== PRODUCT CARD ===== */
.product-card{
    border: none;
    border-radius: 18px;
    overflow: hidden;
    transition: all 0.35s ease;
    background: #ffffff;
    cursor: pointer;
}

.product-card:hover{
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.12);
}

/* image zoom */
.product-img{
    height: 240px;
    object-fit: cover;
    transition: 0.5s;
}

.product-card:hover .product-img{
    transform: scale(1.08);
}

/* buttons */
.btn{
    border-radius: 12px;
    font-weight: 600;
}

/* price */
.price{
    font-size: 18px;
    font-weight: 700;
    color: #ff7b00;
}
</style>

<?php
$slides = $conn->query("SELECT * FROM sliders");
$first = true;
?>

<!-- 🔥 SLIDER -->
<div id="mainSlider" class="carousel slide shadow-lg" data-bs-ride="carousel">

  <div class="carousel-inner">

    <?php while($s = $slides->fetch_assoc()): ?>

      <div class="carousel-item <?php if($first){echo 'active'; $first=false;} ?>">

        <img src="assets/images/<?php echo $s['image']; ?>" class="d-block w-100">

        <?php if(!empty($s['title'])): ?>
          <div class="carousel-caption p-3">
            <h4 class="fw-bold"><?php echo $s['title']; ?></h4>
          </div>
        <?php endif; ?>

      </div>

    <?php endwhile; ?>

  </div>

  <button class="carousel-control-prev" data-bs-target="#mainSlider" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>

  <button class="carousel-control-next" data-bs-target="#mainSlider" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>

</div>

<!-- 🔥 TITLE -->
<h2 class="page-title">🛒 أحدث المنتجات</h2>

<div class="container">

    <div class="row g-4">

        <?php
        $products = $conn->query("SELECT * FROM products");
        ?>

        <?php while($p = $products->fetch_assoc()): ?>

            <?php
            $img = $conn->query("
                SELECT image FROM product_images 
                WHERE product_id=".$p['id']." 
                LIMIT 1
            ")->fetch_assoc();
            ?>

            <div class="col-lg-4 col-md-6">

                <!-- 🔥 الكارد كامل رابط -->
                <a href="product.php?id=<?php echo $p['id']; ?>" 
                   class="text-decoration-none text-dark">

                    <div class="card product-card h-100">

                        <img src="assets/images/<?php echo $img['image'] ?? 'default.png'; ?>" 
                             class="product-img w-100">

                        <div class="card-body text-center">

                            <h5 class="fw-bold mb-2"><?php echo $p['name']; ?></h5>

                            <div class="price mb-3">
                                <?php echo $p['price']; ?> $
                            </div>

                            <!-- 🛒 زر السلة فقط -->
                            <div class="d-grid">

                                <a class="btn btn-primary"
                                   href="cart/add_to_cart.php?id=<?php echo $p['id']; ?>">
                                   🛒 إضافة للسلة
                                </a>

                            </div>

                        </div>

                    </div>

                </a>

            </div>

        <?php endwhile; ?>

    </div>

</div>

<?php include "includes/footer.php"; ?>