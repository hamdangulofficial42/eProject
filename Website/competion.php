<?php
 include('nav.php');
 ?>
<div class="ht__breadcrumb__area bg-image--5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__inner text-center">
                    <h2 class="breadcrumb-title">Competition</h2>
                    <nav class="breadcrumb-content">
                        <a class="breadcrumb_item" href="index.php">Home</a>
                        <span class="brd-separator">/</span>
                        <span class="breadcrumb_item active">Competition</span>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="competition-area" style="padding: 80px 0; background-color: #fdfcfb; font-family: 'Segoe UI', sans-serif;">
    <style>
        .comp-card {
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            background: #fff; 
            border-radius: 15px; 
            padding: 30px; 
            border-top: 5px solid #D27D56; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); 
            height: 100%;
        }
        .comp-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(210, 125, 86, 0.2) !important;
            border-top: 5px solid #b96645 !important;
        }
        /* Central Button Style */
        .central-apply-btn {
            background-color: #D27D56;
            color: white !important;
            padding: 15px 60px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 18px;
            text-decoration: none !important;
            transition: 0.3s;
            display: inline-block;
            box-shadow: 0 10px 20px rgba(210, 125, 86, 0.2);
        }
        .central-apply-btn:hover {
            background-color: #b96645;
            transform: scale(1.05);
            box-shadow: 0 15px 25px rgba(210, 125, 86, 0.3);
        }
    </style>

    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-12 text-center">
                <h2 style="color: #000000; font-weight: 700; margin-bottom: 15px; font-size: 32px;">Available <span style="color:#D27D56;">Competitions</span></h2>
                <p style="color: #000000; font-size: 18px;">Choose your category and showcase your talent to the world.</p>
            </div>
        </div>

        <div class="row">
        <?php
        $r=mysqli_query($con,"select * from competition");
        while($c=mysqli_fetch_array($r)){
            $st_color = ($c[7] == 'Active') ? '#2ecc71' : '#e74c3c';
        ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="comp-card">
                    <span style="background: rgba(210, 125, 86, 0.1); color: #D27D56; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 800; letter-spacing: 1px;"><?php echo $c[1]?></span>
                    <h4 style="margin-top: 15px; color: #333; font-weight: 700;"><?php echo $c[2]?></h4>
                    
                    <div style="margin: 20px 0; font-size: 14px; color: #555;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px; border-bottom: 1px solid #f9f9f9; padding-bottom: 5px;">
                            <span><strong>🎁 Grand Prize:</strong></span> <span style="color: #D27D56; font-weight: bold;"><?php echo $c[4]?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px; border-bottom: 1px solid #f9f9f9; padding-bottom: 5px;">
                            <span><strong>📝 Word Limit:</strong></span> <span style="color: #000000; font-weight: 600;">1000 - 1500</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px; border-bottom: 1px solid #f9f9f9; padding-bottom: 5px;">
                            <span><strong>📅 Start Date:</strong></span> <span style="color: #000000; font-weight: 600;"><?php echo $c[5]?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px; border-bottom: 1px solid #f9f9f9; padding-bottom: 5px;">
                            <span><strong>⏰ End Date:</strong></span> <span style="color: #000000; font-weight: 600;"><?php echo $c[6]?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding-top: 5px;">
                            <span><strong>🔔 Status:</strong></span> <span style="color: #bb2222; font-weight: 700; text-transform: uppercase;"><?php echo $c[7]?></span>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
        </div>

        <div class="row mt-5">
            <div class="col-lg-12 text-center">
                <a href="entryform.php" class="central-apply-btn">Apply Now →</a>
            </div>
        </div>
        
    </div>
</section>

<?php
 include('footer.php');
 ?>