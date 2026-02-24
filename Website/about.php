<?php include('nav.php'); ?>
<div class="ht__breadcrumb__area bg-image--5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__inner text-center">
                    <h2 class="breadcrumb-title">About Us</h2>
                    <nav class="breadcrumb-content">
                        <a class="breadcrumb_item" href="index.php">Home</a>
                        <span class="brd-separator">/</span>
                        <span class="breadcrumb_item active">About Us</span>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    body { margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; background-color: #ffffff; color: #333; }
    .container { width: 85%; max-width: 1200px; margin: auto; }
    .about-skills { padding: 80px 0; }

    /* ===== SECTION TITLE ===== */
    .section-title { text-align: center; margin-bottom: 60px; }
    .section-title h2 { font-size: 38px; color: #000; margin-bottom: 10px; font-weight: 700; }
    .section-title .accent-text { color: #D27D56; }
    .section-title p { color: #000000; max-width: 700px; margin: 0 auto; font-size: 18px; }

    /* ===== CONTENT WRAPPER & INFO BOX ===== */
    .content-wrapper { display: flex; flex-direction: column; gap: 50px; }

    .about-description {
        text-align: center; background: #fdf8f5; padding: 50px 40px; border-radius: 15px;
        border: 1px solid rgba(210, 125, 86, 0.2);
    }

    .about-description h3 { color: #000; font-size: 28px; margin-bottom: 30px; font-weight: 700; }

    /* Info Grid Layout */
    .info-grid {
        display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; margin-bottom: 40px;
    }

    .info-item {
        background: #ffffff; padding: 15px 25px; border-radius: 10px; border: 1px solid #D27D56;
        display: flex; align-items: center; gap: 12px; min-width: 280px; transition: 0.3s;
    }
    .info-item:hover { transform: translateY(-5px); box-shadow: 0 5px 15px rgba(210, 125, 86, 0.1); }
    .info-item i { color: #D27D56; font-size: 20px; }
    .info-item strong { color: #333; }
    .info-item span { color: #555; font-weight: 500; }

    /* Social Links */
    .social-section { border-top: 1px dashed #D27D56; padding-top: 30px; }
    .social-buttons { display: flex; justify-content: center; gap: 15px; margin-top: 15px; }
    
    .social-btn {
        padding: 12px 30px; border-radius: 50px; text-decoration: none; color: #000000;
        font-weight: 600; display: flex; align-items: center; gap: 10px; transition: 0.3s;
    }
    .fb-btn { background-color: #D27D56; }
    .insta-btn { background-color:  #D27D56; }
    .social-btn:hover { opacity: 0.9; transform: scale(1.05); color: #000000; }

    /* ===== STATS GRID ===== */
    .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
    .stat-box {
        background: #ffffff; padding: 40px 20px; text-align: center; border: 1px solid #000000;
        border-radius: 12px; transition: all 0.3s ease;
    }
    .stat-box:hover { transform: translateY(-8px); border-color: #D27D56; box-shadow: 0 10px 25px rgba(210, 125, 86, 0.15); }
    .stat-box h4 { font-size: 32px; color: #D27D56; margin: 0 0 10px 0; }
    .stat-box p { margin: 0; font-weight: 600; font-size: 14px; color: #444; text-transform: uppercase; }

    @media (max-width: 992px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 600px) { .info-item { min-width: 100%; } .social-buttons { flex-direction: column; } }
</style>

<section class="about-skills">
    <div class="container">
        <div class="section-title">
            <h2>LET'S <span class="accent-text">CONNECT</span></h2>
            <p>Get in touch with our team for any queries or support regarding our digital library.</p>
        </div>

        <div class="content-wrapper">
            <div class="about-description">
                <h3>Meet Our Founder</h3>
                
                <div class="info-grid">
                    <div class="info-item">
                        <i class="fa fa-user"></i>
                        <strong>Name:</strong> <span>Habib-ur-Rehman</span>
                    </div>
                    <div class="info-item">
                        <i class="fa fa-envelope"></i>
                        <strong>Email:</strong> <span>habibsaleemoffical@gmail.com</span>
                    </div>
                    <div class="info-item">
                        <i class="fa fa-phone"></i>
                        <strong>Contact:</strong> <span>+92 330 6669162</span>
                    </div>
                </div>

                <div class="social-section">
                    <p style="font-weight: 700; color: #333;">Connect with us on Social Media</p>
                    <div class="social-buttons">
                        <a href="https://web.facebook.com/groups/504988703238288" class="social-btn fb-btn"><i class="fa fa-facebook"></i> Facebook</a>
                        <a href="https://www.instagram.com/e_bookreader" class="social-btn insta-btn"><i class="fa fa-instagram"></i> Instagram</a>
                    </div>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-box"><h4>85%</h4><p>New Books</p></div>
                <div class="stat-box"><h4>92%</h4><p>Best Selling</p></div>
                <div class="stat-box"><h4>75%</h4><p>Publishers</p></div>
                <div class="stat-box"><h4>88%</h4><p>Competition</p></div>
            </div>
        </div>
    </div>
</section>

<div class="google__map pb--80">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="mapouter">
                    <div class="gmap_canvas">
                        <iframe id="gmap_canvas" style="width:100%; height:400px; border:0; border-radius:15px;" src="https://maps.google.com/maps?q=Karachi&t=&z=13&ie=UTF8&iwloc=&output=embed"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>