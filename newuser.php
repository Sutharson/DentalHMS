<?php
session_start();
error_reporting(1);
$clinicname=$_SESSION['clinicname'];
$role=$_SESSION['role'];
include('config.php');
include('header.php');
if(isset($_POST['action'])=="submit")
{
$username=$_POST['username'];
$password=$_POST['password'];
$clinicname=$_POST['clinicname'];
$role=$_POST['role'];
$mobileno=$_POST['mobileno'];
$email=$_POST['email'];
//$createddate=$_POST['createddate'];   //$%//
$createddate= date('Y-m-d H:i:s');
$status=$_POST['status'];
$sql=mysqli_query($dbcnx, "select * from admin_login where username='$username' and clinicname='$clinicname' and role='$role'") or die("select error".mysqli_error());
$check=mysqli_num_rows($sql);
if($check>0)
{
$emsg="<font color='#CC3300'>User Information Already Exists</font>";
}
else
{
$ins="insert into admin_login set
username='$username',
password='$password',
clinicname='$clinicname',
role='$role',
mobileno='$mobileno',
email='$email',
status='Inactive',
createddate=now()
";
$exqquery=mysqli_query($dbcnx, $ins) or die("select error".mysqli_error($dbcnx));
}

if($exqquery)
{
echo"<script>window.location.href='manageadmin'</script>";
}
}

?>
<script type="text/javascript" src="jquery.validate.min.js"></script>
<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>

<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none; font-size:11px;color: #000">Home >> </a><a href="adminsettings" style=" font-size:11px;text-decoration:none;color:#000">Admin Settings</a><span style=" font-size:11px;"> >> New User Creation</span></div><div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
    <div class="inner_title" ><div style="float:left; width:50%">New User Creation</div></div>
   
	<form name="cms" id="cms" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> 
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
         									
          <tr>
            <td><strong>User Name</strong></td>
            <td><input type="text" name="username"  value=""  placeholder="User Name" maxlength="9"/><div id="msg1" style="color:#FF0000"></div></td>
          </tr>
		  	
          <tr>
            <td><strong>Password</strong></td>
            <td><input type="password" name="password"  value=""  placeholder="Password" maxlength="20"/><div id="msg2" style="color:#FF0000"></div></td>
          </tr>
		  <tr>
            <td><strong>Clinic Name</strong></td>
            <td><input type="text" name="clinicname"  value="<?php echo $clinicname;?>"  placeholder="Clinic Name"/></td>
          </tr>
		  
		 <?php if($role!='User'){?> <tr>
            <td><strong>Role</strong></td>
            <td><input type="text" name="role"  value="User"  readonly="" placeholder="Role"/></td>
          </tr><?php }?>
		  
		   <tr>
            <td><strong>Mobile No</strong></td>
            <td><input type="text" name="mobileno" value=""   placeholder="Mobile No" maxlength="10"/><div id="msg3" style="color:#FF0000"></div></td>
          </tr>
		   <tr>
            <td><strong>Email</strong></td>
            <td><input type="text" name="email"  value=""  placeholder="Email" maxlength="50"/><div id="msg4" style="color:#FF0000"></div></td>
          </tr>
		   
		  <tr>
            <td>&nbsp;</td>
            <td><label>
              <input type="submit"  name="Register" value="Register" />
              <input type="button"  name="Cancel" value="Cancel" />
            </label></td>
          </tr>
        </table>
      </form> <center><? if($emsg!='') echo $emsg; ?></center></td>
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
if(document.cms.username.value=='')
{
document.getElementById("msg1").innerHTML="Pls Enter Your Username";
str=false;
}
if(document.cms.password.value=='')
{
document.getElementById("msg2").innerHTML="Pls Enter Your Password";
str=false;
}
var number=/^[1-9]{1}[0-9]{9}$/;
if (!(document.cms.mobileno.value.match(number))) 
{
document.getElementById("msg3").innerHTML="Pls Enter Your Valid Mobile Number";
str=false;
}

if(document.cms.mobileno.value=='')
{
document.getElementById("msg3").innerHTML="Pls Enter Your Mobileno";
str=false;
}
var validate_char= /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
if(!document.cms.email.value.match(validate_char))
{
document.getElementById("msg4").innerHTML="Please Enter Your Valid Email";
str=false;
}
if(document.cms.email.value=='')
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