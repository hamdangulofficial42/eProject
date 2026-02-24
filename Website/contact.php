<!-- Start nav -->
 <?php
 include('nav.php');
 use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
//Load Composer's autoloader
require 'vendor/autoload.php';

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);
$mail->SMTPDebug = 3;
$mail->Debugoutput = 'error_log';
// mailer code
 ?>
<!-- End nav -->
 
    <!-- Start breadcrumb area -->
    <div class="ht__breadcrumb__area bg-image--5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcrumb__inner text-center">
                        <h2 class="breadcrumb-title">Contact Us</h2>
                        <nav class="breadcrumb-content">
                            <a class="breadcrumb_item" href="index.php">Home</a>
                            <span class="brd-separator">/</span>
                            <span class="breadcrumb_item active">Contact Us</span>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End breadcrumb area -->
    <!-- Start Contact Area -->
    <section class="wn_contact_area bg--white pt--80 pb--80">
       <div class="container">
            <div class="contact-container">
    <h2 class="title__be--2">Contact <span class="color--theme">Us </span></h2>
    <p>Have a question or need support? Get in touch with us.</p>

<form action="" method="post"> <div class="form-group">
        <label>Your Name</label>
        <input type="text" name="name" placeholder="Enter your name" required>
    </div>

    <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" placeholder="Enter your email" required>
    </div>

    <div class="form-group">
        <label>Message</label>
        <textarea name="message" placeholder="Write your message here..." required></textarea>
    </div>

    <button type="submit" name="submit_contact" class="btn">Send Message</button>
</form>
</div>

<style>
     body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .contact-container {
            max-width: 600px;
            margin: 60px auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        .contact-container h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        .contact-container p {
            text-align: center;
            color: #555;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .form-group textarea {
            resize: none;
            height: 120px;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background-color: #c67a34;
            color: #fff;
            border: none;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #b15300;
        }
</style>
        </div>
    </section>
    <!-- End Contact Area -->

    <section class="our-rating-area ptb--100 bg__white">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section__title text-center mb--50">
                    <h2 class="title__line" style="font-size: 32px; font-weight: 700">Customer <span style="color: #D27D56;">Feedback</span></h2>
                    <p>Read what our readers have to say about their journey through this book.</p>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="rating__card">
                    <div class="rating__img">
                        <img src="https://i.pravatar.cc/100?u=c" alt="User Image">
                    </div>
                    <div class="rating__content">
                        <div class="rating__icon">
                            ★★★★☆
                        </div>
                        <p>" I've made this year. Not only did I learn new skills, but the step-by-step approach helped me launch my own ebook too. Thank you for this amazing resource!Real Stories from Readers Who Turned Knowledge into Action."</p>
                        <h4>Zoya Aslam</h4>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="rating__card">
                    <div class="rating__img">
                        <img src="https://i.pravatar.cc/100?u=b" alt="User Image">
                    </div>
                    <div class="rating__content">
                        <div class="rating__icon">
                            ★★★★★
                        </div>
                        <p>"I was looking for a clear guide, and this ebook delivered exactly that. Complex topics are explained in such a simple way that even a beginner can master them quickly. Highly recommended!"</p>
                        <h4>Sameer Ali</h4>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="rating__card">
                    <div class="rating__img">
                        <img src="https://i.pravatar.cc/100?u=a" alt="User Image">
                    </div>
                    <div class="rating__content">
                        <div class="rating__icon">
                            ★★★★★
                        </div>
                        <p>"This ebook is a game-changer! The practical tips and real-world examples made it easy for me to apply what I learned. I've seen a significant improvement in my skills and confidence since reading it."</p>
                        <h4>Ali Khan</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .ptb--100 { padding: 100px 0; }
    .mb--50 { margin-bottom: 50px; }
    
    .rating__card {
        background: #f4f4f4;
        padding: 40px 30px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
        border: 1px solid #f0f0f0;
        transition: all 0.3s ease-in-out;
        margin-bottom: 30px;
    }

    /* Hover Effect */
    .rating__card:hover {
        transform: translateY(-10px);
        border-color: #ce7852; /* Theme Color */
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    .rating__img img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        margin-bottom: 20px;
        border: 3px solid #f5f5f5;
        transition: 0.3s;
    }

    .rating__card:hover .rating__img img {
        border-color: #ce7852;
    }

    .rating__icon {
        color: #ffb400;
        font-size: 18px;
        margin-bottom: 15px;
    }

    .rating__content p {
        font-style: italic;
        color: #666;
        line-height: 26px;
        margin-bottom: 20px;
    }

    .rating__content h4 {
        font-size: 18px;
        font-weight: 600;
        color: #222;
    }

    .title__line {
        position: relative;
        padding-bottom: 15px;
        color: #000000;
    }

    .title__line::after {
        content: "";
        position: absolute;
        width: 60px;
        height: 2px;
        background: #ce7852;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
    }
</style>

     <!-- Start footer -->
 <?php
 include('footer.php');
 if(isset($_POST['submit_contact'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    
     try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'muhammadaunny463@gmail.com';                     //SMTP username
    $mail->Password   = 'ctyp tujk decq hcrg';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    // Recipients
    $mail->setFrom('muhammadaunny463@gmail.com');
    $mail->addAddress($email); // Recipient email

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'E-Books Contact-Us';
    $mail->Body    = "
      <html>
      <head>
      <meta charset='UTF-8'>
      <meta n  ame='viewport' content='width=device-width, initial-scale=1.0'>
      </head>
      <body>
      <p><strong>Name:</strong> $name</p>
      <p><strong>Email:</strong> $email</p>
      <p><strong>Message:</strong> $message</p>
      </body>
      </html>
      ";

    // Send email
    $mail->send();
    echo '<script>alert("Email sent successfully.");</script>';
  } catch (Exception $e) {
    echo "<script>alert('Email could not be sent. Mailer Error: {$mail->ErrorInfo}');</script>";
  }
}
 ?>
<!-- End footer -->