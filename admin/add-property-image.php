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
$id= mysqli_real_escape_string($con,$_REQUEST['Id']);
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

if(isset($_POST['submit'])){
    
     $count=count(array_filter($_FILES['file']['name']));
   for($i=0;$i<$count;$i++) {
     if (($_FILES['file']['type'][$i] == 'image/gif') || ($_FILES['file']['type'][$i] == 'image/png') || 
        ($_FILES['file']['type'][$i] == 'image/jpeg') || 
        ($_FILES['file']['type'][$i] == 'image/pjpeg')) {
if ((move_uploaded_file($_FILES['file']['tmp_name'][$i], '../property/'. $_FILES['file']['name'][$i]))) {
$photo = $_FILES['file']['name'][$i];
  $query= mysqli_query($con, "INSERT INTO `property_image`(`photo`,`property_id`) VALUES('$photo','$id')");
  if($query)
{
   echo '<script>
    setTimeout(function() {
        Swal.fire({
            title: "Added Successfully!",
            text: "Your image will be live!",
            type: "success",
             timer: 3000,   
            showConfirmButton: false 
        }).then(function() {
    window.location = "edit-property-image.php?Id='.$id.'";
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
            text: "Cannot Add your data!",
            type: "error",
             timer: 3000,   
            showConfirmButton: false 
        }).then(function() {
    window.location = "edit-property-image.php?Id='.$id.'";
});
    }, 1000);
  </script>'; 
}
}
}
   }       }       




?>
<form action="" method="POST" enctype="multipart/form-data">
<div class="form-group pt-3">
<label>Property Photo<span class="text-danger">*</span></label>
      <div class="kv-avatar">
                      <div class="file-loading">
                  <input id="file" name="file[]" type="file" multiple="">
                      </div>
                  </div>
</div>  
<input type="submit" class="btn btn-primary" name="submit" id="submit" value="Add Image">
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
<script>
$(document).ready(function() {

    $("#file").fileinput({
        overwriteInitial: true,
        maxFileSize: 3500,
        showClose: false,
        showCaption: false,
        browseLabel: '',
        removeLabel: '',
        browseIcon: '<i class="fa fa-folder-open"></i>',
        removeIcon: '<i class="fa fa-remove"></i>',
        removeTitle: 'Cancel or reset changes',
        elErrorContainer: '#kv-avatar-errors-1',
        msgErrorClass: 'alert alert-block alert-danger',
        // defaultPreviewContent: '<img src="/uploads/default_avatar_male.jpg" alt="Your Avatar">',
        layoutTemplates: {main2: '{preview} {remove} {browse}'},
        allowedFileExtensions: ["jpg", "jpeg", "png", "gif"]
    });

});
</script>
</body>
</html>
