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
<?php include 'include/sidebar.php';?>
<div class="content-body">
<div class="container-fluid">
<div class="form-head d-md-flex mb-sm-4 mb-3 align-items-start">
<div class="mr-auto  d-lg-block">
<h2 class="text-black font-w600">Post Property</h2>
<p class="mb-0">Choose Property Status to list property</p>
</div>
<a href="<?php header("Refresh:0"); ?>" class="btn btn-primary rounded light mr-3">Refresh</a>
<a href="property-list.php" class="btn btn-primary rounded mr-3">Post Property List</a>
</div>
<div class="row">
<div class="col-xl-3 col-xxl-6 col-lg-6 col-sm-6">
    <a href="sale-post-property.php">
<div class="widget-stat card bg-secondary">
<div class="card-body p-4">
<div class="media">
<span class="mr-3">
<i class="flaticon-381-home-1"></i>
</span>
<div class="media-body text-white text-right">
<h3 class="text-white">For Sale</h3>
</div>
</div>
</div>
</div>
    </a>
</div>
<div class="col-xl-3 col-xxl-6 col-lg-6 col-sm-6">
   <a href="rent-post-property.php">
<div class="widget-stat card bg-success">
<div class="card-body p-4">
<div class="media">
<span class="mr-3">
<i class="flaticon-381-home"></i>
</span>
<div class="media-body text-white text-right">
<h3 class="text-white">For Rent</h3>
</div>
</div>
</div>
</div>
   </a>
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
