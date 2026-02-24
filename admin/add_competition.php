<?php
include ('header.php');
?>
       <!-- Add Publisher -->

 <main class="flex-fill">
        <div class="container">
            <h2 class="mb-3">Add Competition</h2>

            <form action="" method ="post" enctype="multipart/form-data"> 
                        
                        <div class="form-group">

                          <label for="" class="mt-2">Competition Name</label>
                          <input type="text" name="c_name" id="" class="form-control" placeholder="" aria-describedby="helpId">

                          <label for="" class="mt-2">Competition Description</label>
                          <input type="textarea" name="c_des" id="" class="form-control" placeholder="" aria-describedby="helpId">

                          <label for="" class="mt-2">Competition Image</label>
                          <input type="file" name="c_img" id="" class="form-control" placeholder="" aria-describedby="helpId">

                          <label for="" class="mt-2">Prize</label>
                          <input type="text" name="c_prize" id="" class="form-control" placeholder="" aria-describedby="helpId">

                          <label for="" class="mt-2">Start Time</label>
                          <input type="datetime-local" name="c_stime" id="" class="form-control" placeholder="" aria-describedby="helpId">

                          <label for="" class="mt-2">End Time</label>
                          <input type="datetime-local" name="c_etime" id="" class="form-control" placeholder="" aria-describedby="helpId">

                        </div>
                          <button type="submit" name= "addcom" class="btn btn-info">Submit</button>
                    </form>

             <?php
                    if(isset($_POST['addcom'])){

    $c_name   = $_POST['c_name'];
    $c_des    = $_POST['c_des'];
    $c_img    = $_FILES['c_img']['name'];
    $temp_name= $_FILES['c_img']['tmp_name'];
    $prize    = $_POST['c_prize'];
    $c_stime  = $_POST['c_stime'];
    $c_etime  = $_POST['c_etime'];

    date_default_timezone_set('Asia/Karachi');
    $current_time = date('Y-m-d H:i:s');

    if($current_time < $c_stime){
        $status = 'Upcoming';
    }
    elseif($current_time >= $c_stime && $current_time <= $c_etime){
        $status = 'Active';
    }
    else{
        $status = 'Ended';
    }

    $destination = 'images/'.$c_img;
    $extension = pathinfo($c_img, PATHINFO_EXTENSION);

    if(in_array($extension, ['png','jpg','jpeg'])){
        if(move_uploaded_file($temp_name, $destination)){

            mysqli_query($con, "INSERT INTO `competition`(`c_name`, `c_description`, `c_img`, `first_prize`, `start_time`, `end_time`, `Status`) VALUES ('$c_name','$c_des','$c_img','$prize','$c_stime','$c_etime','$status')");

            echo "<script>
                alert('Competition added successfully');
                window.location.href='view_competition.php';
            </script>";
        }
    }
}

?>
        </div>


 </main>

    <?php include ('footer.php'); ?>