<?php
include('header.php');
date_default_timezone_set("Asia/Karachi");
?>

<main class="flex-fill">
    <div class="container my-4">
        <h2 class="mb-3">View Competitions</h2>

        <table class="table">
            <thead class="table">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Image</th>
                    <th>Prize</th>
                    <th>Start Time</th>
                    <th>End Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            <?php
            $q = mysqli_query($con, "SELECT * FROM competition");

            while ($col = mysqli_fetch_assoc($q)) {

               $start = $col['start_time'];
                    $end   = $col['end_time'];
                    $now   = date("Y-m-d H:i:s");
                    
                    if ($now < $start) {
                        $plainStatus = "Upcoming";
                        $status = "<span class='badge bg-primary'>Upcoming</span>";
                        $rowClass = "";
                    } elseif ($now >= $start && $now <= $end) {
                        $plainStatus = "Active";
                        $status = "<span class='badge bg-success'>Active</span>";
                        $rowClass = "table-success";
                    } else {
                        $plainStatus = "Ended";
                        $status = "<span class='badge bg-secondary'>Ended</span>";
                        $rowClass = "";
                    }
                    
                    mysqli_query(
                        $con,
                        "UPDATE competition 
                         SET status='$plainStatus' 
                         WHERE id=".$col['id']
                    );
                    
            ?>
                <tr class="<?php echo $rowClass; ?>">
                    <td><?php echo $col['id']; ?></td>

                    <td style="max-width:150px;">
                        <?php echo htmlspecialchars($col['c_name']); ?>
                    </td>

                    <td style="max-width:250px; overflow:hidden; text-overflow:ellipsis;">
                        <?php echo htmlspecialchars($col['c_description']); ?>
                    </td>

                    <td>
                        <img src="img/<?php echo !empty($col['c_img']) ? $col['c_img'] : 'no-image.png'; ?>"
                             width="80" height="80" class="rounded">
                    </td>

                    <td><?php echo $col['first_prize']; ?></td>

                    <td><?php echo $start; ?></td>
                    <td><?php echo $end; ?></td>

                    <td><?php echo $status; ?></td>

                    <td>
                        <a href="?del=<?php echo $col['id']; ?>"
                           onclick="return confirm('Are you sure you want to delete this competition?')"
                           class="btn btn-danger btn-sm mb-1">
                           Delete
                        </a>

                        <a href="update_competition.php?updc=<?php echo $col['id']; ?>"
                           class="btn btn-info btn-sm">
                           Update
                        </a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

<?php
// Delete logic
if (isset($_GET['del'])) {
    $id = intval($_GET['del']);

    $query = mysqli_query($con, "DELETE FROM competition WHERE id='$id'");
    if ($query) {
        echo "<script>
            alert('Competition deleted successfully');
            window.location.href='view_competition.php';
        </script>";
    }
}
?>
</main>

<?php include('footer.php'); ?>
