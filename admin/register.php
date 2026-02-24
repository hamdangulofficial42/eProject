<?php
include('connection.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register User</title>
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
            max-width:520px;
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
        <h4 class="mb-0">Register User</h4>
    </div>

    <div class="card-body px-4 py-4">
        <form method="post">

            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter email address" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="pass" class="form-control" placeholder="Create password" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Role</label>
                <input type="text" name="role" class="form-control" placeholder="Admin / User" required>
            </div>

            <div class="d-grid">
                <input type="submit" value="Register" name="add" class="btn btn-primary">
            </div>
            
        <?php
        if(isset($_POST['add'])){
            $name  = $_POST['name'];
            $email = $_POST['email'];
            $pass  = $_POST['pass'];
            $role  = $_POST['role'];

            $res = mysqli_query($con,
                "INSERT INTO `register`(`name`, `email`, `pass`, `role`) VALUES ('$name','$email','$pass','$role')"
            );

            if($res){
                echo "<script>
                    alert('Registered successfully!');
                    window.location.href='login.php';
                </script>";
            }
        }
        ?>

        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
