<?php
session_start();
// session_destroy();
include('connection.php');

if(isset($_POST['add_to_cart'])){
    if(isset($_SESSION['cart'])){
        $count = count($_SESSION['cart']);
        $_SESSION['cart'][$count] = array("ufname"=>$_POST['fname'],"ulname"=>$_POST['lname']
    ,"uemail"=>$_POST['email'],"uphone"=>$_POST['phone']
        ,"ulocation"=>$_POST['location'],"quantity"=>$_POST['quantity'],"book_name"=>$_POST['book_name'],
        "book_image"=>$_POST['book_image'],"price"=>$_POST['price'],"shipping_charges"=>$_POST['shipping_charges'],"book_type"=>$_POST['book_type']);
        echo "<script>alert('Book added to cart');</script>";
        echo "<script>window.location.href='book.php';</script>";

    }
    else{
        $_SESSION['cart'][0] = array("ufname"=>$_POST['fname'],"ulname"=>$_POST['lname']
    ,"uemail"=>$_POST['email'],"uphone"=>$_POST['phone']
        ,"ulocation"=>$_POST['location'],"quantity"=>$_POST['quantity'],"book_name"=>$_POST['book_name'],"book_image"=>$_POST['book_image'],"price"=>$_POST['price'],"shipping_charges"=>$_POST['shipping_charges'],"book_type"=>$_POST['book_type']);
        echo "<script>alert('Book added to cart');</script>";
        echo "<script>window.location.href='book.php';</script>";
       
    }
}

?>


