<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";

include("config.php");
error_reporting(1);
	
$per_page = 10;
$sqlc = "show columns from patient_registeration";
$rsdc = mysqli_query($dbcnx, $sqlc);
$cols = mysqli_num_rows($rsdc);
$page = $_REQUEST['page'];
$start = ($page-1)*10;
$clinicname=$_SESSION['clinicname'];

$id =$_SESSION['id'] ;
$name = $_SESSION['name'] ;
$mobile = $_SESSION['mobile'];


if(empty($id) && empty($name))
{
$rsd = mysqli_query($dbcnx, "select * from patient_registeration where mobileno like '%$mobile%' and clinicname='$clinicname' limit $start,10");
}
elseif(empty($mobile) && empty($name))
{
	$rsd = mysqli_query($dbcnx, "select * from patient_registeration where patientid = '$id' and clinicname='$clinicname' limit $start,10");
}
elseif(empty($id) && empty($mobile))
{
	$rsd = mysqli_query($dbcnx, "select * from patient_registeration where patientname like '%$name%' and clinicname='$clinicname' limit $start,10");
}
else
{
	$rsd = mysqli_query($dbcnx, "select * from patient_registeration where clinicname='$clinicname' limit $start,10");
}

?>
<div align="right"><a href="patientlist.php" style="text-decoration:none"><img src="images/printButton.gif" /></a></div>
<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
 <tr class="headtr">
  <td width="10%">Next</td>
    <td width="20%">Patient ID</td>
    <td width="20%">Patient Name</td>
    <td width="20%">Address</td>
    <td width="20%">Mobile No</td>
    <td width="10%">Delete</td>
  </tr>
  </table>
   <table width='100%' border='0'     align='center' cellpadding='0' cellspacing='0' style='border-left:1px solid #dddddd;border-right:1px solid #dddddd' >
<?
  include 'config.php';
    $check=mysqli_num_rows($rsd);
  if($check==0)
						{
						$Msg="No Records Found!";
		                echo "<div>". $Msg ."</div>";
		                 }else{	
  while($fet = mysqli_fetch_array($rsd, MYSQLI_ASSOC))
  {
	  $patientid=$fet['patientid'];
	  $patientname=$fet['patientname'];
	  $address=$fet['address'];
	  $mobileno=$fet['mobileno'];
	  $_SESSION['patientid']=$patientid;
  
  ?>
	


	<table width="100%" align="center">
	<?  echo "<tr class='headinnertr'><td class='headinnerpad' width='10%'><a href=\"patient_home_old.php?patientid=$patientid\"><img src='images/icon/next.png' height='18' width='18'></a></td>
										<td class='headinnerpad' width='20%'>$patientid</td>
										   <td class='headinnerpad' width='20%'>$patientname</td>
										    <td class='headinnerpad' width='20%'>$address</td>
											 <td class='headinnerpad' width='20%'>$mobileno</td>
											 <td class='headinnerpad' width='10%'><a href=\"pat_search.php?action=submit&patientid=$patientid\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>	
											 
								</tr></a>";
										
						}}?>
	
	
		
      
</table><center> <? if($msg!='') echo $msg; ?></center> 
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