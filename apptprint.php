

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Print</title>
<style type="text/css">
body{ font-family:Arial, Helvetica, sans-serif; font-size:12px; color: #000000; background:
#FFFFFF;}

.headtr{ 
	background:#666666; 
	font-family:Arial, Helvetica, sans-serif ; 
	text-align:left; 
	font-size:12px; 
	font-weight:bold; 
	height:30px; 
	color:#FFFFFF; 
	border-top:1px solid #000000;
	 }	
	 
.headinnertr{ 
	background: #ffffff; 
	font-family:verdana,arial,sans-serif ;
	text-align:left; 
	font-size:11px; 
	font-weight:normal; 
	height:30px; 
	color: #333333;
	padding-left:10px; 
	border-bottom:1px solid  #CCCCCC; 
	background: url(../images/trreapet.jpg) bottom repeat-x }

.headinnertr:hover{ 
	background: #dbe6e8; 
	font-family:verdana,arial,sans-serif; 
	font-size:11px; 
	font-weight:normal; 
	height:30px; 
	color: #333333; 
	padding-left:10px;}


.headinnertrinactive{  
	font-family:verdana,arial,sans-serif ; 
	font-size:11px; 
	font-weight:normal; 
	height:60px; color: #333333;
	padding-left:10px; 
	border-bottom:1px solid  #CCCCCC; 
	background:#fdd8c1 url(../images/headinactive.png) bottom repeat-x ; 
	text-align:left;
}
.headinnertrinactive:hover{ 
	background: #dbe6e8; 
	font-family:verdana,arial,sans-serif; 
	font-size:11px; 
	font-weight:normal; 
	height:60px; 
	color: #333333; 
	padding-left:10px;
	}
.headinnerpadinactive{  
	height:60px; 
	padding-left:5px;
	text-align:left; }

.headinnerpad{   
	padding-top:5px; 
	padding-bottom:5px; 
	padding-left:5px;
	text-align:left; }
	
.headinnerpadimage	{padding-left:5px;text-align: center; }
	

</style>
</head>


<?php session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
$clinicname=$_SESSION['clinicname'];

error_reporting(1);
include("config.php");
$appid=$_GET['appid'];
?>
<body onLoad="window.print();">


<table width="700px" style="border:1px solid #BFBFBF ; padding:10px;" align="center" cellpadding="0" cellspacing="0">
 <!-- <tr>
    <td height="143" valign="top"></td>
  </tr>-->
  <tr>
    <td><table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
 <tr class="headtr">
    <td width="30%" class="heading1">&nbsp;Treatment Name</td>
    <td width="30%" class="heading1">&nbsp;Doctorname</td>
    <td width="20%" class="heading1">&nbsp;Appt Date</td>
    <td width="20%" class="heading1">&nbsp;Appt Time</td>
	  
  </tr>
  </table> </td>
  </tr>
  <tr>
    <td><table width='100%' border='0'   align='center' cellpadding='0' cellspacing='0'  style='border-left:1px solid #dddddd;border-bottom:1px solid #dddddd;border-right:1px solid #dddddd'>
  
  <?php
    include 'config.php';
$appid=$_GET['appid'];
  $query1 ="select appid,patientid,treatmentname,doctorname,appointmentdate,time from patientappointment where appid='$appid'" ;
  $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());
    $check=mysqli_num_rows($result);
  if($check==0)
						{
						$Msg="<font color='#CC3300'>No Records Found!</font>";
		              
		                 }else{	
while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))
{
$appid=$fet['appid'];
$patientid=$fet['patientid'];
$treatmentname=$fet['treatmentname'];
$doctorname=$fet['doctorname']; 
$appointmentdate=$fet['appointmentdate']; 
 $time=$fet['time']; 
 
   echo " <tr class='headinnertr'>
                                          
										   <td class='headinnerpad' width='30%'>$treatmentname</td>
										   <td class='headinnerpad' width='30%'>$doctorname</td>
										   <td class='headinnerpad' width='20%'>$appointmentdate</td>
											<td class='headinnerpad' width='20%'>$time</td>
										 
											 
										 						 	
														 	
										
								</tr>";
  
  
 
 }} ?>
</table>
</td></tr></table>

</body>
</html>
