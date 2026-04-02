<?php include 'include/auth.php';?>
<?php include 'include/header.php';
include '../include/config.php';
?>
<?php 
$id= mysqli_real_escape_string($con,$_REQUEST['Id']);
$pid= mysqli_real_escape_string($con,$_REQUEST['Pid']);
$query= mysqli_query($con, "DELETE FROM `property_image` WHERE `id`='$id'");
if($query)
{
    echo '<script>
    setTimeout(function() {
        Swal.fire({
            title: "Deleted Successfully!",
            text: "Your listing has been deleted!",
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
            text: "Cannot delete your data!",
            type: "error",
             timer: 3000,   
            showConfirmButton: false 
        }).then(function() {
    window.location = "edit-property-image.php?Id='.$pid.'";
});
    }, 1000);
  </script>'; 
}

?>
<?php include 'include/footer.php';?>
