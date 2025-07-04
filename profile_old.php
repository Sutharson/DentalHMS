<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
$clinicname=$_SESSION['clinicname'];
error_reporting(1);
include('config.php');
include("header1.php");
$clinicname=$_SESSION['clinicname'];
//echo $clinicname;
$id=$_GET['patientid'];
//echo $id;
$sqlp=mysqli_query($dbcnx, "select * from patient_registeration where patientid='$id' and clinicname='$clinicname'") or die("select error".mysql_error());
$prd=mysqli_fetch_array($sqlp, MYSQLI_ASSOC);
//echo $prd['patientname'];
$patientid=$_POST['patientid'];
$patientname=strtoupper($_POST['patientname']);
$firstname=strtoupper($_POST['firstname']);
$lastname=strtoupper($_POST['lastname']);
$patienttype=$_POST['radio'];
$rperson=$_POST['rperson'];
$patientcode=$_POST['patientcode'];
$clinicname=$_POST['clinicname'];
$patienttype=$_POST['radio'];
$date=$_POST['date'];
$month=$_POST['month'];
$year=$_POST['year'];
$age=$_POST['age'];
$gender=$_POST['gender'];
$address=$_POST['address'];
$mobileno=$_POST['mobileno'];
$email=$_POST['email'];
$createddate=$_POST['createddate'];
$createddate=$_POST['createddate'];
$createddate = str_replace('/', '-', $createddate);
$createddate = date('Y-m-d', strtotime($createddate));
$doctorname=$_POST['doctorname'];
$_SESSION['patientid']=$patientid;
//echo $patientid;
date_default_timezone_set('Asia/Calcutta');
// To get today date
$x=date('d-m-Y');

if(isset($_REQUEST['action'])=="register")
{
$ins="update patient_registeration set
                 
				  patientname='$patientname',
				  patientcode='$rescode$patientid',
				  patienttype='$patienttype',
				  clinicname='$clinicname',
				 date='$date',
				 month='$month',
				 year='$year',
				  age='$age',
				  gender='$gender',
				   address='$address',
				   rperson='$rperson',
				  mobileno='$mobileno',
				  email='$email',
				  createddate='$createddate',doctorname='$doctorname'  where patientid='$id'
				  ";
$exqquery=mysqli_query($dbcnx, $ins) or die("insert error".mysql_error());
}


if($exqquery)
{

		$emsg = "<font color='#009966'><small><b> Record Successfully Updated!please close this window</b></small></font>";
	
		
}
if($exqquery)
{
$ins1="update clinicalfinding set patientname='$patientname'
where patientid='$id'";

$exqquery1=mysqli_query($dbcnx, $ins1) or die("update error".mysql_error());

$ins2="update treatmentplan set patientname='$patientname'
where patientid='$id'";

$exqquery2=mysqli_query($dbcnx, $ins2) or die("update error".mysql_error());
$ins3="update treatmentdone set patname='$patientname'
where patientid='$id'";

$exqquery3=mysqli_query($dbcnx, $ins3) or die("update error".mysql_error());
$ins4="update prescription set patientname='$patientname'
where patientid='$id'";

$exqquery4=mysqli_query($dbcnx, $ins4) or die("update error".mysql_error());
$ins5="update payments set patientname='$patientname'
where patientid='$id'";

$exqquery5=mysqli_query($dbcnx, $ins5) or die("update error".mysql_error());

$ins6="update payment_history set patientname='$patientname'
where patientid='$id'";

$exqquery6=mysqli_query($dbcnx, $ins6) or die("update error".mysql_error());

$ins7="update patientappointment set patientname='$patientname'
where patientid='$id'";

$exqquery7=mysqli_query($dbcnx, $ins7) or die("update error".mysql_error());
$ins8="update patient_laborder set patientname='$patientname'
where patientid='$id'";

$exqquery8=mysqli_query($dbcnx, $ins8) or die("update error".mysql_error());
$ins9="update image set pat_name='$patientname'
where patientid='$id'";

$exqquery9=mysqli_query($dbcnx, $ins9) or die("update error".mysql_error());
$ins9="update image set pat_name='$patientname'
where patientid='$id'";

$exqquery9=mysqli_query($dbcnx, $ins9) or die("update error".mysql_error());
$ins10="update patient_profile set pat_name='$patientname'
where patientid='$id'";

$exqquery10=mysqli_query($dbcnx, $ins10) or die("update error".mysql_error());
$ins11="update prepost_upload set pat_name='$patientname'
where patientid='$id'";



$exqquery10=mysqli_query($dbcnx, $ins10) or die("update error".mysql_error());


}

