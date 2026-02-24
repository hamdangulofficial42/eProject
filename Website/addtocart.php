<?php
include('nav.php');

if(isset($_GET['id'])){
    $book_id = $_GET['id'];
} else {
    $book_id = 1;
}

$r = mysqli_query($con, "select * from books where id='$book_id'");
$c = mysqli_fetch_array($r);
$publisher_id = $c['publisher_id'];
$r2 = mysqli_query($con, "select * from publisher where id='$publisher_id'");
$c2 = mysqli_fetch_array($r2);
?>

<div class="ht__breadcrumb__area bg-image--5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__inner text-center">
                    <h2 class="breadcrumb-title">Product Details</h2>
                    <nav class="breadcrumb-content">
                        <a class="breadcrumb_item" href="index.php">Home</a>
                        <span class="brd-separator">/</span>
                        <span class="breadcrumb_item active">Book Details</span>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.product-detail-section { padding: 80px 0; font-family: 'Poppins', sans-serif; background: #fff; }
.premium-image-wrap { background: #fdfaf9; padding: 40px; border-radius: 20px; text-align: center; overflow: hidden; border: 1px solid #f1f1f1; }
.main-product-img { max-width: 100%; height: 450px; object-fit: contain; transition: transform 0.5s ease; }
.premium-image-wrap:hover .main-product-img { transform: scale(1.05); }

.product-brand-title { font-weight: 800; font-size: 36px; color: #222; margin-bottom: 10px; }
.product-spec-title { font-size: 20px; color: #D27D56; margin-bottom: 20px; font-weight: 500; }
.price-tag { font-size: 32px; font-weight: 700; color: #333; margin-bottom: 30px; }

/* Buttons Styling */
.secondary-actions { display: flex; gap: 15px; margin-bottom: 20px; }
.btn-premium { flex: 1; height: 55px; display: flex; align-items: center; justify-content: center; border-radius: 12px; font-weight: 700; text-decoration: none; transition: 0.3s; font-size: 15px; border: none; cursor: pointer; }

.btn-read { background: #333; color: #fff !important; }
.btn-read:hover { background: #000; transform: translateY(-3px); }

.btn-download { background: #fdfaf9; color: #D27D56 !important; border: 2px solid #D27D56; }
.btn-download:hover { background: #D27D56; color: #fff !important; transform: translateY(-3px); }

/* Add to Cart Section */
.cart-controls { display: flex; align-items: center; gap: 20px; margin-top: 30px; padding-top: 30px; border-top: 1px solid #eee; }

.add-to-cart-btn { 
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%; 
    height: 55px; 
    background: #D27D56; 
    color: #fff !important; 
    text-decoration: none;
    border: none; 
    border-radius: 12px; 
    font-weight: 700; 
    font-size: 16px; 
    cursor: pointer; 
    transition: 0.3s; 
    box-shadow: 0 10px 20px rgba(210, 125, 86, 0.2); 
}
.add-to-cart-btn:hover { background: #b96a45; transform: translateY(-3px); box-shadow: 0 15px 30px rgba(210, 125, 86, 0.3); }
</style>

<section class="product-detail-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-5 mb-md-0">
                <div class="premium-image-wrap">
                    <img src="../admin/images/<?= $c[4] ?>" alt="" class="main-product-img">
                </div>
            </div>
            
            <div class="col-md-6">
                <h2 class="product-brand-title"><?= $c[1] ?></h2>
                <h4 class="product-spec-title">By: <?= $c2[1] ?></h4>
                <div class="price-tag">Rs. <?php echo $c[3]; ?></div>

                <div class="secondary-actions">
                    <a href="pdf.php?id=<?= $book_id ?>" target="_blank" class="btn-premium btn-read">READ BOOK</a>
                    <?php if(isset($_SESSION['fname'])): ?>
                        <a class="btn-premium btn-download" href="#" download="Pdf.docx">DOWNLOAD PDF</a>
                    <?php else: ?>
                        <a href="login.php" class="btn-premium btn-download">DOWNLOAD</a>
                    <?php endif; ?>
                </div>

                <div class="cart-controls">
                    <?php if(isset($_SESSION['fname'])){ ?>
                        <a href="order.php?bid=<?php echo $c[0]?>" class="add-to-cart-btn">
                            ORDER
                        </a>
                    <?php } else { ?>
                        <a href="login.php" class="add-to-cart-btn">
                            ORDER
                        </a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include('footer.php'); ?>