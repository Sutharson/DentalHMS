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
$treatmentname=$_POST['treatmentname'];
$newtreatmentname=$_POST['newtreatmentname'];
$clinicname=$_POST['clinicname']; 
$modifieddate=$_POST['modifieddate'];
$createdperson=$_POST['createdperson'];
$status=$_POST['status'];
if($newtreatmentname=='')
{ 
$emsg1="<font color='#CC3300'>Please enter your  new treatmentname</font>";
}
else
{
$ins1="update treatmentappinfo set
                  treatmentname='$newtreatmentname',
				  clinicname='$clinicname',
				  modifieddate=now(),
				  createdperson='$username',
				  status='Active' where treatmentname='$treatmentname'
				  
				  ";
$exqquery1=mysqli_query($dbcnx,$ins1) or die("Treatment name update error".mysqli_error());
}
if($exqquery1)
{
$emsg="<font color='#009900'>Treatment name information Successfully Updated</font>";
}
}				  			  
?>
  <script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />

<script type="text/javascript">
$().ready(function() {
	
	$("#treatmentname").autocomplete("autotreatmentname.php", {
		width: 190,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#treatmentname").result(function(event, data, formatted) {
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
            <td width="26%">Old Treatment Name</td>
            <td width="74%"><label><input type="text" name="treatmentname" id="treatmentname" value="" placeholder="Enter Your Treatment  First Letter"/>
			</label><input type="hidden" class="course_val" id="course_val"/></td>
			</tr>
			 <tr>
            <td width="26%">New Name</td>
            <td width="74%"><label><input type="text" name="newtreatmentname" value="" placeholder="Enter Your New Treatment"/>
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

