<?php
include ('header.php');
?>
       <!-- Add Publisher -->

 <main class="flex-fill">
        <div class="container">
            <h1 class="mb-3">Update Competition</h1>

            <form action="" method ="post" enctype="multipart/form-data"> 
                <?php
            if(isset($_GET['updc'])){ 
                $id = $_GET['updc']; 
                $q = mysqli_query($con , "SELECT * FROM competition WHERE id = $id");
                $row = mysqli_fetch_array($q); 
            }
            ?>
            
                        <div class="form-group">

                          <label for="" class="mt-2">Competition Name</label>
                          <input type="text" name="c_name" id="" class="form-control" placeholder=""
                          value="<?php echo $row[1]; ?>" aria-describedby="helpId">

                          <label for="" class="mt-2">Competition Description</label>
                          <input type="textarea" name="c_des" id="" class="form-control" placeholder=""
                          value="<?php echo $row[2]; ?>" aria-describedby="helpId">

                          <div class="form-group">
                          <label for="" class="mt-2">Old Image</label><br>
                          <img src="img/<?php echo $row[3]; ?>" style="width:100px;height:100px;border-radius:5px;">
                          </div>

                          <div class="form-group">
                          <label for="" class="mt-2">Upload New Image</label>
                          <input type="file" name="c_img" id="" class="form-control" placeholder="" aria-describedby="helpId">
                          </div>

                          <label for="" class="mt-2">Prize</label>
                          <input type="text" name="c_prize" id="" class="form-control" 
                          value="<?php echo $row[4]; ?>" placeholder="" aria-describedby="helpId">

                          <label for="" class="mt-2">Start Time</label>
                          <input type="datetime-local" name="c_stime" id=""
                          value="<?php echo $row[5]; ?>" class="form-control" placeholder="" aria-describedby="helpId">

                          <label for="" class="mt-2">End Time</label>
                          <input type="datetime-local" name="c_etime" id=""
                          value="<?php echo $row[6]; ?>" class="form-control" placeholder="" aria-describedby="helpId">
                          

                        </div>
                          <button type="submit" name= "addcom" class="btn btn-info">Update</button>
                    </form>

    <?php                
            if(isset($_POST['addcom'])){
            
                $name   = $_POST['c_name'];
                $des    = $_POST['c_des'];
                $prize  = $_POST['c_prize'];
                $stime  = $_POST['c_stime'];
                $etime  = $_POST['c_etime'];
            
                date_default_timezone_set('Asia/Karachi');
                $now = date('Y-m-d H:i:s');
            
                if($now < $stime){
                    $status = 'Upcoming';
                } elseif($now >= $stime && $now <= $etime){
                    $status = 'Active';
                } else {
                    $status = 'Ended';
                }
            
                if($_FILES['c_img']['name'] != ""){
                    $img = $_FILES['c_img']['name'];
                    $tmp = $_FILES['c_img']['tmp_name'];
                    move_uploaded_file($tmp, "img/$img");
            
                    $update = "
                    UPDATE competition SET
                    c_name='$name',
                    c_description='$des',
                    c_img='$img',
                    first_prize='$prize',
                    start_time='$stime',
                    end_time='$etime',
                    status='$status'
                    WHERE id=$id
                    ";
                } else {
                    $update = "
                    UPDATE competition SET
                    c_name='$name',
                    c_description='$des',
                    first_prize='$prize',
                    start_time='$stime',
                    end_time='$etime',
                    status='$status'
                    WHERE id=$id
                    ";
                }
            
                mysqli_query($con, $update);
                echo "<script>window.location.href='view_competition.php'</script>";
            }
            ?>

        </div>


 </main>

    <?php include ('footer.php'); ?>