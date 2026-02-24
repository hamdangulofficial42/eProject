<?php
include ('header.php');
?>
<main class="flex-fill">
    <div class="container">
        <h2 class="mb-3">View Books</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>id</th>
                    <th>name</th>
                    <th>quantity</th>
                    <th>price</th>
                    <th>publisher-id</th>
                    <th>image</th>
                    <th>action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
               $q= mysqli_query($con,"select * from books"); 
               while($col=mysqli_fetch_array($q)){ 

                ?>
                <tr>
                    <td scope="row"><?php echo $col[0]?></td>
                    <td><?php echo $col[1]?></td>
                    <td><?php echo $col[2]?></td>
                    <td><?php echo $col[3]?></td>
                    <td><?php echo $col[5]?></td>
                    <td><img src="images/<?php echo $col[4]?>" alt="User Image" style="width:100px; height:120px;"></td>
                    <td>
                   <div class="mb-2">
                     <a href="?del=<?php echo $col['0']?>" class="btn btn-danger">Delete</a>
                   </div>
                   <div>
                     <a href="update_book.php?edit=<?php echo $col['0']?>" class="btn btn-info">Update</a>
                   </div>
                   </td>
                </tr>

               <?php 
               }
               ?>
                
            </tbody>
        </table>
    </div>
  
<?php
if(isset($_GET['del'])){
    $id = $_GET['del'];
    $query = mysqli_query($con , "DELETE FROM `books` WHERE id = '$id' ");
    if($query){
        echo"<script>
       alert('book deleted successfully')
        window.location.href='view_books.php';
        </script>";
    }
}
?>
 </main>

<?php
include ('footer.php');
?>