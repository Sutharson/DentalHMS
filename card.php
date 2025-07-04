<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
$clinicname=$_SESSION['clinicname'];
$res2=$clinicname;
$username=$_SESSION['username'];
//echo $clinicname;
include'config.php';
include 'header.php';
$patientid=$_GET['patientid'];
$patientname=$_POST['patientname'];
$date=$_POST['date'];
$clinicname=$_POST['clinicname'];
$mobileno=$_POST['mobileno'];
$bankname=$_POST['bankname'];
$tid=$_POST['tid'];
$amount=$_POST['amount'];
$paymenttype=$_POST['paymenttype'];
if(isset($_POST['submit']))
{
	$qu ="insert into payment_history set
	patientname='$patientname',
	patientid='$patientid',
	date='$date',
	clinicname='$clinicname',
	tid='$tid',
	mobileno='$mobileno',
	bankname='$bankname',
	 amount='$amount',
	 paymenttype='Card'";
	$exqquery=mysqli_query($dbcnx, $qu) or die("Insert  error".mysqli_error());
}
if($exqquery)
{
$emsg="<font color='#009933'>Record Successfully Updated</font>";
}
?>
<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />


<script type="text/javascript">
$().ready(function() {
	
	$("#bank").autocomplete("autobank", {
		width: 260,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#bank").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
</script>
<table width="715px" border="0" align="center" cellpadding="0" cellspacing="0">

  <tr>
    <td width="73%" class="righttop">&nbsp;</td>
  </tr>
  
  <tr>
    <td height="140"  align="center" valign="top" class="rightmid">
    
    <table width="100%" border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td>
		
	 <form name="patient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Update"/> 
      <center><?  global $emsg; if($emsg!=''){ echo $emsg;} ?></center>
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
      	<tr>
    <td>Patientname</td>
    <td><input type="text" name="patientname"  value="<?php $sql=mysqli_query($dbcnx, "select patientname,patientid from patient_registeration where patientid='$patientid'") or die("select error".mysqli_error());
	$resp=mysqli_fetch_array($sql, MYSQLI_ASSOC);
	echo $resp['patientname']; ?>"  readonly=""/></td>
  </tr>
  <tr>
    <td>Date</td>
    <td><input type="text" name="date" value="<?php date_default_timezone_set('Asia/calcutta'); echo $x=date('d-m-Y');?>"  maxlength="10" style="width:80px;"/></td>
  </tr>
  <tr>
    <td>Clinicname</td>
    <td><input type="text" name="clinicname" value="<?php echo $res2;?>"  readonly=""/></td>
  </tr>
  <tr>
    <td>Mobileno</td>
    <td><input type="text" name="mobileno" value="<?php $sqlm=mysqli_query($dbcnx, "select mobileno,patientid from patient_registeration where patientid='$patientid'") or die("select error".mysqli_error());
    	$resm=mysqli_fetch_array($sqlm, MYSQLI_ASSOC);
	echo $resm['mobileno']; ?>"  readonly=""/></td>
  </tr>
  <tr>
    <td>Bankname</td>
    <td><input type="text" name="bankname"  style="width:250px;font-weight:bold" id="bank" /></td>
  </tr>
   <tr>
    <td>Tid</td>
    <td><input type="text" name="tid"  style="width:250px;font-weight:bold" maxlength="25"/></td>
  </tr>
   <tr>
    <td>Amount</td>
    <td><input type="text" name="amount" value=""  style="width:110px;font-weight:bold;" maxlength="10"/></td>
  </tr>
			<tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="submit" id="submit" value="Update" />&nbsp;&nbsp;
             <a href="patient_home" style="text-decoration:none"><input type="button"  name="close" value="Close"  onClick="window.close()"/></a>
            </td>
          </tr>
        </table>
     
		

      
    </table></td>
  </tr>
  
  <tr>
    <td class="rightbot">&nbsp;</td>
  </tr>
</table>

<?php include 'footer.php'; ?>