<?php include('nav.php'); ?>

<div class="ht__breadcrumb__area bg-image--5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__inner text-center">
                    <h2 class="breadcrumb-title">All Books</h2>
                    <nav class="breadcrumb-content">
                        <a class="breadcrumb_item" href="index.php">Home</a>
                        <span class="brd-separator">/</span>
                        <span class="breadcrumb_item active">All Books</span>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    /* Card Standard Wrapper */
    .card-wrapper {
        width: 100%;
        max-width: 270px;
        margin: auto;
    }

    /* Image Container */
    .image-box {
        position: relative;
        width: 100%;
        height: 330px;
        overflow: hidden;
        background-color: #f7f7f7;
    }

    .image-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: 0.5s;
    }

    .image-box:hover img {
        transform: scale(1.1);
    }

    /* Text Content Alignment */
    .content-box {
        padding: 15px 0;
        display: flex;
        flex-direction: column;
        text-align: center;
    }

    .link-name {
        font-family: Poppins-Medium;
        font-size: 16px;
        color: #000000;
        text-decoration: none;
        margin-bottom: 5px;
        transition: 0.3s;
    }

    .link-name:hover {
        color: #D27D56;
    }

    .simple-desc {
        font-family: Poppins-Regular;
        font-size: 14px;
        color: #000000;
        line-height: 1.2;
    }

    /* Custom Heading Style */
    .section-main-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        color: #333;
        margin-bottom: 10px;
        position: relative;
        display: inline-block;
    }
    
    .section-main-title::after {
        content: '';
        width: 60px;
        height: 3px;
        background: #D27D56;
        display: block;
        margin: 10px auto;
    }

    .section-subtitle {
        font-family: 'Poppins', sans-serif;
        font-size: 20px;
        color: #000000;
        max-width: 900px;
        margin: 0 auto 40px auto;
        line-height: 1.6;
    }
</style>

<div class="container">
    <div class="row pt-5">
        <div class="col-12 text-center">
            <h2 class="section-main-title">Elite <span style="color: #D27D56;">Collection's</span></h2>
            <p class="section-subtitle">
             Explore our Elite Collection, featuring handpicked titles for the passionate reader. Immerse yourself in a world of knowledge with our most prestigious literary works.
            </p>
        </div>
    </div>

    <div class="row">
        <?php
        if(isset($_GET['publisher'])){
            $publisher_id=$_GET['publisher'];
            $r=mysqli_query($con,"select * from books where publisher_id='$publisher_id'");
        }
        elseif(isset($_GET['q'])){
            $q=$_GET['q'];
            $r=mysqli_query($con,"select * from books where book_name like '%$q%'");
        }
        else{
            $r=mysqli_query($con,"select * from books");
        }
        
        while($c=mysqli_fetch_array($r)){
        ?>
        <div class="col-sm-6 col-md-4 col-lg-3 p-b-35">
            <div class="card-wrapper">
                <div class="image-box">
                    <a href="addtocart.php?id=<?= $c[0] ?>">
                        <img src="../admin/images/<?php echo $c[4]?>" alt="Book Cover">
                    </a>
                </div>

                <div class="content-box">
                    <a href="addtocart.php?id=<?= $c[0] ?>" class="link-name"><?php echo $c[1]?></a>
                    <span class="simple-desc">Rs <?php echo $c[3]?></span>
                </div>
            </div>
        </div>
        <?php
        }
        ?>
    </div>
</div>

<!-- footer -->
<?php include('footer.php'); ?>
<!-- footer -->