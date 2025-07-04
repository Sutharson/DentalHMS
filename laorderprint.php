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
$id=$_GET['order_id'];
$cno=$_GET['cno'];
echo $cno;
?>
<body onLoad="window.print();">


<table width="700px" style="border:1px solid #BFBFBF ; padding:10px;" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td height="143" valign="top"><table width="100%" border="0" style="border-bottom:1px solid #E2E2E2" cellspacing="0" cellpadding="0" align="center">
<tr>
<td width="17%">
<?php
$sql1=mysqli_query($dbcnx,"select mobileno,email,clinicname from admin_login where clinicname='$clinicname'") or die("select error".mysqli_error());
$res1=mysqli_fetch_array($sql1,MYSQLI_ASSOC);
 $sql=mysqli_query($dbcnx,"select address,bannerimage from bannerinfo where clinicname='$clinicname'") or die("select error".mysqli_error());
  $res2=mysqli_fetch_array($sql,MYSQLI_ASSOC);
  $res3=$res2['bannerimage'];
  //echo $res1;
  ?>
  <img src="images/uploaded/bannerimages/<?php if($res3!=''){ echo $res3;}  else { echo "1359055599_surgeon.png";}?>" width="100" height="100" style="border:double #FFFFFF; border-radius:10px;" /></td>

  <td width="76%" align="center" valign="top"><font color="#FF3300" size="3">Chennai Dental Centre</font><br />
  <table><tr>
          <td width="76%" align="center" valign="top">
          No. 1/5 Besant Avenue Road, Adyar, Chennai - 600 020.044 - 24901111/24901112 </br> Land Mark : - Near to Royal Enfield Showroom</td><tr></table>
          </td>
          
        
  </tr>

</table></td>
  </tr>
  
  
  <?php 
  
  $id=$_GET['order_id'];
//echo $id;
$id = $id;
//echo "select * from patient_laborder where order_id = '$id' ";
$sql1=mysqli_query($dbcnx,"select * from patient_laborder where order_id = '$id' ") or die("select error".mysqli_error());
$sql1 = mysqli_fetch_array($sql1,MYSQLI_ASSOC);
$patid = $sql1['patientid'];

$sql2=mysqli_query($dbcnx,"select * from  patient_registeration where patientid = '$patid' ") or die("select error".mysqli_error());
$sql2 = mysqli_fetch_array($sql2,MYSQLI_ASSOC);
$age = $sql2['age'];
$gender = $sql2['gender'];

$patientname = $sql2['patientname'];
$clinicname = $sql1['clinicname'];
$remarks = $sql1['remarks'];
$created_date = $sql1['created_date'];
$order_date	 = $sql1['order_date'];
$delivery_date = $sql1['delivery_date'];
$labname = $sql1['labname'];
$doctorname = $sql1['doctorname'];
//echo $doctorname;

$contactno = $sql1['contactno'];
$Enclosedwith = $sql1['Enclosedwith'];
$restoration = $sql1['restoration'];
$toothno = $sql1['toothno'];
$shade = $sql1['shade'];
$material = $sql1['material'];
$stage = $sql1['stage'];



  ?>
  <tr>
    <td>
    <table width="691">
    <tr>
    <td width="161">&nbsp;<strong> <strong>Patient Id :</strong> <?php echo $patid;  ?></strong> </td>
    <td width="242" height="30"  >&nbsp;<strong>Patient Name :  <?php echo $patientname;  ?></strong> </td>
    <td width="108">&nbsp;<strong>Age : <?php echo $age;  ?> </strong></td>
	<td width="160">&nbsp;<strong>Gender : <?php echo $gender;  ?></strong></td></tr>
    
    </table>
    
    
    <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
    
  <tr class="headtr"  >
  
	  
		         <td width="10%" class="heading1">&nbsp;Patient Name</td>
                <td width="10%"  class="heading1">&nbsp;Order Date</td>
				<td width="10%" class="heading1">&nbsp;Delivery Date</td>  
                <td width="10%" classs="heading1">&nbsp;Lab</td> 
                 <td width="10%" class="heading1">&nbsp;Doctor Name</td>
                 <td width="10%" class="heading1">&nbsp;Contact No</td>
	  
  </tr>
  <tr>
  
  <td width="10%" height="70" >&nbsp; <?php echo $patientname;  ?></td>
		         <td width="10%" >&nbsp; <?php  echo $order_date	;  ?></td>
                <td width="10%" >&nbsp; <?php echo $delivery_date	;  ?></td>
                <td width="10%" >&nbsp;<?php echo $labname	;  ?></td> 
                 <td width="10%" >&nbsp;<?php echo strtoupper("$doctorname");  ?></td>
                 <td width="10%" >&nbsp;<?php echo $cno	;  ?></td>
  
  </tr>
  
  </table>
    </td>
  </tr>
  
  <tr>
    <td><table  width="100%" height="87" border="0" align="center" cellpadding="0" cellspacing="0">
  <tr class="headtr" bgcolor="#333333">
  
	  <td width="10%"  class="heading1">&nbsp;Enclosed with</td>
		         <td width="10%" class="heading1">&nbsp;Tooth No</td>
                <td width="10%" class="heading1">&nbsp;Shade</td>
				
	  
  </tr>
  
<tr>
  
  <td height="72" width="10%" >&nbsp;<?php echo $Enclosedwith	;  ?></td>
		         <td width="10%" >&nbsp;<?php echo $toothno	;  ?></td>
                <td width="10%" >&nbsp;<?php echo $shade	;  ?></td>
                
  
  </tr>
  
  
  
  </table>
    </td>
  </tr>
  
  
  <tr>
    <td><table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
  <tr class="headtr" bgcolor="#333333">
  <td width="10%" class="heading1">&nbsp;Restoration Type</td>
	  <td width="10%" class="heading1">&nbsp;Nature of Work</td>
		         <td width="10%" class="heading1">&nbsp;Stage</td>
                
				
	  
  </tr>
  
  <tr>
  
  <td height="80" width="10%" >&nbsp;<?php echo $restoration	;  ?></td>
		         <td width="10%" >&nbsp;<?php echo $material	;  ?></td>
                  <td width="10%" >&nbsp;<?php echo $stage	;  ?></td>
                
  
  </tr>
   <tr>
  <table width="100%">
  <tr class="headtr" bgcolor="#333333">
  <td  class="heading1"  width="10%" >&nbsp;<strong>Specification :</strong></td>
		         </tr>
  
  </tr>
  <tr>
  <td height="100" width="10%" >&nbsp;<?php echo $remarks	;  ?></td>
		         </tr></table>
  
  </tr>
  
  
  
  </table>
    </td>
  </tr>
  
 
(This Lap Order valid only with Doctor Signature and Seal)  
</table>



</body>
</html>

