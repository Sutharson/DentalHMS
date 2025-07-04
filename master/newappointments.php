<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(1); 
$patientid=$_SESSION['patientid'];
$clinicname=$_SESSION['clinicname'];
$clinic=$clinicname;
include('config.php');
include('header.php');
if(isset($_POST['action'])=="Add")
{
$patientname=$_POST['patientname'];
$clinicname=$_POST['clinicname'];
$age=$_POST['age'];
$mobileno=$_POST['mobileno'];
$date=$_POST['date'];
$month=$_POST['month'];
$year=$_POST['year'];
$appointmentdate=$_POST['appointmentdate'];
$time=$_POST['time'];
$treatmentname=$_POST['treatmentname'];
$treatmentname1=$_POST['treatmentname1'];
$doctorname=$_POST['doctorname'];
$doctorname1=$_POST['doctorname1'];
$chairno=$_POST['chairno'];
$createddate=$_POST['createddate'];
$sql1=mysqli_query($dbcnx, "select mobileno from doctorinfo where doctorname='$doctorname'") or die("select error".mysqli_error());
$res1=mysqli_fetch_array($sql1, MYSQLI_ASSOC);
$res2=$res['mobileno'];
//echo $res2;
$sql=mysqli_query($dbcnx, "select appointmentdate,doctorname,time from patientappointment where appointmentdate='$appointmentdate' and time='$time' and doctorname='$doctorname'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql);
if($res>0)
{
$emsg="<font color='#CC3300'>Please Choose Another Date and Time</font>";
}
else if($_REQUEST['submit'] &&  !empty($doctorname) && !empty($treatmentname))
{
$result6=$date.$month.$year;
$result7=date('Y-m-d',strtotime($result6));
$ins="insert into patientappointment set
patientname='$patientname',
clinicname='$clinic',
age='$age',
mobileno='$mobileno',
appointmentdate='$result7',
time='$time',
treatmentname='$treatmentname',
doctorname='$doctorname',
chairno='$chairno',
createddate=date('Y-M-D')
";
$exqquery=mysqli_query($dbcnx, $ins) or die("insert error".mysqli_error());
}
else if($_REQUEST['submit'] &&  !empty($doctorname1) && !empty($treatmentname1))
{
$result6=$date.$month.$year;
$result7=date('d-m-y',strtotime($result6));
$ins1="insert into patientappointment set
patientname='$patientname',
clinicname='$clinic',
age='$age',
mobileno='$mobileno',
appointmentdate='$result7',
time='$time',
treatmentname='$treatmentname1',
doctorname='$doctorname1',
chairno='$chairno',
createddate=date('Y-M-D')
";
$exqquery1=mysqli_query($dbcnx, $ins1) or die("insert error".mysqli_error());
}
else
{
}
}
if($exqquery1 && !empty($doctorname1))
{
$ins2="insert into doctorinfo set
                 
				  doctorname='$doctorname1',
				  clinicname='$clinic',
				  mobileno='$mobileno',
				  email='$email',
				  createddate=date('Y-M-D'),
				  createdperson='$username',
				  status='Active'";
$exqquery2=mysqli_query($dbcnx, $ins2) or die("insert error".mysqli_error());
}
if($exqquery1 && !empty($treatmentname1))
{
$ins3="insert into treatmentinfo set
                  treatmentname='$treatmentname1',
				  clinicname='$clinic',
				  modifieddate=now(),
				  createdperson='$username',
				  status='Active'";
$exqquery3=mysqli_query($dbcnx, $ins3)  or die("insert error".mysqli_error());			  
}
if($exqquery || $exqquery1 || $exqquery2 || $exqquery3)
{
$message=html_entity_decode("Dear ". $patientname.","." "."You have appointment on ".$result1." at ". $time." "."Appointment For: ".$treatmentname."
 "."Doctor Name: ".$doctorname." "."Thank you"." -".strtoupper($clinicname));
     //user Email//
	  $ch = curl_init();
        $user="orangeonlineinformation@gmail.com:orange123";
		 
        $receipientno="<br>".$mobileno.",".$mobi."<br>"; 
        $senderID="TEST SMS"; 
     $msgtxt="<br>".$message."<br>"; 
       curl_setopt($ch,CURLOPT_URL,  "http://api.mVaayoo.com/mvaayooapi/MessageCompose");
       curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
       curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "user=$user&senderID=$senderID&receipientno=$mobileno&msgtxt=$message");
       $buffer = curl_exec($ch);
       if(empty ($buffer))
    { echo " buffer is empty "; }
     else
     {  } 
       curl_close($ch);
		$emsg = '<small><b> Msg Has Been Sent!</b></small>';
		}
?>
<link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" src="js/tcal.js"></script>
<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<script type="text/javascript">
$().ready(function() {
	
	$("#course").autocomplete("get_course_list1.php", {
		width: 190,
		matchContains: true,
		mustMatch: true,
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
	
	$("#date").autocomplete("autodate.php", {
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
	
	$("#month").autocomplete("automonth.php", {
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
	
	$("#year").autocomplete("autoyear.php", {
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
	
	$("#time").autocomplete("autotime.php", {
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
	
	$("#doctorname").autocomplete("autodoctor.php", {
		width: 190,
		matchContains: true,
		mustMatch: true,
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

</script>


<div id="centercontent">
<div class="smallmenu"><a href="main.php" style="text-decoration:none;color:#000;">Home</a> >> <a href="mainappt.php" style="text-decoration:none;color:#000">Appointments</a> >> New Appointments</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>

   <td align="left" valign="top" class="rightmidlarge">
   
   
   <center><?php  global $emsg; if($emsg!=''){ echo $emsg;}?></center>
  
<form name="cms" id="cms" action="" method="post" >
<input type="hidden" name="action" value="Register"/> 
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
          			
          <tr>
            
              <input type="hidden" name="patientid" value="" redonly=""/>
            </tr>
		    <tr>
            <td><strong>Patient Name</strong></td>
            <td><label>
              <input type="text" name="patientname" id="patientname" value="" maxlength="50"/>
			</label></td>
          </tr>
		  
          
            
		  <tr>
                
            <td><strong>Age</strong></td>
            <td><input type="text" name="age" maxlength="3" value="" /></td>
          </tr>
           <tr>
            <td><strong>Mobile No</strong></td>
            <td><label>
              <input type="text" name="mobileno" id="mobileno" value="" maxlength="10"/>
			  </label></td>
          </tr>
		    
		    <tr>
            <td><strong>Appointment Given On</strong></td>
            <td><input type="text" name="date" value="" id="date" style="width:30px" placeholder="Date" /><input type="hidden" id="course_val" class="course_val" /><input type="text" name="month"  id="month" value="" style="width:80px" placeholder="Month" /><input type="hidden" id="course_val1" class="course_val1" /><input type="text" name="year" id="year"  value="" style="width:50px" placeholder="Year" /><input type="hidden" id="course_val2" class="course_val2" />
            </label><strong>Time</strong><input type="text" name="time" id="time" value=""   placeholder="Time" style="width:60px"/> 
			
            </label><input type="hidden" id="course_val4" class="course_val4"/></td>
          </tr>
		  <tr>
            <td><strong>Appointment Given For</strong></td>
            <td><label>
             <input type="text" name="treatmentname"  id="course"  value="" placeholder="Treatment Name"/>
             <input type="hidden" name="course_val1" id="course_val1" /></label><a  style="cursor:pointer" onClick="window.open('treatment.php','popup','width=750,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/1349441595_document_edit.png" height="18" width="18"> </a></td>
          </tr>
		  <tr>
            <td>&nbsp;&nbsp;</td>
           <td><label><input type="text" name="treatmentname1" value=""  placeholder="Add Your New Treatmentname Here" /></label></td></tr>
		  <tr>
            <td><strong>Consultation Dr Name</strong></td>
           <td><label><input type="text" name="doctorname" id="doctorname" value="" placeholder="Doctor Name" />
              
            </label><input type="hidden" class="course_val5" id="course_val5"/><a  style="cursor:pointer" onclick="window.open('newdoctor.php?patientid=<?php echo $patientid; ?>','popup','width=725,height=270,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/1349441595_document_edit.png"  height="18" width="18"> </a></td>
          </tr>
		   <tr>
            <td>&nbsp;&nbsp;</td>
           <td><label><input type="text" name="doctorname1" value=""  placeholder="Add Your New Doctorname Here" /></label></td></tr>
		  <tr>
            <td><strong>Chair No</strong></td>
            <td><label>
               <select name="chairno"id="chairno"><option value="">Select</option><option value="1">1</option><option value="2">2</option><option value="3">3</option></select>
            </label></td>
          </tr>
		            <tr>
            <td>&nbsp;</td>
            <td><label>
              <input type="submit"  name="submit" value="Add" /> <input type="submit"  name="refresh" value="Refresh" onclick="window.reload()" />
              <a href="main.php" style="text-decoration:none"><input type="button"  name="exit" value="Exit" /></a>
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





















          
            