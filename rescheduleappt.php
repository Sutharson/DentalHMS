<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
error_reporting(0); 
$patientid=$_SESSION['patientid'];
$clinicname=$_SESSION['clinicname'];
$clinic=$clinicname;
include('config.php');
include('header.php');
if(isset($_POST['action'])=="submit")
{
$patientname=$_POST['patientname'];
$clinicname=$_POST['clinicname'];
$age=$_POST['age'];
$mobileno=$_POST['mobileno'];
$email=$_POST['email'];
$appointmentdate=$_POST['appointmentdate'];
$time=$_POST['time'];
$treatmentname=$_POST['treatmentname'];
$doctorname=$_POST['doctorname'];
$customerspecification=$_POST['customerspecification'];
$createddate=$_POST['createddate'];
$sql1=mysqli_query($dbcnx,"select mobileno from doctorinfo where doctorname='$doctorname'") or die("select error".mysqli_error());
$res1=mysqli_fetch_array($sql1,MYSQLI_ASSOC);
$mobi=$res1['mobileno'];
//echo $mobi;
date_default_timezone_set('Asia/Calcutta');
$sql=mysqli_query($dbcnx,"select appointmentdate,doctorname,time from patientappointment where appointmentdate='$appointmentdate' and time='$time' and doctorname='$doctorname'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql);
if($res>0)
{
$emsg="<font color='#CC3300'>Please Choose Another Date and Time</font>";
}
else if($_REQUEST['submit'])
{

$ins="update patientappointment set
clinicname='$clinic',
age='$age',
mobileno='$mobileno',
email='$email',
appointmentdate='$appointmentdate',
time='$time',
treatmentname='$treatmentname',
doctorname='$doctorname',
customerspecification='$customerspecification',
modifieddate=now()
where patientname='$patientname'
";
$exqquery=mysqli_query($dbcnx,$ins) or die("insert error".mysqli_error());
}
else
{
}
}
$sql1=mysqli_query($dbcnx,"select * from doctorinfo where doctorname='$doctorname' and clinicname='$clinicname'") or die("select error".mysqli_error());
$res1=mysqli_num_rows($sql1);
if($exqquery && $res1>0)
{
}
else if($exqquery && $res1==0)
{
$ins4="insert into doctorinfo set
                 
				  doctorname='$doctorname',
				  clinicname='$clinic',
				   createddate=date('Y-M-D'),
				  createdperson='$username',
				  status='Active'";
$exqquery1=mysqli_query($dbcnx,$ins4) or die("insert error".mysqli_error());
}
else
{
}
$sql12=mysqli_query($dbcnx,"select * from treatmentinfo where treatmentname='$treatmentname' and clinicname='$clinicname'") or die("select error".mysqli_error());
$res2=mysqli_num_rows($sql12);
if($exqquery && $res2>0)
{
}
else if($exqquery && $res2==0)
{
$ins5="insert into treatmentinfo set
                  treatmentname='$treatmentname',
				  clinicname='$clinic',
				   createddate=date('Y-M-D'),
				  createdperson='$username',
				  status='Active'";
$exqquery2=mysqli_query($dbcnx,$ins5)  or die("insert error".mysqli_error());			  
}
else
{
}
if($exqquery || $exqquery1 || $exqquery2 )
{
$result6=$date.$month.$year;

$res=$time;
$res1=date('h:i:s:a',strtotime($res));
$subject="New Appointment";
$res3="Doctorname:";
$res2=".patientname: ";
$ins6="update jqcalendar set

 subject='$subject  $res3 $doctorname  $res2  $patientname',
 StartTime='$appointmentdate $res1',
 EndTime='$appointmentdate $res1',
 color='10' where patientname='$patientname'
 ";
$exqquery6=mysqli_query($dbcnx,$ins6) or die("insert error".mysqli_error());
} 
if($exqquery || $exqquery1 || $exqquery2)
{
$message=html_entity_decode("Dear"." ".$patientname.","."Greetings from"." ".$clinic."."."You have an appointment with "."Dr"." ".$doctorname." at ". $time." "."on"." ".$appointmentdate." "."for"."  ".$treatmentname."."." "."Thank you"." -".strtoupper($clinic));

     //user Email//
	  $ch = curl_init();
        $user="orangeonlineinformation@gmail.com:orange123";
		 
        $receipientno="<br>".$mobileno.",".$mobi."<br>"; 
        $senderID="TEST SMS"; 
     $msgtxt="<br>".$message."<br>"; 
       curl_setopt($ch,CURLOPT_URL,  "http://api.mVaayoo.com/mvaayooapi/MessageCompose");
       curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
       curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "user=$user&senderID=$senderID&receipientno=$mobileno,$mobi&msgtxt=$message");
       $buffer = curl_exec($ch);
       if(empty ($buffer))
    { echo " buffer is empty "; }
     else
     {  } 
       curl_close($ch);
		$emsg = '<small><b> Msg Has Been Sent!</b></small>';
		}
?>
<?php include("menu.php");?>

