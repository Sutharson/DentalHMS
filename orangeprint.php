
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


<?php 
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
$clinicname=$_SESSION['clinicname'];

error_reporting(1);
include("config.php");
$patientid=$_GET['patientid'];
?>


<body onLoad="window.print();">
<div id="centercontent">
<table width="100%" border="0" cellpadding="0" cellspacing="0">
 <!-- <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>-->
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
  <!--<div align="center" ><?php $patientid=$_GET['patientid']; $sql=mysqli_query($dbcnx,"select * from patient_profile where patientid='$patientid'") or die("select error".mysqli_error());
  $res=mysqli_fetch_array($sql,MYSQLI_ASSOC);?>
  <font color="#FF3300" size="5" >&nbsp;&nbsp; Chennai Dental Centre</font><br /><br /><?php echo $res['pat_name'];?></div>-->
  <div align="left">
	<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
 <tr class="headtr">
   <td width="8%">&nbsp;Patient ID</td>
    <td width="10%">&nbsp;Patient Name</td>
	 <td width="10%">&nbsp;Clinicname</td>
    <td width="15%">&nbsp;Address</td>
    <td width="15%">&nbsp;Mobile No</td>
    <td width="13%">&nbsp;Reason</td>
    
    
   	  </tr>
	  <?php
   //$patientid=$_GET['patientid'];
   $clinicname=$_SESSION['clinicname'];
   $sql=mysqli_query($dbcnx,"select * from patient_registeration where  clinicname='$clinicname' and status='deactive' order by createddate ") or die("select error".mysqli_error());
    $check=mysqli_num_rows($sql);
  if($check==0)
						{
						
		              
		                 }else{	
   while($row=mysqli_fetch_array($sql,MYSQLI_ASSOC))
   {
    $patientid=$row['patientid'];
	  $patientname=$row['patientname'];
	  $clinicname=$row['clinicname'];
	  $address=$row['address'];
	  $mobileno=$row['mobileno'];
	  
	  
	echo "<tr class='headinnertr' onclick=window.location.href='profile_old?patientid=$patientid'  style='cursor:pointer';>
										<td class='headinnerpad' >$patientid</td>
										<td class='headinnerpad'>$patientname</td>
										<td class='headinnerpad'>$clinicname</td>
										   <td class='headinnerpad'>$address</td>
											    <td class='headinnerpad'>$mobileno</td> ";?>
                                                <td class='headinnerpad' width='18%'><?php $sql =mysqli_query( $dbcnx,"SELECT  * FROM  orange where id = '$patientid'  ");
											  // echo "SELECT  * FROM orange where id = '$patientid'  ";
                                               while( $reason = mysqli_fetch_array($sql,MYSQLI_ASSOC)){
											   
											   $reason = $reason['reason'];
											   echo  $reason; }?></td>
                                                
												 
											
                                          </tr>
											<?php }}?>
   
  </table>	
  <br /></br>

 
										  

  
   

   
        
<center>
</form>
  
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
  </tr>
  
</table>

</div>












