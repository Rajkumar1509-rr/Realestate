<?php include 'include/auth.php';?>
<?php include 'include/header.php';
include '../include/config.php';
?>
<?php 
$id= mysqli_real_escape_string($con,$_REQUEST['Id']);
$query= mysqli_query($con, "DELETE FROM `testimonial` WHERE `id`='$id'");
if($query)
{
    echo '<script>
    setTimeout(function() {
        Swal.fire({
            title: "Deleted Successfully!",
            text: "Your data has been deleted!",
            type: "success",
             timer: 3000,   
            showConfirmButton: false 
        }).then(function() {
    window.location = "testimonial-list.php";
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
    window.location = "testimonial-list.php";
});
    }, 1000);
  </script>'; 
}

?>
<?php include 'include/footer.php';?>
