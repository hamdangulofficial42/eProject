<?php
 include('query.php');
?>
<!doctype html>

<html class="no-js" lang="zxx">


<!-- Mirrored from htmldemo.net/boighor/boighor/team.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 15 Jan 2026 09:50:11 GMT -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Our-Team | Books Library eCommerce Store</title>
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
    <header id="wn__header" class="oth-page header__area header__absolute sticky__header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4 col-sm-4 col-7 col-lg-2">
                    <div class="logo">
                        <a href="index.php">
                            <img src="images/logo/logo.png" alt="logo images">
                        </a>
                    </div>
                </div>
                <div class="col-lg-8 d-none d-lg-block">
                    <nav class="mainmenu__nav">
                        <ul class="meninmenu d-flex justify-content-start">
                            <li class="drop with--one--item"><a href="index.php">Home</a>
                         </li>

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
                            } else{echo $count;}
                            ?>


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
              <!-- end navbar -->
        </div>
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