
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
$clinicname=isset($_GET['clinicname']);
$doctorname=isset($_GET['docname']);
$sdate=isset($_GET['sdate']);
$edate=isset($_GET['edate']);

session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
$clinicname=$_SESSION['clinicname'];

error_reporting(1);
include("config.php");
$clinicname=$_GET['clinicname'];
$docname=$_GET['doctorname'];
$sdate=$_GET['sdate'];
$edate=$_GET['edate'];

?>


<body onLoad="window.print();">

<table>
<tr><td><table width="800" border="0" cellspacing="0" cellpadding="0" align="center">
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
</table></td></tr>

<tr align="center"><td>
<div align="center"  class="addon" style=" background-color:#999999; width:870px; height:520px; padding-left:10px;" >

<table width="855" height="348">

<tr >
<td width="272" height="19"> </td>
<td width="272"></td>
<td width="248"></td>
<td width="272"></td>
<td width="320"></td>
<td width="272"></td>
</tr>


<tr>

<td width="272" height="23"><font size="+1">From Date :  </font></td>
<td width="272"><font size="+1"><?php echo $sdate ; ?></font></td>
<td width="248"><font size="+1">End Date : </font></td>
<td width="272"><font size="+1"><?php echo $edate ; ?></font></td>
<td width="320"><font size="+1">Doctor Name :</font></td>
<td width="272"><font size="+1"><?php $docname=$_REQUEST['doctorname']; echo $docname; ?></font></td>
</tr>


<tr >
<td width="272" height="36"> </td>
<td width="272"></td>
<td width="248"></td>
<td width="272"></td>
<td width="320"></td>
<td width="272"></td>
</tr>


<tr>
<?php

$docname=$_REQUEST['doctorname'];
if($docname == '' && $sdate != '' &&$edate != '')
{

$query1 = "SELECT * FROM patient_registeration where  createddate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  order by createddate desc ";

$query2 = "SELECT * FROM patient_registeration where  createddate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'   order by createddate desc ";

}

if($docname != '' && $sdate != '' &&$edate != '')
{

$query1 = "SELECT * FROM patient_registeration where  createddate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname'  order by createddate desc ";

$query2 = "SELECT * FROM patient_registeration where  createddate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname'   order by createddate desc ";


$query3 = "SELECT * FROM patient_registeration where  createddate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and status = 'deactive'  order by createddate desc ";
}


$total=mysqli_query($dbcnx, $query1) ;
  $res=mysqli_num_rows($total);
  //echo $res; 



 $orange=mysqli_query($dbcnx, $query2) ;
  $orange=mysqli_num_rows($orange);
  //echo $orange; 
  
   $green=mysqli_query($dbcnx, $query3) ;
  $green=mysqli_num_rows($green);
  //echo $green; 
?>

<td width="272" height="23"><font size="+1">Total Collection Amt :  </font></td>
<td width="272"><font size="+1"><?php  
	$clinicname=$_GET['clinicname'];
$docname=$_GET['doctorname'];
$sdate=$_GET['sdate'];
$edate=$_GET['edate'];
	$ccons = mysqli_query($dbcnx, " select * from payments where paymentdate BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname' and doctorname = '$docname' "); 
	//echo "select * from payments where 'paymentdate' BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' ";   
	$check=mysqli_num_rows($ccons);

  
$check=mysqli_num_rows($ccons);

  if($check==0)
	{
	$Msg="<font color='#CC3300'>-Nil-</font>";
	echo $Msg;
	}else
	{	
	$cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' ");
	$pcons = mysql_fetch_assoc($cons); 
	echo $pcons ['addtion'];
	}


	
	 ?></font></td>
<td width="248"><font size="+1">Orange File : </font></td>
<td width="272"><font size="+1"><?php echo $orange ; ?></font></td>
<td width="320"><font size="+1">Green File :</font></td>
<td width="272"><font size="+1"><?php echo $green; ?></font></td>
</tr>

<tr>
<tr >
<td width="272" height="38"> </td>
<td width="272"></td>
<td width="248"></td>
<td width="272"></td>
<td width="320"></td>
<td width="272"></td>
</tr>

<tr>
<?php

$clinicname=$_GET['clinicname'];
$docname=$_GET['doctorname'];
$sdate=$_GET['sdate'];
$edate=$_GET['edate'];
if($docname == '' && $sdate != '' &&$edate != '')
{

$query1 = "SELECT * FROM patient_registeration where  createddate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  order by createddate desc ";

$query2 = "SELECT * FROM patient_registeration where  createddate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'   order by createddate desc ";

}

