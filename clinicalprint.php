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

//echo $clinicname;



error_reporting(0);

include("config.php");

$patientid=$_GET['id'];

//echo $patientid;

?>





<body onload="javascript:window.print()">



<table width="700px" style="border:1px solid #BFBFBF ; padding:10px;" align="center" cellpadding="0" cellspacing="0">

  <tr>

    <td  valign="top"><!--<table width="100%" border="0" style="border-bottom:1px solid #CFCFCF" cellspacing="0" cellpadding="0" align="center">

      <tr>

        <td width="17%"><?  

$sql1=mysqli_query($dbcnx, "select mobileno,email,clinicname from admin_login where clinicname='$clinicname'") or die("select error".mysql_error());

$res1=mysqli_fetch_array($sql1, MYSQLI_ASSOC);

$sql=mysqli_query($dbcnx, "select address,bannerimage from bannerinfo where clinicname='$clinicname'") or die("select error".mysql_error());

 $res2=mysqli_fetch_array($sql, MYSQLI_ASSOC);

$res3=$res2['bannerimage'];

  //echo $res1;

  ?>

  <img src="images/uploaded/bannerimages/<? if($res3!=''){ echo $res3;}  else { echo "1359055599_surgeon.png";}?>" width="100" height="100" style="border:double #FFFFFF; border-radius:10px;" /></td>

        

        

        <td width="57%" align="center" valign="top"><font color="#FF3300" size="5"><b> Chennai Dental Centre</b>

		<? 

		//echo $res1['clinicname'];

		?>

        

        </font><br />

<? echo $res2['address'];?></br>



 </td>

        <td width="26%" valign="top">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Estd 2001</b>

        <table><tr><td align="">

<br/><b><img src="images/24h.jpg" width="40" align="top" height="40" style="padding-bottom:13px;" ></td><td >&nbsp;&nbsp;<font size="+1"><b>9381070890</b></font></td></tr>



</table><br />

<? 

//echo $res1['email'];

?>



</td>

      </tr>

    </table>--></td>

  </tr>

  <tr>



   <td align="left" valign="top" class="rightmidlarge">

  

  <div align="left">

	<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">

 <tr class="headtr">

   <td width="20%">&nbsp;Patient ID</td>

    <td width="20%">&nbsp;Patient Name</td>

	 <td width="20%">&nbsp;Clinicname</td>

    <td width="15%">&nbsp;Address</td>

    <td width="25%">&nbsp;Mobile No</td>

   	  </tr>

	  <?php

   $patientid=$_SESSION['patientid'];

   $clinicname=$_SESSION['clinicname'];

   $sql=mysqli_query($dbcnx, "select * from patient_registeration where patientid='$patientid'") or die("select error".mysql_error());

    $check=mysqli_num_rows($sql);

  if($check==0)
	{             

	}else{	

   while($row=mysqli_fetch_array($sql, MYSQLI_ASSOC))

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

											    <td class='headinnerpad'>$mobileno</td>

											</tr>";

											 }}?>

   

  </table>	

  <br /></br>

<strong>History</strong>											 

<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">

 <tr class="headtr">

     <td width="20%" class="heading1">&nbsp;Complaint</td>

	  <td width="20%" class="heading1">&nbsp;History</td>

    <td width="20%" class="heading1">&nbsp;Allergic</td>

    <td width="15%" class="heading1">&nbsp;Medication</td>

	 <td width="25%" class="heading1">&nbsp;Notes</td>

    

</tr>

   <?php

   
   
   $patientid=$_GET['patientid'];

   $_SESSION['patientid']=$patientid;

   $clinicname=$_SESSION['clinicname'];

   $sql=mysqli_query($dbcnx, "select * from patient_home where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysql_error());

    $check=mysqli_num_rows($sql);

  if($check==0)

						{			

		              

		                 }else{	

   while($row=mysqli_fetch_array($sql, MYSQLI_ASSOC))

   {

    $patientid=$row['patientid'];

	  $complaint=$row['complaint'];

	  $history=$row['history'];

	  $allergic=$row['allergic'];

	  $medication=$row['medication'];

	  $notes=$row['notes'];

	  

	echo "<tr class='headinnertr'>

										<td class='headinnerpad' >$complaint</td>

										<td class='headinnerpad'>$history</td>

										<td class='headinnerpad'>$allergic</td>

										   <td class='headinnerpad'>$medication</td>

											    <td class='headinnerpad'>$notes</td>

											</tr>";

											 }}?>

   

   </table>

  <br /><br /><br />   

  

  <strong>Clinical Findings</strong>											 

<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">

  <tr class="headtr">

<!-- <td width="10%" class="heading1">S.No</td>-->

     <td width="20%" class="heading1">Date</td>

	   <td width="30%"  class="heading1">Treatmentname</td>

     <td width="20%" class="heading1">Tooth No</td>

     <td width="30%" class="heading1">Notes</td>

	

	

  

    </tr>

	

   <?php

   $patientid=$_GET['patientid'];
   
   $cid=$_GET['id'];

   $clinicname=$_SESSION['clinicname'];

   $sql=mysqli_query($dbcnx, "select * from clinicalfinding where patientid='$patientid' and clinicname='$clinicname' and id='$cid'") or die("select error".mysql_error());

  

    $check=mysqli_num_rows($sql);

  if($check==0)

						{

				

		              

		                 }else{	

   while($row=mysqli_fetch_array($sql, MYSQLI_ASSOC))

   {

  // $id=$row['id'];

    $patientid=$row['patientid'];

	$date=date('d-m-Y',strtotime($row['cfdate']));

	  $pattype=$row['pattype'];

	  $teeth=$row['teeth'];

	  $note=$row['note'];

	  $note_other=$row['note_other'];

	  $auto_value=$row['auto_value'];

$res=substr_count($teeth, ',');

	  $notes=$row['notes'];

	  

	echo "<tr class='headinnertr'>

										

										   <td class='headinnerpad' >$date</td>

										    <td class='headinnerpad' >$note</td>

											 <td class='headinnerpad'>$teeth</td>

											  <td class='headinnerpad' >$auto_value  $note_other<br></td>

											</tr>";

											 }}?> 

											 </table>

											 <br /><br /><br />  

											

										  

 

											



   

        

<center>

</form>

  

   </td>

   </tr>

</table>







</body>

</html>

 <script type="text/javascript"> 

print() 

</script> 







