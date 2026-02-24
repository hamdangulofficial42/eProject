<?php
include ('header.php');
?>
<main class="flex-fill">
    <div class="container">
        <h2 class="mb-3">Add Book</h2>
                    <form action="" method ="post" enctype="multipart/form-data"> 
                        

                        <div class="form-group">

                          <label for="">Book Name</label>
                          <input type="text" name="bname" id="" class="form-control" placeholder="" aria-describedby="helpId">

                          <label for="">Quantity</label>
                          <input type="text" name="qty" id="" class="form-control" placeholder="" aria-describedby="helpId">

                          <label for="">Price</label>
                          <input type="text" name="price" id="" class="form-control" placeholder="" aria-describedby="helpId">
                          <br>
                          
                          <select name="publisher" id="">
                            <option value="">Chose Publisher</option>
                            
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

                          <label for="">Book Image</label>
                          <input type="file" name="image" id="" class="form-control" placeholder="" aria-describedby="helpId">

                        </div>
                          <input type="submit" value="submit" name= "addbook" class="btn btn-info">
                    </form>

                    <?php

                     if(isset($_POST['addbook'])){
                     $bname = $_POST['bname'];
                     $qty = $_POST['qty'];
                     $price = $_POST['price'];
                     $publisher = $_POST['publisher'];
                 
                     $bimg = $_FILES['image']['name'];
                     $btmpname = $_FILES['image']['tmp_name'];
                     $destination = 'images/'.$bimg;
                     $extension = pathinfo($bimg, PATHINFO_EXTENSION);
                 
                     if($extension == 'webp' || $extension == 'jpeg' || $extension == 'jpg'){
                 
                         if(move_uploaded_file($btmpname, $destination)){
                 
                             mysqli_query($con , "INSERT INTO `books`(`id`, `book_name`, `quantity`, `price`, `image`, `publisher_id`) VALUES ('','$bname','$qty','$price','$bimg','$publisher')");
                 
                             echo "<script>
                             alert('Book added successfully');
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
include('footer.php');
?>