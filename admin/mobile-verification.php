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
<h2 class="text-black font-w600">Mobile Verification</h2>
<p class="mb-0">Fill the below form correctly</p>
</div>
<a href="<?php header("Refresh:0"); ?>" class="btn btn-primary rounded light mr-3">Refresh</a>
<a href="user-list.php" class="btn btn-primary rounded mr-3">User List</a>
</div>
<div class="row justify-content-center">
<div class="col-xl-6 col-xxl-8">
<div class="card">
<div class="card-header">
<h4 class="card-title">Add OTP Number</h4>
</div>
<div class="card-body">
<div class="basic-form">
<?php 
                               
                                  if(isset($_POST['submit'])){
                                          $id= mysqli_real_escape_string($con,$_REQUEST['Id']);
                                    $usql= mysqli_query($con, "SELECT * FROM `user` WHERE `user_id`='$id'");
                                    while ($urow = mysqli_fetch_array($usql)) {
                                    $mobileotp= $urow['otp'];
                                  }
                                          $mobile = mysqli_real_escape_string($con,$_POST['mobile']);
                                           
if($mobileotp == $mobile){
$query = mysqli_query($con,"UPDATE `user` SET `mobile_verify`='1' WHERE `user_id`='$id'");
	     
echo '<script>
    setTimeout(function() {
        Swal.fire({
            title: "Verified!",
            text: "Login to your account now!",
            type: "success",
             timer: 3000,   
            showConfirmButton: false 
        }).then(function() {
    window.location = "user-list.php";
});
    }, 1000);
  </script>'; 
                                                                                  }
 
 
else{
   echo '<script>
    setTimeout(function() {
        Swal.fire({
            title: "Error!",
            text: "Wrong OTP Number, Try again!",
            type: "error",
             timer: 3000,   
            showConfirmButton: false 
        }).then(function() {
    window.location = "user-list.php";
});
    }, 1000);
  </script>'; 
}
                                    }
                                    ?>
<form action="" method="POST" enctype="multipart/form-data">
 
<div class="form-group pt-3">
<label>Enter OTP Number <span class="text-danger">*</span></label>
   <input type="text" class="form-control" placeholder="Enter OTP Number" name="mobile" id="mobile">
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
