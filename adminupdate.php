<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
$clinicname=$_SESSION['clinicname'];
$role=$_SESSION['role'];
include('config.php');
include('header.php');
$username=$_SESSION['username'];
$_GET['username']=$username;
$username=$_GET['username'];
$sql=mysqli_query($dbcnx, "select username,password,code,clinicname,role,mobileno,email,address from admin_login where username='$username'") or die("select error".mysqli_error());
$res=mysqli_fetch_array($sql, MYSQLI_ASSOC); 
if(isset($_POST['action'])=="submit")
{
$username=$_POST['username'];
$password=$_POST['password'];
$clinicname=$_POST['clinicname'];
$code=$_POST['code'];
$role=$_POST['role'];
$mobileno=$_POST['mobileno'];
$email=$_POST['email'];
$address=$_POST['address'];
$modifieddate=$_POST['modifieddate'];

$ins="update admin_login set
password='$password',
clinicname='$clinicname',
code='$code',
role='$role',
mobileno='$mobileno',
email='$email',
address='$address',
modifieddate=now()
 where username='$username'
";
$exqquery=mysqli_query($dbcnx, $ins) or die("select error".mysqli_error());
}
if($exqquery)
{
$up="update bannerinfo set address='$address' where clinicname='$clinicname'";
$exqquery1=mysqli_query($dbcnx, $up) or die("update error".mysqli_error());
}
if($exqquery1)
{
echo"<script>window.location.href='adminupdate.php'</script>";
}
?>

<link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>
<script type="text/javascript" src="js/tcal.js"></script>


<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="adminsettings" style="text-decoration:none;color:#000">Admin Settings</a> >> Admin Profile Updation</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
	<form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> <fieldset><legend><b>Admin Profile Updation</b></legend>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
         									
          <tr>
            <td>User Name</td>
            <td><input type="text" name="username"  value="<?php echo $res['username'];?>" maxlength="50" placeholder="User Name"/><div id="msg1" style="color:#FF0000"></div></td>
          </tr>
		  	
          <tr>
            <td>Password</td>
            <td><input type="text" name="password"  value="<?php echo $res['password'];?>" maxlength="50" placeholder="Password"/><div id="msg2" style="color:#FF0000"></div></td>
          </tr>
		  <tr>
            <td>Clinic Name</td>
            <td><input type="text" name="clinicname"  value="<?php echo $res['clinicname'];?>"  maxlength="50" placeholder="Clinic Name"/></td>
          </tr>
		  <tr>
            <td>Clinic Code</td>
            <td><input type="text" name="code"  value="<?php echo $res['code'];?>"  maxlength="50" placeholder="Clinic Name"/></td>
          </tr>
		  <tr>
            <td>Role</td>
            <td><input type="text" name="role"  value="<?php echo $res['role'];?>"  maxlength="50" readonly="" placeholder="Role"/></td>
          </tr>
		   <tr>
            <td>Mobile No</td>
            <td><input type="text" name="mobileno" value="<?php echo $res['mobileno'];?>"  maxlength="50"  placeholder="Mobile No"/><div id="msg3" style="color:#FF0000"></div></td>
          </tr>
		   <tr>
            <td>Email</td>
            <td><input type="text" name="email"  value="<?php echo $res['email'];?>" maxlength="50" placeholder="Email"/><div id="msg4" style="color:#FF0000"></div></td>
          </tr>
		   <tr>
            <td>Address</td>
            <td><textarea   name="address" rows="5" cols="5"><?php echo $res['address'];?></textarea></td>
          </tr>
		  
            <tr>
            <td>&nbsp;</td>
            <td><label>
              <input type="submit"  name="Register" value="Register" />
              <input type="button"  name="Cancel" value="Cancel" />
            </label></td>
          </tr>
        </table>
      </fieldset> </form> <center><? if($emsg!='') echo $emsg; ?></center></td>
  </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
<script language="javascript">
function validate()
{
str=true;
document.getElementById("msg1").innerHTML="";
document.getElementById("msg2").innerHTML="";
document.getElementById("msg3").innerHTML="";
document.getElementById("msg4").innerHTML="";
if(document.newpatient.username.value=='')
{
document.getElementById("msg1").innerHTML="Pls Enter Your Username";
str=false;
}
if(document.newpatient.password.value=='')
{
document.getElementById("msg2").innerHTML="Pls Enter Your Password";
str=false;
}
var number=/^[1-9]{1}[0-9]{9}$/;
if (!(document.newpatient.mobileno.value.match(number))) 
{
document.getElementById("msg3").innerHTML="Pls Enter Your Valid Mobile Number";
str=false;
}

if(document.newpatient.mobileno.value=='')
{
document.getElementById("msg3").innerHTML="Pls Enter Your Mobileno";
str=false;
}
var validate_char= /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
if(!document.newpatient.email.value.match(validate_char))
{
document.getElementById("msg4").innerHTML="Please Enter  Your Valid Email";
str=false;
}
if(document.newpatient.email.value=='')
{
document.getElementById("msg4").innerHTML="Pls Enter Your Email";
str=false;
}
return str;
}
</script>
 <script type="text/javascript">
$().ready(function() {
	   $('#Settings').addClass('active');
	});
</script>

<?php include("footer.php");?>