<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
$clinicname=$_SESSION['clinicname'];
$res2=$clinicname;
$username=$_SESSION['username'];
//echo $clinicname;
include'config.php';
include 'header1.php';
$MobileTooth=$_REQUEST['MobileTooth'];
$newmobiletooth=$_REQUEST['newmobiletooth'];
$clinicname=$_REQUEST['clinicname'];
$modifieddate=$_REQUEST['modifieddate'];
if(isset($_REQUEST['submit']))
{
	$qu ="update clinicfind
	set MobileTooth='$newmobiletooth',
	clinicname='$res2',
	modifieddate = now()
	 where MobileTooth='$MobileTooth'";
	$exqquery=mysqli_query($dbcnx, $qu) or die("update error".mysql_error());
}
if($exqquery)
{
$emsg="Record Successfully Updated";
}
?>
<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />

<script type="text/javascript">
$().ready(function() {
	
	$("#MobileTooth").autocomplete("automobilletooth", {
		width: 190,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#MobileTooth").result(function(event, data, formatted) {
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
    <td>Old Name</td>
    <td><input type="text" name="MobileTooth" id="MobileTooth"/></td>
  </tr>
  <tr>
    <td>New Name</td>
    <td><input type="text" name="newmobiletooth" id="newmobiletooth"/></td>
  </tr>
			<input type="hidden" name="clinicname" value="<?php echo $clinicname;?>"/>
			<tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="submit" id="submit" value="Update" />&nbsp;&nbsp;
             <a href="patient_home" style="text-decoration:none"><input type="button"  name="close" value="Close"  onClick="window.close()"/></a>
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