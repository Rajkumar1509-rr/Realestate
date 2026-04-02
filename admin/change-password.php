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
<h2 class="text-black font-w600">Change Password</h2>
<p class="mb-0">Fill the below form correctly</p>
</div>
<a href="<?php header("Refresh:0"); ?>" class="btn btn-primary rounded light mr-3">Refresh</a>
</div>
<div class="row justify-content-center">
<div class="col-xl-6 col-xxl-8">
<div class="card">
<div class="card-header">
<h4 class="card-title">Change Password</h4>
</div>
<div class="card-body">
<div class="basic-form">
<?php 
$query = mysqli_query($con,"SELECT * FROM `admin`");
if(mysqli_num_rows($query)>0){
while($row=mysqli_fetch_assoc($query)){
$old = $row['password'];
}
}
if(isset($_POST['submit'])){
$old_pass = mysqli_real_escape_string($con,$_POST['old_pass']);
$new_pass = mysqli_real_escape_string($con,$_POST['new_pass']);
$c_pass = mysqli_real_escape_string($con,$_POST['c_pass']);
if($old==$old_pass)
{
    if($new_pass==$c_pass)
    {
$query= mysqli_query($con, "UPDATE `admin` SET `password`='$new_pass' WHERE `id`='1'");
if($query)
{
   echo '<script>
    setTimeout(function() {
        Swal.fire({
            title: "Success!",
            text: "New Password Changed!",
            type: "success",
             timer: 3000,   
            showConfirmButton: false 
        }).then(function() {
    window.location = "change-password.php";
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
            text: "Cannot Submit your data!",
            type: "error",
             timer: 3000,   
            showConfirmButton: false 
        }).then(function() {
    window.location = "change-password.php";
});
    }, 1000);
  </script>'; 
}
}
else
{
    echo '<script>
    setTimeout(function() {
        Swal.fire({
            title: "Error",
            text: "Confirm Password not matched!",
            type: "error",
             timer: 3000,   
            showConfirmButton: false 
        }).then(function() {
    window.location = "change-password.php";
});
    }, 1000);
  </script>'; 
}
}
else
{
    echo '<script>
    setTimeout(function() {
        Swal.fire({
            title: "Error",
            text: "Old Password not matched!",
            type: "error",
             timer: 3000,   
            showConfirmButton: false 
        }).then(function() {
    window.location = "change-password.php";
});
    }, 1000);
  </script>'; 
}
}
?>
<form action="" method="POST" enctype="multipart/form-data">

<div class="form-group">
<label>Old Password <span class="text-danger">*</span></label>
<input type="text" class="form-control" id="old_pass" name="old_pass">
</div>
    
<div class="form-group pt-3">
<label>New Password <span class="text-danger">*</span></label>
<input type="text" class="form-control" id="new_pass" name="new_pass">
</div>

 <div class="form-group pt-3">
<label>Confirm Password <span class="text-danger">*</span></label>
<input type="text" class="form-control" id="c_pass" name="c_pass">
</div>   
    
<input type="submit" class="btn btn-primary" name="submit" id="submit" value="Save">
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
