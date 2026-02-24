<?php

 include('nav.php');
 ?>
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

        if (result.isConfirmed) {
            location.href="subscription.php"; 
        }
    });
}
    
 </script>
 
<div class="ht__breadcrumb__area bg-image--5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb__inner text-center">
                        <h2 class="breadcrumb-title">Subscription</h2>
                        <nav class="breadcrumb-content">
                            <a class="breadcrumb_item" href="index.php">Home</a>
                            <span class="brd-separator">/</span>
                            <span class="breadcrumb_item active">Subscription</span>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
               <li>Access to Full Ebook</li>
<li>24/7 Priority Reader Support</li>
<li>Personal Reading Dashboard</li>
<li>Offline Download & Lifetime Access</li>
<li>Secure Digital Rights Management</li>
            </ul>

            <?php 
            if(isset($_SESSION['fname']) || isset($_SESSION['plan'])){
                    if($_SESSION['plan']==$row[0]){
                        ?>
                <button class="sub-btn">Already Subscribed</button>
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
           $email= $_SESSION['email'];
            $updatePlan=mysqli_query($con, "UPDATE regwebsite set plans_id='$plan_id' where email='$email'");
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

<?php include('footer.php'); ?>