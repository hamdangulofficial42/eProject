     <!-- Start nav -->
 <?php
 include('nav.php');
 ?>
<!-- End nav -->
    <!-- Start breadcrumb area -->
    <div class="ht__breadcrumb__area bg-image--5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb__inner text-center">
                        <h2 class="breadcrumb-title">Veiw Books</h2>
                        <nav class="breadcrumb-content">
                            <a class="breadcrumb_item" href="index.php">Home</a>
                            <span class="brd-separator">/</span>
                            <span class="breadcrumb_item active">Veiw Books</span>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End breadcrumb area -->


    
      <!-- start card -->

    
<style>
    /* Card Standard Wrapper */
    .card-wrapper {
        width: 100%;
        max-width: 270px; /* Standard Card Width */
        margin: auto;
    }

    /* Image Container with Fixed Aspect Ratio (Height) */
    .image-box {
        
        position: relative;
        width: 100%;
        height: 330px; /* Standard Portfolio/Team Height */
        overflow: hidden;
        background-color: #f7f7f7;
    }

    .image-box img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* Isse image stretch nahi hogi */
        transition: 0.5s;
    }

    /* Hover Overlay */
    .overlay {
        
        position: absolute;
        width: 100%;
        height: 100%;
        top: 18px;
        left: 0;
        background: rgba(0,0,0,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: 0.4s;
    }

    .image-box:hover .overlay {
        opacity: 1;
    }

    .image-box:hover img {
        transform: scale(1.1);
    }

    /* Download Button */
    .download-btn {
        background-color: #fff;
        color: #333;
        padding: 10px 20px;
        border-radius: 25px;
        font-weight: 500;
        text-decoration: none;
        transform: translateY(20px);
        transition: 0.4s;
    }

    .image-box:hover .download-btn {
        transform: translateY(0);
    }

    /* Text Content Alignment */
    .content-box {
        padding: 15px 0;
        display: flex;
        flex-direction: column; /* Line by line alignment */
        text-align: left;
    }

    .link-name {
        font-family: Poppins-Medium;
        font-size: 16px;
        color: #000000;
        text-decoration: none;
        margin-bottom: 5px;
        transition: 0.3s;
        text-align:center;
    }

    .link-name:hover {
        color: #D27D56;
        
    }

    .simple-desc {
        font-family: Poppins-Regular;
        font-size: 14px;
        color: #000000;
        line-height: 1.2;
        text-align:center;
    }
</style>

<div class="container">
    <div class="row mt-4">
        
        <div class="col-sm-6 col-md-4 col-lg-3 p-b-35">
            <div class="card-wrapper">
                <div class="image-box">
                    <img src="images/books/hh.jpeg" alt="Habib">
                    <div class="overlay">
                        <a href="images/books/hh.jpeg" download class="download-btn">
                            <i class="fa fa-download"></i> Download
                        </a>
                    </div>
                </div>

                <div class="content-box">
                    <a href="detail.php?id=1" class="link-name">Habib Ullah</a>
                    <span class="simple-desc">Software Engineer</span>
                </div>
            </div>
        </div>
        
        <!-- block-2  -->
        <div class="col-sm-6 col-md-4 col-lg-3 p-b-35">
            <div class="card-wrapper">
                <div class="image-box">
                    <img src="images/books/hh.jpeg" alt="Habib">
                    <div class="overlay">
                        <a href="images/books/hh.jpeg" >
                           
                    </div>
                </div>

                <div class="content-box">
                    <a href="detail.php?id=1" class="link-name">Habib Ullah</a>
                    <span class="simple-desc">Software Engineer</span>
                </div>
            </div>
        </div>


    </div>
</div>

    <!-- start end -->

     <!-- Start footer -->
 <?php
 include('footer.php');
 ?>
<!-- End footer -->