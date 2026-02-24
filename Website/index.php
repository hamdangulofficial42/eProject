<?php
session_start();
include('connection.php');

?>
<!doctype html>
<html class="no-js" lang="zxx">


<!-- Mirrored from htmldemo.net/boighor/boighor/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 15 Jan 2026 09:48:46 GMT -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Home | E-book Store</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Favicons -->
    <link rel="shortcut icon" href="images/favicon.ico">
    <link rel="apple-touch-icon" href="images/icon.png">

    <!-- Google font (font-family: 'Roboto', sans-serif; Poppins ; Satisfy) -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,300i,400,400i,500,600,600i,700,700i,800"
          rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,700,900" rel="stylesheet">

    <!-- Stylesheets -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/plugins.css">
    <link rel="stylesheet" href="css/style.css">

    <!-- Cusom css -->
    <link rel="stylesheet" href="css/custom.css">

    <!-- Modernizer js -->
    <script src="js/vendor/modernizr-3.5.0.min.js"></script>
</head>

<body>
<!--[if lte IE 9]>
<p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade
    your browser</a> to improve your experience and security.</p>
<![endif]-->

<!-- Main wrapper -->
<div class="wrapper" id="wrapper">
    <!-- Header -->
    <header id="wn__header" class="header__area header__absolute sticky__header">

        <!-- Start Navbar -->

        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6 col-sm-6 col-6 col-lg-2">
                    <div class="logo">
                        <a href="index.php">
                            <img src="images/logo/logo.png" alt="logo images">
                        </a>
                    </div>
                </div>
                <div class="col-lg-8 d-none d-lg-block">
                    <nav class="mainmenu__nav">
                        <ul class="meninmenu d-flex justify-content-start">
                          <span><li class="drop with--one--item"><a href="index.php">Home</a></li></span>
                           
                                     <li class="drop"><a href="publisher.php">Publisher</a>
                            </li>
                            <li class="drop"><a href="book.php">Books</a>
                     
                            </li>
                        
                            <li class="drop"><a href="#">Pages</a>
                                <div class="megamenu dropdown">
                                    <ul class="item item01">
                                        <li><a href="about.php">About Page</a></li>
                                        <li><a href="blog.php">Blog Page</a></li>
                                        <li><a href="subscription.php">Subscription</a></li>
                                        <li><a href="competion.php">Competetion</a></li>
                                        <li><a href="team.php">Team Page</a></li>
                                    </ul>
                                </div>
                            </li>
                        
                            <li><a href="contact.php">Contact</a></li>
                        </ul>
                    </nav>
                </div>
                <div class="col-md-6 col-sm-6 col-6 col-lg-2">
                    <ul class="header__sidebar__right d-flex justify-content-end align-items-center gap-3">
                        <li class="shop_search"><a class="search__active" href="#"></a></li>
                        <li></li>
                        <li class="shopcart"><a class="cartbox_active" href="#"><span
                                class="product_qun">
                                 <?php
                            $count=0;
                            if(isset($_SESSION['cart'])){
                                $count = count($_SESSION['cart']);
                                echo $count;    
                            } 
                            else{echo $count;}?>



                            <!-- Start Shopping Cart -->

                          <div class="block-minicart minicart__active">
                                <div class="minicart-content-wrapper">
                                    <div class="single__items">
                                        <div class="miniproduct">
                                            <?php 
                                            $singl= 0;
                                            $total= 0;
                                            if(isset($_SESSION['cart'])){
                                                foreach($_SESSION['cart'] as $c)
                                                {
                                                    $singl= $c['price']*$c['quantity'];
                                                    $total += $singl;
                                            ?>
                                            <div class="item01 d-flex">
                                                <div class="thumb">
                                                    <a href=""><img
                                                            src="../admin/images/<?php echo $c['book_image']; ?>"
                                                            alt="product images"></a>
                                                </div>
                                                <div class="content">
                                                    <h6><a href="product-details.php"><?php echo $c['book_name']; ?></a></h6>
                                                    <span class="price"><?php echo $c['price']; ?> X <?php echo $c['quantity']; ?> = RS: <?php echo $c['price']*$c['quantity']; ?></span>
                                                    <div class="product_price d-flex justify-content-between">
                                                      
                                                    </div>
                                                </div>
                                            </div>
                                            <?php 
                                            }
                                            }?>
                                          
                                        </div>
                                    </div>
                                    <div class="micart__close">
                                        <span>close</span>
                                    </div>
                                    <div class="items-total d-flex justify-content-between">
                                        <span></span>
                                        <span>Cart Subtotal</span>
                                    </div>
                                    <div class="total_amount text-end">
                                        <span>Rs <?php echo $total; ?></span>
                                    </div>
                                    
                                    <div class="mini_action cart">
                                        <a class="cart__btn" href="shoppingcart.php">View Cart</a>
                                    </div>
                                </div>
                            </div> 
                            <!-- End Shopping Cart -->
                        </li>
                        <li class="setting__bar__icon"><a class="setting__active" href="#"></a>
                            <div class="searchbar__content setting__block">
                                <div class="content-inner">
                                    
                                  
                                    <div class="switcher-currency">
                                        <strong class="label switcher-label">
                                            <span>My Account</span>
                                            
                                        </strong>
                                        <div class="switcher-options">
                                            <div class="switcher-currency-trigger">
                                                <div class="setting__menu">
                                                    
                                                  <ul class="item item03">
                                                    <?php
							if(isset($_SESSION['fname'])){
							?>
							<li>
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><a><?php echo  $_SESSION['fname']?></a></span>
								<span><a href="logout.php">Log Out</a></span>
							</li>

							<?php
							}else{
								?>
								<li><span><a href="register.php">Sign Up</a></span></li>
                                <?php
                                "<script>location.assign('login.php')</script>"
                                ?>
                        
                                       <li><span><a href="login.php">Log In</a></span></li>
                        		<?php
							}
							?>
                                       
                                                
                                    </ul>
                         
                                            
                                            </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
           
        </div>

        <!-- End Navbar -->
    </header>
    <!-- //Header -->
    <!-- Start Search Popup -->
    <div class="brown--color box-search-content search_active block-bg close__top">
        <form id="search_mini_form" class="minisearch" action="book.php" method="get">
            <div class="field__search">
                <input type="search" name="q" placeholder="Search entire store here..." aria-label="Search entire store here...">
                <div class="action">
                    <button type="submit" class="search-button" aria-label="Submit search"><i class="zmdi zmdi-search"></i></button>
                </div>
            </div>
        </form>
        <div class="close__wrap"> 
            <span>close</span>
        </div>
    </div>
    <!-- End Search Popup -->
    <!-- Start Slider area -->
    <div class="slider-area brown__nav slider--15 slide__activation slide__arrow01 owl-carousel owl-theme">
        <!-- Start Single Slide -->
        <div class="slide animation__style10 bg-image--1 fullscreen align__center--left">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="slider__content">
                            <div class="contentbox">
                                <h2>Buy <span>your </span></h2>
                                <h2>favourite <span>Book </span></h2>
                                <h2>from <span>Here </span></h2>
                                <a class="shopbtn" href="book.php">Shop Now</a>
                            </div>
                        </div>
                    </div>
                </div>                      
            </div>
        </div>
        <!-- End Single Slide -->
        <!-- Start Single Slide -->
        <div class="slide animation__style10 bg-image--7 fullscreen align__center--left">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="slider__content">
                            <div class="contentbox">
                                <h2>Find <span>Your </span></h2>
                                <h2>Next <span>Favourite </span></h2>
                                <h2>Book <span>With </span></h2> <h2><span>Us </span></h2>
                                <a class="shopbtn" href="book.php">Shop Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
     
    </div>
    <!-- End Slider area -->

    <!-- Start BEst Seller Area -->