?>
<?php
$clinicname=$_SESSION['clinicname'];
$username=$_SESSION['username'];
$id=$_GET['patientid'];
$sqlpr = mysqli_query($dbcnx, "select * from patient_profile where patientid='$id' and clinicname='$clinicname'");
$pr = mysqli_num_rows($sqlpr);


//echo $clinicname;

	  if(isset($_REQUEST['action'] )=="register")
{
	$date = date('d-M-Y(D)');
	
	$file = $_FILES ['path'];
	$name1 = $file ['name'];
	$type = $file ['type'];
	
	$size = $file ['size'];
	$tmppath = $file ['tmp_name']; 
	
	if($type == 'image/jpeg' || $type == 'image/gif' || $type == 'image/png' || $type == 'image/bmp')
		{
	if($size<=5242880)
	{
		
	if(move_uploaded_file($tmppath,"images/uploaded/profile/".$name1))
	{
		
		if(isset($_REQUEST['action'])=="register" && $pr>0)
		{
			$qu = mysqli_query($dbcnx,  "update patient_profile set pat_name = '$patientname',clinicname='$clinicname',date = '$date', name = '$name1', admin_name = '$username' where patientid = '$id'");			
		}
		else if(isset($_REQUEST['action'])=="register" && $pr==0)
		{
		$qu = mysqli_query($dbcnx,  "insert into patient_profile set pat_name = '$patientname',clinicname='$clinicname',date = '$date', name = '$name1', admin_name = '$username', patientid = '$id'");
		}
		else
		{
			echo "Error";
		}
		
	}
	}
	else
	{
		$emsg =  "<font color='#CC3300'>Upload a file upto 5 MB</font>";
	}
		}
		else
		{
			//$emsg =  "<font color='#CC3300'>Upload a valid file formats - .JPG, .GIF, .PNG, .BMP</font>";
		}
}
	  ?>
	  
	   <?php
$id=$_GET['patientid'];
$clinicname=$_REQUEST['clinicname'];
$chief = $_REQUEST['chief'];
$history = $_REQUEST['history'];
$allergic = $_REQUEST['allergic'];
$historydate=$_REQUEST['historydate'];
$medication = $_REQUEST['medication'];
$notes = $_REQUEST['notes'];
$firstname=strtoupper($_REQUEST['firstname']);
$lastname=strtoupper($_REQUEST['lastname']);
$sqlpr=mysqli_query($dbcnx, "select * from patient_home where patientid='$id' and clinicname='$clinicname'") or die("select error".mysql_error());

$prcno=mysqli_num_rows($sqlpr);

$prc=mysqli_fetch_array($sqlpr, MYSQLI_ASSOC);

$comp=$prc['history'];

$his=date('Y-m-d');

if(isset($_REQUEST['action'])=="register" && $prcno>0 && $comp==$history)
{
	$qu="update patient_home set clinicname='$clinicname', complaint = '$chief', history = '$history', allergic = '$allergic', medication = '$medication', notes = '$notes',pat_name = '$patientname' where patientid='$id' ";
	$exqquery1=mysqli_query($dbcnx, $qu) or die("update error".mysql_error());
}
else if(isset($_REQUEST['action'])=="register" && $prcno>0 && $comp!=$history)
{
$qu="insert into patient_home set clinicname='$clinicname',patientid='$id', complaint = '$chief', historydate='$his',history = '$history', allergic = '$allergic', medication = '$medication', notes = '$notes',pat_name = '$patientname' ";
	$exqquery1=mysqli_query($dbcnx, $qu) or die("insert  error".mysql_error());
}
else if(isset($_REQUEST['action'])=="register" && $prcno==0)
{
$qu="insert into patient_home set clinicname='$clinicname',patientid='$id', complaint = '$chief', history = '$history',historydate='$his', allergic = '$allergic', medication = '$medication', notes = '$notes',pat_name = '$patientname' ";
	$exqquery1=mysqli_query($dbcnx,  $qu) or die("insert  error".mysql_error());
	}
