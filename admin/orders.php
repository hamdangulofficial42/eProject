<?php
include ('header.php');
?>
<main class="flex-fill">
    <div class="container">
        <h2 class="mb-3">View Orders</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>id</th>
                    <th>name</th>
                    <th>email</th>
                    <th>phone</th>
                    <th>location</th>
                    <th>book-name</th>
                    <th>book-image</th>
                    <th>total-amount</th>
                    <th>book-type</th>
                    <th>quantity</th>
                    <th>action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
               $q= mysqli_query($con,"SELECT * FROM `orders`"); 
               while($col=mysqli_fetch_array($q)){ 

                ?>
                <tr>
                    <td scope="row"><?php echo $col[0]?></td>
                    <td><?php echo $col[1]?> <?php echo $col[2]?></td>
                    <td><?php echo $col[3]?></td>
                    <td><?php echo $col[4]?></td>
                    <td><?php echo $col[5]?></td>
                    <td><?php echo $col[6]?></td>
                    <td><?php echo $col[7]?></td>
                    <td><?php echo $col[8]?></td>
                    <td><?php echo $col[9]?></td>
                    <td><?php echo $col[10]?></td>
                    <td>
                   <div class="mb-2">
                     <a href="?del=<?php echo $col['0']?>" class="btn btn-danger">Delete</a>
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
        $query = mysqli_query($con , "DELETE FROM `orders` WHERE id = '$id' ");
        if($query){
            echo"<script>
           alert('order deleted successfully')
            window.location.href='orders.php';
            </script>";
        }
    }
    ?>
     </main>
    
    <?php
    include ('footer.php');
    ?>