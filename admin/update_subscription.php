<?php
include ('header.php');
?>

<main class="flex-fill">
    <div class="container">
        <h2 class="mb-3">Update Subscription</h2>
                    <form action="" method ="post" enctype="multipart/form-data"> 

                         <?php  
                        if(isset($_GET['edit'])){
                            $id=$_GET['edit'];
                            $row=mysqli_query($con,"select * from subscription where s_id=$id");
                           $col= mysqli_fetch_array($row);
                        }
                        ?>

                        <div class="form-group">

                          <label for="">Subscription Name</label>
                          <input type="text" name="sname" id="" class="form-control"
                          value="<?php echo $col[1]?>" placeholder="" aria-describedby="helpId">
                          <br>

                          <label for="">Subscription Description</label>
                          <input type="textarea" name="sdescription" id="" class="form-control"
                          value="<?php echo $col[2]?>" placeholder="" aria-describedby="helpId">
                          <br>

                          <label for="">Subscription Price</label>
                          <input type="text" name="sprice" id="" class="form-control"
                          value="<?php echo $col[3]?>" placeholder="" aria-describedby="helpId">
                        
                        </div>
                          <input type="submit" value="update" name= "addsub" class="btn btn-info">
                    </form>

                    <?php

                     if(isset($_POST['addsub'])){
                     $sname = $_POST['sname'];
                     $sdescription = $_POST['sdescription'];
                     $sprice = $_POST['sprice'];
                            $result = mysqli_query($con , "UPDATE `subscription` SET `s_name`='$sname',`s_desc`='$sdescription',`s_price`='$sprice' WHERE s_id='$id'");
                        if($result){
                             echo "<script>
                             alert('Subscription Updated successfully');
                             window.location.href='view_subscription.php';
                             </script>";
                 
                         }
                        else{
                             echo "<script>
                             alert('Failed to update subscription');
                             </script>";
                         }
                        }
                        
                    ?>

                </div>


</main>
<?php
include ('footer.php');
?>