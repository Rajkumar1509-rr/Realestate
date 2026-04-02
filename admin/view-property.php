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
$psql= mysqli_query($con, "SELECT * FROM `property` WHERE `property_id`='$id'");
$prow= mysqli_fetch_assoc($psql);
?>
<div class="content-body">
<div class="container-fluid">
<div class="form-head page-titles d-flex  align-items-center">
<div class="mr-auto  d-lg-block">
<h2 class="text-black font-w600">Property View</h2>
<ol class="breadcrumb">
<li class="breadcrumb-item active"><a href="javascript:void(0)">Property</a></li>
<li class="breadcrumb-item"><a href="javascript:void(0)"><?php echo $prow['title'];?></a></li>
</ol>
</div>
<a href="<?php header("Refresh:0"); ?>" class="btn btn-primary rounded light mr-3">Refresh</a>
<a href="post-property.php" class="btn btn-primary rounded mr-3">Post Property</a>
</div>
<div class="row">
<div class="col-xl-3 col-xxl-4">
<div class="row">
<div class="col-xl-12">
<div class="card bg-primary text-center">
<div class="card-body">
<h2 class="fs-30 text-white"><?php echo $prow['property_status'];?></h2>
<span class="text-white font-w300">
 Rs. <?php if($prow['property_status']=='Sale'){echo $prow['total_price'].' '.$prow['price_in'];}
 elseif($prow['property_status']=='Rent'){echo $prow['monthly_rent'];}?>
</span>
</div>
</div>
</div>
<div class="col-xl-12 col-lg-12">
<div class="card text-center">
<div class="card-body">
<div class="position-relative mb-3 d-inline-block">
<img src="images/avatar/1.png" alt="" class="rounded" width="120">
<a href="user-profile.php?Id=<?php echo $prow['user_id'];?>" class="profile-icon"><i class="las la-cog"></i></a>
</div>
<h4 class="text-black fs-20 font-w600"><?php echo $prow['user_id']?></h4>
<p><?php echo $prow['address'];?></p>
</div>
</div>
</div>
<div class="col-xl-12 col-lg-6 col-md-6">
<div class="card">
<div class="card-header mb-0 border-0">
<h3 class="fs-20 text-black">Property Location</h3>
</div>
<div class="card-body pt-0 text-center">
<p><?php echo $prow['location'];?></p>
</div>
</div>
</div>
<div class="col-xl-12  col-lg-6 col-md-6">
<div class="card">
<div class="card-body">
    <img src="../property/<?php echo $prow['photo'];?>" alt="" width="280">
