<?php
session_start();
include('connection.php');

if(isset($_SESSION['name'])){
    echo "<script>window.location.href='index.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            min-height:100vh;
            background:url('login.jpg') no-repeat center/cover;
            display:flex;
            align-items:center;
            justify-content:center;
            font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card{
            width:100%;
            max-width:480px;
            border:none;
            border-radius:16px;
            box-shadow:0 15px 40px rgba(0,0,0,.25);
        }
        .card-header{
            background:#00498D;
            color:#fff;
            text-align:center;
            padding:18px;
            border-radius:16px 16px 0 0;
        }
        .form-control{
            border-radius:10px;
        }
        .btn-primary{
            border-radius:10px;
            padding:10px;
            font-weight:600;
        }
    </style>
</head>
<body>

<div class="card">
    <div class="card-header">
        <h4 class="mb-0">Login</h4>
    </div>

    <div class="card-body px-4 py-4">
        <form method="post">

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter email" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="pass" class="form-control" placeholder="Enter password" required>
            </div>

            <div class="d-grid">
                <button type="submit" name="login" class="btn btn-primary">
                    Login
                </button>
            </div>

        </form>

        <?php
        if(isset($_POST['login'])){
            $email = $_POST['email'];
            $pass  = $_POST['pass'];

            $query = mysqli_query($con,
                "SELECT * FROM register WHERE email='$email' AND pass='$pass'"
            );

            if(mysqli_num_rows($query) > 0){
                $row = mysqli_fetch_assoc($query);
                $_SESSION['name'] = $row['name'];
                $_SESSION['role'] = $row['role'];

                echo "<script>
                    alert('Login successful!');
                    window.location.href='index.php';
                </script>";
            } else {
                echo "<script>alert('Invalid email or password');</script>";
            }
        }
        ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
