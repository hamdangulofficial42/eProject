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
                        <h2 class="breadcrumb-title">Our Blog</h2>
                        <nav class="breadcrumb-content">
                            <a class="breadcrumb_item" href="index.php">Home</a>
                            <span class="brd-separator">/</span>
                            <span class="breadcrumb_item active">Our Blog</span>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End breadcrumb area -->

                     <!-- real content -->
  
  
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
                     <!-- end blog -->
     
<!-- Start footer -->
 <?php
 include('footer.php');
 ?>
<!-- End footer -->