$sql4=mysqli_query($dbcnx, "select complaint,clinicname from complaint where complaint='$chief' and clinicname='$clinicname'") or die("select error".mysql_error());
$res3=mysqli_num_rows($sql4);
if($exqquery1 && $res3>0)
{
}
else if($exqquery1 && $res3==0)
{
$ins4="insert into complaint set

complaint='$chief',
clinicname='$clinicname',
				  createddate=date('d-m-y'),
				  createdperson='$username',
				  status='Active'";
				  
$exqquery5=mysqli_query($dbcnx, $ins4) or die("insert error".mysql_error());
}
else
{
}				  


$sql1=mysqli_query($dbcnx, "select history,clinicname from medicalhistory where history='$history' and clinicname='$clinicname'") or die("select error".mysql_error());
$res=mysqli_num_rows($sql1);
if(($exqquery || $exqquery1) && $res>0)
{
//$emsg1="<font color='#009933'>Your History Already In our Suggesstion List.Pls select</font>";
}
else if(($exqquery || $exqquery1) && $res==0)
{
$ins="insert into medicalhistory set
                   history='$history',
				  clinicname='$clinicname',
				  createddate=date('d-m-y'),
				  createdperson='$username',
				  status='Active'";
$exqquery2=mysqli_query($dbcnx, $ins) or die("insert error".mysql_error());
}
else
{

}
$sql2=mysqli_query($dbcnx, "select allergic,clinicname from medicalallergic where allergic='$allergic' and clinicname='$clinicname'") or die("select error".mysql_error());
$res1=mysqli_num_rows($sql2);
if(($exqquery || $exqquery1) && $res1>0)
{
//$emsg2="<font color='#009933'>Your Allergic Already In our Suggesstion List.Pls select</font>";
}
else if(($exqquery || $exqquery1) && $res1==0)
{			  
$ins2="insert into 	medicalallergic set
                   allergic='$allergic',
				  clinicname='$clinicname',
				  createddate=date('d-m-y'),
				  createdperson='$username',
				  status='Active'";
				  
$exqquery3=mysqli_query($dbcnx, $ins2) or die("insert error".mysql_error());
}
else
{
}
$sql3=mysqli_query($dbcnx, "select medication,clinicname from medicalmedication where medication='$medication' and clinicname='$clinicname'") or die("select error".mysql_error());
$res2=mysqli_num_rows($sql3);
if(($exqquery || $exqquery1) && $res2>0)
{
//$emsg3="<font color='#009933'>Your Medication Already In our Suggesstion List.Pls select</font>";
}				  		  
else if(($exqquery || $exqquery1) && $res2==0)
{
$ins3="insert into medicalmedication set
           medication='$medication',
				  clinicname='$clinicname',
				  createddate=date('d-m-y'),
				  createdperson='$username',
				  status='Active'";
$exqquery4=mysqli_query($dbcnx, $ins3) or die("insert error".mysql_error());				  
}
else
{
}


if(isset($_GET['action'])=="delete")
{
$id=$_GET['id'];
$did=$_GET['patientid'];
$sql="delete from image where patientid='$did' and id='$id'";
$exqquery=mysqli_query($dbcnx, $sql) or die("delete error".mysql_error());
}


?>


<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<script type="text/javascript">

