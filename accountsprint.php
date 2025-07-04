<?php session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(1);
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
  <img src="images/uploaded/bannerimages/<?php if($res3!=''){ echo $res3;}  else { echo "1359055599_surgeon.png";}?>" width="100" height="100" style="border:double #FFFFFF; border-radius:10px;" /></td>
	<td width="55%" align="center">
<font color="#FF3300" size="5">&nbsp;&nbsp; Chennai Dental Centre
<?php //echo $res['clinicname'];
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
 <tr><td><table><tr  class="headtr">
  <td width="229"  class="heading1">&nbsp;<b>Date</b></td>
  <td width="34"  class="heading1">&nbsp;<b>New</b></td>
   <td width="38" class="heading1">&nbsp;<b>OLD</b></td>
    <td width="38" class="heading1">&nbsp;<b>C</b></td>
    <td width="39" class="heading1">&nbsp;<b>O</b></td>
    <td width="79" class="heading1">&nbsp;<b>I</b></td>
	<td width="62"  class="heading1">&nbsp;<b>S</b></td>
    <td width="96"  class="heading1">&nbsp;<b>F</b></td>
    <td width="37"  class="heading1">&nbsp;<b>R</b></td>
    <td width="123"  class="heading1">&nbsp;
     <b>P</b>
      </td>
    <td width="73"  class="heading1">&nbsp;<b>Imp</b></td>
    <td width="53"  class="heading1">&nbsp;<b>Or</b></td>
    <td width="58"  class="heading1">&nbsp;<b>Es</b></td>
    <td width="88"  class="heading1">&nbsp;<b>FS</b></td>
     <td width="61"  class="heading1">&nbsp;<b>Card </b></td>
      <td width="65"  class="heading1">&nbsp;<b>Cash </b></td>
	  <td width="65"  class="heading1">&nbsp;<b>Cheque </b></td>
	  <td width="65"  class="heading1">&nbsp;<b>Religare </b></td>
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
	
	?>
    
    <tr  class="">
  <td width="229" >&nbsp; <?php 
