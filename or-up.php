<?php
session_start();
error_reporting(1);
$username=$_SESSION['username'];
$clinicname=$_SESSION['clinicname'];
include('config.php');
include('header.php');
$did=$_GET['id'];
$id=$_GET['id'];
$id=$_SESSION['patientid'];
$sql=mysqli_query($dbcnx, "select * from treatmentdone where id='$did'") or die("select error".mysqli_error());
$res=mysqli_fetch_array($sql, MYSQLI_ASSOC);
$sqlpr=mysqli_query($dbcnx, "select patientname,mobileno from patient_registeration where patientid='$id'") or die("select error".mysqli_error());
$result=mysqli_fetch_array($sqlpr, MYSQLI_ASSOC);
if(isset($_POST['action'])=="Register")
{
$patientid=$_POST['patientid'];
$date=$_POST['date'];
$month=$_POST['month'];
$year=$_POST['year'];
$time=$_POST['time'];
$appointmentdate=$_POST['appointmentdate'];

$appointmentdate = str_replace('/', '-', $appointmentdate);
$appointmentdate = date('Y-m-d', strtotime($appointmentdate));
$patientname=$_POST['patientname'];
$mobileno=$_POST['mobileno'];
$treatmentname=$_POST['treatmentname'];
$paymentdate=$_POST['paymentdate'];
$doctorname=$_POST['doctorname'];
$clinicname=$_POST['clinicname'];
$total=$_POST['total'];
$discount=$_POST['discount'];
$need=$_POST['need'];
$paid=$_POST['paid'];
$reason=$_POST['reason'];
$paymentmode=$_POST['paymentmode'];
date_default_timezone_set('Asia/Calcutta');
$x=date('d-m-y');
$today =  date("Y-m-d");
//echo $today;
$id=$_GET['id'];
$sql=mysqli_query($dbcnx, "select * from orange where id='$id' ") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql);
if($res > 0)
{
$up="update orange set reason='$reason' , date = '$today'  where id='$id'";

$exqquery=mysqli_query($dbcnx, $up) or die(" Information Insert error".mysqli_error());				  
}
else
{
$ins="insert into  orange set id='$id' , reason='$reason' ,  date = '$today'   ";


$exqquery=mysqli_query($dbcnx, $ins) or die(" Information Insert error".mysqli_error());
}
if($exqquery)
{
$emsg="<font color='#009900'>your information Successfully Added</font>";


}
}
				  
?>
<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />

<script type="text/javascript">

function Addition3()
{
var resultVal = 0.0;
               $(".amount1").each ( function() {
                   resultVal += parseFloat ( $(this).val().replace(/\s/g,'').replace(',','.'));
                });
                document.getElementById("total1").value=resultVal;


}
function Addition2()
{
   var resultVal = 0.0;
               $(".amount").each ( function() {
                   resultVal += parseFloat ( $(this).val().replace(/\s/g,'').replace(',','.'));
                });
                document.getElementById("subtotal").value=resultVal;

}

function Add()
{
  var a=parseInt(document.getElementById("total1").value);
  var b=parseInt(document.getElementById("discount").value);
  
  document.getElementById("need").value=a-b;
}
function Bal()
{
  var c=parseInt(document.getElementById("need").value);
  var d=parseInt(document.getElementById("paid").value);
  
  document.getElementById("balance").value=c-d;
}

$().ready(function() {
	
	$("#time").autocomplete("autotime", {
		width: 60,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#time").result(function(event, data, formatted) {
		$("#course_val4").val(data[1]);
	});
});
</script>

<div id="centercontent">
<div class="smallmenu">Reason</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="center" valign="top" class="rightmidlarge">
      <div class="inner_title" ><div style="float:left; width:50%"> Reason</div></div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
   <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> 
      
      <input type="text" name="reason" id="reason"  style="width:200px;font-weight:bold;color:#9999FF;" />
      <input type="submit" name="submit" />
      <table width="29%" height="61" border="0" cellpadding="0" cellspacing="5">
        	 <tr align="center">
            <td><strong>Reason</strong>&nbsp;&nbsp;
			</td>
			</tr>
			<tr><td>&nbsp;</td></tr>
			
		
			
			
        
			
			
			
			
        </table>
     </form><center><?php if($emsg!='') echo $emsg; ?></center>
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
<?php include("footer.php");?>

