<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<script type="text/javascript">
$().ready(function() {
	
	$("#course").autocomplete("get_course_list1", {
		width: 240,
		matchContains: true,
		mustMatch:false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#course").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
$().ready(function() {
	
	$("#date").autocomplete("autodate", {
		width: 40,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#date").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
$().ready(function() {
	
	$("#month").autocomplete("automonth", {
		width: 90,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#month").result(function(event, data, formatted) {
		$("#course_val1").val(data[1]);
	});
});
$().ready(function() {
	
	$("#year").autocomplete("autoyear", {
		width: 60,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#year").result(function(event, data, formatted) {
		$("#course_val2").val(data[1]);
	});
});
$().ready(function() {
	
	$("#time").autocomplete("autotime", {
		width: 60,
		matchContains: true,
		mustMatch: true,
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

	$().ready(function() {
	
	$("#doctorname").autocomplete("autodoctor", {
		width:240,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#doctorname").result(function(event, data, formatted) {
		$("#course_val5").val(data[1]);
	});
});
$().ready(function() {
	
	$("#patientname").autocomplete("autoapppatientname", {
		width: 240,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#patientname").result(function(event, data, formatted) {
		$("#course_val6").val(data[1]);
	});
});
</script>
<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home</a> >> <a href="mainappt" style="text-decoration:none;color:#000">Appointments</a> >> Reschedule Appointments</div><div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   <td align="left" valign="top" class="rightmidlarge">
   <div class="inner_title" ><div style="float:left; width:50%">Reschedule Appointments</div></div>
   
     
  <center><?php  global $emsg; if($emsg!=''){ echo $emsg;}?></center>
  <link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>
<script type="text/javascript" src="js/tcal.js"></script>
<script type="text/javascript" src="jquery.vali date.min.js"></script>
<style>
.error {
    color: #FB3A3A;
    display: inline-block;
    
	padding: 0;
    text-align: left;
   
}
</style>
<script type="text/javascript" src="js/val idation.js"></script>
  
	<form name="cms" id="cms" action="#" method="post" onSubmit="return validate()">
<input type="hidden" name="action" value="Register"/> 
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
          			
          
		  
		  <tr>
            <td><strong>Patient Name</strong></td>
            <td><label>
              <input type="text" name="patientname" id="patientname" value="" style="font-weight:bold;color:#9999FF"/>
			  <input type="hidden" name="course_val6" id="course_val6"/>
            </label></td>
          </tr>
		   
                
           
           <input type="hidden" name="clinicname"  value=""  readonly=""/>
        
		  <tr>
                
            <td><strong>Age</strong></td>
            <td><input type="text" name="age" maxlength="3" value="" style="width:40px;font-weight:bold;color:#9999FF" /></td>
          </tr>
           <tr>
            <td><strong>Mobile No</strong></td>
            <td><label>
              <input type="text" name="mobileno" id="mobileno" value="" maxlength="10" style="font-weight:bold;color:#9999FF"/>
			   <input type="hidden" name="course_val2" id="course_val2" />
            </label></td>
          </tr>
		   <tr>
            <td><strong>Email</strong></td>
            <td><label>
              <input type="text" name="email"  value="" />
			   
            </label></td>
          </tr>
		   <tr>
            <td><strong>Appointment Given On</strong></td>
            <td><input type="text" name="appointmentdate" value="<?php echo $x=date('d-m-Y');?>" style="width:110px;font-weight:bold;color:#9999FF" placeholder="14-07-2013" />
            </label><strong>Time</strong><input type="text" name="time" id="time" value=""   placeholder="Time" style="width:60px"/> 
			
            </label><input type="hidden" id="course_val4" class="course_val4"/></td>
          </tr>
		  <tr>
            <td><strong>Appointment Given For</strong></td>
            <td><label>
             <input type="text" name="treatmentname"  id="course"  value="" placeholder="Treatment Name" style="font-weight:bold;color:#9999FF"/>
             <input type="hidden" name="course_val1" id="course_val1" /></label><a  style="cursor:pointer" onClick="window.open('treatment','popup','width=750,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/1349441595_document_edit.png" height="18" width="18"> </a></td>
          </tr>
		 
		  <tr>
            <td><strong>Consultation Dr Name</strong></td>
           <td><label><input type="text" name="doctorname" id="doctorname" value="" placeholder="Doctor Name" style="font-weight:bold;color:#9999FF" />
              
            </label><input type="hidden" class="course_val5" id="course_val5"/><a  style="cursor:pointer" onclick="window.open('newdoctor?patientid=<?php echo $patientid; ?>','popup','width=725,height=270,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/1349441595_document_edit.png"  height="18" width="18"> </a></td>
          </tr>
		   <tr>
            <td><strong>Specification</strong></td>
           <td><label><textarea name="customerspecification" rows="3" cols="5" placeholder="Customer Specification"  style="font-weight:bold;color:#9999FF"></textarea></label>
              
            </td>
          </tr>
		 
		            <tr>
            <td>&nbsp;</td>
            <td><label>
              <input type="submit"  name="submit" value="Add" /> <input type="submit"  name="refresh" value="Refresh" onclck="window.reload()" />
              <a href="main" style="text-decoration:none"><input type="button"  name="exit" value="Exit" /></a>
            </label></td>
          </tr>
        </table>
     </form>  </fieldset>
	  
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
<?php include("footer.php");?>