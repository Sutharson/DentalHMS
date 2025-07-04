<?php session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(0);
include("config.php");
$clinicname=$_SESSION['clinicname'];
$patientid=$_SESSION['patientid'];
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title><?php echo $res['clinicname']; ?></title>

<style type="text/css">
body
{ 
font-family:Arial, Helvetica, sans-serif; 
font-size:12px; 
}
</style>
</head>
<body class="twoColElsLtHdr" onload="javascript:window.print()">

<table width="800" border="1" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td><table width="800" border="0" cellspacing="0" cellpadding="0" align="center">
  <tr>
    <td width="16%">
<?php  $sql=mysqli_query($dbcnx, "select address,bannerimage from bannerinfo where clinicname='$res[clinicname]'") or die("select error".mysqli_error());
  $res2=mysqli_fetch_array($sql, MYSQLI_ASSOC);
  $res3=$res2['bannerimage'];
  //echo $res1;
  ?>
  <img src="images/uploaded/bannerimages/<? if($res3!=''){ echo $res3;}  else { echo "1359055599_surgeon.png";}?>" width="100" height="100" style="border:double #FFFFFF; border-radius:10px;" /></td>
	<td width="55%" align="center">
<font color="#FF3300" size="5">&nbsp;&nbsp; Chennai Dental Centre
<? //echo $res['clinicname'];
?>
</font><br/>
<?php echo $clinicname?><br/>
	</td>
	<td width="29%">

<?php 
//echo $res1['mobileno'];
?><table><tr><td align="">
<br/><b><img src="images/24h.jpg" width="40" align="top" height="40" style="padding-bottom:13px;" ></td><td >&nbsp;&nbsp;<font size="+1"><b>9381070890</b></font></td></tr></table>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Estd 2001</b>
<!--<b>Mail &nbsp;&nbsp;&nbsp;&nbsp;:</b>&nbsp;&nbsp;-->
<?php 
//echo $res1['email'];
?>
	</td>
</tr>
</table>


