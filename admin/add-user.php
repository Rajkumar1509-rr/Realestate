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
<h2 class="text-black font-w600">New User</h2>
<p class="mb-0">Fill the below form correctly</p>
</div>
<a href="<?php header("Refresh:0"); ?>" class="btn btn-primary rounded light mr-3">Refresh</a>
<a href="user-list.php" class="btn btn-primary rounded mr-3">User List</a>
</div>
<div class="row justify-content-center">
<div class="col-xl-6 col-xxl-8">
<div class="card">
<div class="card-header">
<h4 class="card-title">Add New User</h4>
</div>
<div class="card-body">
<div class="basic-form">
<?php 
                               
                                    if(isset($_POST['submit'])){
                                        $user_type = mysqli_real_escape_string($con,$_POST['user_type']);
                                        $full_name = mysqli_real_escape_string($con,$_POST['full_name']);
                                        $password = mysqli_real_escape_string($con,$_POST['password']);
                                          $mobile = mysqli_real_escape_string($con,$_POST['mobile']);
                                             $company_name = mysqli_real_escape_string($con,$_POST['company_name']);
$email = mysqli_real_escape_string($con,$_POST['email']);
$primary_key = rand(000,999);
$user_code = (int) (rand(1,9) . ($primary_key + 164).rand(00,99));
$userid = 'CPE'.$user_code;
$random_number = mt_rand(100000,999999);
if(email_check($email)){
$query = mysqli_query($con,"INSERT INTO `user`(`user_id`,`user_type`, `full_name`, `email`, `password`, `mobile`, `company_name`, "
        . "`otp`) VALUES ('$userid','$user_type', '$full_name', '$email', '$password', '$mobile', '$company_name', '$random_number')");
	     
echo '<script>
    setTimeout(function() {
        Swal.fire({
            title: "Registered Successfully!",
            text: "Verify your mobile number now!",
            type: "success",
             timer: 3000,   
            showConfirmButton: false 
        }).then(function() {
    window.location = "mobile-verification.php?Id='.$userid.'";
});
    }, 1000);
  </script>'; 
                                                                                  }
 
 
else{
   echo '<script>
    setTimeout(function() {
        Swal.fire({
            title: "Error!",
            text: "This email already exist, kindly login!",
            type: "error",
             timer: 3000,   
            showConfirmButton: false 
        }).then(function() {
    window.location = "add-user.php";
});
    }, 1000);
  </script>'; 
}
                                    }
                                    
                                    function email_check($email){
global $con;
$query =mysqli_query($con,"SELECT * FROM `user` WHERE `email`='$email'");
if(mysqli_num_rows($query)>0){
return false;
}
else{
return true;
}
}
                                    ?>
<form action="" method="POST" enctype="multipart/form-data">

<div class="form-group pt-3">
<label>User Type <span class="text-danger">*</span></label>
<select class="form-control" id="user_type" name="user_type">
    <option>SELECT USER TYPE</option>
    <option>Developer</option>
    <option>Seller</option>
    <option>Buyer</option>
</select>
</div>    
 
<div class="form-group pt-3">
<label>Full Name<span class="text-danger">*</span></label>
<input type="text" class="form-control" id="full_name" name="full_name">
</div>      
    
<div class="form-group pt-3">
<label>Email <span class="text-danger">*</span></label>
<input type="email" class="form-control" id="email" name="email">
</div>  
    
<div class="form-group pt-3">
<label>Password <span class="text-danger">*</span></label>
<input type="text" class="form-control" id="password" name="password">
</div> 
 
<div class="form-group pt-3">
<label>Mobile <span class="text-danger">*</span></label>
<input type="text" class="form-control" id="mobile" name="mobile">
</div> 
    
<div class="form-group pt-3">
<label>Company Name <span class="text-danger">*</span></label>
<input type="text" class="form-control" id="company_name" name="company_name">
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
