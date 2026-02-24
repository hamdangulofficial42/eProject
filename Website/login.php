<?php
session_start();
include('connection.php');
// Agar user pehle se login hai to index par bhej den
if(isset($_SESSION['fname'])){
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login</title>

    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,600,700,800,900" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        body, html {
            height: 100%;
            margin: 0;
        }

        /* Heading Style */
        .h4 {
            font-weight: 900 !important;
            letter-spacing: 1px;
            color: #000000 !important; /* Pure Black */
        }

        /* Background Image with Transparency */
        .bg-login-main {
            position: relative;
            background-image: url('images/books/ss.jpeg'); 
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center; 
            justify-content: center;
        }

        .bg-login-main::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0, 0, 0, 0.6); 
            z-index: 1;
        }

        .container {
            position: relative;
            z-index: 2;
        }

        .card {
            background: rgba(255, 255, 255, 0.95); /* Halka sa opacity mazeed barha di */
            border-radius: 15px;
        }

        /* Input Text ko Dark aur Bold karne ke liye */
        .form-control-user {
            color: #717171 !important; /* Dark Black Text */
          
            font-size: 16px !important;
        }

        /* Bold Inputs & Increased Height */
        .form-control-user {
            height: 55px !important;
            font-size: 16px !important;
            
            color: #000000 !important;
            padding: 0 25px !important;
        }

        /* Links ko Dark karne ke liye */
        .small {
            color: #000000 !important; /* Pure Black Links */
            font-weight: 800 !important;
        }

        /* Login Button */
        .btn-login-custom {
            background-color: #D27D56 !important;
            border-color: #D27D56 !important;
            color: white !important;
            font-size: 16px !important;
            padding: 10px !important;
        }
        
        .custom-control-label {
            color: #000000 !important; /* Remember me text dark */
            font-weight: 700;
        }
    </style>
    
</head>

<body class="bg-login-main">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-8">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 mb-4 text-uppercase">Welcome To E-Book</h1>
                            </div>
                            
                            <form class="user" method="post">
                                <div class="form-group">
                                    <input type="email" name="Email" class="form-control form-control-user shadow-sm"
                                        id="exampleInputEmail" placeholder="Enter Email Address..." required>
                                </div>
                                <div class="form-group">
                                    <input type="password" name="Passs" class="form-control form-control-user shadow-sm"
                                        id="exampleInputPassword"  placeholder="Password" required>
                                </div>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox small">
                                        <input type="checkbox" class="custom-control-input" id="customCheck">
                                        <label class="custom-control-label" for="customCheck">Remember Me</label>
                                    </div>
                                </div>
                                <input type="submit" value="LOGIN" name="login" class="btn btn-primary btn-user btn-block fw-bold shadow">
                            </form>

                <?php
if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($con, $_POST['Email']);
    $pass = mysqli_real_escape_string($con, $_POST['Passs']);

    $login_query = mysqli_query($con, "SELECT * from regwebsite where Email = '$email' AND Passs = '$pass'");
    $r = mysqli_num_rows($login_query);
    $c = mysqli_fetch_array($login_query);

    if($r > 0){
        $_SESSION['fname'] = $c[1];
        $_SESSION['lname'] = $c[2];
        $_SESSION['email'] = $c[3];
        $_SESSION['plan'] = $c[5];
        
        // --- REDIRECTION LOGIC START ---
        if(isset($_GET['return'])){
            $url = $_GET['return'];
            echo "<script>
                alert('Login successfully');
                window.location.href='$url';
            </script>";
        } else {
            echo "<script>
                alert('Login successfully');
                window.location.href='index.php';
            </script>";
        }
        // --- REDIRECTION LOGIC END ---
        
    } else {
        echo "<div class='alert alert-danger mt-3 small text-center fw-bold'>Invalid Email or Password</div>";
    }
}
?>

                            <hr>
                            <div class="text-center mt-3">
                                <div class="mb-2">
                                    <a class="small" href="forgot-password.php">Forgot Password?</a>
                                </div>
                                <div class="d-grid">
        <a href="register.php" class="btn btn-success btn-user btn-block fw-bold shadow-sm" 
           style="border-width: 2px; font-size: 14px; letter-spacing: 0.5px;">
            CREATE AN ACCOUNT
        </a>
    </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
 
</body>
</html>