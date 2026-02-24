<?php
include ('header.php');
?>

<main class="flex-fill">
    <div class="container">
        <h2 class="mb-3">Add Subscription</h2>
                    <form action="" method ="post" enctype="multipart/form-data"> 
                        

                        <div class="form-group">

                          <label for="">Subscription Name</label>
                          <input type="text" name="sname" id="" class="form-control" placeholder="" aria-describedby="helpId">
                          <br>

                          <label for="">Subscription Description</label>
                          <input type="textarea" name="sdescription" id="" class="form-control" placeholder="" aria-describedby="helpId">
                          <br>

                          <label for="">Subscription Price</label>
                          <input type="text" name="sprice" id="" class="form-control" placeholder="" aria-describedby="helpId">
                        
                        </div>
                          <input type="submit" value="submit" name= "addsub" class="btn btn-info">
                    </form>

                    <?php

                     if(isset($_POST['addsub'])){
                     $sname = $_POST['sname'];
                     $sdescription = $_POST['sdescription'];
                     $sprice = $_POST['sprice'];
                            $result = mysqli_query($con , "INSERT INTO `subscription`(`s_name`, `s_desc`, `s_price`) VALUES ('$sname','$sdescription','$sprice')");
                        if($result){
                             echo "<script>
                             alert('Subscription added successfully');
                             window.location.href='view_subscription.php';
                             </script>";
                 
                         }
                        else{
                             echo "<script>
                             alert('Failed to add subscription');
                             </script>";
                         }
                        }
                        
                    ?>

                </div>


</main>
<?php
include ('footer.php');
?>