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
include 'header1.php';
$patientid=$_GET['patientid'];
$patientname=$_POST['patientname'];
$date=$_POST['date'];
$clinicname=$_POST['clinicname'];
$mobileno=$_POST['mobileno'];
$amount=$_POST['amount'];
$a1000=$_POST['a1000'];
$b500=$_POST['b500'];
$c100=$_POST['c100'];
$d50=$_POST['d50'];
$e20=$_POST['e20'];
$f10=$_POST['f10'];
$paymenttype=$_POST['paymenttype'];

if(isset($_POST['submit']))
{
	$qu ="insert into payment_history set 
	patientid='$patientid',
	patientname='$patientname',
	date='$date',
	clinicname='$clinicname',
	mobileno='$mobileno',
	amount='$amount',
	a1000='$a1000',
	b500='$b500',
	c100='$c100',
	d50='$d50',
	e20='$e20',
	f10='$f10',
	paymenttype='Cash'
	";
	$exqquery=mysqli_query($dbcnx,$qu) or die("Insert error".mysqli_error());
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
	
	$("#ortho").autocomplete("note_ortho", {
		width: 190,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#ortho").result(function(event, data, formatted) {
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
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5"  align="center">
      	<tr>
    <td>Patientname</td>
    <td><input type="text" name="patientname" value="<?php $sql=mysqli_query($dbcnx,"select patientname,patientid from patient_registeration where patientid='$patientid'") or die("select error".mysqli_error());
	$resp=mysqli_fetch_array($sql, MYSQLI_ASSOC);
	echo $resp['patientname']; ?>" readonly=""/></td>
  </tr>
  <tr>
    <td>Date</td>
    <td><input type="text" name="date" value="<?php date_default_timezone_set('Asia/calcutta'); echo $x=date('d-m-Y');?>"  maxlength="10" style="width:80px;"/></td>
  </tr>
  	<tr>
    <td>Clinicname</td>
    <td><input type="text" name="clinicname" value="<?php echo $res2;?>" readonly=""/></td>
  </tr>
  <tr>
    <td>Mobileno</td>
    <td><input type="text" name="mobileno" value="<?php $sqlm=mysqli_query($dbcnx,"select mobileno,patientid from patient_registeration where patientid='$patientid'") or die("select error".mysqli_error());
	$resm=mysqli_fetch_array($sqlm, MYSQLI_ASSOC);
	echo $resm['mobileno']; ?>" readonly=""/></td>
  </tr>
  <tr>
    <td>Amount</td>
    <td><input type="text" name="amount" value=""  style="width:110px;font-weight:bold;" maxlength="10"/></td>
  </tr>
 
<tr>
<td width="14%" align="right" valign="middle">1000 * </td>
<td><input type="text" id="amount" name="a1000" value="" onkeyup="Add()" style="width:30px;" />
<strong>= </strong>
<img src="images/icon/money.jpg" height="10" width="10" />
  <input type="text"  id="total" name="total" value="0" style="width:40px;" /></td>
</tr>
<tr><td width="14%" align="right" valign="middle">500  * </td>
  <td><input type="text"   id="amount1" name="b500" value=""  onkeyup="Add()" style="width:30px;" />
 <strong>=</strong>
  <img src="images/icon/money.jpg" height="10" width="10" />
    <input type="text" id="total1" name="total1" value="0" style="width:40px;" /></td>
</tr>
<tr><td width="14%" align="right" valign="middle">100  * </td>
  <td><input type="text"  id="amount2" name="c100" value="" onkeyup="Add()" style="width:30px;" />
  <strong>=</strong>
 <img src="images/icon/money.jpg" height="10" width="10" />
    <input type="text" id="total2" name="total2" value="0" style="width:40px;" /></td>
</tr>
<tr><td width="14%" align="right" valign="middle">50   * </td>
  <td><input type="text"  id="amount3" name="d50" value="" onkeyup="Add()" style="width:30px;" />
 <strong>=</strong>
  <img src="images/icon/money.jpg" height="10" width="10" />
    <input type="text"  id="total3" name="total3" value="0" style="width:40px;" /></td>
</tr>
<tr><td width="14%" align="right" valign="middle">20   * </td>
  <td><input type="text"   id="amount4" name="e20" value="" onkeyup="Add()" style="width:30px;" />
  <strong>=</strong>
 <img src="images/icon/money.jpg" height="10" width="10" />
    <input type="text" id="total4" name="total4" value="0" style="width:40px;" /></td>
</tr>
<tr><td width="14%" align="right" valign="middle">10   * </td>
  <td><input type="text"   id="amount5" name="f10" value="" onkeyup="Add()" style="width:30px;" />
 <strong>=</strong>
 <img src="images/icon/money.jpg" height="10" width="10" />
    <input type="text"  id="total5" name="total5" value="0" style="width:40px;" /></td>
</tr>
<tr><td width="14%" align="right" valign="middle">&nbsp;</td>
  <td>&nbsp;</td>
</tr>
			
			<tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="submit" id="submit" value="Update" />&nbsp;&nbsp;
            <input type="button"  name="close" value="Close"  onClick="window.close()"/>
            </td>
          </tr>
        </table>
     </form>
		
</td>
      </tr>
      
    </table></td>
  </tr>
  
  <tr>
    <td class="rightbot">&nbsp;</td>
  </tr>
</table>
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
 
 <?php include('footer.php');?>