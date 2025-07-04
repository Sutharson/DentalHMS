<?php

session_start();



include 'config.php';



if(empty($_SESSION['username']))

echo"<script>window.location.href='index'</script>";

if(empty($_SESSION['clinicname']))

echo"<script>window.location.href='index'</script>";

error_reporting(1); 

$patientid=$_SESSION['patientid'];

$clinicname=$_SESSION['clinicname'];

include('config.php');

include('header.php');

date_default_timezone_set("Asia/Calcutta");

$id=$_GET['patientid'];

$_SESSION['patientid']=$_GET['patientid'];

$sql=mysqli_query($dbcnx,"select patientname,patientid,clinicname,age,gender,address,mobileno,createddate,doctorname from patient_registeration where patientid='$id' and clinicname='$clinicname'") or die("select error".mysqli_error());

$result1=mysqli_fetch_array($sql,MYSQLI_ASSOC);

$result2=$result1['patientname'];

$result3=$result1['clinicname'];

$result4=$result1['age'];

$result5=$result1['mobileno'];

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


$sql6=mysqli_query($dbcnx,"select  patientname,clinicname,appointmentdate,time,treatmentname,doctorname from patientappointment where patientname='$result2' and clinicname='$result3'  and appointmentdate='$appointmentdate' and time='$time' and treatmentname='$treatmentname' and doctorname='$doctorname'") or die("select error".mysqli_error());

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
/*
$sql4=mysqli_query($dbcnx,"select treatmentname,clinicname from treatmentinfo where  treatmentname='$treatmentname' and clinicname='$result3'") or die("select error".mysql_error());

$res4=mysqli_num_rows($sql4);

if($exqquery && $res4>0)

{

$emsg="<font color='#CC3300'>Treatement information already exists</font>";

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
*/


