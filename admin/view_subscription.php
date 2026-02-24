<?php
include ('header.php');
?>
<main class="flex-fill">
    <div class="container">
        <h2 class="mb-3">View Subscriptions</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>subscription-id</th>
                    <th>subscription-name</th>
                    <th>subscription-description</th>
                    <th>subscription-price</th>
                    <th>action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
               $q= mysqli_query($con,"select * from subscription"); 
               while($col=mysqli_fetch_array($q)){ 

                ?>
                <tr>
                    <td scope="row"><?php echo $col[0]?></td>
                    <td><?php echo $col[1]?></td>
                    <td style="max-width:290px; white-space:normal; word-wrap:break-word;"><?php echo $col[2]?></td>
                    <td><?php echo $col[3]?></td>
                    <td>
                   <div class="mb-2">
                     <a href="?del=<?php echo $col['0']?>" class="btn btn-danger">Delete</a>
                   </div>
                   <div>
                     <a href="update_subscription.php?edit=<?php echo $col['0']?>" class="btn btn-info">Update</a>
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
        $query = mysqli_query($con , "DELETE FROM `subscription` WHERE s_id='$id' ");
        if($query){
            echo"<script>
           alert('subscription deleted successfully')
            window.location.href='view_subscription.php';
            </script>";
        }
    }
    ?>
     </main>
    
    <?php
    include ('footer.php');
    ?>