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
                        <h2 class="breadcrumb-title">Shopping Cart</h2>
                        <nav class="breadcrumb-content">
                            <a class="breadcrumb_item" href="book.php">Book</a>
                            <span class="brd-separator">/</span>
                            <span class="breadcrumb_item active">Shopping Cart</span>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End breadcrumb area -->

    <!-- cart-main-area start -->
    <div class="cart-main-area section-padding--lg bg--white">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-sm-12 ol-lg-12">
                    <form action="#">
                        <div class="table-content wnro__table table-responsive">
                            <table>
                                <thead>
                                <tr class="title-top">
                                    <th class="product-thumbnail">First Name</th>
                                    <th class="product-name">Last Name</th>
                                    <th class="product-price">Email</th>
                                    <th class="product-quantity">Number</th>
                                    <th class="product-subtotal">Location</th>
                                    <th class="product-subtotal">Quantity</th>
                                    <th class="product-subtotal">Book Name</th>
                                    <th class="product-subtotal">Book Image</th>
                                    <th class="product-subtotal">Price</th>
                                    <th class="product-subtotal">Action</th>
                                    
                                </tr>
                                </thead>
                                <tbody>
                        <?php
                        
                        if(isset($_SESSION['cart'])){
                            foreach($_SESSION['cart'] as $c)
                            {
                                ?>
                                <tr>
                                    <td class="product-thumbnail"><?php echo $c['ufname']; ?></td>
                                    <td class="product-name"><?php echo $c['ulname']; ?></td>
                                    <td class="product-price"><?php echo $c['uemail']; ?></td>
                                    <td class="product-price"><?php echo $c['uphone']; ?></td>
                                    <td class="product-quantity"><?php echo $c['ulocation']; ?></td>
                                    <td class="product-subtotal"><?php echo $c['quantity']; ?></td>
                                    <td class="product-subtotal"><?php echo $c['book_name']; ?></td>
                                    <td class="product-subtotal"><img src="../admin/images/<?php echo $c['book_image']; ?>" width="80" height="100"/></td>
                                    <td class="product-subtotal">RS: <?php echo $c['price']; ?></td>
                                    <td class="product-subtotal">
                                    <form method="POST" action="query.php" style="display:inline;">
                                        <input type="hidden" name="delete_name" value="<?php echo $c['ufname']; ?>">
                                        <button type="submit" name="deletefile" class="btn btn-danger btn-sm">Remove</button>
                                    </form>
                                    </td>
                                </tr>
                                <?php
                            }
                        }
                            ?>
                                </tbody>
                            </table>
                        </div>
                    </form>
                 
                </div>
            </div>
         <div class="row mt-5 justify-content-center">
    <div class="col-lg-5 col-md-7 col-sm-10 mx-auto border rounded shadow-sm p-4 bg-white">
        
        <div class="cartbox__total__area">
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted fw-bold">Cart total</span>
                <span class="text-dark fw-bold">RS <?php echo $total; ?></span>
            </div>
            
            <div class="d-flex justify-content-between mb-3">
                <span class="text-muted fw-bold">Shipping Charges</span>
                <span class="text-dark fw-bold">RS 500</span>
            </div>

            <hr class="my-3">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <span class="h5 fw-bolder mb-0">Grand Total</span>
                <span class="h4 fw-bolder mb-0" style="color: #D27D56;">RS <?php echo $t=$total + 500; ?></span>
            </div>

            <div class="d-grid">
                <a href="?checkout"

                   class="btn btn-lg text-white fw-bold shadow-sm rounded-pill py-3" 
                   style="background-color: #D27D56; transition: 0.3s;"
                   onmouseover="this.style.backgroundColor='#b56643'; this.style.transform='translateY(-2px)'"
                   onmouseout="this.style.backgroundColor='#D27D56'; this.style.transform='translateY(0)'" name="submit">
                    PROCEED
    </a>
            </div>
        </div>
        <?php if(isset($_GET['checkout'])){ 
            $allbooks = "";
            $uemail = "";
            foreach($_SESSION['cart'] as $k => $v){
                $ufname = $v['ufname'];
                $ulname = $v['ulname'];
                $uemail = $v['uemail'];
                $uphone = $v['uphone'];
                $ulocation = $v['ulocation'];
                $book_name = $v['book_name'];
                $book_image = $v['book_image'];
               
                $book_type = $v['book_type'];
                $quantity = $v['quantity'];
                $allbooks .= $book_name . " ( " . $quantity . " ), ";
                $price = $v['price'];
                       
                // Insert into orders table
                mysqli_query($con, "INSERT INTO `orders`(`fname`, `lname`, `email`, `phone`, `location`, `bookname`, `book_image`, `total amount`, `booktype`, `quantity`) VALUES ('$ufname','$ulname','$uemail','$uphone','$ulocation','$book_name','$book_image','$t','$book_type','$quantity')");
                echo "<script>alert('Order placed successfully!'); location.assign('index.php');</script>";
                unset($_SESSION['cart']);
            }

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
    $mail->addAddress($uemail); // Recipient email

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'E-Books Order Confirmation';
    $mail->Body    = "
      <html>
      <head>
      <meta charset='UTF-8'>
      <meta n  ame='viewport' content='width=device-width, initial-scale=1.0'>
      </head>
      <body>
      <p><strong>Name:</strong> $ufname $ulname</p>
      <p><strong>Email:</strong> $uemail</p>
      <p><strong>Books:</strong> $allbooks</p>
      <p><strong>Total Amount:</strong> $t</p>     
      </body>
      </html>
      ";

    // Send email
    $mail->send();
    echo '<script>alert("Email sent successfully.");</script>';
  } catch (Exception $e) {
    echo "<script>alert('Email could not be sent. Mailer Error: {$mail->ErrorInfo}');</script>";
  }
        }?>
    

    </div>
</div>
        </div>
    </div>
    <?php
    if(isset($_POST['submit'])){
         $ufname   = $_POST['ufname'];
         $ulname   = $_POST['ulname'];
         $uemail    = $_POST['uemail'];
         $uphone    = $_POST['uphone'];
         $ulocation  = $_POST['ulocation'];           
         $quantity  = $_POST['quantity'];
         $book_name  = $_POST['book_name'];
         $book_image  = $_POST['book_image'];
         $price  = $_POST['price'];
         mysqli_query($con,"INSERT INTO `orders`(`fname`, `lname`, `email`, `phone`, `location`, `bookname`, `book_image`, `total amount`, `booktype`, `quantity`) VALUES ('$ufname','$ulname','$uemail','$uphone','$ulocation','$book_name','$book_image','$price','$quantity')");
         echo "<script>alert('Order placed successfully!');</script>";

    }?>
    <!-- cart-main-area end -->

    
     <!-- Start footer -->
 <?php
 include('footer.php');
 ?>
<!-- End footer -->

</body>


</html>