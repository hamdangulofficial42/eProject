<?php
include ('header.php');
?>
       <!-- Add Publisher -->

 <main class="flex-fill">
        <div class="container">
            <h1 class="mb-3">Add Publisher</h1>
                    <form action="" method ="post" enctype="multipart/form-data"> 
                        
                        <div class="form-group">
                          <label for="" class="mt-2">Publisher Name</label>
                          <input type="text" name="c_name" id="" class="form-control" placeholder="" aria-describedby="helpId">
                          <label for="" class="mt-2">Publisher Description</label>
                          <input type="text" name="c_des" id="" class="form-control" placeholder="" aria-describedby="helpId">
                          <label for="" class="mt-2">Publisher Image</label>
                          <input type="file" name="c_img" id="" class="form-control" placeholder="" aria-describedby="helpId">
                        </div>
                          <button type="submit" name= "addpub" class="btn btn-info">Submit</button>
                    </form>
                </div>

                <?php
                if(isset($_POST['addpub'])){
                    $c_name = $_POST['c_name'];
                    $c_des = $_POST['c_des'];
                    $c_img = $_FILES['c_img']['name'];  // ['name'] img ka orignal name dyga
                    $temp_name = $_FILES['c_img']['tmp_name']; // ['tmp_name'] img ka temporary name dyga
                    $destination = 'images/'.$c_img; // folder jha img save krni ha
                    $extension = pathinfo($c_img, PATHINFO_EXTENSION); // img ki extension nikalny k liye

                    if($extension == 'webp' || $extension == 'jpeg' || $extension == 'jpg'){ // extension check krny k liye

                        if(move_uploaded_file($temp_name, $destination)){ // img ko temporary location sy destination location par moive karny ka liy}
                            mysqli_query($con , "INSERT INTO `publisher`(`publisher_name`, `publisher_description`, `publisher_image`) VALUES ('$c_name','$c_des','$c_img')");
                            echo "<script>alert('Publisher added successfully'); window.location.href='view_publisher.php';</script>";
                    }
                    else{
                        echo"<script>alert('Error')</script>";
                    }
                }
                    else{
                        echo"<script>alert('Extension does not match')</script>";
                    }
                }
                ?>
                </main>

<?php
include ('footer.php');
?>