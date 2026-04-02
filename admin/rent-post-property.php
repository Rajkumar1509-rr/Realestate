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
<h2 class="text-black font-w600">Post Property For Rent</h2>
<p class="mb-0">Fill the below form correctly</p>
</div>
<a href="<?php header("Refresh:0"); ?>" class="btn btn-primary rounded light mr-3">Refresh</a>
<a href="property-list.php" class="btn btn-primary rounded mr-3">Property List</a>
</div>
<div class="row justify-content-center">
<div class="col-xl-6 col-xxl-8">
<div class="card">
<div class="card-header">
<h4 class="card-title">Add New Property</h4>
</div>
<div class="card-body">
<div class="basic-form">
<?php 
if(isset($_POST['submit'])){
$user_id=$_SESSION['user_id'];
$random_number = mt_rand(100000,999999);
$propertyid = 'P'.$random_number;
$property_type = mysqli_real_escape_string($con,$_POST['property_type']);
$property_title = mysqli_real_escape_string($con,$_POST['property_title']);
$location = mysqli_real_escape_string($con,$_POST['location']);
$address = mysqli_real_escape_string($con,$_POST['address']);
$area_size_from = mysqli_real_escape_string($con,$_POST['area_size_from']);
$area_size_end = mysqli_real_escape_string($con,$_POST['area_size_end']);
$monthly_rent = mysqli_real_escape_string($con,$_POST['monthly_rent']);
$advance_security = mysqli_real_escape_string($con,$_POST['advance_security']);
$maintenance_fee = mysqli_real_escape_string($con,$_POST['maintenance_fee']);
$bhk = mysqli_real_escape_string($con,$_POST['bhk']);
$bathroom = mysqli_real_escape_string($con,$_POST['bathroom']);
$balcony = mysqli_real_escape_string($con,$_POST['balcony']);
$total_floors = mysqli_real_escape_string($con,$_POST['total_floors']);
$property_floor = mysqli_real_escape_string($con,$_POST['property_floor']);
$furnish_type = mysqli_real_escape_string($con,$_POST['furnish_type']);
$construction_status= mysqli_real_escape_string($con,$_POST['construction_status']);
$parking = mysqli_real_escape_string($con,$_POST['parking']);
$available_from = mysqli_real_escape_string($con,$_POST['available_from']);
$property_facing = mysqli_real_escape_string($con,$_POST['property_facing']);
$property_age = mysqli_real_escape_string($con,$_POST['property_age']);
$preferred_tenant = mysqli_real_escape_string($con,$_POST['preferred_tenant']);
$description = mysqli_real_escape_string($con,$_POST['description']);
$property_category= mysqli_real_escape_string($con,$_POST['property_category']);
$property_zone= mysqli_real_escape_string($con,$_POST['property_zone']);
$rera= mysqli_real_escape_string($con,$_POST['rera']);

     $count=count(array_filter($_FILES['file']['name']));
   for($i=0;$i<$count;$i++) {
     if (($_FILES['file']['type'][$i] == 'image/gif') || ($_FILES['file']['type'][$i] == 'image/png') || 
        ($_FILES['file']['type'][$i] == 'image/jpeg') || 
        ($_FILES['file']['type'][$i] == 'image/pjpeg')) {
if ((move_uploaded_file($_FILES['file']['tmp_name'][$i], '../property/'. $_FILES['file']['name'][$i]))) {
$photo = $_FILES['file']['name'][$i];
   mysqli_query($con, "INSERT INTO `property_image`(`photo`,`property_id`) VALUES('$photo','$propertyid')");
}
   }       }     
$query= mysqli_query($con, "INSERT INTO `property`(`user_id`, `property_id`,`title`, `property_status`, `property_type`,"
        . " `location`,`zone`, `address`,  `area_size_from`, `area_size_end`, `monthly_rent`, `advance_security`,"
        . " `maintenance_fee`, `bhk`, `bathroom`, `balcony`, `total_floors`, `property_floor`, `furnish_type`,"
        . "`construction_status`, `parking`, `available_from`, `property_facing`, `property_age`, `preferred_tenant`,"
        . " `description`,`category`,`rera`) VALUES ('$user_id','$propertyid','$property_title','Rent','$property_type',"
        . "'$location','$property_zone','$address','$area_size_from', '$area_size_end','$monthly_rent',"
        . "'$advance_security','$maintenance_fee','$bhk','$bathroom','$balcony','$total_floors','$property_floor',"
        . "'$furnish_type','$construction_status','$parking','$available_from','$property_facing','$property_age',"
        . "'$preferred_tenant','$description','$property_category','$rera')");
if($query)
{
    echo '<script>
    setTimeout(function() {
        Swal.fire({
            title: "Submitted Successfully!",
            text: "Your listing will be live after admin approve!",
            type: "success",
             timer: 3000,   
            showConfirmButton: false 
        }).then(function() {
    window.location = "property-list.php";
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
    window.location = "property-list.php";
});
    }, 1000);
  </script>'; 
}
}
?>
<form action="" method="POST" enctype="multipart/form-data">
<div class="form-group">
<label>Property Type <span class="text-danger">*</span></label>
<select class="form-control" name="property_type" id="property_type">
<option value="">SELECT PROPERTY TYPE</option>    
<?php 
$ptsql= mysqli_query($con, "SELECT * FROM `property_type`");
while ($ptrow= mysqli_fetch_array($ptsql))
{
?>
<option value="<?php echo $ptrow['title'];?>"><?php echo $ptrow['property_type'];?></option>
<?php
}
?>
</select>
</div>

