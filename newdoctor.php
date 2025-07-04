<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(1);
$clinicname=$_SESSION['clinicname'];
$username=$_SESSION['username'];
//echo $clinicname;
include'config.php';
include 'header1.php';

if(isset($_POST['btnUpdate']))
{
$registerno=$_POST['registerno'];
$newdoctorname=$_POST['newdoctorname'];
$doctorname=$_POST['doctorname'];
$clinicname=$_POST['clinicname'];
$address=$_POST['address'];
$mobileno=$_POST['mobileno'];
$email=$_POST['email'];
$createddate=$_POST['createddate'];
$createdperson=$_POST['createdperson'];
$status=$_POST['status'];
if($newdoctorname=='')
{ 
$emsg1="<font color='#CC3300'>Please Enter Your  New Doctor  Name</font>";
}
else
{
$ins1="update doctorinfo set
                 registerno='$registerno',
                  doctorname='$newdoctorname',
				  clinicname='$clinicname',
				  address='$address',
				  mobileno='$mobileno',
				  email='$email',
				  modifieddate=now(),
				  createdperson='$username',
				  status='Active' where doctorname='$doctorname'
				  
				  ";
$exqquery1=mysqli_query($dbcnx,$ins1) or die("Doctor Name update error".mysqli_error());
}
if($exqquery1)
{
$emsg="<font color='#009900'>Doctor Name information Successfully Updated</font>";
}
}				  			  
?>
  <script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />

<script type="text/javascript">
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
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
         <tr>
            <td width="26%">Old Name</td>
            <td width="74%"><label><input type="text" name="doctorname" id="doctorname" value="" placeholder="Enter Your Doctor Name First Letter"/>
			</label><input type="hidden" class="course_val" id="course_val"/></td>
			</tr>
			 <tr>
            <td width="26%">New Name</td>
            <td width="74%"><label><input type="text" name="newdoctorname" value="" placeholder="Enter Your New Doctor Name"/>
			</label></td>
			</tr>
			 <tr>
            <td width="26%">Register No</td>
            <td width="74%"><label><input type="text" name="registerno" value="" placeholder="Register No"/>
			</label></td>
			</tr>
			 <tr>
            <td width="26%">Address</td>
            <td width="74%"><label><textarea name="address" rows="5" cols="15" placeholder="Address"></textarea>
			</label></td>
			</tr> 
			 <tr>
            <td width="26%">Mobile No</td>
            <td width="74%"><label><input type="text" name="mobileno" value="" placeholder="Mobile No" maxlength="12"/>
			</label></td>
			</tr> 
			<tr>
            <td width="26%">Email</td>
            <td width="74%"><label><input type="text" name="email" value="" placeholder="Email"/>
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
     </form><center><?php  global $emsg; if($emsg!=''){ echo $emsg;} ?></center>
		
</td>
      </tr>
      
    </table></td>
  </tr>
  
  <tr>
    <td class="rightbot">&nbsp;</td>
  </tr>
</table>


