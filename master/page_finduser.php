<?php
include("config.php");
session_start(); 
include 'config.php';
$username = $_SESSION['username'];
$clinicname = $_SESSION['clinicname'];
	
$per_page = 10;
$sqlc = "show columns from admin_login";
$rsdc = mysqli_query($dbcnx, $sqlc);
$cols = mysqli_num_rows($rsdc);
$page = $_REQUEST['page'];

$start = ($page-1)*10;


	
if(empty($username))
{
$query = mysqli_query($dbcnx, "select * from admin_login where clinicname like '%$clinicname%' limit $start,10");
}
elseif(empty($clinicname))
{
	$query = mysqli_query($dbcnx, "select * from admin_login where username like '%$username%' limit $start,10");
}
else
{
	$query = mysqli_query($dbcnx, "select * from admin_login limit $start,10");
}

?>
 <table width="100%" align="center">
  <tr align="center" bgcolor="#CCCCCC">
     <td width="">User Name</td>
    <td width="">Clinic Name</td>
	<td width="">Mobile Number</td>
    <td width="">Created date</td>
	<td width="">Status</td>
  </tr>
  
</table>
<table width="100%" align="center">
 <?php
  include 'config.php';
  while($fet = mysqli_fetch_array($query, MYSQLI_ASSOC))
  {
	   
  ?>
  <tr>
    <td align="center"><?php echo $fet['username']; ?></td>
	 <td align="center"><?php echo $fet['clinicname']; ?></td>
	 <td align="center"><?php echo $fet['mobileno']; ?></td>
	 <td align="center"><?php echo $fet['createddate']; ?></td>
      <td align="center"><?php echo $fet['status']; ?></td>
  
  </tr><?php } ?>
        	
     
		
       
         </table>
        
	
	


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