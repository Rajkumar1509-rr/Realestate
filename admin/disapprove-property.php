<?php
session_start();
ob_start();
include 'include/auth.php';
include 'include/header.php';
include 'include/footer.php';
require '../include/config.php';

 $id = mysqli_real_escape_string($con,$_REQUEST['Id']);
  
 $query = mysqli_query($con,"UPDATE `property` SET `status`='2' WHERE `id`='$id'");
 if($query)
 {
        echo '<script>
    setTimeout(function() {
        Swal.fire({
            title: "Property Disapproved!",
            text: "You have been successfully Disappoved property from list!",
            type: "success",
             timer: 2500,   
            showConfirmButton: false 
        }).then(function() {
    window.location = "property-approve.php";
});
    }, 1000);
  </script>'; 
 
  }
 
    
else{
 echo '<script>
    setTimeout(function() {
        Swal.fire({
            title: "Error!",
            text: "Cannot Disapprove the property!",
            type: "error",
             timer: 2500,   
            showConfirmButton: false 
        }).then(function() {
    window.location = "property-approve.php";
});
    }, 1000);
  </script>'; 

    
}

?>
 