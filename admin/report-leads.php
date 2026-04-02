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
<h2 class="text-black font-w600">Property Lead Report</h2>
<p class="mb-0">Choose date and Download Excel File </p>
</div>
<a href="<?php header("Refresh:0"); ?>" class="btn btn-primary rounded light mr-3">Refresh</a>
<a href="property-leads.php" class="btn btn-primary rounded mr-3">Property Leads List</a>
</div>
<div class="row">
<div class="col-xl-6 col-xxl-12">
<div class="card">
<div class="card-header border-0 pb-0">
<h3 class="fs-20 text-black">Property Lead Report </h3>
</div>
<div class="card-body">
    <form action="" method="POST" class="form">
					<div class="box-body">
						<div class="row">
                                      
						  <div class="col-md-6">
							<div class="form-group">
							  <label>From Date</label>
							  <input type="date" class="form-control" name="from_date" id="from_date">
							</div>
						  </div>
						  <div class="col-md-6">
							<div class="form-group">
							  <label>To Date</label>
                                                          <input type="date" class="form-control" name="to_date" id="to_date">
							</div>
						  </div>
						</div>
				
			
					</div>
					<!-- /.box-body -->
					<div class="box-footer text-right">
					<input type="submit" name="submit" value="Search" class="btn btn-primary">
					</div>  
                </form>	
     <?php 
                if(isset($_POST['submit'])){
                                	$from_date = mysqli_real_escape_string($con,$_POST['from_date']);
                        $to_date = mysqli_real_escape_string($con,$_POST['to_date']);
                       
                    $i=1;  
echo '<form action="download-export.php" method="post" class="pt-3">
    <input type="hidden" name="from_date" value='.$from_date.'>
        <input type="hidden" name="to_date" value='.$to_date.'>
<button type="submit" id="export" name="export"  value="Download Excel" class="btn btn-success rounded pull-right mb-3">Download Excel</button>
</form><div class="table-responsive pt-4">
<table id="example4" class="display min-w850">
<thead>
<tr>
<th>S.No</th>
<th>Property ID</th>
<th>Seller ID</th>
<th>Name</th>
<th>Email</th>
<th>Mobile</th>
<th>Received Date</th>
</tr>
</thead>
<tbody>';
$i=1;
$query=mysqli_query($con, "SELECT * FROM `property_lead` WHERE created_date>='$from_date' AND created_date<='$to_date'");
while( $item = mysqli_fetch_array($query) ) {
echo '<tr>
<td>'.$i.'</td>
<td>'.$item ["property_id"].'</td>
<td>'.$item ["seller_id"].'</td>
<td>'.$item ["name"].'</td>
<td>'.$item ["email"].'</td>
<td>'.$item ["mobile"].'</td>
<td>'.$item ["created_date"].'</td>
</tr>';
$i++; } 
echo '</tbody>
</table>
                </div>';}
?>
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