</td>
  </tr>
 <tr><td>
 
   <?php
	$sdate = $_REQUEST['startingdate'];
	$edate = $_REQUEST['enddate'];
	$doctorname = $_REQUEST['doctorname'];
    $new = mysqli_query($dbcnx, "SELECT * FROM payments where paymentdate between '$sdate' and '$edate' and doctorname = '$doctorname' order by paymentdate desc");
  //echo "SELECT doctorname FROM payments where paymentdate between '$sdate' and '$edate' order by paymentdate desc";
  while($docname = mysqli_fetch_array($new, MYSQLI_ASSOC))
	 
  {
	  $dname = $docname['doctorname'];
  }
  ?>
 
 <table><tr  class="headtr">
  <td width="229"  class="heading1">&nbsp;<b>Doctor Name</b></td>
  <td width="34"  class="heading1">&nbsp;<b>New</b></td>
   <td width="38" class="heading1">&nbsp;<b>OLD</b></td>
    <td width="38" class="heading1">&nbsp;<b>Cons</b></td>
    <td width="39" class="heading1">&nbsp;<b>OPG</b></td>
    <td width="79" class="heading1">&nbsp;<b>IPOA</b></td>
	<td width="62"  class="heading1">&nbsp;<b>Scaling</b></td>
    <td width="96"  class="heading1">&nbsp;<b>Filling (Rest/T.F/E.F)</b></td>
    <td width="37"  class="heading1">&nbsp;<b>RCT</b></td>
    <td width="123"  class="heading1">&nbsp;<b>Prothiesis</b>
      <b>(T.P/CD/RPD)</b></td>
    <td width="73"  class="heading1">&nbsp;<b>Impact</b></td>
    <td width="53"  class="heading1">&nbsp;<b>Ortho</b></td>
    <td width="58"  class="heading1">&nbsp;<b>Esthetic</b></td>
    <td width="88"  class="heading1">&nbsp;<b>FlapSurgery</b></td>
     <td width="61"  class="heading1">&nbsp;<b>Card </b></td>
      <td width="65"  class="heading1">&nbsp;<b>Cash </b></td>
    <td width="74"  class="heading1">&nbsp;<b>Total </b></td>
    
    </tr>
    <?php
    include 'config.php'; 
	$sdate = $_REQUEST['startingdate'];
	$sdate = str_replace('/', '-', $sdate);
    $sdate = date('Y-m-d', strtotime($sdate));
	$edate = $_REQUEST['enddate'];
	$edate = str_replace('/', '-', $edate);
    $edate = date('Y-m-d', strtotime($edate));
	//echo $edate;
	//echo $sdate;
	if( $edate == '') 
	{
	$rpt = mysqli_query($dbcnx, "SELECT DISTINCT paymentdate FROM payments order by paymentdate asc");
	//echo "SELECT DISTINCT createddate FROM patient_registeration where createddate between $sdate and $edate order by createddate desc";
	}
	else
	{
	$rpt = mysqli_query($dbcnx, "SELECT DISTINCT paymentdate FROM payments where paymentdate between '$sdate' and '$edate' order by paymentdate desc");
	//echo "SELECT DISTINCT createddate FROM patient_registeration where createddate between $sdate and $edate order by createddate desc";
	}
	 while($report = mysqli_fetch_array($rpt, MYSQLI_ASSOC))
	 
  {
	  $rep = $report['paymentdate'];
	  //echo $report['createddate'];
	
  }?>
    
    
    
    
    <tr  >
  <td width="229"  class="heading1">&nbsp;<b><?php echo $doctorname; ?></b></td>
  <td width="34"  class="heading1">&nbsp;<b><?php $new = mysqli_query($dbcnx, " SELECT distinct patientid FROM patient_registeration where `createddate` between '$sdate' and '$edate' and doctorname = '$doctorname' "); //echo " SELECT distinct patientid FROM patient_registeration where `createddate` between '$sdate' and '$edate' and doctorname = '$doctorname' ";  
  $pnew = mysqli_num_rows($new);  echo $pnew; ?></b></td>
   <td width="38" class="heading1">&nbsp;<b><?php $new = mysqli_query($dbcnx, " SELECT distinct patientid FROM patient_registeration where `createddate` between '$sdate' and '$edate' and doctorname = '$doctorname' ");  $new = mysqli_num_rows($new);  
	
	//echo " SELECT distinct patientid FROM patient_registeration where `createddate` between '$sdate' and '$edate' and doctorname = '$doctorname' ";
	//echo $pnew;
	$new = mysqli_query($dbcnx, "SELECT distinct patientid FROM payments where `paymentdate` between '$sdate' and '$edate' and doctorname = '$doctorname'"); 
	//echo "SELECT distinct patientid FROM payments where `paymentdate` between '$sdate' and '$edate' and doctorname = '$doctorname' ";
	$tot = mysqli_num_rows($new); 
	$old = $tot -  $pnew;
	echo abs($old); ?></b></td>
    <td width="38" class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Consultation' AND  doctorname = '$doctorname' ");  $pcons = mysqli_num_rows($cons); echo $pcons; ?></b></td>
    <td width="39" class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'OPG' AND  doctorname = '$doctorname' ");  $pcons = mysqli_num_rows($cons); echo $pcons; ?></b></td>
    <td width="79" class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'OPG' AND  doctorname = '$doctorname' ");  $pcons = mysqli_num_rows($cons); echo $pcons; ?></b></td>
	<td width="62"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Scaling' AND  doctorname = '$doctorname' ");  $pcons = mysqli_num_rows($cons); echo $pcons; ?></b></td>
    <td width="96"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Filling' AND  doctorname = '$doctorname' ");  $pcons = mysqli_num_rows($cons); echo $pcons; ?></b></td>
    <td width="37"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'RCT' AND  doctorname = '$doctorname' ");  $pcons = mysqli_num_rows($cons); echo $pcons; ?></b></td>
    <td width="123"  class="heading1">&nbsp;
     <b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Prosthesis' AND  doctorname = '$doctorname' ");  $pcons = mysqli_num_rows($cons); echo $pcons; ?></b>
      </td>
    <td width="73"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Esthetic' AND  doctorname = '$doctorname' ");  $pcons = mysqli_num_rows($cons); echo $pcons; ?></b></td>
    <td width="53"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Ortho' AND  doctorname = '$doctorname' ");  $pcons = mysqli_num_rows($cons); echo $pcons; ?></b></td>
    <td width="58"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Esthetic' AND  doctorname = '$doctorname' ");  $pcons = mysqli_num_rows($cons); echo $pcons; ?></b></td>
    <td width="88"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Flap Surgery' AND  doctorname = '$doctorname' ");  $pcons = mysqli_num_rows($cons); echo $pcons; ?></b></td>
     <td width="61" align="left"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate between '$sdate' and '$edate' and paymentmode='Card' AND  doctorname = '$doctorname' ");
	$pcons = mysql_fetch_assoc($cons); 
	echo $pcons ['addtion']; ?>  </b></td>
      <td width="65" align="left"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate between '$sdate' and '$edate' and paymentmode='Cash' AND  doctorname = '$doctorname' ");
	$pcons = mysql_fetch_assoc($cons); 
	echo $pcons ['addtion']; ?>  </b></td>
    <td width="74" align="right"  class="heading1">&nbsp;<b><?php $cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate between '$sdate' and '$edate' and clinicname='$clinicname' AND  doctorname = '$doctorname' ");
	$pcons = mysql_fetch_assoc($cons); 
	echo $pcons ['addtion']; ?> </b></td>
    
    </tr>
    </table>
 
 
 
 <table width="970" height="72"><tr  class="headtr">
  <td width="77" height="40"  class="heading1">&nbsp;<b>Date</b></td>
  <td width="110"  class="heading1">&nbsp;<b>DOCTOR NAME</b></td>
   <td width="111" class="heading1">&nbsp;<b>PAT NAME</b></td>
    <td width="135" class="heading1">&nbsp;<b>TREATMENT NAME</b></td>
    <td width="138" class="heading1">&nbsp;<b>TREATMENT DOCTOR</b></td>
    <td width="98" class="heading1">&nbsp;<b>PAYMENT AMT</b></td>
	<td width="115"  class="heading1">&nbsp;<b>PAYMENT OPTION</b></td>
    <td width="150"  class="heading1">&nbsp;<b>NOTES</b></td>

    
   
    </tr>
    <?php
	$sdate = $_REQUEST['startingdate'];
	$edate = $_REQUEST['enddate'];
	$doctorname = $_REQUEST['doctorname'];
    $new = mysqli_query($dbcnx, "SELECT * FROM payments where paymentdate between '$sdate' and '$edate' and doctorname = '$doctorname' order by paymentdate desc");
  //echo "SELECT doctorname FROM payments where paymentdate between '$sdate' and '$edate' order by paymentdate desc";
  while($docname = mysqli_fetch_array($new, MYSQLI_ASSOC))
	 
  {
	  $dname = $docname['doctorname'];
  
  ?>
    
    <tr  class="">
  <td width="77" height="21" >&nbsp; <?php 
  $paymentdate = $docname['paymentdate'];
echo $paymentdate ;
  ?></td>
  <td width="110"  class="">&nbsp;
	
	
  
  
  
  <?php
    echo $dname; ?></td>
   <td width="111" class="">&nbsp;
   
   <?php $patientname = $docname['patientname'];
echo $patientname ; ?> 
   
   
   
   </td>
    <td width="135" class="">&nbsp;<?php $treatmentname = $docname['treatmentname'];
echo $treatmentname ; ?> </td>
    <td width="138" class="">&nbsp;
	
	
	<?php $treatmentname = $docname['treatmentname'];  
	
	   $patientid = $docname['patientid'];
	   
	    $trt = mysqli_query($dbcnx, "SELECT * FROM treatmentdone where treatment = '$treatmentname' and patientid = '$patientid' ");
		//echo "SELECT * FROM treatmentdone where treatment = '$treatmentname' and patientid = '$patientid' ";
		$tname = mysqli_fetch_array($trt, MYSQLI_ASSOC);
		$tname = $tname['doctorname'];
		echo $tname;
	   ?>
    
    
    
     </td>
    <td width="98" class="">&nbsp;<?php $paid = $docname['paid'];
echo $paid ; ?> </td>
	<td width="115"  class="">&nbsp;<?php $paymentmode = $docname['paymentmode'];
echo $paymentmode ; ?> </td>
    <td width="150"  class="">&nbsp;<?php $treatmentname = $docname['treatmentname'];  
	
	   $patientid = $docname['patientid'];
	   
	    $trt = mysqli_query($dbcnx, "SELECT * FROM treatmentdone where treatment = '$treatmentname' and patientid = '$patientid' ");
		//echo "SELECT * FROM treatmentdone where treatment = '$treatmentname' and patientid = '$patientid' ";
		$tname = mysqli_fetch_array($trt, MYSQLI_ASSOC);
		$note_other = $tname['note_other'];
		$teeth = $tname['teeth'];
		echo $note_other; ?> &nbsp;<?php  echo $teeth;?> </td>
   
  
    <?php  
  
	}
	 ?>
   
    
    </tr>
    
    
    <tr  >
  
  
   
    
    
    
	
    
    
   
   
    
    </tr>
    </table></td></tr>
</table>


</body>
</html>
