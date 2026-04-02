<?php include 'include/auth.php';?>
<!DOCTYPE html>
<html lang="en">
<?php include 'include/header.php';?>

<body>

<div id="preloader">
<div class="sk-three-bounce">
<div class="sk-child sk-bounce1"></div>
<div class="sk-child sk-bounce2"></div>
<div class="sk-child sk-bounce3"></div>
</div>
</div>

<div id="main-wrapper">
<?php include 'include/topbar.php';?>
<?php include 'include/sidebar.php';
include '../include/config.php';
?>
<div class="content-body">
<div class="container-fluid">
<div class="form-head d-md-flex mb-sm-4 mb-3 align-items-start">
<div class="mr-auto  d-lg-block">
<h2 class="text-black font-w600">Edit Property Image</h2>
<p class="mb-0">Fill the below form correctly</p>
</div>
<a href="<?php header("Refresh:0"); ?>" class="btn btn-primary rounded light mr-3">Refresh</a>
<a href="property-list.php" class="btn btn-primary rounded mr-3">Property List</a>
</div>
<div class="row justify-content-center">
<div class="col-xl-6 col-xxl-8">
<div class="card">
<div class="card-header">
<h4 class="card-title">Update Property Image</h4>
</div>
<div class="card-body">
<div class="basic-form">
<?php 
$id= mysqli_real_escape_string($con,$_REQUEST['Id']);
$pid= mysqli_real_escape_string($con,$_REQUEST['Pid']);
$psql= mysqli_query($con, "SELECT * FROM `property_image` WHERE `id`='$id'");
$prow= mysqli_fetch_assoc($psql);
if(isset($_POST['submit'])){
    
    if($_FILES['file']['name']!='')
    {
 if (($_FILES['file']['type'] == 'image/gif') || ($_FILES['file']['type'] == 'image/png') || 
        ($_FILES['file']['type'] == 'image/jpeg') || 
        ($_FILES['file']['type'] == 'image/pjpeg')) {
if ((move_uploaded_file($_FILES['file']['tmp_name'], '../property/'. $_FILES['file']['name']))) {
$photo = $_FILES['file']['name'];
}
        }
    }else
    {
        $photo=$prow['photo'];
    }

$query= mysqli_query($con, "UPDATE `property_image` SET `photo`='$photo' WHERE `id`='$id'");
if($query)
{
   echo '<script>
    setTimeout(function() {
        Swal.fire({
            title: "Updated Successfully!",
            text: "Your image will be live!",
            type: "success",
             timer: 3000,   
            showConfirmButton: false 
        }).then(function() {
    window.location = "edit-property-image.php?Id='.$pid.'";
});
    }, 1000);
  </script>'; 
}
else
{
    echo '<script>
    setTimeout(function() {
        Swal.fire({
            title: "Error",
            text: "Cannot Update your data!",
            type: "error",
             timer: 3000,   
            showConfirmButton: false 
        }).then(function() {
    window.location = "edit-property-image.php?Id='.$pid.'";
});
    }, 1000);
  </script>'; 
}
}

?>
<form action="" method="POST" enctype="multipart/form-data">
<div class="form-group">
<label>Property Image <span class="text-danger">*</span></label>
<input type="file" class="form-control" name="file" id="file">
<br>
<img src="../property/<?php echo $prow['photo'];?>" width="250">
</div>
  
<input type="submit" class="btn btn-primary" name="submit" id="submit" value="Update Image">
</form>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="footer">
<div class="copyright">
<p>Copyright © 2021 Chennai Prop Experts. Designed &amp; Developed by <a href="http://chennaileads.com/" target="_blank">Chennai Leads</a> </p>
</div>
</div>
</div>
<?php include 'include/footer.php';?>
<script>
(function($) {
    "use strict"
    $('.available_from').pickadate({
    formatSubmit: 'yyyy-mm-dd',
                hiddenName: true
    });

})(jQuery);
</script>
<script>   
    $(document).ready(function() {
                        $("#location").select2();
                           
        });
$('#property_type').on('change',function() {
var a = $("#property_type option:selected").val();  
if(a=='Apartments')
{ 
$('#propertyfloor').show(); 
}
else
{
$('#propertyfloor').hide(); 
}
if(a=='Land / Plots' || a=='Commercial Property')
{ 
$('#apbhk').hide(); 
$('#bath').hide(); 
$('#floor').hide(); 
$('#furnish').hide();
$('#park').hide();
$('#age').hide();
$('#typesale').hide();
$('#bal').hide();
$('#construction').hide();
$('#availablefrom').hide();
}
else
{
$('#apbhk').show(); 
$('#bath').show(); 
$('#floor').show();
$('#furnish').show();
$('#park').show();
$('#age').show();
$('#typesale').show();
$('#bal').show();
$('#construction').show();
$('#availablefrom').show();
}
	
   });
			
</script>
</body>
</html>
