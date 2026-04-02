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
<h2 class="text-black font-w600">Edit Blog</h2>
<p class="mb-0">Fill the below form correctly</p>
</div>
<a href="<?php header("Refresh:0"); ?>" class="btn btn-primary rounded light mr-3">Refresh</a>
<a href="blog-list.php" class="btn btn-primary rounded mr-3">Blog List</a>
</div>
<div class="row justify-content-center">
<div class="col-xl-6 col-xxl-8">
<div class="card">
<div class="card-header">
<h4 class="card-title">Edit Blog</h4>
</div>
<div class="card-body">
<div class="basic-form">
<?php 
$id= mysqli_real_escape_string($con,$_REQUEST['Id']);
$psql= mysqli_query($con, "SELECT * FROM `blog` WHERE `id`='$id'");
$prow= mysqli_fetch_assoc($psql);
if(isset($_POST['submit'])){
$title = mysqli_real_escape_string($con,$_POST['title']);
$description = mysqli_real_escape_string($con,$_POST['description']);
$content = mysqli_real_escape_string($con,$_POST['content']);
if($_FILES['photo']['name']!='')
{
if (($_FILES['photo']['type'] == 'image/gif') || ($_FILES['photo']['type'] == 'image/png') || 
        ($_FILES['photo']['type'] == 'image/jpeg') || 
        ($_FILES['photo']['type'] == 'image/pjpeg') && ($_FILES['photo']['size'] < 600000)) {
if ((move_uploaded_file($_FILES['photo']['tmp_name'], 'blog/'. $_FILES['photo']['name']))) {
$photo = $_FILES['photo']['name'];
}
}
}
else
{
    $photo=$prow['image'];
}
$query= mysqli_query($con, "UPDATE `blog` SET `title`='$title', `description`='$description', `content`='$content',"
        . " `image`='$photo' WHERE `id`='$id'");
if($query)
{
   echo '<script>
    setTimeout(function() {
        Swal.fire({
            title: "Submitted Successfully!",
            text: "Update Blog in list!",
            type: "success",
             timer: 3000,   
            showConfirmButton: false 
        }).then(function() {
    window.location = "blog-list.php";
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
    window.location = "blog-list.php";
});
    }, 1000);
  </script>'; 
}
}
?>
<form action="" method="POST" enctype="multipart/form-data">

<div class="form-group pt-3">
<label>Title <span class="text-danger">*</span></label>
<input type="text" class="form-control" id="title" name="title" value="<?php echo $prow['title'];?>">
</div>    
 
<div class="form-group pt-3">
<label>Image (329x230)<span class="text-danger">*</span></label>
<input type="file" class="form-control" id="photo" name="photo">
<img src="blog/<?php echo $prow['image'];?>" alt="" width="250">
</div>      
    
<div class="form-group pt-3">
<label>Description <span class="text-danger">*</span></label>
<textarea rows="4" class="form-control" id="description" name="description"><?php echo $prow['description'];?></textarea>
</div>  
    
<div class="form-group">
<label>Content <span class="text-danger">*</span></label>
<textarea rows="12" class="form-control" id="content" name="content"><?php echo $prow['content'];?></textarea>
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
