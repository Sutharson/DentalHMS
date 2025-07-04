<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
error_reporting(1); 




$patientid=$_SESSION['patientid'];
$clinicname=$_SESSION['clinicname'];
include('config.php');
include('header.php');
$id=$_SESSION['patientid'];
$sql=mysqli_query($dbcnx,"select patientid,patientname,clinicname,age,gender,address,mobileno,createddate,doctorname from patient_registeration where patientid='$id' and clinicname='$clinicname'") or die("select error".mysqli_error());
$result1=mysqli_fetch_array($sql,MYSQLI_ASSOC);
$result2=$result1['patientname'];
$result3=$result1['clinicname'];
$result4=$result1['age'];
$result5=$result1['mobileno'];


$patientid = $_GET['id'];
//echo $patientid;
$feedback = $_GET['feed'];
//echo $feedback;
//echo "asdsad";
$date = date("Y-m-d");
$comment = $_POST['address'];
//echo $feedback;
//$value = $_POST['submit'];

$sql=mysqli_query($dbcnx,"select patientid,patientname,clinicname,age,gender,address,mobileno,createddate,doctorname from patient_registeration where patientid='$id'");
$resu=mysqli_fetch_array($sql,MYSQLI_ASSOC);
$doct=$resu['doctorname'];
$clinic=$resu['clinicname'];
if($_POST['submit'] == 'SUBMIT')
{

$feed = "insert into feed set patientid = '$patientid', clinicname = '$clinic',docname = '$doct',feedback='$feedback', comment = '$comment',date = '$date'";
//echo "insert into feed set patientid='$patientid',feedback='$feedback',comment='$comment',date='$date' ";

$feed = mysqli_query($dbcnx,$feed) or die("insert error".mysqli_error());
header('Location: feed-thank');
}
if(isset($_POST['action'])=="Add")
{
$appointmentdate=$_POST['appointmentdate'];
$appointmentdate = str_replace('/', '-', $appointmentdate);
$appointmentdate = date('Y-m-d', strtotime($appointmentdate));

$time=$_POST['time'];
$treatmentname=$_POST['treatmentname'];
$doctorname=$_POST['doctorname'];
$subject=$_POST['subject'];
$StartTime=$_POST['StartTime'];
$EndTime=$_POST['EndTime'];
$color=$_POST['color'];
$customerspecification=$_POST['customerspecification'];
$createddate=$_POST['createddate'];
date_default_timezone_set('Asia/Calcutta');
$sql1=mysqli_query($dbcnx,"select mobileno from doctorinfo where doctorname='$doctorname'") or die("select error".mysqli_error());
$res1=mysqli_fetch_array($sql1,MYSQLI_ASSOC);
$mobi=$res1['mobileno'];
$mobi=$res1['mobileno'];
$value = $_POST['submit'];
echo $value;




$sql6=mysqli_query($dbcnx,"select patientname,clinicname,appointmentdate,time,treatmentname,doctorname from patientappointment where patientname='$result2' and clinicname='$result3'  and appointmentdate='$appointmentdate' and time='$time' and treatmentname='$treatmentname' and doctorname='$doctorname'") or die("select error".mysqli_error());
$res5=mysqli_num_rows($sql6);
if($res5>0)
{
$emsg="<font color='#CC3300'>Please Choose Another Date and Time</font>";
}
else if($res5==0)
{

$ins="insert into patientappointment set
patientid='$patientid',
patientname='$result2',
clinicname='$result3',
age='$result4',
mobileno='$result5',
appointmentdate='$appointmentdate',
time='$time',
treatmentname='$treatmentname',
doctorname='$doctorname',
customerspecification='$customerspecification',
createddate=date('Y-M-D')
";
$exqquery=mysqli_query($dbcnx,$ins) or die("insert error".mysqli_error());
}
else
{
}
}
$sql1=mysqli_query($dbcnx,"select doctorname,clinicname from doctorinfo where  doctorname='$doctorname' and clinicname='$result3'") or die("select error".mysqli_error());
$res3=mysqli_num_rows($sql1);
if($exqquery && $res3>0)
{
$emsg="<font color='#CC3300'>Your Doctorname Name Already In our Suggesstion List.Pls select</font>";
}
else if($exqquery && $res3==0)
{
$ins4="insert into doctorinfo set
                 
				  doctorname='$doctorname',
				  clinicname='$result3',
				  mobileno='$mobileno',
				  email='$email',
				  createddate=date('d-m-y'),
				  createdperson='$username',
				  status='Active'";
$exqquery4=mysqli_query($dbcnx,$ins4) or die("insert error".mysqli_error());
}
else
{
}
$sql4=mysqli_query($dbcnx,"select treatmentname,clinicname from treatmentinfo where  treatmentname='$treatmentname' and clinicname='$result3'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql4);
if($exqquery && $res4>0)
{
$emsg="<font color='#CC3300'>doctor information already exists</font>";
}
else if($exqquery && $res4==0)
{
$ins5="insert into treatmentinfo set
                  treatmentname='$treatmentname',
				  clinicname='$result3',
				  createddate=date('d-m-y'),
				  createdperson='$username',
				  status='Active'";
$exqquery5=mysqli_query($dbcnx,$ins5)  or die("insert error".mysqli_error());			  
}
else
{
}

if($exqquery)
{

$res=$time;
$res1=date('h:i:s:a',strtotime($res));
$subject="New Appointment";
$res3="Doctorname:";
$res2=".patientname: ";
$ins6="insert into jqcalendar set
patientname='$result2',
 subject='$subject  $res3 $doctorname  $res2  $result2',
 StartTime='$appointmentdate $res1',
 EndTime='$appointmentdate $res1',
 color='10'
 ";
$exqquery6=mysqli_query($dbcnx,$ins6) or die("insert error".mysqli_error());
} 
if($exqquery)
{
 
 $msgtxt="Hello MR/MRS "." $result2 "." Greetings from "." $result3 "." You have an appointment with DR "." $doctorname "." at "." $time "." on "." $appointmentdate "." for "." $treatment "." Thank you.";
echo "$msgtxt";
$mobileno=$_REQUEST['mobno'];
      //user Email//
	  $ch = curl_init();
$user="orangeonlineinformation@gmail.com:orange123";
$receipientno="$mobileno"; 
echo $receipientno;
$senderID="OOIDMS"; 
curl_setopt($ch,CURLOPT_URL,  "http://api.mVaayoo.com/mvaayooapi/MessageCompose");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, "user=$user&senderID=$senderID&receipientno=$receipientno&msgtxt=$msgtxt");
$buffer = curl_exec($ch);
if(empty ($buffer))
{ echo " buffer is empty "; }
else
{ echo $buffer; } 
curl_close($ch);
		$emsg = '<small><b> Msg Has Been Sent!</b></small>';
				
	}	
		if(isset($_GET['action'])=="submit")
{
$did=$_GET['patientid'];
$did1=$_GET['appid'];

$sql7="delete from patientappointment where patientid='$did' and appid='$did1'";
$exqquery5=mysqli_query($dbcnx,$sql7) or die("delete error".mysqli_error());
}
if($exqquery5)
{
$sql8="delete from jqcalendar where patientname='$result2'";
$exqquery6=mysqli_query($dbcnx,$sql8) or die("delete error".mysqli_error());
}
if($exqquery6)
{
echo "<script>window.location.href='fixappointments?patientid='$did'</script>";
}
?>
<link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" src="js/tcal.js"></script>
<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<script type="text/javascript">
$().ready(function() {
	$('#appointments').addClass('active');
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
		mustMatch: false,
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
		mustMatch: false,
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
		mustMatch: false,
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

	$().ready(function() {
	
	$("#doctorname").autocomplete("autodoctor", {
		width: 240,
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
</script>
<?php //include('menu_admin_patient.php');?>


<div id="centercontent">

  

<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>

   <td align="left" valign="top" class="rightmidlarge">
   
       
	  
	   <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
  <tr class="headtr">
     <td width="8%" ><span style="padding-left:30px;">
       
     </span></td>
  </tr>	  <form name="feed" id="feed" action="#" method="post">
  <tr class="headtr" >
     <td width="88%" style="padding-left:10px; padding-bottom:10px;" class="heading1">
	 

	 
	 <div align="center" class="addon" style=" background-color:#999999; width:910px; height:310px; padding-left:10px;" >
        <table width="100%" border="0" cellpadding="0" cellspacing="0" style="padding:15px;">
          <a href="feed"> 
		  <tr>
            <td width="98%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ;font-size:19px;color:#000000; font-weight:bold" >Your Comments</spam>            </td>
          </tr>
           </a>
		   
		   <tr>
            <td width="98%" height="18" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ;font-size:19px;color:#000000; font-weight:bold" ></spam>            </td>
          </tr>
		    <tr>
            <td width="98%" height="10" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ;font-size:19px;color:#000000; font-weight:bold" ></spam>            </td>
          </tr>
		  
		  <tr>
            <td width="98%" height="41" align="left" style="padding-left:30px;" valign="bottom"><spam ><textarea maxlength= "250"  name="address" style=" width:700px;" rows="8"  cols="60"></textarea></spam>            </td>
          </tr>
		   <tr>
            <td width="98%" height="25" align="left" valign="bottom"><spam  style=" font-family:Arial, Helvetica, sans-serif ;font-size:19px;color:#000000; font-weight:bold" ></spam>            </td>
          </tr>
		  
		  
		  
		  <tr>
            <td width="98%" height="41" align="left" style="padding-left:30px;" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ;font-size:19px;color:#000000; font-weight:bold" ><a href="feed-thank">
              <input type="submit" name="submit"  value="SUBMIT" style=" width:200px; height:40px;font-size:19px; font-weight:700; color:#000000; font-family:"arial black", gadget, sans-serif "  />
            </a></spam>            </td>
          </tr>
		  </form>
		   <tr>
            <td width="98%" height="10" align="left" valign="bottom">
			<spam  style="font-family:Arial, Helvetica, sans-serif ;font-size:19px;color:#000000; font-weight:bold" >			</spam>			</td>
          </tr>
        </table>
    </div></td>
  </tr>
 
 
</table>  
	  
   
   
   
   
        
      </center>
	
	  
	  


      
	   
	     </td>
   </tr>
  
  
</table>
</div>



<?php include("footer.php");?>





















          
            