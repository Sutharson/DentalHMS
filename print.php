<?php session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(1);
include("config.php");
$clinicname=$_SESSION['clinicname'];
$patientid=$_SESSION['patientid'];

$sbilldate=date('Y-m-d',strtotime($_SESSION['sbilldate']));
$ebilldate=date('Y-m-d',strtotime($_SESSION['ebilldate']));

$treatmentgiven=$_SESSION['treatmentgiven'];
$treat1=$_SESSION['treat1'];
$treat2=$_SESSION['treat2'];
$treat3=$_SESSION['treat3'];
$treat4=$_SESSION['treat4'];
$treat5=$_SESSION['treat5'];
$treat6=$_SESSION['treat6'];
$treat7=$_SESSION['treat7'];
$treat8=$_SESSION['treat8'];
$treat9=$_SESSION['treat9'];
$treat10=$_SESSION['treat10'];
$amount1=$_SESSION['amount1'];
$amount2=$_SESSION['amount2'];
$amount3=$_SESSION['amount3'];
$amount4=$_SESSION['amount4'];
$amount5=$_SESSION['amount5'];
$amount6=$_SESSION['amount6'];
$amount7=$_SESSION['amount7'];
$amount8=$_SESSION['amount8'];
$amount9=$_SESSION['amount9'];
$amount10=$_SESSION['amount10'];
$total=$_SESSION['total'];
$res=$_SESSION['res1'];
//echo $res;
$da = $_SESSION['date'];

$sql=mysqli_query($dbcnx, "select patientid,patientname,address,clinicname,age,gender,mobileno from patient_registeration where patientid='$patientid' and clinicname='$clinicname'") or die("select error".muysql_error());
$res=mysqli_fetch_array($sql, MYSQLI_ASSOC);
$clinicname=$res['clinicname'];
$sql1=mysqli_query($dbcnx, "select mobileno,email from admin_login where clinicname='$clinicname'") or die("select error".mysqli_error());
$res1=mysqli_fetch_array($sql1, MYSQLI_ASSOC);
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

<table width="800" border="1" align="center" cellpadding="0" cellspacing="0" style="border:1px solid #FF9933;">
  <tr>
    <td><table width="800" border="0" cellspacing="0" cellpadding="0" align="center">
  <!--<tr>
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
<?php echo $res2['address'];?><br/>
	</td>
	<td width="29%">

<?php 
//echo $res1['mobileno'];
?><table><tr><td align="">
<br/><b><img src="images/24h.jpg" width="40" align="top" height="40" style="padding-bottom:13px;" ></td><td >&nbsp;&nbsp;<font size="+1"><b>9381070890</b></font></td></tr></table>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Estd 2001</b>
<!--<b>Mail &nbsp;&nbsp;&nbsp;&nbsp;:</b>&nbsp;&nbsp;

	</td>
</tr>-->
</table>

<table width="800"  cellspacing="0" cellpadding="0" align="center">

  <tr>

    <td width="16%">


  <img src="images/uploaded/bannerimages/chennai-dental-logo.jpg" width="150" height="100" style="border:double #FFFFFF; border-radius:10px;" /></td>

	<td width="55%" align="center">

<font color="#FF9933" size="+1"><h2>CHENNAI DENTAL CENTRE</h2><br /></font>

(An ISO 9001:2008 certified Centre) <br />

<p><font color="#FF9933"><b>PHONE NO</b>  </font><b> - 044 - 42082626</b> <font color="#FF9933"><b>MOBILE NO</b> </font><b> - 9543170890</b></p>

	</td>
	
	<td width="55%" align="right">

<font color="#FF9933" size="+1">Estd.2001</font>



	</td>

	<td width="29%">



<table><tr><td align="">

</td></tr></table>



	</td>

</tr>

</table>

<hr color="#FF9933">

<table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
<tr height="30">
			<td width="26%" align="left">&nbsp;&nbsp;Patient Name: </td>
			<td width="31%" align="left"><h4><strong><?php echo $res['patientname'];?></strong></h4></td>
			<td width="37%" align="right"> &nbsp;&nbsp;Bill Date : <?php echo date('d-m-y');?></td>
			<td width="6%" align="left"></td>			
		</tr>
		<tr height="30">
			<td align="left">&nbsp;&nbsp;Patient ID: </td>
			<td align="left"><h4><strong><?php echo $res['patientid'];?></strong></h4></td>
			<td colspan="2" align="right">&nbsp;</td>			
		</tr>
		<tr height="30">
			<td align="left">&nbsp;&nbsp;Age / Sex: </td>
			<td align="left"><h4><strong><?php echo $res['age'];?> /<?php echo $res['gender'];?></strong></h4> </td>
			<td colspan="2" align="right">&nbsp;</td>			
		</tr>
		<tr height="30">
			<td align="left">&nbsp;&nbsp;Address: </td>
			<td align="left"><h4><strong><?php echo $res['address'];?></strong></h4></td>
			<td colspan="2" align="right">&nbsp;</td>			
		</tr>
</table>

<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0">
<tr>
<td width="387"><b>Treatment Date</b></td>
		<td width="387"><b>Treatment Procedure</b></td>
		
        <td width="407"><b>Paid Amt</b></td>
        <td width="407"><b>Bal Amt</b></td>
        <td width="407"><b>Payment Mode</b></td>
		</tr>
		 <?php 
  $sql=mysqli_query($dbcnx, "select  * from payments  where patientid='$patientid' and paymentdate between '$sbilldate' and '$ebilldate'") or die("select error".mysqli_error());
  while($res=mysqli_fetch_array($sql, MYSQLI_ASSOC))
  {?>
		<tr height="30">
        <td width="250"><?php echo date('d-m-Y',strtotime($res['paymentdate']));?></td>
		<td width="250"><?php echo $res['treatmentname'];?></td>
		
        <td width="250"><?php  echo $res['paid'];?></td>
        <td width="250"><?php  echo $res['balance'];?></td>
        <td width="250"><?php  echo $res['paymentmode'];?></td>
		</tr><?php }?>
				<tr >
                <td ></td>
               
		<td  align="right">Total :</td>
		<td  align="left"><img src="images/icon/money.jpg" height="10" width="10" /><?php  $sbilldate=date('Y-m-d',strtotime($_SESSION['sbilldate']));
$ebilldate=date('Y-m-d',strtotime($_SESSION['ebilldate']));
		$sql=mysqli_query($dbcnx, "select sum(paid) as amount from payments where patientid='$patientid' and paymentdate between '$sbilldate' and '$ebilldate'") or die("select error".mysqli_error());  $resa=mysqli_fetch_array($sql, MYSQLI_ASSOC); echo $resa['amount'];?>&nbsp;<strong>-/-</strong>&nbsp;&nbsp;<?php
		 $sbilldate=date('Y-m-d',strtotime($_SESSION['sbilldate']));
$ebilldate=date('Y-m-d',strtotime($_SESSION['ebilldate']));
		  $sqlp=mysqli_query($dbcnx, "select paymenttype  from payment_history where patientid='$patientid'") or die("select error".mysqli_error());  $resp=mysqli_fetch_array($sqlp, MYSQLI_ASSOC); echo $resp['paymenttype'];?></td>
		<td ></td> <td ></td>
        
        </tr>
        <tr><table><tr><td align="left">
        (This Treatment bill details valid only with  Doctor Signature and Seal)</td></tr></table></tr>
				</table></td>
  </tr>
  
</table>


</body>
</html>
