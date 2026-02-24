<?php
include ('header.php');
?>
<main class="flex-fill">


    <div class="container">
        <h2 class="mb-3">Update Product</h2>
                    <form action="" method ="post" enctype="multipart/form-data"> 
                        <?php  
                        
                        if(isset($_GET['edit'])){
                            $id=$_GET['edit'];
                            $row=mysqli_query($con,"select * from books where id=$id");
                           $col= mysqli_fetch_array($row);
                        }
                        ?>

                        <div class="form-group">

                          <label for="">Product Name</label>
                          <input type="text" name="bname" id="" class="form-control" placeholder="" value="<?php echo $col[1]?>" aria-describedby="helpId">

                          <label for="">Quantity</label>
                          <input type="text" name="qty" id="" class="form-control" placeholder="" value="<?php echo $col[2]?>"aria-describedby="helpId">

                          <label for="">Price</label>
                          <input type="text" name="price" id="" class="form-control" placeholder="" value="<?php echo $col[3]?>"aria-describedby="helpId">
                          <br>
                          
                          <select name="publisher" id="">
                            <option value="">chose any category</option>
                            
                            <?php
                            $q = mysqli_query($con,'SELECT * from publisher');
                            while ($row = mysqli_fetch_array($q)) {
                            ?>
                            <option value="<?php echo $row['0']; ?>"><?php echo $row['1']; ?></option>
                            <?php 
                            }
                            ?>
                          </select>
                          <br>
                          <br>

                          <div class="form-group">
                          <label>Old Image:</label><br>
                          <img src="images/<?php echo $col[4]; ?>" style="width:100px;height:100px;border-radius:5px;">
                          </div>

                          <label for="">Product Image</label>
                          <input type="file" name="image" id="" class="form-control" placeholder="" aria-describedby="helpId">

                        </div>
                          <button type="submit" name= "updatebook" class="btn btn-info">Submit</button>
                    </form>
                    <?php 
                    if(isset($_POST['updatebook'])){
                     $bname = $_POST['bname'];
                     $qty = $_POST['qty'];
                     $price = $_POST['price'];
                     $pub = $_POST['publisher'];
                 
                     $image = $_FILES['image']['name'];
                     $ptmpname = $_FILES['image']['tmp_name'];
                     $destination = 'images/'.$image;
                     $extension = pathinfo($image, PATHINFO_EXTENSION);
                 
                     if($extension == 'webp' || $extension == 'jpeg' || $extension == 'jpg'){
                 
                         if(move_uploaded_file($ptmpname, $destination)){
                 
                             mysqli_query($con , "UPDATE `books` SET `book_name`='$bname',`quantity`='$qty',`price`='$price',`image`='$image',`publisher_id`='$pub' WHERE id=$id");
                 
                             echo "<script>
                             alert('Product updated successfully');
                             window.location.href='view_books.php';
                             </script>";
                 
                         } else {
                             echo "<script>alert('Error moving image')</script>";
                         }
                 
                     } else {
                         echo "<script>alert('Extension does not match')</script>";
                     }
                 }
?>
                    
                </div>

</main>

<?php
include ('footer.php');
?>