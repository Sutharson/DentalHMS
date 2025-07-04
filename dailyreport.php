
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
$patientid=$_GET['patientid'];
date_default_timezone_set('Asia/Calcutta');
$res6=date('dFY');
//echo $res6;
$sql=mysqli_query($dbcnx, "select  sum(paid) as paid1 from payments where paymentdate='$res6'") or die("select error".mysqli_error());
$res5=mysqli_fetch_array($sql, MYSQLI_ASSOC);
$sql1=mysqli_query($dbcnx, "select  sum(balance) as balance1 from payments where paymentdate='$res6'") or die("select error".mysqli_error());
$res7=mysqli_fetch_array($sql1, MYSQLI_ASSOC);

?>

<body onLoad="window.print();">
<table width="700px" style="border:1px solid #BFBFBF ; padding:10px;" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td height="143" valign="top"><table width="100%" border="0" style="border-bottom:1px solid #CFCFCF" cellspacing="0" cellpadding="0" align="center">
      <tr>
        <td width="17%"><?php 
$sql1=mysqli_query($dbcnx, "select mobileno,email,clinicname from admin_login where clinicname='$clinicname'") or die("select error".mysqli_error());
$res1=mysqli_fetch_array($sql1, MYSQLI_ASSOC);
 $sql=mysqli_query($dbcnx, "select address,bannerimage from bannerinfo where clinicname='$clinicname'") or die("select error".mysqli_error());
  $res2=mysqli_fetch_array($sql, MYSQLI_ASSOC);
  $res3=$res2['bannerimage'];
  //echo $res1;
  ?>
            <img style="border:double #FFFFFF; border-radius:10px;" width="100" height="100" src="images/uploaded/bannerimages/<? if($res3!=''){ echo $res3;}  else { echo "1359055599_surgeon.png";}?>" /> </td>
        <td width="50%" align="center" valign="top"><font color="#FF3300" size="6"><?php echo $res1['clinicname'];?></font><br />
          <?php echo $res2['address'];?> </td>
        <td width="33%" valign="top"><b>Mobile : </b><?php echo $res1['mobileno'];?><br />
          <b>Mail &nbsp;&nbsp;&nbsp;&nbsp;: </b>&nbsp;<?php echo $res1['email'];?> </td>
      </tr>
	  </tr>
    </table></td>
  </tr>
   <tr>
    <td>
	   <div align="center"><h2><strong>Daily Report</strong></h2>&nbsp;&nbsp;&nbsp;&nbsp; <h3>Date:<?php echo $res6;?></h3></div>
	  	 
	   <table  width="100%" border="0" align="center" cellpadding="0" cellspacing="1" bgcolor="#959595">
      <tr class="headtr">
          <td width="21%">&nbsp;Name & Mobile No</td>
		   <td width="24%">&nbsp;Dr-Name</td>
		    <td width="19%">&nbsp;T-Done</td>
		    <td width="17%">&nbsp;Paid</td>
			<td width="10%">&nbsp;Bal</td>
     	    <td width="5%">Card </td> 
     	    <td width="4%">Cash</td>
      </tr>
	   
  <?php
    include 'config.php';
$clinicname=$_SESSION['clinicname'];
date_default_timezone_set('Asia/Calcutta');
$res6=date('dFY');
//echo $res6;
  $query1 ="select paymentid,patientid,patientname,treatmentname,appointmentdate,doctorname,paid,balance,paymentmode,clinicname,mobileno,paymentdate  from payments where  paymentdate='$res6' and clinicname='$clinicname'";
  $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());
    $check=mysqli_num_rows($result);
  if($check==0)
						{
						$Msg="<font color='#CC3300'>No Records Found!</font>";
		              
		                 }else{	
while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))
{
$paymentid=$fet['paymentid'];
$patientid=$fet['patientid'];
$doctorname=$fet['doctorname'];
$patientname=$fet['patientname'];
$mobileno=$fet['mobileno'];
$treatmentname=$fet['treatmentname'];
$paid=$fet['paid'];
$balance=$fet['balance'];
$paymentmode=$fet['paymentmode'];
?>
<tr class='headinnertr'>
  									<td bgcolor="#FFFFFF" class='headinnerpad'><?php echo $patientname;?><br />
		  <?php echo $mobileno;?></td>
		  <td bgcolor="#FFFFFF" class='headinnerpad'><?php echo $doctorname;?></td>		   	   
	      <td bgcolor="#FFFFFF" class='headinnerpad'><?php echo $treatmentname;?></td>
	  	  <td bgcolor="#FFFFFF" class='headinnerpad'><?php echo $paid;?></td>
		  <td bgcolor="#FFFFFF" class='headinnerpad'><?php echo $balance; ?></td>
		  <td bgcolor="#FFFFFF" class='headinnerpad'><?php if($paymentmode=='Card'){?>
	      <input type='checkbox' name='' value='' checked="checked"  disabled="disabled"/><?php }?> </td>
		  <td bgcolor="#FFFFFF" class='headinnerpad'><?php if($paymentmode=='Cash'){?>
	      <input type='checkbox' name='' value='' checked="checked"  disabled="disabled"/><?php }?></td>
	     </tr>
				   <?php
  
  
 
 }} ?>
 <tr><td colspan="3" bgcolor="#FFFFFF"></td>
 <td bgcolor="#FFFFFF"><strong>Total</strong><strong>=</strong>
   <input type="text" name="" value=" <?php echo $res5['paid1'];?>" style="width:70px;"/></td><td bgcolor="#FFFFFF"><input type="text" name="" value="<?php echo $res7['balance1'];?>" style="width:55px;"/></td><td bgcolor="#FFFFFF">&nbsp;</td>
   <td bgcolor="#FFFFFF">&nbsp;</td>
 </tr>
 
 
 
