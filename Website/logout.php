<?php
session_start();
session_destroy();
unset($_SESSION['fname']);
	echo"<script>alert('Success')
    
    location.assign('index.php')</script>";
    ?>