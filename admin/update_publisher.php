<?php
include ('header.php');
?>

    <main class="flex-fill">
        <div class="container">
        <h1 class="mb-3">Update Publisher</h1>

        <form action="" method="post" enctype="multipart/form-data">
            <?php
            if(isset($_GET['upd'])){ // check karta ha ka upd variable set ha ya nahi
                $id = $_GET['upd']; // get karta ha id ko url sy
                $q = mysqli_query($con , "SELECT * FROM publisher WHERE id = $id"); // select karta ha category jiska id url sy mila ha  
                $row = mysqli_fetch_array($q); // fetch karta ha data ko array ki form me 
            }
            ?>
            
            <div class="form-group">
              <label>Category Name</label>
              <input type="text" name="name" class="form-control" value="<?php echo $row[1]; ?>">
            </div>

            <div class="form-group">
              <label>Description</label>
              <input type="text" name="des" class="form-control" value="<?php echo $row[2]; ?>">
            </div>

            <div class="form-group">
              <label>Old Image:</label><br>
              <img src="images/<?php echo $row[3]; ?>" style="width:100px;height:100px;border-radius:5px;">
            </div>

            <div class="form-group">
              <label>Upload New Image</label>
              <input type="file" name="img" class="form-control">
            </div>

            <input type="submit" value="Update" name="b" class="btn btn-info">
        </form>
    </div>


<?php 

if(isset($_POST['b'])){

    $name = $_POST['name'];
    $des = $_POST['des'];
    if($_FILES['img']['name'] != ""){ // check karta ha ka new image upload hui hai ya user na old image hi rakhi ha
        
        $img = $_FILES['img']['name']; // image ka orignal name
        $tmp = $_FILES['img']['tmp_name']; // image ka temporary name

        move_uploaded_file($tmp, "img/$img"); // move karta ha image ko temporary location sy destination location par
        $update = "UPDATE `publisher` SET `publisher_name`='$name',`publisher_description`='$des',`publisher_image`='$img' WHERE id = $id";

    } else {
        $update = "UPDATE `publisher` SET `publisher_name`='$name',`publisher_description`='$des' WHERE id = $id"; 
    }

    $query = mysqli_query($con, $update);

    if($query){
        echo '<script>
            window.location.href="view_publisher.php";
        </script>';
    }
}
?>

    </main>

    <?php
    include ('footer.php');
    ?>