if($exqquery)
{

$treatmentname=$_POST['treatmentname'];

//echo $treatmentname;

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
$apptdate=date('d-m-Y',strtotime($appointmentdate));

 $msgtxt="Hello MR/MRS "." $result2 "." Greetings from "." $result3 "." You have an appointment with "." $doctorname "." at "." $time "." on "."$apptdate"." for "." $treatmentname "." Thank you. For any Enquires call CDC-BRD 9543170890";

$mobileno=$_REQUEST['mobno'];

     //user Email//

	  $ch = curl_init();

$user="orangeonlineinformation@gmail.com:orange123";

$receipientno="$mobileno"; 

$senderID="CDCECR"; 

curl_setopt($ch,CURLOPT_URL,  "http://api.mVaayoo.com/mvaayooapi/MessageCompose");

curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

curl_setopt($ch, CURLOPT_POST, 1);

curl_setopt($ch, CURLOPT_POSTFIELDS, "user=$user&senderID=$senderID&receipientno=$receipientno&msgtxt=$msgtxt");

$buffer = curl_exec($ch);

if(empty ($buffer))

{ //echo " buffer is empty "; 
}

else

{
 //echo $buffer;
 } 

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
		echo "<script>window.location.href='fixappointments_old?patientid='$did'</script>";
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

		mustMatch:false,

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


	$().ready(function() {

	

	$("#treatmentname").autocomplete("autotreatmentname", {

		width: 240,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#treatmentname").result(function(event, data, formatted) {

		$("#course_val6").val(data[1]);

	});

});

</script>

<?php include('menu_admin_patient_old.php');?>



<div id="centercontent">



<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home</a>>>Fix Appointments<a href="pat_search" style="text-decoration:none"><img src="images/icon/1355738418_search.png" width="25" height="25" title="Old patient"/></a>&nbsp;&nbsp;&nbsp;<a href="totalpatientreport" style="text-decoration:none"><img src="images/icon/1366210170_User Info.png" width="25" height="25"  title="Patient Total Profile"/></a>&nbsp;&nbsp;&nbsp;<a href="pendingcases" style="text-decoration:none"><img src="images/icon/pending.jpg" width="25" height="25"  title="Pending Cases"/></a>&nbsp;&nbsp;<a href="main" style="text-decoration:none"><img src="images/homeicon.png" height="25" width="25"  title="Main Page"  /></a>&nbsp;<a  style="cursor:pointer" onClick="window.open('profile_old?patientid=<?php echo $_GET['patientid'];?>','popup','width=1200,height=650,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/useredit.jpg" height="25" width="25"  title="update patient profile information"/></a></div>

<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">

          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>

 

<table width="100%" border="0" cellpadding="0" cellspacing="0">

  <tr>

   

    <td width="73%" class="righttoplarge">&nbsp;</td>

  </tr>

  <tr>



   <td align="left" valign="top" class="rightmidlarge">

   

       <div class="inner_title" ><div style="float:left; width:35%">Fix Appointments</div><div  style="float:left; width:65%">

  

  <table width="100%" border="0" cellpadding="0" cellspacing="5">

           <tr>

         <td style="width:50%" align="center"><b><?php echo $result1['patientid'];?></b>&nbsp;&nbsp;<b><?php echo $result1['patientname'];?></b></td>

           <td style="width:25%" align="center"><b><?php echo $result1['age'];?>  <strong> / </strong> <?php echo $result1['gender'];?></b></td>

                        <td style="width:25%" align="center"><b><?php echo date('d-m-Y',strtotime($result1['createddate']));?></b></td>

           </tr>

       </table>

       </div></div><br />
 

  
   

   <form name="cms" id="cms" action="#" method="post" onSubmit="return sayHello()">

<input type="hidden" name="action" value="Add"/>

      

      



      

      <table width="100%" border="0" cellpadding="0" cellspacing="5">

	   <tr>

            <td><strong>Appointment Given On</strong></td>

            <td><input type="text" name="appointmentdate" class="tcal" value="<?php echo $x=date('d-m-Y');?>" style="width:110px;font-weight:bold;color:#9999FF" placeholder="14-07-2013" />

            </label><strong>Time</strong><input type="text" name="time" id="time" value=""   placeholder="Time" style="width:60px;font-weight:bold;color:#9999FF"/> 

			

            </label><input type="hidden" id="course_val4" class="course_val4"/></td>

         

            <td><strong>Appointment Given For</strong></td>

            <td><label>

             <input type="text" name="treatmentname" id="treatmentname" value="" style="font-weight:bold;color:#9999FF"/>

              <input type="hidden" name="course_val1" id="course_val1" /></label><a  style="cursor:pointer" onClick="window.open('treatment','popup','width=750,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/1349441595_document_edit.png" height="18" width="18"> </a></td>

		    </tr>

			 <tr><td>&nbsp;&nbsp;</td><td></td><td><?php if($emsg!=''){ echo $emsg;}?></td></tr>

		   <tr>

   <td><strong>Doctor Name</strong></td>

    <td><input type="text" name="doctorname" id="doctorname" value="<?php echo $result1['doctorname'];?>"  style="font-weight:bold;color:#9999FF"/>

			      <input type="hidden" name="course_val1" id="course_val1" /></label><a  style="cursor:pointer" onClick="window.open('newdoctor','popup','width=750,height=450,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/1349441595_document_edit.png" height="18" width="18"> </a></td>

				  

           <td><strong>Patient Contact No</strong></td>

           <td><input type="text" name="mobno" id="mobno"  style="font-weight:bold;color:#9999FF;" value="<?php echo $result1['mobileno'];?>"/>

              

            </td>

          </tr>

 

		  

			<tr>

             <td>&nbsp;&nbsp;</td>

              <td><a href="prescription_old?patientid=<?php echo $_GET['patientid'];?>" style="text-decoration:none;color:#FFFFFF"><input type="button" name="" value="Cancel"  style="width:60px;height:30px;font-weight:bold;"/></a>&nbsp;&nbsp;<input type="submit" name="submit" value="Save"  style="width:60px;height:30px;font-weight:bold;"/>&nbsp;&nbsp;</td>

          </tr>

		  <tr><td></td>

		 <td> <a href="prescription_old?patientid=<?php echo $_GET['patientid'];?>" style="text-decoration:none;color:#FFFFFF"><img src="images/icon/back.png" title="Back" height="30" width="30"/></a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;  <a href="payments_old?patientid=<?php echo $_GET['patientid'];?>" style="text-decoration:none;"><img src="images/icon/next.png" height="30" width="30"/></a></td>

		 </tr>

        </table>

      </fieldset> </form><center><?php if($emsg!='') echo $emsg; ?></center><br /><br/>

	  

	  





	   <div align="right"> <button href="#collapse2" class="nav-toggle"><font color="#9999FF"><strong>Appointments</strong></font><img src="images/viewdetails.png" height="18" width="18" title="View details" /></button><a href="fixappointmentsprint?patientid=<?php echo $_GET['patientid'];?>" style="text-decoration:none" target="_blank"><img src="images/printer.png" width="18" height="18" /></a></div>

	   	<div id="collapse2" style="display:block">

				<p>

	  <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>

  <tr class="headtr">

    

    <td width="25%" class="heading1">&nbsp;Treatment Name</td>

    <td width="25%" class="heading1">&nbsp;Doctorname</td>

    <td width="10%" class="heading1">&nbsp;Appt Date</td>

    <td width="10%" class="heading1">&nbsp;Appt Time</td>

	 <td width="20%" class="heading1">&nbsp;Specification</td>

    <td width="5%" class="heading1" align="center">Manage</td>

    <td width="5%" class="heading1" align="center">Print</td>

  </tr>

  <?php

   include 'config.php';

    mysqli_query($dbcnx,"DROP TABLE totalappointments");

if(isset($_POST['name']))

    $names = explode(" ", $_POST['name']);

	$id=$_GET['patientid'];

$_SESSION['patientid']=$_GET['patientid'];

  $query1 ="create table totalappointments(select appid,patientid,treatmentname,doctorname,appointmentdate,time,customerspecification,clinicname from patientappointment where patientid= '$id'  order by appid desc)"; 

  $result=mysqli_query($dbcnx,$query1)or die("Select error".mysqli_error());

    $tbl_name="totalappointments"; 

	$targetpage = "fixappointments_old"; 

	  include("oldpagefunction.php");   

    $check=mysqli_num_rows($result);

  if($check==0)

						{

						$Msg1="<font color='#CC3300'>No Records Found!</font>";

		              

		                 }else{	

while($fet = mysqli_fetch_array($result,MYSQLI_ASSOC))

{

$appid=$fet['appid'];

$patientid=$fet['patientid'];

$treatmentname=$fet['treatmentname'];

$doctorname=$fet['doctorname']; 

$appointmentdate=str_replace('01-01-1970','-',date('d-m-Y',strtotime($fet['appointmentdate']))); 

 $time=$fet['time']; 

 $customerspecification=$fet['customerspecification'];

 

   echo " <tr class='headinnertr'>

                                            

										   <td class='headinnerpad'>$treatmentname</td>

										     <td class='headinnerpad'>$doctorname</td>

										    <td class='headinnerpad'>$appointmentdate</td>

											  <td class='headinnerpad'>$time</td>

											    <td class='headinnerpad'>$customerspecification</td>

										 	

											  <td class='headinnerimage'><a href=\"fixappointments_old?action=submit&patientid=$patientid&appid=$appid\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>	

											    <td class='headinnerimage'><a href=\"apptprint?appid=$appid\" target='_blank'><img src='images/printer.png' height='18' width='18'/></a></td>	

										 						 	

										

								</tr>";

  

  

 

 }} ?>

</table>

	  <center> <?php if($Msg1!='') echo $Msg1; ?></center> 

<?=$pagination ?>  </p></div>

     </td>

   </tr>

  

  <tr>

  

    <td class="rightbotlarge">&nbsp;</td>

  </tr>

  

</table>

</div>







<?php include("footer.php");?>





<script language="javascript">

function sayHello()

{

alert("Appointment Details Are Successfully Saved-Thank You");

return true;

}

</script>