$().ready(function() {

	  $('#Patient').addClass('active');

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
<script type="text/javascript">
$().ready(function() {
	        
	$("#history").autocomplete("automedicalhistory.php", {
		width: 520,
		matchContains:true,
		mustMatch:false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",
		selectFirst: false
	});
	
	$("#history").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
$().ready(function() {
	
	$("#allergic").autocomplete("automedicalallergic.php", {
		width: 520,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#allergic").result(function(event, data, formatted) {
		$("#course_val1").val(data[1]);
	});
});
$().ready(function() {
	
	$("#medication").autocomplete("automedication.php", {
		width: 520,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#medication").result(function(event, data, formatted) {
		$("#course_val2").val(data[1]);
	});
});
$().ready(function() {
	
	$("#complaint").autocomplete("autocomplaint.php", {
		width: 520,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#complaint").result(function(event, data, formatted) {
		$("#course_val3").val(data[1]);
	});
});
  </script>
<script type="text/javascript">
	
$(document).ready(function() {
	
	/* see if anything is previously checked and reflect that in the view*/
	$(".checklist input:checked").parent().addClass("selected");
	
	/* handle the user selections */
	$(".checklist .checkbox-select").click(
		function(event) {
			event.preventDefault();
			$(this).parent().addClass("selected");
			$(this).parent().find(":checkbox").attr("checked","checked");
		}
	);
	$(".checklist .checkbox-deselect").click(
		function(event) {
			event.preventDefault();
			$(this).parent().removeClass("selected");
			$(this).parent().find(":checkbox").removeAttr("checked");
		}
	);
	});
	
</script>
<script type="text/javascript">
	
$(document).ready(function() {
	
	/* see if anything is previously checked and reflect that in the view*/
	$(".checklist1 input:checked").parent().addClass("selected");
	
	/* handle the user selections */
	$(".checklist1 .checkbox-select").click(
		function(event) {
			event.preventDefault();
			$(this).parent().addClass("selected");
			$(this).parent().find(":checkbox").attr("checked","checked");
		}
	);
	
	$(".checklist1 .checkbox-deselect").click(
		function(event) {
			event.preventDefault();
			$(this).parent().removeClass("selected");
			$(this).parent().find(":checkbox").removeAttr("checked");
		}
	);
	
});
	
</script>
<script type="text/javascript">
        function show() { document.getElementById('adult').style.display = 'block'; }
        function hide() { document.getElementById('adult').style.display = 'none'; }
		function show1() { document.getElementById('child').style.display = 'block'; }
        function hide1() { document.getElementById('child').style.display = 'none'; }
		function show2() { document.getElementById('text').style.display = 'block'; }
        function hide2() { document.getElementById('text').style.display = 'none'; }
		function submitform()
{
  document.cart.submit();
}
      </script>


<div id="centercontent">


<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
  
	<form name="dms" id="dms" action="" method="post" onSubmit="javascript:return validate();" enctype="multipart/form-data">
<input type="hidden" name="action" value="update"/>
<div class="inner_title" >Profile Information</div>
<center><?php if($emsg!=''){ echo $emsg;}?></center>
	<table width="100%" border="0">
  <tr>
    <td><table width="100%" border="0" cellpadding="0" cellspacing="5" align="left">
	    
        
		  <tr>
            <td><strong>Name</strong><font color="#FF0000">*</font></td>
            <td>
              <input type="text" name="patientid" value="<?php echo $prd['patientid'];?>" readonly="readonly"  placeholder="patientid" style="width:50px;font-weight:bold;color:#9999FF" /><input type="text" name="patientname" value="<?php echo $prd['patientname'];?>"  maxlength="50" placeholder="Patient Name" style="width:150px;font-weight:bold;color:#9999FF"/>&nbsp;&nbsp;&nbsp;&nbsp;</td> 
          </tr>     
 
		
		  	 <tr><td>&nbsp;&nbsp;</td></tr>
		
          <input type="hidden" name="clinicname" maxlength="50" placeholder="Clinic Name" value="<?php  $clinicname=$_SESSION['clinicname']; echo $clinicname;?>" readonly=""/>
		  <tr>
            <td><strong>Registeration Date</strong></td>
          <td><input type="text" name="createddate" readonly="readonly" class="tcal"   style="width:80px;font-weight:bold;color:#9999FF"   value="<?php  echo $prd['createddate'];?> "/>&nbsp;&nbsp; <strong>Date Of Birth</strong>
           <input type="text" name="date"  value="<?php  echo $prd['date'];?>"  style="width:25px;font-weight:bold;color:#9999FF"/><input type="text" name="month"   value="<?php echo $prd['month'];?>" style="width:35px;font-weight:bold;color:#9999FF"  /><input type="text" name="year" id="year"  value="<?php echo $prd['year'];?>" style="width:35px;font-weight:bold;color:#9999FF"   onkeyup="calculate()" />
          
           <input type="hidden" name="curdate"  id="curdate" value="<?php echo date('Y');?>" />&nbsp;&nbsp;<strong>Age</strong>
         <input type="text" name="age" maxlength="3" id="age"  placeholder="Age" value="<?php echo $prd['age'];?>"  style="width:20px;font-weight:bold;color:#9999FF"  />&nbsp;&nbsp; <strong>Gender</strong><select name="gender" value="" style="width:110px;font-weight:bold;color:#9999FF"><option value="<?php echo $prd['gender'];?>"><?php echo $prd['gender'];?></option><?php if($prd['gender']!='male'){?><option value="male">Male</option><?php }?><?php if($prd['gender']!='female'){?><option value="female">Female</option><?php }?></select></td></tr>
		 <tr><td>&nbsp;&nbsp;</td></tr>
          <tr>
            <td><strong>Mobileno</strong><font color="#FF0000">*</font></td>
            <td><input type="text" name="mobileno" value="<?php echo $prd['mobileno'];?>" placeholder="Mobileno" maxlength="10" style="font-weight:bold;color:#9999FF;"/>&nbsp;&nbsp;<strong>Email Id&nbsp;&nbsp;</strong><input type="text" name="email" value="<?php echo $prd['email'];?>" placeholder="Email Id" style="font-weight:bold;color:#9999FF;"/></td>
          </tr>
		  		
		  <tr><td></td></tr>              
           <tr><td><strong>Referred By</strong></td><td><input type="text" name="rperson"  value="<?php echo $prd['rperson'];?>"  style="font-weight:bold;color:#9999FF;" />&nbsp;&nbsp;<strong>Dr.Name</strong><font color="#FF0000">*</font><select name="doctorname" style="width:240px;font-weight:bold;color:#333333;"><option value="<?php echo $prd['doctorname'];?>"><?php echo $prd['doctorname'];?></option><?php $docsql=mysqli_query($dbcnx, "select doctorname from doctorinfo where doctorname!='{$prd['doctorname']}'") or die("select error".mysql_error());
			while($doc=mysqli_fetch_array($docsql, MYSQLI_ASSOC))
			{
			echo"<option value='{$doc['doctorname']}'>{$doc['doctorname']}</option>";
			}?></select></td></tr>
		   
		   <tr>
            <td><strong>Address</strong></td>
            <td><label>
              <textarea name="address"  rows="3" cols="20" maxlegth="150" placeholder="Address" style="font-weight:bold;color:#9999FF;"><?php echo $prd['address'];?></textarea>
            </label></td>
          </tr>
		  
        </table></td>
    <td width="20%" valign="top">
	
	<?php
	  $show = mysqli_query($dbcnx, "select * from patient_profile where patientid='$id' and clinicname='$clinicname'");
	  $fet = mysqli_fetch_array($show, MYSQLI_ASSOC);
	  $path = $fet['name'];
	  ?>
      <img src="images/uploaded/profile/<? echo $path; ?>" alt="" width="75" height="75"/>
	
      <input type="file" name="path"  /></td>
	    </tr>
   
</table>
<table width="17%" border="0" cellpadding="0" cellspacing="5">
  <center>
    
  </center>
  <tr>
    <td width="41%"><strong>Chief Complaint</strong></td>
    <td colspan="2"><label>
      <input type="text" name="chief"  id="complaint"  value="<?php $id=$_GET['patientid']; $clinicname=$_SESSION['clinicname']; $sqlpr=mysqli_query($dbcnx, "select * from patient_home where patientid='$id' and clinicname='$clinicname'") or die("select error".mysql_error());
$prc=mysqli_fetch_array($sqlpr, MYSQLI_ASSOC); echo $prc['complaint']; ?>"   style="width:510px;font-weight:bold;color:#9999FF"/>
    </label></td>
 
  </tr>
  <tr>
    <td><strong>Medical History</strong></td>
    <td colspan="2"><label>
      <input type="text"  name="history"  id="history"  value="<?php $id=$_GET['patientid']; $clinicname=$_SESSION['clinicname']; $sqlpr=mysqli_query($dbcnx, "select * from patient_home where patientid='$id' and clinicname='$clinicname'") or die("select error".mysql_error());
$prc=mysqli_fetch_array($sqlpr, MYSQLI_ASSOC); echo $prc['history']; ?>"  onclick="this.value=''" style="width:510px;font-weight:bold;color:#9999FF" />
    </label></td>
     
  </tr>
  <tr>
    <td><strong>Allergic to</strong></td>
    <td colspan="2"><label>
      <input type="text"  name="allergic"  id="allergic"  value="<?php $id=$_GET['patientid']; $clinicname=$_SESSION['clinicname']; $sqlpr=mysqli_query($dbcnx, "select * from patient_home where patientid='$id' and clinicname='$clinicname'") or die("select error".mysql_error());
$prc=mysqli_fetch_array($sqlpr, MYSQLI_ASSOC); echo $prc['allergic']; ?>" style="width:510px;font-weight:bold;color:#9999FF"  onclick="this.value=''"/>
    </label></td>
     
  </tr>
  <tr>
    <td><strong>UnderMedication</strong></td>
    <td colspan="2"><label>
      <input type="text" name="medication"  id="medication"  value="<?php $id=$_GET['patientid']; $clinicname=$_SESSION['clinicname']; $sqlpr=mysqli_query($dbcnx, "select * from patient_home where patientid='$id' and clinicname='$clinicname'") or die("select error".mysql_error());
$prc=mysqli_fetch_array($sqlpr, MYSQLI_ASSOC);  echo $prc['medication']; ?>" style="width:510px;font-weight:bold;color:#9999FF" onclick="this.value=''"/>
    </label></td>
     
  </tr>
  <tr>
    <td><strong>Special Notes</strong></td>
    <td colspan="2"><label>
      <input type="text"   name="notes"  value="<?php $id=$_GET['patientid']; $clinicname=$_SESSION['clinicname']; $sqlpr=mysqli_query($dbcnx, "select * from patient_home where patientid='$id' and clinicname='$clinicname'") or die("select error".mysql_error());
$prc=mysqli_fetch_array($sqlpr, MYSQLI_ASSOC);

 echo $prc['notes'];  ?>" style="width:510px;font-weight:bold;color:#9999FF" onclick="this.value=''" />
      </textarea>
    </label></td>
  </tr>
  
</table>
<div align="center"><h5>&nbsp;</h5>
</div>

				 
			 <table width="100%" border="0" cellpadding="0" cellspacing="0" >
  <tr>
    <td height="2"></td>
  </tr>
  
 <tr>
             <td align="center"><input type="submit"  name="register" value="Update"  style="width:100px;height:30px;font-weight:bold;"/>&nbsp;&nbsp;<a href="payments?patientid=<? echo $patientid;?>">
               <input type="button"  name="Close" value="Close" style="width:100px;height:30px;font-weight:bold;" onclick="window.close();" />
             </a></td>
          </tr>
  	
</table> 
   </form>
   </td>
   </tr>
    <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>

   

<script type="text/javascript">
function calculate()
{
  var a=parseInt(document.getElementById("year").value);
  var b=parseInt(document.getElementById("curdate").value);
     
  document.getElementById("age").value=b-a;
}


function validate()
{
if(document.dms.firstname.value=='')
{
alert("Pls Enter Firstname");
document.dms.firstname.focus();
return false;
}
if(document.dms.lastname.value=='')
{
alert("Pls Enter Lastname");
document.dms.lastname.focus();
return false;
}
if(document.dms.createddate.value=='')
{
alert("Pls Enter Registerationdate");
document.dms.createddate.focus();
return false;
}
if(document.dms.mobileno.value=='')
{
alert("Pls Enter Mobileno");
document.dms.mobileno.focus();
return false;
}
if(document.dms.doctorname.value=='')
{
alert("Pls Enter doctorname");
document.dms.doctorname.focus();
return false;
}
return true;
}
</script>

