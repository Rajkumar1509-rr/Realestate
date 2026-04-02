<?php
include '../include/config.php';
$output = '';
if(isset($_POST["export"]))
{
 $query = "SELECT * FROM property_lead";
 $result = mysqli_query($con, $query);
 if(mysqli_num_rows($result) > 0)
 {
  $output .= '
   <table class="table" bordered="1">  
                    <tr>  
                         <th>Property ID</th>  
                         <th>Seller ID</th>  
                         <th>Name</th>  
       <th>Email</th>
       <th>Mobile</th>
       <th>Received Date</th>
                    </tr>
  ';
  while($row = mysqli_fetch_array($result))
  {
   $output .= '
    <tr>  
                         <td>'.$row["property_id"].'</td>  
                         <td>'.$row["seller_id"].'</td>  
                         <td>'.$row["name"].'</td>  
       <td>'.$row["email"].'</td>  
       <td>'.$row["mobile"].'</td>
           <td>'.$row["created_date"].'</td>
                    </tr>
   ';
  }
  $output .= '</table>';
  header('Content-Type: application/xls');
  header('Content-Disposition: attachment; filename=download.xls');
  echo $output;
 }
}

?>