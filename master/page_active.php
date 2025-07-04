<?php
include("config.php");
	
$per_page = 10;
$sqlc = "show columns from admin_login";
$rsdc = mysqli_query($dbcnx,  $sqlc);
$cols = mysqli_num_rows($rsdc);
$page = $_REQUEST['page'];

$start = ($page-1)*10;
$sql = "select * from admin_login order by admin_id limit $start,10";
$rsd = mysqli_query($dbcnx,  $sql);

	 $check=mysqli_num_rows($rsd);
						if($check==0)
						{
						$Msg="No Records Found!";
		                echo "<div>". $Msg ."</div>";
		                 }else{						
      
							while($rows=mysqli_fetch_array($rsd, MYSQLI_ASSOC))
							  {   
							     
							      $admin_id=($rows['admin_id']);
								  $username=($rows['username']);
								  $clinicname=($rows['clinicname']);
								   $createddate=($rows['createddate']);
								  $modifieddate=($rows['modifieddate']);
								  $status=($rows['status']);
								 				 
								 if($status=='Active')
								 {
								 
								
								 				  
								  echo "  <div><table width='100%' border='0'   align='center' cellpadding='0' cellspacing='0' style='border-left:1px solid #dddddd;border-right:1px solid #dddddd' >
								          <tr class='headinnertr'>
										   <td class='headinnerpad' width='20%'>$username</td>
										     <td class='headinnerpad' width='20%'>$clinicname</td>
										    <td class='headinnerpad' width='20%'>$createddate</td>
											 <td class='headinnerpad' width='20%'>$modifieddate</td>
											 <td class='headinnerpad' width='20%'><a href=\"activeusers.php?action=submit&admin_id=$admin_id\" style='text-decoration:none'>$status</a></td>
										 					 	
										
								</tr>";
								}
								else
								{
								}
										
						
						}
					}
				?>
 
 
        	
     
		
       
         
        
	
	


<script type="text/javascript">
$(document).ready(function(){
	
	var Timer  = '';
	var selecter = 0;
	var Main =0;
	
	bring(selecter);
	
});

function bring ( selecter )
{	
	$('div.shopp:eq(' + selecter + ')').stop().animate({
		opacity  : '1.0',
		height: '60px'
		
	},300,function(){
		
		if(selecter < 6)
		{
			clearTimeout(Timer); 
		}
	});
	
	selecter++;
	var Func = function(){ bring(selecter); };
	Timer = setTimeout(Func, 20);
}

</script>