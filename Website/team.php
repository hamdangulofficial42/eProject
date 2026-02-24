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
                        <h2 class="breadcrumb-title">Our Team</h2>
                        <nav class="breadcrumb-content">
                            <a class="breadcrumb_item" href="index.php">Home</a>
                            <span class="brd-separator">/</span>
                            <span class="breadcrumb_item active">Our Team</span>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End breadcrumb area -->
    <!-- Start Team Area -->
   

  <style>
    :root {
      --accent-color: #D27D56;
      --text-dark: #222;
      --text-light: #666;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', Arial, sans-serif;
    }

    .team-section {
      padding: 100px 0;
      background-color: #fff;
    }

    .container {
      width: 85%;
      max-width: 1200px;
      margin: auto;
    }

    /* ===== CENTERED HEADING ===== */
    .team-header {
      text-align: center;
      margin-bottom: 70px;
    }

    .team-header h2 {
      font-size: 40px;
      color: var(--text-dark);
      margin-bottom: 15px;
      font-weight: 800;
      text-transform: uppercase;
    }

    .team-header h2 span {
      color: var(--accent-color);
    }

    .team-header p {
      color: black;
      max-width: 700px;
      margin: 10px auto;
      font-size: 18px;
    }

    /* ===== TEAM GRID ===== */
    .team-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 30px;
    }

    .team-card {
      background: #ffffff;
      padding: 50px 20px;
      border-radius: 20px;
      text-align: center;
      transition: all 0.4s ease;
      border: 1px solid #000000;
    }

    .team-card:hover {
      transform: translateY(-12px);
      box-shadow: 0 20px 40px rgba(0,0,0,0.08);
      border-color: var(--accent-color);
    }

    /* ===== IMAGE FIX: ASPECT RATIO & POSITION ===== */
    .thumb {
      width: 180px; 
      height: 180px;
      margin: 0 auto 25px;
      border-radius: 50%;
      overflow: hidden; /* Bahar ka hissa kat jayega */
      border: 4px solid #f9f9f9;
      background-color: #f0f0f0; /* Agar image load na ho to light background dikhe */
      display: flex;
      justify-content: center;
      align-items: center;
      transition: all 0.4s ease;
    }

    .thumb img {
      width: 100%;
      height: 100%;
      object-fit: cover; /* Ye sabse ahem hai: image ko stretch hone se bachata hai */
      object-position: top center; /* Chehra focus karne ke liye top center rakha hai */
    }

    .team-card:hover .thumb {
      border-color: var(--accent-color);
      transform: scale(1.05);
    }

    .content h4 {
      font-size: 22px;
      margin-bottom: 10px;
      color: var(--text-dark);
      font-weight: 700;
    }

    .content p {
      font-size: 15px;
      color: var(--accent-color);
      font-weight: 600;
      text-transform: uppercase;
      margin: 0;
      letter-spacing: 1px;
    }

    @media (max-width: 768px) {
      .thumb { width: 160px; height: 160px; }
    }
  </style>

<section class="team-section">
  <div class="container">
    
    <div class="team-header">
      <h2>PROFESSIONAL <span>TEAM</span></h2>
      <p>
        Meet the experts who bring passion and creativity to every project. Our diverse team is committed to excellence.
      </p>
    </div>

    <div class="team-grid">

      <div class="team-card">
        <div class="thumb">
          <img src="images/team/zzz.png" alt="Habib-Ur-Rehman">
        </div>
        <div class="content">
          <h4>HABIB-UR-REHMAN</h4>
          <p>Project Lead</p>
        </div>
      </div>

      <div class="team-card">
        <div class="thumb">
          <img src="images/team/bbb.png" alt="Hamdan Awan">
        </div>
        <div class="content">
          <h4>HAMDAN AWAN</h4>
          <p>Admin Panel</p>
        </div>
      </div>

      <div class="team-card">
        <div class="thumb">
          <img src="images/team/xxx.png" alt="Muhammad Aun">
        </div>
        <div class="content">
          <h4>MUHAMMAD AUN</h4>
          <p>UI/UX Designer</p>
        </div>
      </div>

      <div class="team-card">
        <div class="thumb">
          <img src="images/team/vvv.png" alt="Yeshwa Perwaiz">
        </div>
        <div class="content">
          <h4>YESHWA PERWAIZ</h4>
          <p>Product Finder</p>
        </div>
      </div>

    </div>
  </div>
</section>


    <!-- End Team Area -->
     
     <!-- Start footer -->
 <?php
 include('footer.php');
 ?>
<!-- End footer -->
</body>


<!-- Mirrored from htmldemo.net/boighor/boighor/team.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 15 Jan 2026 09:50:14 GMT -->
</html>