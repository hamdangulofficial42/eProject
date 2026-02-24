<?php 
// session_start();
include('nav.php');
 ?>

<div class="ht__breadcrumb__area bg-image--5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__inner text-center">
                    <h2 class="breadcrumb-title">Order Now</h2>
                    <nav class="breadcrumb-content">
                        <a class="breadcrumb_item" href="index.php">Home</a>
                        <span class="brd-separator">/</span>
                        <span class="breadcrumb_item active">Order Now</span>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .order-form-section {
        padding: 60px 0;
        background-color: #fcf6f3;
        display: flex;
        flex-direction: column;
        align-items: center;
        min-height: 80vh;
    }

    .main-order-heading {
        color: #000000;
        font-size: 42px;
        font-weight: 700;
        margin-bottom: 10px;
        text-align: center;
    }

    .order-subtext {
        text-align: center;
        color: #555;
        font-size: 18px;
        margin-bottom: 30px;
        max-width: 600px;
    }

    .order-container {
        background: #ffffff;
        padding: 50px;
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(210, 125, 86, 0.15);
        width: 95%;
        max-width: 700px;
        border-top: 10px solid #D27D56;
    }

    .order-container h2 {
        text-align: center;
        color: #D27D56;
        margin-bottom: 35px;
        font-size: 24px;
        font-weight: 700;
    }

    .form-row {
        display: flex;
        gap: 20px;
        margin-bottom: 20px;
    }

    .form-group {
        flex: 1;
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 10px;
        font-weight: 700;
        color: #333;
    }

    /* Input aur Select dono ka style aik jaisa */
    .form-group input, 
    .form-group select {
        width: 100%;
        padding: 14px 18px;
        border: 2px solid #f0f0f0;
        border-radius: 10px;
        box-sizing: border-box;
        font-size: 16px;
        transition: 0.3s;
        background-color: #fff;
        color: #444;
        height: 52px; /* Uniform height */
    }

    .form-group input:focus, 
    .form-group select:focus {
        border-color: #D27D56;
        outline: none;
        background-color: #fffaf8;
    }

    /* Dropdown ke arrow ka style (Optional) */
    .form-group select {
        appearance: none;
        background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%23D27D56%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22/%3E%3C/svg%3E');
        background-repeat: no-repeat;
        background-position: right 15px top 50%;
        background-size: 12px auto;
        cursor: pointer;
    }

    .order-btn {
        width: 100%;
        padding: 18px;
        background-color: #D27D56;
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 20px;
        font-weight: bold;
        text-transform: uppercase;
        cursor: pointer;
        transition: 0.4s;
        margin-top: 15px;
    }

    .order-btn:hover {
        background-color: #b56645;
        transform: translateY(-3px);
    }

    @media (max-width: 600px) {
        .form-row { flex-direction: column; gap: 0; }
    }
</style>

<section class="order-form-section">
    <h1 class="main-order-heading">GET <span style="color:#D27D56">BOOK</span></h1>
    <p class="order-subtext">Enter your information accurately so we can bring your favorite book right to your doorstep.</p>

    <div class="order-container">
        <h2>PLACED ORDER</h2>
        
        <form action="#" method="POST">
            <?php

            if(isset($_GET['bid'])){

               $bid=$_GET['bid'];
               $id=mysqli_query($con,"select * from books where id='$bid'");
               $row=mysqli_fetch_array($id);
            if(isset($_POST['add_to_cart'])){
                $fname = mysqli_real_escape_string($con, $_POST['fname']);
                $lname = mysqli_real_escape_string($con, $_POST['lname']);
                $email = mysqli_real_escape_string($con, $_POST['email']);
                $phone = mysqli_real_escape_string($con, $_POST['phone']);
                $location = mysqli_real_escape_string($con, $_POST['location']);
                $book_name = mysqli_real_escape_string($con, $_POST['book_name']);
                $book_type = mysqli_real_escape_string($con, $_POST['book_type']);
                $quantity = mysqli_real_escape_string($con, $_POST['quantity']);
                $price = mysqli_real_escape_string($con, $_POST['price']);
                $ship = mysqli_real_escape_string($con, $_POST['shipping_charges']);

                // $q = mysqli_query($con, "INSERT INTO `orders`(`fname`, `lname`, `email`, `phone`, `location`, `bookname`, `Price`, `Shipment`, `booktype`, `quantity`) VALUES ('$fname','$lname','$email','$phone','$location','$book_name','$price','$ship','$book_type','$quantity')");
                
                // if($q){
                //     echo "<script>alert('Order Placed Successfully'); location.assign('index.php');</script>";
                // }
            }
            }
            ?>

            <div class="form-row">
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" name="fname" value="<?php echo @$_SESSION['fname']?>" placeholder="First name" required>
                </div>
                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="lname" value="<?php echo @$_SESSION['lname']?>" placeholder="Last name" required>
                </div>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" value="<?php echo @$_SESSION['email']?>" placeholder="example@email.com" required>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="phone" placeholder="Phone number" required>
            </div>

            <div class="form-group">
                <label>Location</label>
                <input type="text" name="location" placeholder="Full address" required>
            </div>

            <div class="form-group">
                <label>Quantity</label>
                <input type="number" name="quantity" min="1" placeholder="Enter quantity" required>
            </div>

            <div class="form-group">
                <label>Book Name</label>
                <input type="text" name="book_name" value="<?php echo $row[1]?>" placeholder="Enter book title" required>
            </div>
            <div class="form-group">
                <label>Book image</label>
                <input type="text" name="book_image" value="<?php echo $row[4]?>" placeholder="Enter book title" required>
            </div>

            <div class="form-group">
                <label>Price</label>
                <input type="text" name="price" value="<?php echo $row[3]?>"  required>
            </div>
           
            <div class="form-group">
                <label>Shippment Charges</label>
                <input type="text" name="shipping_charges" value="500"  required>
            </div>

            <div class="form-group">
                <label>Book Type</label>
                <select name="book_type" required>
                    <option value="" disabled selected>Select Book Type (CD / PDF)</option>
                    <option value="CD">CD</option>
                    <option value="PDF">PDF</option>
                </select>
            </div>

            <button type="submit" name="add_to_cart" class="order-btn">ADD TO CART</button>
        </form>
    </div>
</section>

<?php include('footer.php'); ?>