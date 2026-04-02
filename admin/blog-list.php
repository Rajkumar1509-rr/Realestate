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
<h2 class="text-black font-w600">Blog List</h2>
<p class="mb-0">All Latest information and news Listed Below</p>
</div>
<a href="<?php header("Refresh:0"); ?>" class="btn btn-primary rounded light mr-3">Refresh</a>
<a href="add-blog.php" class="btn btn-primary rounded mr-3">New Blog</a>
</div>
<div class="row">
<div class="col-xl-6 col-xxl-12">
<div class="card">
<div class="card-header border-0 pb-0">
<h3 class="fs-20 text-black">Blog List </h3>
</div>
<div class="card-body">
<div class="table-responsive">
<table id="example4" class="display min-w850">
<thead>
<tr>
<th>S.No</th>
<th>Title</th>
<th>Image</th>
<th>Description</th>
<th>Created Date</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php
include '../include/config.php';
$userid=$_SESSION['user_id'];
$i=1;
$psql= mysqli_query($con, "SELECT * FROM `blog` ORDER BY `id` DESC");
while ($prow= mysqli_fetch_assoc($psql))
{
?>
<tr>
<td><?php echo $i;?></td>
<td><?php echo $prow['title'];?></td>
<td><img src="blog/<?php echo $prow['image'];?>" width="200"></td>
<td><?php echo $prow['description'];?></td>
<td><?php echo date('Y-m-d', strtotime($prow['created_date']));?></td>
<td>
											<div class="dropdown ml-auto">
												<div class="btn-link" data-toggle="dropdown" >
													<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
														<path d="M11.0005 12C11.0005 12.5523 11.4482 13 12.0005 13C12.5528 13 13.0005 12.5523 13.0005 12C13.0005 11.4477 12.5528 11 12.0005 11C11.4482 11 11.0005 11.4477 11.0005 12Z" stroke="#3E4954" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
														<path d="M18.0005 12C18.0005 12.5523 18.4482 13 19.0005 13C19.5528 13 20.0005 12.5523 20.0005 12C20.0005 11.4477 19.5528 11 19.0005 11C18.4482 11 18.0005 11.4477 18.0005 12Z" stroke="#3E4954" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
														<path d="M4.00049 12C4.00049 12.5523 4.4482 13 5.00049 13C5.55277 13 6.00049 12.5523 6.00049 12C6.00049 11.4477 5.55277 11 5.00049 11C4.4482 11 4.00049 11.4477 4.00049 12Z" stroke="#3E4954" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
													</svg>
												</div>
												<div class="dropdown-menu dropdown-menu-right">
                                                                                                    <a class="dropdown-item text-black" href="edit-blog.php?Id=<?php echo $prow['id'];?>">Edit</a>
                                                                                                        	<a class="dropdown-item text-black" href="view-blog.php?Id=<?php echo $prow['id'];?>">View</a>
													<a class="dropdown-item text-black" href="delete-blog.php?Id=<?php echo $prow['id'];?>">Delete</a>
												</div>
											</div>
										</td>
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