if($docname != '' && $sdate != '' &&$edate != '')
{

 $new = mysqli_query($dbcnx, "SELECT distinct patientid FROM patient_registeration where createddate between '$sdate' AND '$edate' and clinicname = '$clinicname' and doctorname = '$docname' order by createddate desc");
    $pnew = mysqli_num_rows($new);  
	//echo $pnew;
	$new = mysqli_query($dbcnx, "SELECT distinct patientid FROM payments where paymentdate between '$sdate' AND '$edate'  and clinicname = '$clinicname' and doctorname = '$docname'"); 
	$tot = mysqli_num_rows($new); 
	$old = $tot -  $pnew;
	//echo abs($old);
	
}



?>

<td width="272" height="23"><font size="+1">Total Patients :  </font></td>
<td width="272"><font size="+1"><?php echo $tot ; ?></font></td>
<td width="248"><font size="+1">Old Patient : </font></td>
<td width="272"><font size="+1"><?php echo abs($old); ?></font></td>
<td width="320"><font size="+1">New Patient :</font></td>
<td width="272"><font size="+1"><?php echo $pnew; ?></font></td>
</tr>

<tr >
<td width="272" height="31"> </td>
<td width="272"></td>
<td width="248"></td>
<td width="272"></td>
<td width="320"></td>
<td width="272"></td>
</tr>

<tr>

<?php

$clinicname=$_GET['clinicname'];
$docname=$_GET['doctorname'];
$sdate=$_GET['sdate'];
$edate=$_GET['edate'];

if($docname == '' && $sdate != '' &&$edate != '')
{

$query1 = "SELECT * FROM patient_registeration where  createddate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  order by createddate desc ";

$query2 = "SELECT * FROM patient_registeration where  createddate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'   order by createddate desc ";

}

if($docname != '' && $sdate != '' &&$edate != '')
{

$query1 = "SELECT * FROM payments where  paymentdate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname = 'OPG'  order by paymentdate desc ";

//echo "SELECT * FROM payments where  paymentdate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname = 'OPG'  order by paymentdate desc ";

$query2 = "SELECT * FROM payments where  paymentdate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname = 'Scaling'  order by paymentdate desc ";

//echo "SELECT * FROM payments where  paymentdate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname = 'Scaling'  order by paymentdate desc ";
$query3 = "SELECT * FROM payments where  paymentdate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname = 'Consultation'  order by paymentdate desc ";


}


$opg=mysqli_query($dbcnx, $query1) ;
  $opg=mysqli_num_rows($opg);
 // echo $opg; 



 $fmop=mysqli_query($dbcnx, $query2) ;
  $fmop=mysqli_num_rows($fmop);
 // echo $fmop; 
  
   $consult=mysqli_query($dbcnx, $query3) ;
  $consult=mysqli_num_rows($consult);
 // echo $pending; 
?>

<td width="155"><font size="+1">Consultaion</font></td>

<td width="150"><font size="2" ><?php echo $consult;?>no's.//Rs.<?php  
	
	$ccons = mysqli_query($dbcnx, " select * from payments where paymentdate BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname' and doctorname = '$docname' "); 
	//echo "select * from payments where 'paymentdate' BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' ";   
	$check=mysqli_num_rows($ccons);

  
$check=mysqli_num_rows($ccons);

  if($check==0)
	{
	$Msg="<font color='#CC3300'>-Nil-</font>";
	echo $Msg;
	}else
	{	
	$cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname = 'Consultation' ");
	$pcons = mysql_fetch_assoc($cons); 
	echo $pcons ['addtion'];
	}


	
	 ?> </font></td>

<td width="123" height="23"><font size="+1">  OPG :  </font></td>
<td width="143"><font size="2"><?php echo $opg ; ?>no's.//Rs.<?php  
	
	$ccons = mysqli_query($dbcnx, " select * from payments where paymentdate BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname' and doctorname = '$docname' "); 
	//echo "select * from payments where 'paymentdate' BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' ";   
	$check=mysqli_num_rows($ccons);

  
$check=mysqli_num_rows($ccons);

  if($check==0)
	{
	$Msg="<font color='#CC3300'>-Nil-</font>";
	echo $Msg;
	}else
	{	
	$cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname = 'OPG' ");
	$pcons = mysql_fetch_assoc($cons); 
	echo $pcons ['addtion'];
	}


	
	 ?></font></td>
