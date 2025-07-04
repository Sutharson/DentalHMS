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
$add=$_REQUEST['add'];
$oldname=$_REQUEST['oldname'];
$newname=$_REQUEST['newname'];
$modifieddate=$_REQUEST['modifieddate'];
if(isset($_REQUEST['submit']))
{
	$qu ="update treat_plan_notes
	set add='$newname',
	modifieddate = now(),
	 where oldname='$add' and add='$add'";
	$exqquery=mysqli_query($dbcnx,$qu) or die("update error".mysqli_error());
}
if($exqquery)
{
$emsg="Record Successfully Updated";
}
?>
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
    <td width="14%" height="27">Menu Name</td>
    <td width="17%"><select name="add" id="add">
    <option value="">---Select---</option>
    <option value="Filling">Filling</option>
     <option value="Prosthesis">Prosthesis</option>
      <option value="Ortho">Ortho</option>
       <option value="Esthetic">Esthetic</option>
    </select>
    </td>
    <td width="69%"></td>
  </tr>
			<tr>
    <td>Old Name</td>
    <td><input type="text" name="oldname" id="oldname"/></td>
  </tr>
  <tr>
    <td>New Name</td>
    <td><input type="text" name="newname" id="newname"/></td>
  </tr>
			<input type="hidden" name="clinicname" value="<?php echo $clinicname;?>"/>
			<tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="submit" id="submit" value="Update" />&nbsp;&nbsp;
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