<?php
session_start();
ob_start();
?>
<!DOCTYPE html>
<html lang="en" class="h-100">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Chennai Prop Experts - Land, Apartment, Individual House Property in Chennai</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="images/favicon.png">
    <link href="css/style.css" rel="stylesheet">
<link href="vendor/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
  
</head>
<?php
require '../include/config.php';

 
 
 if(isset($_POST['submit'])){
  $username = mysqli_real_escape_string($con,$_POST['email']);
   $password = mysqli_real_escape_string($con,$_POST['password']);

 
 $query = mysqli_query($con,"SELECT * FROM `admin` WHERE `username`='$username' AND `password`='$password'");
 if(mysqli_num_rows($query) > 0){

  while ($row = mysqli_fetch_assoc($query)){
  session_regenerate_id();
  $_SESSION['id'] = $row['id'];
  $_SESSION['user_id'] = $row['user_id'];
  $_SESSION['user_name'] = $row['username'];
          
        echo '<script>
    setTimeout(function() {
        Swal.fire({
            title: "Welcome!",
            text: "You have been successfully logged to your Account!",
            type: "success",
             timer: 2500,   
            showConfirmButton: false 
        }).then(function() {
    window.location = "dashboard.php";
});
    }, 1000);
  </script>'; 
  }
 
  }
 
    
else{
 echo '<script>
    setTimeout(function() {
        Swal.fire({
            title: "Error!",
            text: "Email or Password does not match, or may be your account is not verified!",
            type: "error",
             timer: 2500,   
            showConfirmButton: false 
        }).then(function() {
    window.location = "index.php";
});
    }, 1000);
  </script>'; 

    
}
  }
?>
  
<body class="h-100" style="background-image: url('images/login-bg.jpg');">
    <div class="authincation h-100">
        <div class="container h-100">
            <div class="row justify-content-center h-100 align-items-center">
                <div class="col-md-6">
                    <div class="authincation-content">
                        <div class="row no-gutters">
                            <div class="col-xl-12">
                                <div class="auth-form">
									<div class="text-center mb-3">
										       <a href="../index.php"><img src="images/logo.png" alt=""></a>
									</div>
                                    <h4 class="text-center mb-4">Sign in admin account</h4>
                                    <form action="" method="POST">
                                        <div class="form-group">
                                            <label class="mb-1"><strong>Username</strong></label>
                                            <input type="text" class="form-control" name="email" id="email" placeholder="Enter Your Username">
                                        </div>
                                        <div class="form-group">
                                            <label class="mb-1"><strong>Password</strong></label>
                                            <input type="password" class="form-control" name="password" id="password" placeholder="Enter Your Password">
                                        </div>
                                        <div class="form-row d-flex justify-content-between mt-4 mb-2">
                                       
                                            <div class="form-group">
                                                <a href="forgot-password.php">Forgot Password?</a>
                                            </div>
                                        </div>
                                        <div class="text-center">
                                            <input type="submit" name="submit" class="btn btn-primary btn-block" value="Sign Me In">
                                        </div>
                                    </form>
                                 </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!--**********************************
        Scripts
    ***********************************-->
    <!-- Required vendors -->
    <script src="vendor/global/global.min.js"></script>
	<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
    <script src="js/custom.min.js"></script>
    <script src="js/deznav-init.js"></script>
<script src="vendor/sweetalert2/dist/sweetalert2.min.js"></script>
    <script src="js/plugins-init/sweetalert.init.js"></script>
</body>


<!-- Mirrored from omah.dexignzone.com/xhtml/page-login.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 02 Feb 2021 15:00:33 GMT -->
</html>