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
include '../include/config.php';?>
?>
<div class="content-body">
<div class="container-fluid">
<div class="form-head d-md-flex mb-sm-4 mb-3 align-items-start">
<div class="mr-auto  d-lg-block">
<h2 class="text-black font-w600">Dashboard</h2>
<p class="mb-0">Welcome to Chennai Props Experts Account</p>
</div>
<a href="<?php header("Refresh:0"); ?>" class="btn btn-primary rounded light mr-3">Refresh</a>
<a href="post-property.php" class="btn btn-primary rounded mr-3">Post Property</a>
</div>
<div class="row">
<div class="col-xl-6 col-xxl-12">
<div class="row">
<div class="col-xl-12">
<div class="card bg-danger property-bx text-white">
<div class="card-body">
<div class="media d-sm-flex d-block align-items-center">
<span class="mr-4 d-block mb-sm-0 mb-3">
<svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M31.8333 79.1667H4.16659C2.33325 79.1667 0.833252 77.6667 0.833252 75.8333V29.8333C0.833252 29 1.16659 28 1.83325 27.5L29.4999 1.66667C30.4999 0.833332 31.8333 0.499999 32.9999 0.999999C34.3333 1.66667 34.9999 2.83333 34.9999 4.16667V76C34.9999 77.6667 33.4999 79.1667 31.8333 79.1667ZM7.33325 72.6667H28.4999V11.6667L7.33325 31.3333V72.6667Z" fill="white"/>
<path d="M75.8333 79.1667H31.6666C29.8333 79.1667 28.3333 77.6667 28.3333 75.8334V36.6667C28.3333 34.8334 29.8333 33.3334 31.6666 33.3334H75.8333C77.6666 33.3334 79.1666 34.8334 79.1666 36.6667V76C79.1666 77.6667 77.6666 79.1667 75.8333 79.1667ZM34.9999 72.6667H72.6666V39.8334H34.9999V72.6667Z" fill="white"/>
<path d="M60.1665 79.1667H47.3332C45.4999 79.1667 43.9999 77.6667 43.9999 75.8334V55.5C43.9999 53.6667 45.4999 52.1667 47.3332 52.1667H60.1665C61.9999 52.1667 63.4999 53.6667 63.4999 55.5V75.8334C63.4999 77.6667 61.9999 79.1667 60.1665 79.1667ZM50.6665 72.6667H56.9999V58.8334H50.6665V72.6667Z" fill="white"/>
</svg>
</span>
<div class="media-body mb-sm-0 mb-3 mr-5">
<h4 class="fs-22 text-white">Total Properties</h4>
</div>
    <span class="fs-46 font-w500"><?php $prosql= mysqli_query($con, "SELECT * FROM `property`");
            $procount=mysqli_num_rows($prosql);
            echo $procount;
            ?></span>
</div>
</div>
</div>
</div>
<div class="col-sm-12 col-md-6">
<div class="card">
<div class="card-body">
<div class="media align-items-center">
<div class="media-body mr-3">
<h2 class="fs-36 text-black font-w600"><?php $prsql= mysqli_query($con, "SELECT * FROM `property` WHERE `property_status`='Sale'");
            $prcount=mysqli_num_rows($prsql);
            echo $prcount;
            ?></h2>
<p class="fs-18 mb-0 text-black font-w500">Properties for Sale</p>
</div>
</div>
</div>
</div>
</div>
<div class="col-sm-12 col-md-6">
<div class="card">
<div class="card-body">
<div class="media align-items-center">
<div class="media-body mr-3">
<h2 class="fs-36 text-black font-w600"><?php $ppsql= mysqli_query($con, "SELECT * FROM `property` WHERE `property_status`='Rent'");
            $ppcount=mysqli_num_rows($ppsql);
            echo $ppcount;
            ?></h2>
<p class="fs-18 mb-0 text-black font-w500">Properties for Rent</p>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="col-xl-3 col-xxl-6 col-lg-6 col-sm-6">
<div class="widget-stat card bg-info">
<div class="card-body p-4">
<div class="media">
<span class="mr-3">
<i class="flaticon-381-home-1"></i>
</span>
<div class="media-body text-white text-right">
<p class="mb-1">Total Apartments</p>
<h3 class="text-white"><?php $pasql= mysqli_query($con, "SELECT * FROM `property` WHERE `property_type`='Apartments'");
            $pacount=mysqli_num_rows($pasql);
            echo $pacount;
            ?></h3>