<tr><td colspan="7" bgcolor="#FFFFFF"><table width="100%"  style="padding:30px;" border='0' cellpadding="3" cellspacing="0"> 
<tr>
<td width="69%" align="right" valign="middle">1000 * </td>
<td width="6%" align="right" valign="middle"><input type="text" id="amount" name="amount" value="" onkeyup="Add()" style="width:30px;" /></td>
<td width="3%" align="center" valign="middle"><strong>= </strong></td>
<td width="22%" align="left" valign="middle"><img src="images/icon/money.jpg" height="10" width="10" />
  <input type="text"  id="total" name="total" value="" style="width:40px;" /></td>
</tr>
<tr><td align="right" valign="middle">500  * </td>
  <td align="right" valign="middle"><input type="text"   id="amount1" name="amount1" value=""  onkeyup="Add()" style="width:30px;" /></td>
  <td align="center" valign="middle"><strong>=</strong></td>
  <td align="left" valign="middle"><img src="images/icon/money.jpg" height="10" width="10" />
    <input type="text" id="total1" name="total1" value="" style="width:40px;" /></td>
</tr>
<tr><td align="right" valign="middle">100  * </td>
  <td align="right" valign="middle"><input type="text"  id="amount2" name="amount2" value="" onkeyup="Add()" style="width:30px;" /></td>
  <td align="center" valign="middle"><strong>=</strong></td>
  <td align="left" valign="middle"><img src="images/icon/money.jpg" height="10" width="10" />
    <input type="text" id="total2" name="total2" value="" style="width:40px;" /></td>
</tr>
<tr><td align="right" valign="middle">50   * </td>
  <td align="right" valign="middle"><input type="text"  id="amount3" name="amount3" value="" onkeyup="Add()" style="width:30px;" /></td>
  <td align="center" valign="middle"><strong>=</strong></td>
  <td align="left" valign="middle"><img src="images/icon/money.jpg" height="10" width="10" />
    <input type="text"  id="total3" name="total3" value="" style="width:40px;" /></td>
</tr>
<tr><td align="right" valign="middle">20   * </td>
  <td align="right" valign="middle"><input type="text"   id="amount4" name="amount4" value="" onkeyup="Add()" style="width:30px;" /></td>
  <td align="center" valign="middle"><strong>=</strong></td>
  <td align="left" valign="middle"><img src="images/icon/money.jpg" height="10" width="10" />
    <input type="text" id="total4" name="total4" value="" style="width:40px;" /></td>
</tr>
<tr><td align="right" valign="middle">10   * </td>
  <td align="right" valign="middle"><input type="text"   id="amount5" name="amount5" value="" onkeyup="Add()" style="width:30px;" /></td>
  <td align="center" valign="middle"><strong>=</strong></td>
  <td align="left" valign="middle"><img src="images/icon/money.jpg" height="10" width="10" />
    <input type="text"  id="total5" name="total5" value="" style="width:40px;" /></td>
</tr>
<tr><td align="right" valign="middle">&nbsp;</td>
  <td align="right" valign="middle"><strong>Total</strong></td>
  <td align="center" valign="middle"><strong> = </strong></td>
  <td colspan="2" align="left" valign="middle"><img src="images/icon/money.jpg" height="10" width="10" />
    <input type="text" id="total6" name="total6"   value="0" style="width:70px;" />
    <strong>-/-</strong></td>
</tr></table></td></tr>	
<tr><td height="34" colspan="3"  align="right" bgcolor="#FFFFFF"><strong>Signature:</strong></td>
<td height="34" colspan="4"   align="right" bgcolor="#FFFFFF">&nbsp;</td>
</tr>	 
</table></td>
  </tr>
</table>



</body>
</html>
<script type="text/javascript">
function Add()
{
var a=eval(parseInt(document.getElementById("amount").value));
var b=eval(parseInt(document.getElementById("amount1").value));
var c=eval(parseInt(document.getElementById("amount2").value));
var d=eval(parseInt(document.getElementById("amount3").value));
var e=eval(parseInt(document.getElementById("amount4").value));
var f=eval(parseInt(document.getElementById("amount5").value));

 document.getElementById("total").value=a * 1000;
 document.getElementById("total1").value=b * 500;
 document.getElementById("total2").value=c * 100;
 document.getElementById("total3").value=d * 50;
 document.getElementById("total4").value=e  * 20;
 document.getElementById("total5").value=f * 10;
 document.getElementById("total6").value=a * 1000+b * 500+c * 100+d * 50+e  * 20+f * 10;
 }
 </script>
 