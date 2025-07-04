<?php 
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(1);
include 'config.php';
include("header1.php");
$patientid=$_SESSION['patientid'];
$username=$_SESSION['username'];
$clinicname=$_SESSION['clinicname'];

if(isset($_POST['btnUpdate']))
{
$medicinetype=$_POST['medicinetype'];
$newmedicinetype=$_POST['newmedicinetype'];
$medicinename=$_POST['medicinename'];
$newmedicinename=$_POST['newmedicinename'];
$clinicname=$_POST['clinicname']; 
$createddate=$_POST['createddate'];
$createdperson=$_POST['createdperson'];
$status=$_POST['status'];
if($newmedicinetype=='' && $newmedicinename=='')
{ 
$emsg1="<font color='#CC3300'>Please enter your  new treatmentname</font>";
}
else
{
$ins1="update medicineinfo set
                  medicinetype='$newmedicinetype',
				  medicinename='$newmedicinename',
				  clinicname='$clinicname',
				  modifieddate=now(),
				  createdperson='$username',
				  status='Active' where medicinename='$medicinename'
				  ";
$exqquery1=mysqli_query($dbcnx,$ins1) or die("Medicine name update error".mysqli_error());
}
if($exqquery1)
{
$emsg1="<font color='#009900'>Medicine name information Successfully Updated</font>";
}
}				  			  
?>
<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />

<script type="text/javascript">
$().ready(function() {
	
	$("#medicinetype").autocomplete("automedicinetype.php", {
		width: 190,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#medicinetype").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
$().ready(function() {
	
	$("#medicinename").autocomplete("automedicinename.php", {
		width: 190,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#medicinename").result(function(event, data, formatted) {
		$("#course_val1").val(data[1]);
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
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
         <tr>
            <td width="26%">Medicine Type</td>
            <td width="74%"><label><input type="text" name="medicinetype" id="medicinetype" value="" placeholder="Enter Your Medicne Type"/>
			</label><input type="hidden" class="course_val" id="course_val"/></td>
			</tr>
			 <tr>
            <td width="26%">New Medicine Type</td>
            <td width="74%"><label><input type="text" name="newmedicinetype" value="" placeholder="Enter Your New Medicine Type"/>
			</label></td>
			</tr>
			<tr>
            <td width="26%">Medicine Name</td>
            <td width="74%"><label><input type="text" name="medicinename" id="medicinename" value="" placeholder="Enter Your Medicine Name"/>
			</label><input type="hidden" class="course_val1" id="course_val1"/></td>
			</tr>
			 <tr>
            <td width="26%">New  Medicine Name</td>
            <td width="74%"><label><input type="text" name="newmedicinename" value="" placeholder="Enter Your New Medicine Name"/>
			</label></td>
			</tr>
			<input type="hidden" name="clinicname" value="<?php echo $clinicname;?>"/>
			<tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="btnUpdate" id="btnUpdate" value="Update" />&nbsp;&nbsp;
             <a href="patient_home.php" style="text-decoration:none"><input type="button"  name="close" value="Close"  onClick="window.close()"/></a>
            </td>
          </tr>
        </table>
     </form><center><?php  global $emsg1; if($emsg1!=''){ echo $emsg1;} ?></center>
		
</td>
      </tr>
      
    </table></td>
  </tr>
  
  <tr>
    <td class="rightbot">&nbsp;</td>
  </tr>
</table>