<section class="wn__product__area brown--color pt--80 pb--30">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 mb-4">
                <div class="section__title text-center">
                    <h2 class="header">New <span class="color--theme">Books</span></h2>
                    <p><strong>We collaborate with trusted publishers to bring you high-quality and authentic e-books. Our publishers ensure valuable content, originality, and a great reading experience.</strong></p>
                </div>
            </div>
        </div>

        <style>
            /* Card Main Style */
            .book-card {
                background: #fff;
                border-radius: 12px;
                overflow: hidden;
                transition: all 0.4s ease;
                text-align: center;
                box-shadow: 0 4px 15px rgba(0,0,0,0.05);
                height: 100%; /* Card ki height barabar rakhne ke liye */
                margin-bottom: 30px;
                border: 1px solid #e5e5e5;
            }
          
            .book-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            }

.book-img-box {
    width: 100%;
    height: 400px; 
    overflow: hidden;
    background: #f5f5f5;
    display: flex;
    justify-content: center;
    align-items: center;
    
}

.book-img-box img {
    width: 100%;
    height: 100%;
    object-fit: cover; 
    transition: transform 0.6s ease;
}
            .book-card:hover .book-img-box img {
                transform: scale(1.05);
            }

           
            .book-info {
                padding: 20px 15px;
            }

            .book-title {
                font-size: 18px;
                font-weight: 600;
                color: #000000;
                margin-bottom: 15px;
                
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

         
            .btn-view {
                display: inline-block;
                background-color: #D27D56;
                color: black !important;
                padding: 10px 25px;
                border-radius: 25px;
                font-size: 14px;
                font-weight: 600;
                text-decoration: none;
                transition: 0.3s;
                border: 2px solid #D27D56;
            }

            .btn-view:hover {
                background-color: transparent;
                color: #D27D56 !important;
            }
            
.book-img-box {
    position: relative;
    overflow: hidden; /* Taake badge card ke corner se bahar na nikle */
    border-radius: 8px; /* Agar card rounded hai toh ye zaroori hai */
}

.hot-badge {
    position: absolute;
    top: 0;
    left: 0;
    background: #c6673b; 
    color: white !important; /* White text zyada saaf dikhta hai */
    padding: 5px 12px;
    font-size: 11px;
    font-weight: bold;
    text-transform: uppercase;
    z-index: 10;
    /* Niche wala radius top-left ko sharp rakhta hai aur right side ko round */
    border-bottom-right-radius: 12px; 
    letter-spacing: 1px;
    box-shadow: 2px 2px 8px rgba(0,0,0,0.1);
}

.book-img-box img {
    width: 100%;
    display: block;
}
  @media (max-width: 768px) {
                .book-img-box {
                    height: 280px;
                }
            }
</style>

<div class="row">
    <?php
    $r = mysqli_query($con, "select * from books order by id desc limit 4");
    while($c = mysqli_fetch_array($r)){
    ?>
    <div class="col-sm-6 col-md-4 col-lg-3 d-flex">
        <div class="book-card w-100">
            <div class="book-img-box">
                <!-- <div class="hot-badge"></div> -->
                
                <img src="../admin/images/<?= $c[4] ?>" alt="<?= $c[1] ?>">
            </div>
            <div class="book-info">
                <p class="book-title"><?= $c[1] ?></p>
                <p class="book-title">RS <?= $c[3] ?></p>
                <div class="book-action">
                    <a href="addtocart.php?id=<?= $c[0] ?>" class="btn-view">View Details</a>
                </div>
            </div>
        </div>
    </div>
    <?php
    }
    ?>
</div>
</section>

    
    <!-- Start NEwsletter Area -->
    <section class="wn__newsletter__area bg-image--2">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 offset-lg-5 col-md-12 col-12 ptb--150">
                    <div class="section__title text-center">
                        <h2>Stay With Us</h2>
                    </div>
                    <div class="newsletter__block text-center">
                        <strong><p>Subscribe to our newsletters now and stay up-to-date with new collections, the latest
                            lookbooks and exclusive offers.</p></strong>
                        <form action="#">
                            <div class="newsletter__box">
                                <input type="email" placeholder="Enter your e-mail">
                                <button>Subscribe</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End NEwsletter Area -->

    <!-- Start Best Seller Area -->
    <section class="wn__bestseller__area bg--white pt--80  pb--30">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section__title text-center">
                        <h2 class="title__be--2">Best <span class="color--theme">Selling</span></h2>
                        <strong><p>This chapter has become a cornerstone for readers looking to elevate their lifestyle. Discover the secrets that have made this the top-rated selection in our entire collection.</p></strong>
                    </div>
                </div>
            </div>
       </div>
	</div>
<section class="book-gallery p-t-60 p-b-60">
    <div class="container">
        <div class="row mt-4">
            <?php
            $r = mysqli_query($con, "select * from books order by id asc limit 4");
            while ($c = mysqli_fetch_array($r)) {
            ?>
                <div class="col-sm-6 col-md-4 col-lg-3 p-b-40">
                    <div class="book-card">
                        <div class="book-img-box">
                            <span class="hot-badge">Best</span>
                            
                            <img src="../admin/images/<?= $c[4] ?>" alt="book">
                        </div>

                        <div class="book-info">
                            <p class="book-title"><?= $c[1] ?></p>
                             <p class="book-title">RS <?= $c[3] ?></p>
                            <div class="book-action">
                                <a href="addtocart.php?id=<?= $c[0] ?>" class="btn-view">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</section>
        
    </section>
    <!-- End Best Seller Area -->

    <!-- Start Blog Area -->
                      <style>
    /* Section Base */
    .blog-premium-section {
        padding: 90px 0;
        background-color: #ffffff; /* Clean white background */
        font-family: 'Segoe UI', Tahoma, sans-serif;
    }

    .container {
        width: 85%;
        max-width: 1200px;
        margin: auto;
    }

    /* Centered Header */
    .blog-header-center {
        text-align: center;
        margin-bottom: 60px;
    }

    .blog-header-center h2 {
        font-size: 34px;
        color: #1a1a1a;
        font-weight: 700;
        letter-spacing: -0.5px;
        margin-bottom: 15px;
        text-transform: uppercase;
    }

    .blog-header-center h2 span {
        color: #D27D56;
    }

    .blog-header-center p {
        font-size: 16px;
        color: #000000;
        max-width: 650px;
        margin: 0 auto;
        line-height: 1.6;
    }

    /* Blog Grid Layout */
    .blog-flex-row {
        display: flex;
        flex-wrap: wrap;
        gap: 25px;
        margin-top: 40px;
    }

    .blog-column {
        flex: 1;
        min-width: 300px;
    }

    /* The Card Styling */
    .premium-card {
        background: #fff;
        padding: 35px;
        height: 100%;
        border-top: 3px solid #f0f0f0; /* Top border only for a sleek look */
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        border-radius: 4px; /* Minimal rounding */
    }

    /* Subtle Hover */
    .premium-card:hover {
        border-top-color: #D27D56;
        box-shadow: 0 10px 30px rgba(0,0,0,0.07);
        transform: translateY(-5px);
    }

    .blog-meta {
        font-size: 12px;
        font-weight: 700;
        color: #D27D56;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 15px;
    }

    .premium-card h3 {
        font-size: 20px;
        color: #1a1a1a;
        margin-bottom: 15px;
        line-height: 1.4;
        font-weight: 600;
    }

    .premium-card p {
        font-size: 15px;
        color: #000000;
        line-height: 1.8;
        margin: 0;
        flex-grow: 1; /* Pushes content to fill space */
    }

    /* Small divider line inside card */
    .card-divider {
        width: 30px;
        height: 2px;
        background: #8c8a8a;
        margin: 20px 0;
        transition: width 0.3s ease;
    
    }

    .premium-card:hover .card-divider {
        width: 60px;
        background: #D27D56;
    }

    @media (max-width: 768px) {
        .container { width: 90%; }
        .blog-header-center h2 { font-size: 28px; }
    }
</style>

<section class="blog-premium-section">
    <div class="container">
        
        <div class="blog-header-center">
            <h2>Our <span>Blog</span></h2>
            <p>Explore our latest articles focused on digital transformation, educational excellence, and the evolving world of e-reading.</p>
        </div>

        <div class="blog-flex-row">
            
            <div class="blog-column">
                <div class="premium-card">
                    <span class="blog-meta">Digital Trends</span>
                    <h3>What Are E-Books and Why They Truly Matter</h3>
                    <div class="card-divider"></div>
                    <p>
                        Beyond simple convenience, E-Books represent a fundamental shift in how we preserve and share knowledge. They offer instant global accessibility and powerful search tools that bridge the gap between curiosity and information.
                    </p>
                </div>
            </div>

            <div class="blog-column">
                <div class="premium-card">
                    <span class="blog-meta">Our Platform</span>
                    <h3>Why Choose Our E-Book Experience</h3>
                    <div class="card-divider"></div>
                    <p>
                        We prioritize the reader's journey. Our platform is meticulously designed to reduce digital eye strain and enhance focus, providing a premium environment where content and clarity meet.
                    </p>
                </div>
            </div>

            <div class="blog-column">
                <div class="premium-card">
                    <span class="blog-meta">Learning</span>
                    <h3>The Hidden Benefits of Modern Digital Learning</h3>
                    <div class="card-divider"></div>
                    <p>
                        Digital learning is more than just reading on a screen. It’s about building a personalized knowledge base that is organized, portable, and always available when inspiration strikes.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>
    <!-- End Recent Blog Area -->

    <!-- Start subscription -->

 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
 

 <script>function showAlert(title, text, icon) {
    Swal.fire({
        title: title,
        text: text,
        icon: icon,
        confirmButtonText: 'OK',
        confirmButtonColor: '#D27D56',
        customClass: {
            popup: 'my-swal-popup'
        }
    }).then((result) => {
        /* Read more about isConfirmed, isDenied below */
        if (result.isConfirmed) {
            location.href="subscription.php"; // This reloads the current page
        }
    });
}
    
 </script>
 

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', 'Segoe UI', sans-serif; }

        .subscription-title {
            text-align: center; font-size: 38px; color: #000000; margin-bottom: 15px; 
            margin-top: 60px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;
        }

        .subscription-subtitle {
            text-align: center; font-size: 18px; color: #000000; max-width: 700px;
            margin: 0 auto 50px auto; line-height: 1.6;
        }

        .pricing-section {
            display: flex; justify-content: center; align-items: center; 
            max-width: 1200px; margin: 20px auto 100px auto; gap: 35px;
        }

        .sub-card {
            background: #ffffff; width: 360px; border-radius: 24px; padding: 50px 35px;
            text-align: center; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid #000000; cursor: pointer; display: flex; flex-direction: column; justify-content: center;
        }

        .basic_plan, .premium_plan { height: 580px; }

        /* Standard Card Adjustments */
        .standard { 
            height: 680px; 
            background: #D27D56 !important; /* Theme Color according to you */
            border: 2px solid #000000;
            box-shadow: 0 25px 50px rgba(210, 125, 86, 0.4);
        }

        /* Sirf Standard ki Heading White */
        .standard .plan-name { color: #ffffff !important; }

        /* Baqi Text Colors (Black) */
        .plan-name { font-size: 22px; font-weight: 700; color: #D27D56; margin-bottom: 15px; text-transform: uppercase; }
        .price { font-size: 44px; font-weight: 750; color: #111; margin-bottom: 40px; }
        .price span { font-size: 17px; color: #000000; font-weight: 600; }
        .features li { padding: 15px 0; color: #000000; font-size: 17px; border-bottom: 1px solid rgba(0,0,0,0.1); }
        .features li:last-child { border-bottom: none; }

        .sub-btn {
            display: inline-block; margin-top: 30px; padding: 12px 25px;
            background-color: #D27D56; color: #ffffff; text-decoration: none;
            font-weight: 700; border-radius: 50px; transition: 0.3s;
            border: 2px solid #D27D56; text-transform: uppercase; font-size: 14px;
        }

        .sub-btn:hover { background-color: transparent; color: #D27D56; }

        /* Standard Card ka Button White */
        .standard .sub-btn { background-color: #ffffff; color: #D27D56; border-color: #ffffff; }
        .standard .sub-btn:hover { background-color: transparent; color: #ffffff; }

        @media (max-width: 1000px) {
            .pricing-section { flex-direction: column; padding: 20px; }
            .sub-card { width: 100%; height: auto !important; margin-bottom: 30px; }
        }
       
    /* ... aapka baaki code ... */

    .sub-card {
        background: #ffffff; width: 360px; border-radius: 24px; padding: 50px 35px;
        text-align: center; 
        /* Transition pehle se hai, ise rehne den */
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid #000000; cursor: pointer; display: flex; flex-direction: column; justify-content: center;
        
        /* Ye line add ki hai position fix karne ke liye */
        position: relative; 
    }

    /* --- BAS YE 4 LINES ADD KI HAIN HOVER KE LIYE --- */
    .sub-card:hover {
        transform: translateY(-15px); /* Card thoda upar uthega */
        box-shadow: 0 15px 30px rgba(0,0,0,0.1); /* Halka shadow niche aayega */
    }

    .standard { 
        height: 680px; 
        background: #D27D56 !important; 
        border: 2px solid #000000;
        box-shadow: 0 25px 50px rgba(210, 125, 86, 0.4);
    }

    /* Standard card ka hover thoda special */
    .standard:hover {
        box-shadow: 0 30px 60px rgba(210, 125, 86, 0.6);
    }

    
</style>

     <h1 class="subscription-title">Subscription <span style="color: #D27D56;">Plan</span></h1>
    <p class="subscription-subtitle">
        Choose a plan that fits your goals and unlocks premium access. Experience the best features designed for your success.
    </p>

     <div class="pricing-section">
        <?php
        $s= mysqli_query($con,'select * from subscription');
        while ($row = mysqli_fetch_array($s)) {
            // Plan name check for Standard
            $isStandard = (strtolower($row[1]) == 'standard') ? 'standard' : 'basic_plan';
        ?>
        <div class="sub-card <?php echo $isStandard; ?>">
            <h2 class="plan-name"><?php echo $row[1]?></h2>
            <div class="price"><?php echo $row[3]?><span>/month</span></div>
            <ul class="features">
                <li>Access to Starter Tools</li>
                <li>Email Support System</li>
                <li>Single User Dashboard</li>
                <li>Weekly Data Backup</li>
                <li>Standard Account Security</li>
            </ul>

            <?php 
            if(isset($_SESSION['fname'])|| isset($_SESSION['plan'])){
                    if($_SESSION['plan']==$row[0]){
                        ?>
                <button class="sub-btn" >Already Subscribed</button>
<?php
                    }else {
                        ?>
                        <form action="" method="post">
                        <input type="hidden" name="plan_id" value="<?php echo $row[0]; ?>">
                        <input class="sub-btn" name="subscribe" type="submit" value="Subscribe Now">
                        </form>
                        <?php
                    }
                
                ?>
            <?php
            }
            else{
                ?>
                <a href="login.php"><button class="sub-btn">Subscribe Now</button></a>
            <?php
            }
            ?>
        </div>
        <?php } 
        if(isset($_POST['subscribe'])){
            $plan_id = $_POST['plan_id'];
            $_SESSION['plan'] = $plan_id;
           $email= $_SESSION['emial'];
            $updatePlan=mysqli_query($con, "update regwebsite set plans_id='$plan_id' where email='$email'");
            if(!$updatePlan){
               ?>
                <script>
                 showAlert('Error!', 'There was an error subscribing to the plan. Please try again.', 'error');
                </script>
               <?php
            }else{
            ?>
            <script>
                showAlert('Subscribed!', 'You have successfully subscribed to the plan.', 'success');
            </script>
            
            <?php
            }
        }
        
        ?>

    </div>

 <!-- End subscription -->
    
    <!-- Best Sale Area -->

 <style>
    /* Section Main Style */
    .winner-circle-section {
        padding: 80px 0;
        background-color: #ffffff;
        font-family: 'Segoe UI', Arial, sans-serif;
    }

    .container {
        width: 85%;
        max-width: 1200px;
        margin: auto;
    }

    /* Heading Section */
    .section-head {
        text-align: center;
        margin-bottom: 60px;
    }

    .section-head h2 {
        font-size: 34px;
        color: #000000;
        font-weight: 800;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .section-head h2 span {
        color: #D27D56;
    }

    /* --- YE APKA DARK BLACK TEXT HAI --- */
    .section-head p {
        color: #000000; /* Pure Dark Black */
        font-size: 17px;
        font-weight: 500;
        max-width: 700px;
        margin: 0 auto;
    }

    /* Row Layout for 3 Images */
    .winner-row-flex {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        text-align: center;
    }

    /* Winner Item */
    .winner-single-item {
        flex: 1;
        min-width: 280px;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    /* Circle Wrapper */
    .circle-holder {
        position: relative;
        width: 280px; 
        height: 280px;
        margin-bottom: 25px;
        cursor: pointer;
    }

    /* Image Styling with Border */
    .circle-holder img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        border: 6px solid #D27D56; 
        transition: all 0.4s ease;
    }

    /* Badge with Border on Circle */
    .circle-badge {
        position: absolute;
        bottom: 15px;
        right: 15px;
        background: #fff;
        width: 65px;
        height: 65px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        border: 3px solid #000000; 
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 2;
    }

    /* Hover Effect */
    .winner-single-item:hover .circle-holder img {
        transform: scale(1.05);
        border-color: #222; 
    }

    /* Text Styling */
    .winner-single-item h3 {
        font-size: 24px;
        color: #222;
        margin: 5px 0;
        font-weight: 700;
    }

    .winner-single-item p {
        font-size: 16px;
        color: #D27D56;
        font-weight: 600;
        margin: 0;
        text-transform: uppercase;
    }

    @media (max-width: 991px) {
        .circle-holder { width: 220px; height: 220px; }
        .winner-row-flex { justify-content: center; gap: 40px; }
    }
</style>

<!-- winner -->

<section class="winner-circle-section">
    <div class="container">
        
        <div class="section-head">
            <h2>Competition <span>Winners</span></h2>
            <p>Celebrating the top achievers of our Digital E-Book Challenge.</p>
        </div>

        <div class="winner-row-flex">
            
            <div class="winner-single-item">
                <div class="circle-holder">
                    <img src="images/team/bbb.png" alt="Winner 1">
                    <div class="circle-badge">🏆</div>
                </div>
                <h3>Hamdan Awan</h3>
                <p>Poetry Collection</p>
                <p>Year 2023</p>
            </div>

            <div class="winner-single-item">
                <div class="circle-holder">
                    <img src="images/team/xxx.png" alt="Winner 2">
                    <div class="circle-badge">🥈</div>
                </div>
                <h3>Muhammad Aun</h3>
                <p>Essayist Championship</p>
                <p>Year 2024</p>
            </div>

            <div class="winner-single-item">
                <div class="circle-holder">
                    <img src="images/team/vvv.png" alt="Winner 3">
                    <div class="circle-badge">🥉</div>
                </div>
                <h3>Yeshwa Pervaiz</h3>
                <p>Pro-Guide Challenge</p>
                <p>Year 2025</p>
            </div>

        </div>
    </div>
</section>
    <!-- End Sale Area -->



    
<!-- Start footer -->
 <?php
 include('footer.php');
 ?>
<!-- End footer -->
 

</body>
</html>