<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(1);
$clinicname=$_SESSION['clinicname'];
$role=$_SESSION['role'];
 include('config.php');
include("header.php");
$id = $_GET['admin_id'];

//if(isset($_POST['action']=="submit")) #$
if(($_POST['action']=="submit"))
{
$username = $_POST['username'];
$password=$_POST['password'];
$clinicname=$_POST['clinicname'];
$role=$_POST['role'];
$mobileno=$_POST['mobileno'];
$email=$_POST['email'];
$modifieddate=$_POST['modifieddate'];

$qu ="update admin_login set
 username='$username',
 password='$password',
 clinicname='$clinicname',
 role='$role',
 mobileno='$mobileno',
 email='$email'
 modifieddate = now()
 where admin_id = '$id'";
 $exqquery=mysqli_query($dbcnx,$qu) or die("update error".mysqli_error());
}
if($exqquery)
{
?>
<script>
alert("Updated Successfull");
location = "manageadmin.php";
</script>	
<?php }
?>
<link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>
<script type="text/javascript" src="js/tcal.js"></script>


<?phpphp include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main.php">Home >> </a><a href="adminsettings.php" style="text-decoration:none">Admin Settings</a> >> Update Admin Users </div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp; </td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <form name="newpatient" action="#" method="post">
<input type="hidden" name="action" value="update"/> <fieldset><legend><b>Update User Information</b></legend>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
          <tr>
            <td height="36" colspan="2"></td>
            </tr>
			
									
          <tr>
            <td>Username</td>
            <td><input type="text" name="username" maxlength="50" value="<?php echo $fet['username'];?>"/></td>
          </tr>
		  	
          <tr>
            <td>Password</td>
            <td><input type="text" name="password" maxlength="50"  value="<?php echo $fet['password'];?>"/></td>
          </tr>
		  <tr>
            <td>Clinicname</td>
            <td><input type="text" name="clinicname" maxlength="50"  value="<?php echo $fet['clinicname'];?>"/></td>
          </tr>
		   <tr>
         <?php if($role!='user'){?>   <td>Role</td>
            <td><input type="text" name="role" maxlength="50"  value="<?php echo $fet['role'];?>"/></td>
          </tr><?php }?>
		   <tr>
            <td>Mobileno</td>
            <td><input type="text" name="mobileno" maxlength="50" value="<?php echo $fet['mobileno'];?>"/></td>
          </tr>
		   <tr>
            <td>Email</td>
            <td><input type="text" name="email" maxlength="50" value="<?php echo $fet['email'];?>"/></td>
          </tr>
		  
            <tr>
            <td>&nbsp;</td>
            <td><label>
              <input type="submit"  name="Update" value="Update" />
              <a href="manageadmin.php" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
            </label></td>
          </tr>
        </table>
      </fieldset> </form></td>
  </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
<?php include("footer.php");?>