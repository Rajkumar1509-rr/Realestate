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
<h2 class="text-black font-w600">Property Type List</h2>
<p class="mb-0">All Property Type Listed Below</p>
</div>
<a href="<?php header("Refresh:0"); ?>" class="btn btn-primary rounded light mr-3">Refresh</a>
<a href="add-property-type.php" class="btn btn-primary rounded mr-3">New Property Type</a>
</div>
<div class="row">
<div class="col-xl-6 col-xxl-12">
<div class="card">
<div class="card-header border-0 pb-0">
<h3 class="fs-20 text-black">Property Type List </h3>
</div>
<div class="card-body">
<div class="table-responsive">
<table id="example4" class="display min-w850">
<thead>
<tr>
<th>S.No</th>
<th>Title</th>
<th>Name</th>
<th>Created Date</th>

</tr>
</thead>
<tbody>
<?php
include '../include/config.php';
$userid=$_SESSION['user_id'];
$i=1;
$psql= mysqli_query($con, "SELECT * FROM `property_type`");
while ($prow= mysqli_fetch_assoc($psql))
{
?>
<tr>
<td><?php echo $i;?></td>
<td><?php echo $prow['title'];?></td>
<td><?php echo $prow['property_type'];?></td>
<td><?php echo date('Y-m-d', strtotime($prow['created_date']));?></td>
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
