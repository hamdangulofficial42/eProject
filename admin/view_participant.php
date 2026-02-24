<?php
include ('header.php');
?>
<main class="flex-fill">
    <div class="container">
        <h2 class="mb-3">View Participants</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>id</th>
                    <th>name</th>
                    <th>email</th>
                    <th>participant-id</th>
                    <th>file</th>
                    <th>action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
               $q= mysqli_query($con,"SELECT * FROM `participants`"); 
               while($col=mysqli_fetch_array($q)){ 

                ?>
                <tr>
                    <td scope="row"><?php echo $col[0]?></td>
                    <td><?php echo $col[1]?></td>
                    <td><?php echo $col[2]?></td>
                    <td><?php echo $col[3]?></td>
                    <td><?php echo $col[4]?></td>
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
        $query = mysqli_query($con , "DELETE FROM `participant` WHERE id = '$id' ");
        if($query){
            echo"<script>
           alert('participant deleted successfully')
            window.location.href='view_participant.php';
            </script>";
        }
    }
    ?>
     </main>
    
    <?php
    include ('footer.php');
    ?>