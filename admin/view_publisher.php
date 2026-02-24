<?php
include ('header.php');
?>

 <main class="flex-fill">
<div class="container">
    <h1 class="mb-3">View Publisher</h1>
        <table class="table">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Image</th>
                    <th>Action</th>
                </tr>
            </thead>
            
            <tbody>
                <?php 
               $q=mysqli_query($con,"select * from publisher"); // query execution
               while($col=mysqli_fetch_array($q)){ // fetch data one by one

                ?>
                <tr>
                    <td scope="row"><?php echo $col['0']?></td>
                    <td><?php echo $col['1']?></td>
                    <td><?php echo $col['2']?></td>
                    <td><img src="images/<?php echo $col['3']?>" alt="User Image" style="width:100px; height:100px;"></td>
                    <td>
                   <div class="mb-2">
                     <a href="?del=<?php echo $col['0']?>" class="btn btn-danger">Delete</a>
                   </div>
                   <div>
                     <a href="update_publisher.php?upd=<?php echo $col['0']?>" class="btn btn-info">Update</a>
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
    $query = mysqli_query($con , "DELETE FROM `publisher` WHERE id = '$id' ");
    if($query){
        echo"<script>
       alert('category deleted successfully') 
        window.location.href='view_publisher.php';
        </script>";
    }
}
?>
</main>

<?php
include ('footer.php');
?>