</div>
</div>
</div>
</div>
</div>
<div class="col-xl-9 col-xxl-8">
<div class="row">
<div class="col-xl-12">
<div class="card">
<div class="card-body">
<div class="front-view">
<img src="../property/<?php echo $prow['photo1'];?>" alt="">
</div>
<a href="javascript:void(0);" class="btn btn-primary rounded mt-3 mb-4">Property Type - <?php echo $prow['property_type'];?></a>
<div class="d-md-flex d-block mb-sm-5 mb-3">
<div class="mr-auto mb-md-0 mb-4">
<h2 class="font-w600 text-black"><?php echo $prow['title'];?></h2>
<span class="fs-18">
<svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
<path fill-rule="evenodd" clip-rule="evenodd" d="M10.9475 4.78947C8.94136 4.78947 7.02346 5.55047 5.61418 6.89569C4.20599 8.23987 3.42116 10.056 3.42116 11.9426C3.42116 14.7033 5.29958 17.3631 7.32784 19.4068C8.3259 20.4124 9.32653 21.2351 10.0786 21.8068C10.434 22.077 10.7326 22.29 10.9475 22.4389C11.1623 22.29 11.4609 22.077 11.8163 21.8068C12.5684 21.2351 13.569 20.4124 14.5671 19.4068C16.5954 17.3631 18.4738 14.7033 18.4738 11.9426C18.4738 10.056 17.689 8.23987 16.2808 6.89569C14.8715 5.55047 12.9536 4.78947 10.9475 4.78947ZM10.9475 23.2632C10.5801 23.8404 10.58 23.8403 10.5797 23.8401L10.5792 23.8398L10.5774 23.8387L10.5718 23.835L10.5517 23.8221C10.5345 23.8109 10.5097 23.7948 10.4779 23.7737C10.4143 23.7317 10.3224 23.6701 10.2063 23.5901C9.97419 23.43 9.64481 23.1959 9.25054 22.8962C8.46315 22.2977 7.41114 21.4333 6.35658 20.3707C4.27957 18.278 2.05273 15.2776 2.05273 11.9426C2.05273 9.67199 2.99797 7.50121 4.66932 5.90583C6.33959 4.31148 8.59845 3.42105 10.9475 3.42105C13.2965 3.42105 15.5554 4.31148 17.2256 5.90583C18.897 7.50121 19.8422 9.67199 19.8422 11.9426C19.8422 15.2776 17.6154 18.278 15.5384 20.3707C14.4838 21.4333 13.4318 22.2977 12.6444 22.8962C12.2501 23.1959 11.9207 23.43 11.6886 23.5901C11.5725 23.6701 11.4806 23.7317 11.417 23.7737C11.3979 23.7864 11.3814 23.7972 11.3675 23.8063C11.3582 23.8124 11.3501 23.8176 11.3432 23.8221L11.3232 23.835L11.3175 23.8387L11.3158 23.8398L11.3152 23.8401C11.315 23.8403 11.3148 23.8404 10.9475 23.2632ZM10.9475 23.2632L11.3148 23.8404C11.0907 23.983 10.8043 23.983 10.5801 23.8404L10.9475 23.2632Z" fill="#666666"></path>
<path fill-rule="evenodd" clip-rule="evenodd" d="M10.9474 10.2632C9.81378 10.2632 8.89479 11.1822 8.89479 12.3158C8.89479 13.4494 9.81378 14.3684 10.9474 14.3684C12.0811 14.3684 13.0001 13.4494 13.0001 12.3158C13.0001 11.1822 12.0811 10.2632 10.9474 10.2632ZM7.52637 12.3158C7.52637 10.4264 9.05802 8.89474 10.9474 8.89474C12.8368 8.89474 14.3685 10.4264 14.3685 12.3158C14.3685 14.2052 12.8368 15.7368 10.9474 15.7368C9.05802 15.7368 7.52637 14.2052 7.52637 12.3158Z" fill="#666666"></path>
</svg>
<?php echo $prow['zone'];?></span>
</div>
<div class="ml-md-4 text-md-right">
<p class="fs-14 text-black mb-1 mr-1"><?php echo $prow['property_id'];?></p>
<h4 class="fs-24 text-primary">Area Size <?php echo $prow['area_size'];?></h4>
</div>
</div>
<div class="mb-sm-5 mb-2">
<a href="javascript:void(0);" class="btn btn-primary light rounded mr-2 mb-sm-0 mb-2">
<svg class="mr-2" width="28" height="19" viewBox="0 0 28 19" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M23.1 8.03846C25.7498 8.03846 28 10.2859 28 13.1538V17.5385H25.9V19H24.5V17.5385H3.5V19H2.1V17.5385H0V13.1538C0 10.3876 2.17398 8.03846 4.9 8.03846H23.1ZM21.7 0C23.5821 0 25.2005 1.57962 25.2 3.65385L25.2005 7.14522C24.5639 6.78083 23.8517 6.57692 23.1 6.57692L21.7 6.57618C21.7 5.32466 20.7184 4.38462 19.6 4.38462H15.4C14.8622 4.38462 14.3716 4.59567 14.0001 4.94278C13.629 4.59593 13.1381 4.38462 12.6 4.38462H8.4C7.24044 4.38462 6.30038 5.36575 6.3 6.57619L4.9 6.57692C4.14851 6.57692 3.43653 6.7807 2.8 7.14488V3.65385C2.8 1.68899 4.3096 0 6.3 0H21.7ZM12.6 5.84579C12.9799 5.84579 13.3 6.21117 13.3 6.57692L7.7 6.57618C7.7 6.12909 8.04101 5.84615 8.4 5.84615L12.6 5.84579ZM19.6 5.85107C19.9961 5.84578 20.2996 6.20175 20.3 6.57618H14.7C14.7 6.1227 15.041 5.84615 15.4 5.84615L19.6 5.85107Z" fill="#3B4CB8"></path>
</svg>
<?php echo $prow['bhk'];?> Bedroom
</a>
<a href="javascript:void(0);" class="btn btn-primary light rounded mr-2 mb-sm-0 mb-2">
<svg class="mr-2" width="19" height="22" viewBox="0 0 19 22" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M19 10.4211L18.6388 12.249C18.0616 15.1706 15.4406 17.3684 12.5829 17.3684H11.6923L13.4082 22H2.28779V10.4211H19ZM5.14753 0C6.68536 0 8.00727 1.29706 8.00727 2.89474V7.52632H18.8743V8.68421H8.00727V9.26316H1.1439L1.14378 11.0001C0.481336 10.4964 0 9.64309 0 8.68421V2.89474C0 1.33809 1.25234 0 2.85974 0H5.14753Z" fill="#3B4CB8"></path>
</svg>
<?php echo $prow['bathroom'];?> Bathroom
</a>
</div>
<h4 class="text-black fs-20 font-w600">Description</h4>
<p>
<?php echo $prow['description'];?>
</p>
</div>
</div>
</div>
</div>
<div class="col-xl-12">
<div class="card property-features">
<div class="card-header border-0 pb-0">
<h3 class="fs-20 text-black mb-0">Property Information</h3>
</div>
<div class="card-body">
<ul>
<li><i class="las la-check-circle"></i>Property Category: <?php echo $prow['category'];?></li>
<li><i class="las la-check-circle"></i>Balcony: <?php echo $prow['balcony'];?></li>
<li><i class="las la-check-circle"></i>Total Floors: <?php echo $prow['total_floors'];?></li>
<li><i class="las la-check-circle"></i>Property Floor: <?php echo $prow['property_floor'];?></li>
<li><i class="las la-check-circle"></i>Furnish Type: <?php echo $prow['furnish_type'];?></li>
<li><i class="las la-check-circle"></i>Construction Status: <?php echo $prow['construction_status'];?></li>
<li><i class="las la-check-circle"></i>Parking: <?php echo $prow['parking'];?></li>
<li><i class="las la-check-circle"></i>Advance/Security: <?php echo $prow['advance_security'];?></li>
<li><i class="las la-check-circle"></i>Maintenance Fee: <?php echo $prow['maintenance_fee'];?></li>
<li><i class="las la-check-circle"></i>Possession Date: <?php echo $prow['available_from'];?></li>
<li><i class="las la-check-circle"></i>Property Facing: <?php echo $prow['property_facing'];?></li>
<li><i class="las la-check-circle"></i>Property Age: <?php echo $prow['property_age'];?></li>
<li><i class="las la-check-circle"></i>Sale Type: <?php echo $prow['sale_type'];?></li>
<li><i class="las la-check-circle"></i>Preferred Tenant: <?php echo $prow['preferred_tenant'];?></li>
<li><i class="las la-check-circle"></i><?php if($prow['status']==0){echo '<span class="label label-warning">Pending</span>';}
elseif($prow['status']==1){echo '<span class="label label-success">Approved</span>';}
elseif($prow['status']==2){echo '<span class="label label-danger">Disapproved</span>';}
?></li>
</ul>
</div>
</div>
</div>
<div class="col-xl-12  col-lg-6 col-md-6">
<div class="card">
<div class="card-body">
    <img src="../property/<?php echo $prow['photo2'];?>" alt="" width="280">
    <img src="../property/<?php echo $prow['photo3'];?>" alt="" width="280">
</div>
</div>
</div>
<div class="col-xl-12  col-lg-6 col-md-6">
<div class="card">
<div class="card-body">
    <img src="../property/<?php echo $prow['photo4'];?>" alt="" width="280">
    <img src="../property/<?php echo $prow['photo5'];?>" alt="" width="280">
</div>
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
</body>
</html>