<div class="form-group">
<label>Property Category <span class="text-danger">*</span></label>
<select class="form-control" name="property_category" id="property_category">
<option value="">SELECT PROPERTY CATEGORY</option>    
<?php 
$pcsql= mysqli_query($con, "SELECT * FROM `property_category`");
while ($pcrow= mysqli_fetch_array($pcsql))
{
?>
<option value="<?php echo $pcrow['category_name'];?>"><?php echo $pcrow['category_name'];?></option>
<?php
}
?>
</select>
</div>
 
<div class="form-group">
<label>Property Zone <span class="text-danger">*</span></label>
<select class="form-control" name="property_zone" id="property_zone">
<option value="">SELECT PROPERTY ZONE</option>    
<?php 
$zsql= mysqli_query($con, "SELECT * FROM `zone`");
while ($zrow= mysqli_fetch_array($zsql))
{
?>
<option value="<?php echo $zrow['zone_name'];?>"><?php echo $zrow['zone_name'];?></option>
<?php
}
?>
</select>
</div>    
    
    
<div class="form-group pt3">
<label>Property Title <span class="text-danger">*</span></label>
<input type="text" class="form-control" id="property_title" name="property_title">
</div>    
    
<div class="form-group pt-3">
<label>Location <span class="text-danger">*</span></label>
<select class="form-control" name="location" id="location">
<option value="">SELECT LOCATION</option>       
<?php 
$lsql= mysqli_query($con, "SELECT * FROM `location` ORDER BY `location_name` ASC");
while ($lrow = mysqli_fetch_array($lsql)) {
?>
<option value="<?php echo $lrow['location_name'];?>"><?php echo $lrow['location_name'];?></option>
<?php } ?>
</select>
</div>

<div class="form-group pt3">
<label>Address <span class="text-danger">*</span></label>
<textarea class="form-control" rows="2" id="address" name="address"></textarea>
</div>
  <div class="form-group pt-3">
    <label>Rera</label><br>
    <label class="radio-inline mr-3"><input type="radio" name="rera" value="Yes"> Yes</label>
    <label class="radio-inline mr-3"><input type="radio" name="rera" value="No"> No</label>
</div>   
<div class="row pt-3">
<div class="form-group col-md-6">
<label>Area / Size From</label>
<div class="input-group">
<div class="input-group-append">
<span class="input-group-text">Sq Ft.</span>
</div>
<input type="text" class="form-control" name="area_size_from" id="area_size_from" ></div>
</div>
<div class="form-group col-md-6">
<label>Area / Size To</label>
<div class="input-group">
<div class="input-group-append">
<span class="input-group-text">Sq Ft.</span>
</div>
<input type="text" class="form-control" name="area_size_end" id="area_size_end"></div>
</div>     
</div>      
 
<div class="form-group pt-3">
<label>Monthly Rent <span class="text-danger">*</span></label>
<div class="input-group">
<div class="input-group-append">
<span class="input-group-text"><i class="fa fa-inr"></i></span>
</div>
<input type="text" class="form-control" name="monthly_rent" id="monthly_rent"></div>
</div>

<div class="form-group pt-3">
<label>Advance / Security Deposit <span class="text-danger">*</span></label>
<div class="input-group">
<div class="input-group-append">
<span class="input-group-text"><i class="fa fa-inr"></i></span>
</div>
<input type="text" class="form-control" name="advance_security" id="advance_security"></div>
</div>

<div class="form-group pt-3" id="mfee">
<label>Maintenance Fee <span class="text-danger">*</span></label>
<div class="input-group">
<div class="input-group-append">
<span class="input-group-text"><i class="fa fa-inr"></i></span>
</div>
<input type="text" class="form-control" name="maintenance_fee" id="maintenance_fee"></div>
</div>    
    
<div id="apbhk" class="form-group pt-3">
<label>BHK <span class="text-danger">*</span></label>
<select class="form-control" name="bhk" id="bhk"> 
    <option value="">SELECT BHK</option> 
    <option value="1 RK">1 RK</option>
    <option value="1 BHK">1 BHK</option>        
    <option value="2 BHK">2 BHK</option>        
    <option value="3 BHK">3 BHK</option>        
  <option value="4 BHK">4 BHK</option>        
    <option value="4+ BHK">4+ BHK</option>        