<td width="125"><font size="+1">FMOP : </font></td>
<td width="131"><font size="2"><?php echo $fmop ; ?>no's.//Rs.<?php  
	
	$ccons = mysqli_query($dbcnx, " select * from payments where paymentdate BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname' and doctorname = '$docname' "); 
	//echo "select * from payments where 'paymentdate' BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' ";   
	$check=mysqli_num_rows($ccons);

  
$check=mysqli_num_rows($ccons);

  if($check==0)
	{
	$Msg="<font color='#CC3300'>-Nil-</font>";
	echo $Msg;
	}else
	{	
	$cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname = 'Scaling' ");
	$pcons = mysql_fetch_assoc($cons); 
	echo $pcons ['addtion'];
	}


	
	 ?></font></td>


</tr>

<tr >
<td width="272" height="36"> </td>
<td width="272"></td>
<td width="248"></td>
<td width="272"></td>
<td width="320"></td>
<td width="272"></td>
</tr>

<tr>

<?php

$clinicname=$_GET['clinicname'];
$docname=$_GET['doctorname'];
$sdate=$_GET['sdate'];
$edate=$_GET['edate'];



if($docname != '' && $sdate != '' &&$edate != '')
{

$query1 = "SELECT * FROM payments where  paymentdate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname = 'IOPA'  order by paymentdate desc ";

$query2 = "SELECT * FROM payments where  paymentdate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname = 'RCT'  order by paymentdate desc ";

$query3 = "SELECT * FROM payments where  paymentdate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname = 'FILLING'  order by paymentdate desc ";

//echo "SELECT * FROM payments where  paymentdate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname = 'IOPA'  order by paymentdate desc ";



//echo "SELECT * FROM payments where  paymentdate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname = 'Scaling'  order by paymentdate desc ";



}


$opg=mysqli_query($dbcnx, $query1) ;
  $opg=mysqli_num_rows($opg);
 // echo $opg; 
$rct=mysqli_query($dbcnx, $query2) ;
  $rct=mysqli_num_rows($rct);
  
  $filling=mysqli_query($dbcnx, $query3) ;
  $filling=mysqli_num_rows($filling);


 
?>





<td width="155" height="23"><font size="+1">  IOPA :  </font></td>
<td width="150"><font size="2"><?php echo $opg ; ?>no's.//Rs.<?php  
	
	$ccons = mysqli_query($dbcnx, " select * from payments where paymentdate BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname' and doctorname = '$docname' "); 
	//echo "select * from payments where 'paymentdate' BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' ";   
	$check=mysqli_num_rows($ccons);

  
$check=mysqli_num_rows($ccons);

  if($check==0)
	{
	$Msg="<font color='#CC3300'>-Nil-</font>";
	echo $Msg;
	}else
	{	
	$cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname = 'IOPA' ");
	$pcons = mysql_fetch_assoc($cons); 
	echo $pcons ['addtion'];
	}


	
	 ?></font></td>
<td width="123" height="23"><font size="+1">  RCT :  </font></td>
<td width="143"><font size="2"><?php echo $rct ; ?>no's.//Rs.<?php  
	
	$ccons = mysqli_query($dbcnx, " select * from payments where paymentdate BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname' and doctorname = '$docname' "); 
	//echo "select * from payments where 'paymentdate' BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' ";   
	$check=mysqli_num_rows($ccons);

  
$check=mysqli_num_rows($ccons);

  if($check==0)
	{
	$Msg="<font color='#CC3300'>-Nil-</font>";
	echo $Msg;
	}else
	{	
	$cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname LIKE '%RCT%' ");
	$pcons = mysql_fetch_assoc($cons); 
	echo $pcons ['addtion'];
	}


	
	 ?></font></td>
<td width="125" height="23"><font size="+1">  FILLING :  </font></td>
<td width="131"><font size="2"><?php echo $filling ; ?>no's.//Rs.<?php  
	
	$ccons = mysqli_query($dbcnx, " select * from payments where paymentdate BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname' and doctorname = '$docname' "); 
	//echo "select * from payments where 'paymentdate' BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' ";   
	$check=mysqli_num_rows($ccons);

  
$check=mysqli_num_rows($ccons);

  if($check==0)
	{
	$Msg="<font color='#CC3300'>-Nil-</font>";
	echo $Msg;
	}else
	{	
	$cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname LIKE '%Filling%' ");
	$pcons = mysql_fetch_assoc($cons); 
	echo $pcons ['addtion'];
	}


	
	 ?></font></td>
</tr>



<tr >
<td width="155" height="40"> </td>
<td width="150"></td>
<td width="123"></td>
<td width="143"></td>
<td width="125"></td>
<td width="131"></td>
</tr>

<tr>

<?php