echo $rep ;
  ?></td>
  <td width="34"  class="">&nbsp;<?php $new = mysqli_query($dbcnx, "SELECT distinct patientid FROM patient_registeration where createddate = '$rep'  order by createddate desc"); $pnew = mysqli_num_rows($new);  echo $pnew; ?></td>
   <td width="38" class="">&nbsp;
   
   <?php $new = mysqli_query($dbcnx, "SELECT distinct patientid FROM patient_registeration where createddate = '$rep'  order by createddate desc");
    $new = mysqli_num_rows($new);  
	//echo $pnew;
	$new = mysqli_query($dbcnx, "SELECT distinct patientid FROM payments where paymentdate = '$rep'"); 
	$tot = mysqli_num_rows($new); 
	$old = $tot -  $pnew;
	echo abs($old);
	?>
   
   
   
   </td>
    <td width="38" class="">&nbsp;<?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE  `treatmentname` =  'Consultation' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' "); $pcons = mysqli_num_rows($cons); echo $pcons; ?></td>
    <td width="39" class="">&nbsp;<?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE  `treatmentname` =  'OPG' AND  `paymentdate` =  '$rep' "); $pcons = mysqli_num_rows($cons); echo $pcons; ?></td>
    <td width="79" class="">&nbsp;<?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE  `treatmentname` =  'OPG' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd'"); $pcons = mysqli_num_rows($cons); echo $pcons; ?></td>
	<td width="62"  class="">&nbsp;<?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE  `treatmentname` =  'Scaling' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd'"); $pcons = mysqli_num_rows($cons); echo $pcons; ?></td>
    <td width="96"  class="">&nbsp;<?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE  `treatmentname` =  'Filling' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd'"); $pcons = mysqli_num_rows($cons); echo $pcons; ?></td>
    <td width="37"  class="">&nbsp;<?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE  `treatmentname` =  'RCT' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd'"); $pcons = mysqli_num_rows($cons); echo $pcons; ?></td>
    <td width="123"  class="">&nbsp;<?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE  `treatmentname` =  'Prosthesis' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd'"); $pcons = mysqli_num_rows($cons); echo $pcons; ?></td>
    
    <td width="73"  class="">&nbsp;<?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE  `treatmentname` =  'Esthetic' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd'"); $pcons = mysqli_num_rows($cons); echo $pcons; ?></td>
    <td width="53"  class="">&nbsp;<?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE  `treatmentname` =  'Ortho' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd'"); $pcons = mysqli_num_rows($cons); echo $pcons; ?></td>
    <td width="58"  class="">&nbsp;<?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE  `treatmentname` =  'Esthetic' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd'"); $pcons = mysqli_num_rows($cons); echo $pcons; ?></td>
    <td width="88"  class="">&nbsp;<?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE  `treatmentname` =  'Flap Surgery' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd'"); $pcons = mysqli_num_rows($cons); echo $pcons; ?></td>
    
    <td width="61"  class="">&nbsp;<?php 
	
	$ccons = mysqli_query($dbcnx, "select * from payments where  paymentmode='Card' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");    
	
	$check=mysqli_num_rows($ccons);
	 if($check==0)
	{
	$Msg="<font color='#CC3300'>-Nil-</font>";
	echo $Msg;
	}else
	{	
    $cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentmode='Card' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");
	$pcons = mysqli_fetch_assoc($cons); 
	echo $pcons ['addtion']; 
	
	}?></td>
    <td width="65"  class="">&nbsp;<?php
	$ccons = mysqli_query($dbcnx, "select * from payments where  paymentmode='Cash' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");    
	
	$check=mysqli_num_rows($ccons);
	 if($check==0)
	{
	$Msg="<font color='#CC3300'>-Nil-</font>";
	echo $Msg;
	}else
	{	
	
	  $cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentmode='Cash' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");
	$pcons = mysqli_fetch_assoc($cons); 
	echo $pcons ['addtion']; }
	
	?></td>
	
	<td width="65"  class="">&nbsp;<?php
	$ccons = mysqli_query($dbcnx, "select * from payments where  paymentmode='Cheque' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");    
	
	$check=mysqli_num_rows($ccons);
	 if($check==0)
	{
	$Msg="<font color='#CC3300'>-Nil-</font>";
	echo $Msg;
	}else
	{	
	
	  $cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentmode='Cheque' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");
	$pcons = mysqli_fetch_assoc($cons); 
	echo $pcons ['addtion']; }
	
	?></td>
	
	
	
	 <td width="65"  class="">&nbsp;<?php
	$ccons = mysqli_query($dbcnx, "select * from payments where  paymentmode='Religare' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");    
	
	$check=mysqli_num_rows($ccons);
	 if($check==0)
	{
	$Msg="<font color='#CC3300'>-Nil-</font>";
	echo $Msg;
	}else
	{	
	
	  $cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentmode='Religare' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");
	$pcons = mysqli_fetch_assoc($cons); 
	echo $pcons ['addtion']; }
	
	?></td>
	
    <td width="74" align="right"  class="">&nbsp;<?php  
	
	$ccons = mysqli_query($dbcnx, "select * from payments where clinicname='$clinicname' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");    
	
	$check=mysqli_num_rows($ccons);

  if($check==0)
	{
	$Msg="<font color='#CC3300'>-Nil-</font>";
	echo $Msg;
	}else
	{	
	$cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where clinicname='$clinicname' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");
	$pcons = mysqli_fetch_assoc($cons); 
	echo $pcons ['addtion'];
	}}
	 ?></td>
    
    </tr>
    
    
    <tr  >
  <td width="229"  class="heading1">&nbsp;<b>Total</b></td>
  <td width="34"  class="heading1">&nbsp;<b><?php $new = mysqli_query($dbcnx, " SELECT distinct patientid FROM patient_registeration where `createddate` between '$sdate' and '$edate' ");  $pnew = mysqli_num_rows($new);  echo $pnew; ?></b></td>
   <td width="38" class="heading1">&nbsp;<b><?php $new = mysqli_query($dbcnx, " SELECT distinct patientid FROM patient_registeration where `createddate` between '$sdate' and '$edate' ");  $new = mysqli_num_rows($new);  
	//echo $pnew;
	$new = mysqli_query($dbcnx, "SELECT distinct patientid FROM payments where paymentdate = '$rep'"); 
	$tot = mysqli_num_rows($new); 
	$old = $tot -  $pnew;
	echo abs($old); ?></b></td>
    <td width="38" class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Consultation' AND  clinicname = 'cdc-brd' ");  $pcons = mysqli_num_rows($cons); echo $pcons; ?></b></td>
    <td width="39" class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'OPG' AND  clinicname = 'cdc-brd' ");  $pcons = mysqli_num_rows($cons); echo $pcons; ?></b></td>
    <td width="79" class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'OPG' AND  clinicname = 'cdc-brd' ");  $pcons = mysqli_num_rows($cons); echo $pcons; ?></b></td>
	<td width="62"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Scaling' AND  clinicname = 'cdc-brd' ");  $pcons = mysqli_num_rows($cons); echo $pcons; ?></b></td>
    <td width="96"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Filling' AND  clinicname = 'cdc-brd' ");  $pcons = mysqli_num_rows($cons); echo $pcons; ?></b></td>
    <td width="37"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'RCT' AND  clinicname = 'cdc-brd' ");  $pcons = mysqli_num_rows($cons); echo $pcons; ?></b></td>
    <td width="123"  class="heading1">&nbsp;
     <b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Prosthesis' AND  clinicname = 'cdc-brd' ");  $pcons = mysqli_num_rows($cons); echo $pcons; ?></b>
      </td>
    <td width="73"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Esthetic' AND  clinicname = 'cdc-brd' ");  $pcons = mysqli_num_rows($cons); echo $pcons; ?></b></td>
    <td width="53"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Ortho' AND  clinicname = 'cdc-brd' ");  $pcons = mysqli_num_rows($cons); echo $pcons; ?></b></td>
    <td width="58"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Esthetic' AND  clinicname = 'cdc-brd' ");  $pcons = mysqli_num_rows($cons); echo $pcons; ?></b></td>
    <td width="88"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Flap Surgery' AND  clinicname = 'cdc-brd' ");  $pcons = mysqli_num_rows($cons); echo $pcons; ?></b></td>
     <td width="61" align="left"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate between '$sdate' and '$edate' and paymentmode='Card' AND  clinicname = 'cdc-brd' ");
	$pcons = mysqli_fetch_assoc($cons); 
	echo $pcons ['addtion']; ?>  </b></td>
      <td width="65" align="left"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate between '$sdate' and '$edate' and paymentmode='Cash' AND  clinicname = 'cdc-brd' ");
	$pcons = mysqli_fetch_assoc($cons); 
	echo $pcons ['addtion']; ?>  </b></td>
	
	   <td width="65" align="left"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate between '$sdate' and '$edate' and paymentmode='Cheque' AND  clinicname = 'cdc-brd' ");
	$pcons = mysqli_fetch_assoc($cons); 
	echo $pcons ['addtion']; ?>  </b></td>
	
	
	<td width="65" align="left"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate between '$sdate' and '$edate' and paymentmode='Religare' AND  clinicname = 'cdc-brd' ");
	$pcons = mysqli_fetch_assoc($cons); 
	echo $pcons ['addtion']; ?>  </b></td>
	
    <td width="74" align="right"  class="heading1">&nbsp;<b><?php $cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate between '$sdate' and '$edate' and clinicname='$clinicname' AND  clinicname = 'cdc-brd' ");
	$pcons = mysqli_fetch_assoc($cons); 
	echo $pcons ['addtion']; ?> </b></td>
    
    </tr>
    </table></td></tr>
</table>


</body>
</html>
