<?php
session_start();
error_reporting(1);
$username=$_SESSION['username'];
$clinicname=$_SESSION['clinicname'];
include('config.php');
include('header.php');
$did=$_GET['id'];
$id=$_SESSION['patientid'];
			  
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
<?php 
$pres=$_REQUEST['pres'];
if($pres != '')
{
$msgtxt = "Prescription - Chennai Dental Centre : $pres For any Enquires call CDC-BRD 9543170890.";
 //$msgtxt="Hello MR/MRS "." $result2 "." Greetings from "." $result3 "." You have an appointment with DR "." $doctorname "." at "." $time "." on "." $appointmentdate "." for "." $treatment "." Thank you.";
//echo "$msgtxt";
$mobileno=$_REQUEST['mobileno'];
//echo $mobileno;
      //user Email//
	  $ch = curl_init();
$user="orangeonlineinformation@gmail.com:orange123";
$receipientno="$mobileno"; 
//echo $receipientno;
$senderID="CDCBRD"; 
curl_setopt($ch,CURLOPT_URL,  "http://api.mVaayoo.com/mvaayooapi/MessageCompose");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, "user=$user&senderID=$senderID&receipientno=$receipientno&msgtxt=$msgtxt");
$buffer = curl_exec($ch);
if(empty ($buffer))
{ echo " buffer is empty "; }
else
{ echo $buffer; 
curl_close($ch);
		$emsg = '<small><b> Msg Has Been Sent!</b></small>';
				
	}	
}
?>
<div id="centercontent">
<div class="smallmenu">Prescription Details</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
      <div class="inner_title" ><div style="float:left; width:50%">Prescription Details</div></div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
   <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> 
      <?php $sqlpr=mysqli_query($dbcnx, "select patientname,mobileno from patient_registeration where patientid='$id'") or die("select error".mysqli_error());
$result=mysqli_fetch_array($sqlpr, MYSQLI_ASSOC);?>
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
        	 <tr>
            <td><strong>Patient Name&nbsp;&nbsp;&nbsp;</strong><input type="text" name="Patient" value="<?php echo $result['patientname'];?>" style="width:200px;font-weight:bold;color:#9999FF;" />&nbsp;&nbsp;
			</td>
			</tr>
			<tr><td>&nbsp;<strong>Mobile No</strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="text" name="mobileno" id="mobileno" value="<?php echo $result['mobileno'];?>" style="width:200px;font-weight:bold;color:#9999FF;" />&nbsp;&nbsp;</td></tr>
			
		<tr><td>&nbsp;<strong>Prescription</strong>&nbsp;&nbsp;&nbsp;&nbsp; <textarea rows="6" cols="90" name="pres" id="pres"> <?php 
		$patientid = $_GET['patientid'];			 
	  $pres ="select * from prescription where patientid = '$patientid' ";
	  //echo "select * from prescription where patientid = '$patientid' ";
  $result=mysqli_query($dbcnx, $pres)or die("Select error".mysqli_error());
  while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))
{
	$medicinename=$fet['medicinename'];
	$days=$fet['days'];
	$no=$fet['no'];
	$notes=$fet['notes'];
	
	 echo $medicinename; ?>--<?php echo $days;  ?>days
--<?php echo $no;  ?>nos--<?php echo $notes; ?> , <?php } ?> </textarea> </td></tr>
			
			
			<tr>
			  <td align="center"><input type="submit" id="submit"  name="submit" value="Save"  style="width:100px;height:30px;font-weight:bold;"/>&nbsp;&nbsp;<a href="prescription_old?patientid=<?php echo $_GET['patientid'];?>">
			    <input type="button"  name="Close" value="Close" style="width:100px;height:30px;font-weight:bold;" onclick="window.close();" />
		      </a></td>
		    </tr>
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

























