<?php 
include('nav.php'); 

$selected_id = isset($_GET['id']) ? $_GET['id'] : '';
?>

<div class="ht__breadcrumb__area bg-image--5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__inner text-center">
                    <h2 class="breadcrumb-title">Entry Form</h2>
                    <nav class="breadcrumb-content">
                        <a class="breadcrumb_item" href="competion.php">Competition</a>
                        <span class="brd-separator">/</span>
                        <span class="breadcrumb_item active">Entry Form</span>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div id="submit-form" class="row mt-5 mb-5 justify-content-center">
        <div class="col-lg-7 col-md-9"> 
            <div style="background: #fff; padding: 40px; border-radius: 25px; box-shadow: 0 15px 45px rgba(0,0,0,0.08); border: 1px solid #f1f1f1;">
                
                <div class="text-center mb-5">
                    <h3 style="font-weight: 700; font-size: 28px;"><span style="color: #000000;">Entry</span> <span style="color: #D27D56;">Form</span></h3>
                    <p style="color: #666;">Fill in your details and upload your work below.</p>
                </div>
                
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="row justify-content-center">
                        <div class="col-md-11 form-group mb-4">
                            <label style="font-weight: 600; margin-bottom: 8px; color: #444; display: block; text-align: left;">First Name</label>
                            <input type="text" name="pname" class="form-control" placeholder="e.g. Ali" required style="border-radius: 10px; padding: 14px; border: 1.5px solid #eee;">
                        </div>

                        <div class="col-md-11 form-group mb-4">
                            <label style="font-weight: 600; margin-bottom: 8px; color: #444; display: block; text-align: left;">Email Address</label>
                            <input type="email" name="pemail" class="form-control" placeholder="ali@example.com" required style="border-radius: 10px; padding: 14px; border: 1.5px solid #eee;">
                        </div>

                        <div class="col-md-11 form-group mb-4">
                            <label style="font-weight: 600; margin-bottom: 8px; color: #444; display: block; text-align: left;">Select Competition</label>
                            <select class="form-control" name="competition" required 
                                    style="border-radius: 10px; padding: 0 14px; border: 1.5px solid #eee; height: 55px; line-height: 55px; background-color: #fff; display: block; width: 100%;">
                                <option disabled value="" <?php if($selected_id == '') echo 'selected'; ?>>-- Choose a Category --</option>
                                <?php
                                $data = mysqli_query($con, "SELECT * FROM competition where status='active' OR status='upcoming'");
                                while($row = mysqli_fetch_array($data)){
                                    $selected = ($row[0] == $selected_id) ? "selected" : "";
                                    echo "<option value='".$row[0]."' $selected style='padding: 10px; color: #333;'>".$row[1]."</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-11 form-group mb-5">
                            <label style="font-weight: 600; margin-bottom: 8px; color: #444; display: block; text-align: left;">Upload Document (PDF/DOCX)</label>
                            <input type="file" class="form-control" name="pdf" required style="border-radius: 10px; padding: 10px; border: 1.5px dashed #D27D56; background: #fffaf8; height: auto;">
                            <small class="text-muted d-block mt-1">Accepted: PDF, DOCX (Max 5MB)</small>
                        </div>

                        <div class="col-md-11 text-center">
                            <button type="submit" name="addparti" style="background: #D27D56; color: #fff; border: none; padding: 16px 50px; border-radius: 50px; font-weight: 700; cursor: pointer; font-size: 16px; transition: 0.3s; box-shadow: 0 10px 20px rgba(210, 125, 86, 0.2); width: 100%;">
                                Submit Entry
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="row mt-5 mb-5">
        <div class="col-lg-12">
            <div style="background: #2d3436; color: #fff; padding: 35px; border-radius: 15px; position: relative; overflow: hidden;">
                <div style="position: absolute; right: -20px; top: -20px; font-size: 100px; opacity: 0.1; color: #fff;">💡</div>
                <h5 style="color: #D27D56; font-weight: 700; margin-bottom: 15px;">Important Guidelines:</h5>
                <ul style="font-size: 14px; line-height: 1.8; color: #ccc; padding-left: 20px;">
                    <li><strong>Plagiarism Policy:</strong> All submissions must be 100% original.</li>
                    <li><strong>Format:</strong> Only PDF/DOCX files are accepted.</li>
                    <li><strong>Deadline:</strong> Submit before the closing date.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php
if(isset($_POST['addparti'])){
    $pname = mysqli_real_escape_string($con, $_POST['pname']);
    $pemail = mysqli_real_escape_string($con, $_POST['pemail']);
    $competition = $_POST['competition'];

    $pdf = $_FILES['pdf']['name'];
    $ptmpname = $_FILES['pdf']['tmp_name'];
    $new_filename = time() . "_" . $pdf; 
    $destination = "images/" . $new_filename; 
    
    $extension = strtolower(pathinfo($pdf, PATHINFO_EXTENSION));
    $allowed = array('pdf', 'docx');

    if(in_array($extension, $allowed)){
        if(move_uploaded_file($ptmpname, $destination)){
            $query = "INSERT INTO `participants`(`Name`, `Email`, `competetion_id`, `PDF`) VALUES ('$pname','$pemail','$competition','$new_filename')";
            if(mysqli_query($con, $query)){
                echo "<script>alert('Submitted Successfully'); window.location.href='competion.php';</script>";
            } else { echo "<script>alert('Database Error')</script>"; }
        } else { echo "<script>alert('Upload Failed')</script>"; }
    } else { echo "<script>alert('Invalid Format')</script>"; }
}
?>

<?php include('footer.php'); ?>