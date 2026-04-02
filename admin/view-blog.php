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
$psql= mysqli_query($con, "SELECT * FROM `blog` WHERE `id`='$id'");
$prow= mysqli_fetch_assoc($psql);
?>
<div class="content-body">
<div class="container-fluid">
<div class="form-head page-titles d-flex  align-items-center">
<div class="mr-auto  d-lg-block">
<h2 class="text-black font-w600">Blog View</h2>
</div>
<a href="<?php header("Refresh:0"); ?>" class="btn btn-primary rounded light mr-3">Refresh</a>
<a href="blog-list.php" class="btn btn-primary rounded mr-3">Blog List</a>
</div>
<div class="row">
<div class="col-xl-12 col-xxl-12">
<div class="row">
<div class="col-xl-12">
<div class="card">
<div class="card-body">
<div class="front-view">
<img src="blog/<?php echo $prow['image'];?>" alt="">
</div>
<a href="javascript:void(0);" class="btn btn-primary rounded mt-3 mb-4">Posted Date - <?php echo $prow['created_date'];?></a>
<div class="d-md-flex d-block mb-sm-5 mb-3">
<div class="mr-auto mb-md-0 mb-4">
<h2 class="font-w600 text-black"><?php echo $prow['title'];?></h2>
</div>
</div>
<h4 class="text-black fs-20 font-w600">Description</h4>
<p>
<?php echo $prow['description'];?>
</p>
<h4 class="text-black fs-20 font-w600">Content</h4>
<p>
<?php echo $prow['content'];?>
</p>
</div>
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
