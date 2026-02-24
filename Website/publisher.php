<?php
 include('nav.php');
 include('connection.php');
 ?>
<div class="ht__breadcrumb__area bg-image--5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb__inner text-center">
                        <h2 class="breadcrumb-title">Publisher</h2>
                        <nav class="breadcrumb-content">
                            <a class="breadcrumb_item" href="index.php">Home</a>
                            <span class="brd-separator">/</span>
                            <span class="breadcrumb_item active">Publisher</span>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <style>
    /* Heading & Subtitle Styling */
    .section-head {
        text-align: center;
        margin-top: 60px;
        margin-bottom: 40px;
        padding: 0 15px;
    }
    .section-head h2 {
        font-family: sans-serif;
        font-size: 36px;
        font-weight: 800;
        text-transform: uppercase;
        color: #000;
        margin-bottom: 10px;
    }
    .section-head p {
        font-family: sans-serif;
        font-size: 16px;
        color: #000000;
        max-width: 600px;
        margin: 0 auto;
        line-height: 1.6;
    }

    /* Card styling */
    .card-wrapper {
        width: 100%;
        max-width: 300px;
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(121, 97, 71, 0.1);
        margin: 15px auto; /* Centered for mobile responsiveness */
        transition: 0.3s;
    }

    .img-box {
        position: relative;
        width: 100%;
        height: 320px;
        overflow: hidden;
    }

    .img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: 0.5s;
    }

    .img-box:hover img {
        transform: scale(1.1);
    }

    .text-area {
        padding: 15px 15px 0 15px;
        font-family: sans-serif;
        font-size: 18px;
        font-weight: bold;
        color: #000000;
        text-align:center;
    }

    .btn-container {
        display: flex;
        justify-content: space-between;
        padding: 15px;
        gap: 10px;
    }

    .btn-left, .btn-right {
        background-color: #D27D56;
        color: #000000; /* White color for better contrast */
        padding: 8px 15px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
        flex: 1;
        text-align: center;
        transition: 0.3s;
    }

    .btn-left:hover, .btn-right:hover {
        background-color: #333;
        color: white;
    }
</style>

<div class="container-fluid">
    <div class="section-head">
        <h2>Featured <span style="color: #D27D56;">Publisher's</span></h2>
        <p>
            Connect with the industry's most trusted and renowned publishers. 
            Access high-quality content directly from our prestigious partners.
        </p>
    </div>

    <div class="row"> 
        <?php
        $r=mysqli_query($con,"select * from publisher");
        while($c=mysqli_fetch_array($r)){
        ?>
        <div class="col-sm-6 col-md-4 col-lg-3 p-b-35">
            <div class="card-wrapper">
                <div class="img-box">
                    <img src="../admin/images/<?php echo $c[3]?>" alt="Publisher Logo">
                </div>

                <div class="text-area">
                    <span style="color: #D27D56;"><?php echo $c[1]?></span>
                </div>
                <div class="text-area" style="font-size: 14px; font-weight: normal; color: #555;">
                     <?php echo $c[2]?>
                </div>

                <div class="btn-container">
                    <a href="pubinfo.php?id=<?php echo $c[0] ?>" class="btn-left">View Info</a>
                    <a href="book.php?publisher=<?php echo $c[0] ?>" class="btn-right">View Books</a>
                </div>
            </div>
        </div>
        <?php
        }
        ?>
    </div>
</div>

     <?php
 include('footer.php');
 ?>