</select>  
</div>
    
<div id="bath" class="form-group pt-3">
<label>Bathroom <span class="text-danger">*</span></label>
<select class="form-control" name="bathroom" id="bathroom"> 
<option value="">SELECT BATHROOM</option> 
<option value="0">0</option>
<option value="1">1</option>        
<option value="2">2</option>        
<option value="3">3</option>        
<option value="3+">3+</option>        
</select>   
</div>

<div id="bal" class="form-group pt-3">
<label>Balcony <span class="text-danger">*</span></label>
<select class="form-control" name="balcony" id="balcony"> 
<option value="">SELECT BALCONY</option> 
<option value="0">0</option>
<option value="1">1</option>        
<option value="2">2</option>        
<option value="3">3</option>        
<option value="3+">3+</option>        
</select>   
</div>

<div class="form-group pt-3" id="floor">
<label>Total Floors <span class="text-danger">*</span></label>
<input type="text" class="form-control" name="total_floors" id="total_floors">
</div>  

<div class="form-group pt-3" id="propertyfloor">
<label>Property On Floor <span class="text-danger">*</span></label>
<input type="text" class="form-control" name="property_floor" id="property_floor">
</div>      

<div class="form-group pt-3" id="furnish">
<label>Furnish Type <span class="text-danger">*</span></label>
<select class="form-control" name="furnish_type" id="furnish_type">
<option value="">SELECT FURNISH TYPE</option>
<option value="Fully Furnished">Fully Furnished</option>
<option value="Semi Furnished">Semi Furnished</option>
<option value="Unfurnished">Unfurnished</option>
</select>
</div>  

<div class="form-group pt-3" id="construction">
<label>Construction Status <span class="text-danger">*</span></label>
<select class="form-control" name="construction_status" id="construction_status">
<option value="">SELECT CONSTRUCTION STATUS</option>
<option value="Ready to move">Ready to move</option>
<option value="Under Construction">Under Construction</option>
</select>
</div>   
    
<div class="form-group pt-3" id="park">
<label>Parking <span class="text-danger">*</span></label>
<select class="form-control" name="parking" id="parking">
<option value="">SELECT PARKING</option>
<option value="Two Wheeler">Two Wheeler</option>
<option value="Four Wheeler">Four Wheeler</option>
<option value="Both">Both</option>
</select>
</div>  

    <div class="form-group pt-3" id="availablefrom">
<label>Possession Date <span class="text-danger">*</span></label>
<div class="input-group">
<div class="input-group-append">
<span class="input-group-text"><i class="fa fa-calendar"></i></span>
</div>
    <input name="available_from" class="form-control available_from" id="available_from">
</div>
</div>   

<div class="form-group pt-3">
<label>Property Facing <span class="text-danger">*</span></label>
<select class="form-control" name="property_facing" id="property_facing">
<option value="">SELECT PROPERTY FACING</option>
<option value="North">North</option>
<option value="South">South</option>
<option value="East">East</option>
<option value="West">West</option>
<option value="North West">North West</option>
<option value="North East">North East</option>
<option value="South East">South East</option>
<option value="South West">South West</option>
</select>
</div>  

<div class="form-group pt-3" id="age">
<label>Property Age <span class="text-danger">*</span></label>
<select class="form-control" name="property_age" id="property_age">
<option value="">SELECT PROPERTY AGE</option>
<option value="Less than 1 year">Less than 1 year</option>
<option value="1 - 3 year">1 - 3 years</option>
<option value="3 - 5 year">3 - 5 years</option>
<option value="5 - 10 Year">5 - 10 Years</option>
<option value="More than 10 Years">More than 10 Years</option>
</select>
</div>   
   
<div class="form-group pt-3" id="typesale">
<label>Preferred Tenant <span class="text-danger">*</span></label>
<select class="form-control" name="preferred_tenant" id="preferred_tenant">
<option value="">SELECT PREFERRED TENANT</option>
<option value="Family">Family</option>
<option value="Bachelor">Bachelor</option>
<option value="Both">Both</option>
</select>
</div>  

<div class="form-group pt-3">
<label>Property Photo<span class="text-danger">*</span></label>
      <div class="kv-avatar">
                      <div class="file-loading">
                  <input id="file" name="file[]" type="file" multiple="">
                      </div>
                  </div>
</div>  
 
<div class="form-group pt-3">
<label>Description <span class="text-danger">*</span></label>
<textarea class="form-control" rows="8" id="description" name="description"></textarea>
</div>  

<input type="submit" class="btn btn-primary" name="submit" id="submit" value="Submit Property">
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
$('#mfee').hide();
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
$('#mfee').show();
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
        allowedFileExtensions: ["jpg","jpeg", "png", "gif"]
    });

});
</script>
</body>
</html>