</div>
</div>
</div>
</div>
</div>
<div class="col-xl-3 col-xxl-6 col-lg-6 col-sm-6">
<div class="widget-stat card bg-success">
<div class="card-body p-4">
<div class="media">
<span class="mr-3">
<i class="flaticon-381-home"></i>
</span>
<div class="media-body text-white text-right">
<p class="mb-1">Total Independent House</p>
<h3 class="text-white"><?php $phsql= mysqli_query($con, "SELECT * FROM `property` WHERE `property_type`='Independent House'");
            $phcount=mysqli_num_rows($phsql);
            echo $phcount;
            ?></h3>
</div>
</div>
</div>
</div>
</div>
<div class="col-xl-3 col-xxl-6 col-lg-6 col-sm-6">
<div class="widget-stat card bg-green">
<div class="card-body p-4">
<div class="media">
<span class="mr-3">
<i class="flaticon-381-location"></i>
</span>
<div class="media-body text-white text-right">
<p class="mb-1">Total Land / Plots</p>
<h3 class="text-white"><?php $plsql= mysqli_query($con, "SELECT * FROM `property` WHERE `property_type`='Land / Plots'");
            $plcount=mysqli_num_rows($plsql);
            echo $plcount;
            ?></h3>
</div>
</div>
</div>
</div>
</div>
<div class="col-xl-3 col-xxl-6 col-lg-6 col-sm-6">
<div class="widget-stat card bg-secondary">
<div class="card-body p-4">
<div class="media">
<span class="mr-3">
<i class="flaticon-381-location-1"></i>
</span>
<div class="media-body text-white text-right">
<p class="mb-1">Total Commercial Property</p>
<h3 class="text-white"><?php $pcsql= mysqli_query($con, "SELECT * FROM `property` WHERE `property_type`='Commercial Property'");
            $pccount=mysqli_num_rows($pcsql);
            echo $pccount;
            ?></h3>
</div>
</div>
</div>
</div>
</div>
<div class="col-xl-6 col-xxl-12">
<div class="card">
<div class="card-header border-0 pb-0">
<h3 class="fs-20 text-black">Property For Sale List </h3>
</div>
<div class="card-body">
<div class="table-responsive">
<table id="example4" class="display min-w850">
<thead>
<tr>
<th>S.No</th>
<th>Property ID</th>
<th>Type</th>
<th>Location </th>
<th>Zone </th>
<th>Post Date</th>
</tr>
</thead>
<tbody>
    <?php
    $i=1;
$psql= mysqli_query($con, "SELECT * FROM `property` WHERE `property_status`='Sale' ORDER BY id DESC");
while ($prow= mysqli_fetch_assoc($psql))
{
?>
<tr>
<td><?php echo $i;?></td>
<td><?php echo $prow['property_id'];?></td>
<td><?php echo $prow['property_type'];?></td>
<td><?php echo $prow['location'];?></td>
<td><?php echo $prow['zone'];?></td>
<td><?php echo date('Y-m-d', strtotime($prow['created_date']));?></td>
</tr>
<?php $i++;} ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
<div class="col-xl-6 col-xxl-12">
<div class="card">
<div class="card-header border-0 pb-0">
<h3 class="fs-20 text-black">Property For Rent List </h3>
</div>
<div class="card-body">
<div class="table-responsive">
<table id="example4" class="display min-w850">
<thead>
<tr>
<th>S.No</th>
<th>Property ID</th>
<th>Type</th>
<th>Location </th>
<th>Zone </th>
<th>Post Date</th>
</tr>
</thead>
<tbody>
  <?php
    $i=1;
$prrsql= mysqli_query($con, "SELECT * FROM `property` WHERE `property_status`='Rent' ORDER BY id DESC");
while ($prrrow= mysqli_fetch_assoc($prrsql))
{
?>
<tr>
<td><?php echo $i;?></td>
<td><?php echo $prrrow['property_id'];?></td>
<td><?php echo $prrrow['property_type'];?></td>
<td><?php echo $prrrow['location'];?></td>
<td><?php echo $prrrow['Zone'];?></td>
<td><?php echo date('Y-m-d', strtotime($prrrow['created_date']));?></td>
</tr>
<?php $i++; } ?>
</tbody>
</table>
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