$clinicname=$_GET['clinicname'];
$docname=$_GET['doctorname'];
$sdate=$_GET['sdate'];
$edate=$_GET['edate'];



if($docname != '' && $sdate != '' &&$edate != '')
{

$query1 = "SELECT * FROM payments where  paymentdate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname LIKE '%Extraction%'  order by paymentdate desc ";

$query2 = "SELECT * FROM payments where  paymentdate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname LIKE '%Prosthesis%'  order by paymentdate desc ";

$query3 = "SELECT * FROM payments where  paymentdate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname LIKE '%Extraction%'  order by paymentdate desc ";

//echo "SELECT * FROM payments where  paymentdate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname = 'IOPA'  order by paymentdate desc ";



//echo "SELECT * FROM payments where  paymentdate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname = 'Scaling'  order by paymentdate desc ";



}


$ext=mysqli_query($dbcnx, $query1) ;
  $ext=mysqli_num_rows($ext);
 // echo $opg; 
$pro=mysqli_query($dbcnx, $query2) ;
  $pro=mysqli_num_rows($pro);
  
  $filling=mysqli_query($dbcnx, $query3) ;
  $filling=mysqli_num_rows($filling);


 
?>





<td width="155" height="23"><font size="+1">  Extraction :  </font></td>
<td width="150"><font size="2"><?php echo $ext ; ?>no's.//Rs.<?php  
	
	$ccons = mysqli_query($dbcnx, " select * from payments where paymentdate BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname' and doctorname = '$docname' "); 
	//echo "select * from payments where 'paymentdate' BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' ";   
	$check=mysqli_num_rows($ccons);

  
$check=mysqli_num_rows($ccons);

  if($check==0)
	{
	$Msg="<font color='#CC3300'>-Nil-</font>";
	echo $Msg;
	}else
	{	
	$cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname LIKE '%Extraction%' ");
	$pcons = mysql_fetch_assoc($cons); 
	echo $pcons ['addtion'];
	}


	
	 ?></font></td>
<td width="123" height="23"><font size="+1">  Prosthesis :  </font></td>
<td width="143"><font ><?php echo $pro ; ?>No's.//Rs.<?php  
	
	$ccons = mysqli_query($dbcnx, " select * from payments where paymentdate BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname' and doctorname = '$docname' "); 
	//echo "select * from payments where 'paymentdate' BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' ";   
	$check=mysqli_num_rows($ccons);

  
$check=mysqli_num_rows($ccons);

  if($check==0)
	{
	$Msg="<font color='#CC3300'>-Nil-</font>";
	echo $Msg;
	}else
	{	
	$cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname LIKE '%Prosthesis%'   ");
	$pcons = mysql_fetch_assoc($cons); 
	echo $pcons ['addtion'];
	}


	
	 ?></font></td>
<td width="125" height="23"><font size="+1">  Others :  </font></td>
<td width="131"><font size="2"><?php echo $filling ; ?>no's.//Rs.<?php  
	
	$ccons = mysqli_query($dbcnx, " select * from payments where paymentdate BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname' and doctorname = '$docname' "); 
	//echo "select * from payments where 'paymentdate' BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' ";   
	$check=mysqli_num_rows($ccons);

  
$check=mysqli_num_rows($ccons);

  if($check==0)
	{
	$Msg="<font color='#CC3300'>-Nil-</font>";
	echo $Msg;
	}else
	{	
	$cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  and doctorname = '$docname' and treatmentname  NOT LIKE 'Prosthesis' and treatmentname  NOT LIKE 'RCT' and treatmentname  NOT LIKE 'Filling' and treatmentname  NOT LIKE 'Consultation' and treatmentname  NOT LIKE 'IOPA'  and treatmentname  NOT LIKE 'OPG'  and treatmentname  NOT LIKE 'Extraction'  and treatmentname  NOT LIKE 'Scaling'  ");
	$pcons = mysql_fetch_assoc($cons); 
	echo $pcons ['addtion'];
	}


	
	 ?></font></td>
</tr>

<tr >
<td width="155" height="40"> </td>
<td width="150"></td>
<td width="123"></td>
<td width="143"></td>
<td width="125"></td>
<td width="131"></td>
</tr>
<tr>
<td width="272" height="10"><font size="+1">   </font></td>
<td width="272"><font size="+1"></font></td>
<td width="248"><font size="+1"> </font></td>



<td width="272"><font size="+1"></font></td>
<td width="320"><font size="+1"></font></td>
<td width="272"><input type="button" value="print" /></td>
</tr>
</table>

</div>
</td></tr>
</table>











