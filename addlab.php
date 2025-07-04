<?php session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(1);
$username=$_SESSION['username'];
include('config.php');
include("header1.php");
if(isset($_POST['btnUpdate']))
{
$labname=$_POST['labname'];
$newlabname=$_POST['newlabname'];
$address=$_POST['address'];
$mobileno=$_POST['mobileno'];
$email=$_POST['email'];
$modifieddate=$_POST['modifieddate'];
$createdperson=$_POST['createdperson'];
$status=$_POST['status'];
if($newlabname=='')
{ 
$emsg1="<font color='#CC3300'>Please enter your  new Labname</font>";
}
else
{
$ins1="update labdetails set                  
				  labname='$newlabname',
				  address='$address',
				  mobileno='$mobileno',
				  email='$email',
				  createddate=date('Y-M-D'),
				  createdperson='$username',
				  status='Inactive' and labname='$labname'				  
				  ";
$exqquery1=mysqli_query($dbcnx, $ins1) or die("Lab name update error".mysqli_error());
}
if($exqquery1)
{
$emsg1="<font color='#009900'>Lab name information Successfully Updated</font>";
}
}				  			  
?>
  <script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />

<script type="text/javascript">
$().ready(function() {
	
	$("#labname").autocomplete("autolabname.php", {
		width: 190,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#labname").result(function(event, data, formatted) {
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
            <td width="26%">Labname</td>
            <td width="74%"><label><input type="text" name="labname" id="labname" value="" placeholder="Labname"/>
			</label></td>
			<td><input type="hidden" name="course_val" id="course_val" /></td>
			</tr> 
			<tr>
            <td width="26%">New Labname</td>
            <td width="74%"><label><input type="text" name="newlabname" value="" placeholder="New Lab Name"/>
			</label></td>
			</tr> 
          <tr>
            <td width="26%">Mobileno</td>
            <td width="74%"><label><input type="text" name="mobileno" value="" placeholder="Mobileno"/>
			</label></td>
			</tr> 
			<td width="26%">Email</td>
            <td width="74%"><label><input type="text" name="email" value="" placeholder="Email"/>
			</label></td>
			</tr> 
			 <tr>
            <td width="26%">Address</td>
            <td width="74%"><label><textarea name="address" cols="15" rows="3" placeholder="Address"></textarea>
			</label></td>
			</tr> 
			<input type="hidden" name="clinicname" value="<?php echo $clinicname;?>"/>
			<tr>
             <td>&nbsp;</td>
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

