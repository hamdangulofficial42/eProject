     <!-- Start nav -->
 <?php
 include('nav.php');
 if(isset($_GET['id'])){
    $id = $_GET['id'];
$sql = "Select * from publisher Where id=$id";
$result=mysqli_query($con,$sql);

 $count=mysqli_num_rows($result);
 if($count> 0){
 $row=mysqli_fetch_array($result);
 }}?>
<!-- End nav -->
 <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Start breadcrumb area -->
    <div class="ht__breadcrumb__area bg-image--5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb__inner text-center">
                        <h2 class="breadcrumb-title">Publisher Info</h2>
                        <nav class="breadcrumb-content">
                            <a class="breadcrumb_item" href="publisher.php">Publisher</a>
                            <span class="brd-separator">/</span>
                            <span class="breadcrumb_item active">Publisher Info</span>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End breadcrumb area -->

    <!-- start content -->

 
<div class="publisher-detailed-container">
    <div class="image-section">
          		<!-- images kahan hae??? -->
        <div class="img-zoom-container">
            <img src="../admin/images/<?= $row['publisher_image']?>" alt="Habib">  
        </div>
    </div>

    <div class="content-section">
        <h1 class="fancy-title"><?= $row['publisher_name']?> </h1>
        <p class="subtitle">Book Writer</p>
        <!-- khud laga lena idhr phir -->
        <div class="features-list">
            <div class="feature-item"><i class="fa-solid fa-circle-check"></i> Timeless human emotions.</div>
            <div class="feature-item"><i class="fa-solid fa-circle-check"></i> Created iconic characters.</div>
            <div class="feature-item"><i class="fa-solid fa-circle-check"></i> Strong female leads.</div>
            <div class="feature-item"><i class="fa-solid fa-circle-check"></i>Warning against surveillance.</div>
            <div class="feature-item"><i class="fa-solid fa-circle-check"></i> Famous political allegories.</div>
        </div>
    </div>

</div>

<style>
    /* 1. Container - Border hamesha nazar aayegi (Hover ki zaroorat nahi) */
    .publisher-detailed-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 1300px;
        margin: 40px auto;
        padding: 50px;
        background: #ffffff;
        border-radius: 25px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        font-family: 'Inter', sans-serif;
        
        /* Ye rahi wo border line jo hamesha nazar aayegi */
        border: 2px solid #d68a67; 
    }

    /* 2. Image Section - Hover Effect sirf yahan hai */
    .image-section {
        flex: 0 0 450px;
    }

    .img-zoom-container {
        overflow: hidden;
        border-radius: 20px;
        background: #fff;
        padding: 10px;
        transition: box-shadow 0.4s ease;
    }

    .img-zoom-container img {
        width: 100%;
        height: auto;
        display: block;
        border-radius: 15px;
        transition: transform 0.6s ease;
    }

    /* Hover effect on Image */
    .img-zoom-container:hover img {
        transform: scale(1.08); 
    }

    /* 3. Content Styling */
    .content-section {
        flex: 0 0 650px;
        text-align: left;
    }

    .fancy-title {
        font-family: 'Great Vibes', cursive;
        font-size: 85px;
        font-weight: 400;
        margin: 0;
        color: #1a1a1a;
    }

    /* Novel Writer mazeed aage shift */
    .subtitle {
        font-size: 22px;
        color: #d68a67;
        font-weight: 600;
        margin-top: -15px;
        margin-bottom: 35px;
        padding-left: 70px; /* Isko mazeed aage shift kiya hai */
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    /* 4. Features List with Bullets */
    .feature-item {
        font-weight: 700;
        font-size: 1.25rem;
        color: #333;
        padding: 18px 0;
        border-bottom: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .feature-item i {
        color: #d68a67;
        font-size: 1.4rem;
    }

    .feature-item:last-child {
        border-bottom: none;
    }

    /* Mobile View */
    @media (max-width: 992px) {
        .publisher-detailed-container {
            flex-direction: column;
            padding: 30px;
        }
        .subtitle {
            padding-left: 0;
            text-align: center;
        }
    }
</style>
    <!-- end content -->

    
        <!-- Start footer -->
 <?php
 include('footer.php');
 ?>
<!-- End footer -->
    </body>
    </html>
    