<?php

//include function file 
    require_once('lib/functions.php');
	
	//create object of class to access functions of class
	$db = new db_functions();
	
	$flag = 0;
	
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Delivery</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
	<style>
	.success_msg1
{
	position:absolute;
	top:70px;
	padding:15px;
	width:400px;
	margin:auto;
	text-align:center;
	background-color:#6BD089;
	font-family:Garamond;
	font-size:25px;
	color:#000000;
	margin-bottom:25px;
	left:550px;
}
.failed_msg2
{
	position:absolute;
	top:70px;
	padding:15px;
	width:400px;
	margin:auto;
	text-align:center;
	background-color:#F47378;
	font-family:Garamond;
	font-size:25px;
	color:#000000;
	margin-bottom:25px;
	left:550px;
}

	</style>
</head>
<body>
      
      <div class="mid_container">
        <h1 class="table_heading">Customer Order - Report</h1> 
<?php

		
		if($flag==1)
		    {
	    ?>
			  <div class="success_msg1">Deleted Successful</div>
	    <?php
		    }
		else if($flag==2)
		    {
		?>
			   <div class="failed_msg2">Deletion Failed</div>

        <?php
		    }
		
		?>
        
	

<center><table border="1" cellspacing="0" cellpadding="12" >

  <thead>
  <br /><br />
  <th>Sr No</th>
  <th>Full Name </th>
  <th>Mobile No</th>
  <th>Address</th>
  <th>Message</th>
  <th>Date</th>
  <th>Time</th>
  
  </thead>

<tbody>
    <?php
	   $response_data = array();
	   $response_data = $db->get_contact_us();
	   
	   //print_r($response_data);
	   
	   if(!empty($response_data))
	   {
           $counter = 0;
		   foreach($response_data as $record)
		   {
			   $res_id             =  $response_data[$counter][0]; 
			   $res_full_name      =  $response_data[$counter][1]; 
			   $res_mobile_no      =  $response_data[$counter][2]; 
			   $res_address      =  $response_data[$counter][3]; 
			   $res_massage        =  $response_data[$counter][4];			   
			   $res_date           =  $response_data[$counter][5]; 
			   $res_time           =  $response_data[$counter][6]; 	     
			?>
            <tr>
			
               <td><?php echo $counter+1; ?></td>
               <td><?php echo $res_full_name; ?></td>
               <td><?php echo $res_mobile_no; ?></td>
               <td><?php echo $res_address; ?></td>
               <td><?php echo $res_massage; ?></td>
		       <td><?php echo $res_date; ?></td>
               <td><?php echo $res_time; ?></td>
		      
              
			    
            
            </tr>

            <?php			
				 
			   $counter++;
		   }
	   }
	   else
	   {
		   echo "No Data Found";
	   }
	?>


</tbody>
</table></center>
</div>
      
</body>
</head>
</html>