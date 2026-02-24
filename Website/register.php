<?php 
include("connection.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Register Account</title>

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,600,700,800,900" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        body, html {
            height: 100%;
            
            margin: 0;
        }

        /* Background Image with Overlay */
        .bg-register-main {
            position: relative;
            background-image: url('images/books/xx.jpeg');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center; 
            justify-content: center;
        }

        .bg-register-main::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.5); 
            z-index: 1;
        }

        .container {
            position: relative;
            z-index: 2;
        }

        /* Card Width & Transparency */
        .card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            overflow: hidden;
        }

        /* Bold Inputs & Increased Height */
        .form-control-user {
            height: 55px !important;
            font-size: 16px !important;
            
            color: #000000 !important;
            padding: 0 25px !important;
        }

    

        /* Main Heading Bold */
        .h4 {
            font-weight: 900 !important;
            letter-spacing: 1px;
            color: #000000;
        }

        /* Button Customization */
        .btn-register-custom {
            background-color: #D27D56 !important;
            border-color: #D27D56 !important;
            color: white !important;
            transition: 0.4s;
            font-size: 18px !important;
            padding: 12px !important;
        }
        
        .btn-register-custom:hover {
            background-color: #b56643 !important;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .small {
            font-weight: 800;
        }
    </style>
</head>

<body class="bg-register-main">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-10 col-md-11">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4 text-uppercase">Create an Account!</h1>
                            </div>
                            
                            <form class="user" method="post">
                                <div class="form-group row">
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input type="text" class="form-control form-control-user" name="fname" 
                                            placeholder="First Name" required>
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="text" class="form-control form-control-user" name="lname" 
                                            placeholder="Last Name" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <input type="email" class="form-control form-control-user" name="Email" 
                                        placeholder="Email Address" required>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input type="password" class="form-control form-control-user" name="Passs" 
                                            placeholder="Password" required>
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="password" class="form-control form-control-user" 
                                            placeholder="Confirm Password" required>
                                    </div>
                                </div>
                                <input type="submit" value="REGISTER ACCOUNT" name="add" 
                                    class="btn btn-success btn-user btn-block fw-bold shadow">
                                <hr>
                                <a href="https://accounts.google.com/lifecycle/steps/signup/name?continue=https://myaccount.google.com/connections?utm_medium%3Din-product%26utm_source%3Dgoogle-account%26utm_campaign%3Dsign%2Bin%2Bwith%2Bgoogle%2Bmarketing%2Bwebsite&dsh=S2082927660:1769009390017920&flowEntry=SignUp&flowName=GlifWebSignIn&followup=https://myaccount.google.com/connections?utm_medium%3Din-product%26utm_source%3Dgoogle-account%26utm_campaign%3Dsign%2Bin%2Bwith%2Bgoogle%2Bmarketing%2Bwebsite&ifkv=AXbMIuDOexku6gMmm1uY-s-bZOT8uunCDT6a5HGz0bVAylWLrZSU0UihvK_orLA3EtpwuAJqrT-UzQ&osid=1&service=accountsettings&TL=APgKAcYSR88hNVF-Zc39SrupBZVN5ggFwwAKFnCSwRUioZR5Vl4Jgx7NSawOQP5-" class="btn btn-primary btn-user btn-block fw-bold">
                                  Register with Google
                                </a>
                            </form>
                            
                       <hr>
                            <div class="text-center mt-3">
                                <a class="small text-primary d-block mb-2" href="forgot-password.php" style="font-size: 15px;">
                                    Forgot Password?
                                </a>
                                <a class="small text-dark d-block" href="login.php" style="font-size: 15px;">
                                    Already have an account? Login!
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php 
    if(isset($_POST['add'])) {
        $fname = mysqli_real_escape_string($con, $_POST['fname']);
        $lname = mysqli_real_escape_string($con, $_POST['lname']);
        $email = mysqli_real_escape_string($con, $_POST['Email']);
        $pass  = mysqli_real_escape_string($con, $_POST['Passs']);

        $q = mysqli_query($con, "INSERT INTO `regwebsite`(`fname`, `lname`, `Email`, `Passs`) VALUES ('$fname','$lname','$email','$pass')");
        
        if($q){
            echo "<script>alert('Account Created Successfully');
            window.location.href='login.php';</script>";
        } else {
            echo "<script>alert('Error creating account');</script>";
        }
    }
    ?>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>