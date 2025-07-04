<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
include('config.php');
include('header.php');
global $exqquery;
if(isset($_POST['action'])=="submit")
{
$username=$_POST['username'];
$password=$_POST['password'];
$mobileno=$_POST['mobileno'];
$email=$_POST['email'];
$createddate=$_POST['createddate'];
$status=$_POST['status'];
$sql=mysqli_query($dbcnx, "select * from master_login where username='$username'") or die("select error".mysqli_error());
$check=mysql_num_rows($sql);
if($check>0)
{
$emsg="<font color='#CC3300'>User Information Already Exists</font>";
}
else if($username=='')
{
$emsg="<font color='#CC3300'>Please Enter Your Username</font>";
}
else
{
$ins="insert into master_login set
username='$username',
password='$password',
mobileno='$mobileno',
email='$email',
createddate=date('Y-M-D'),
status='Inactive'
";
$exqquery=mysqli_query($dbcnx, $ins) or die("select error".mysqli_error());
}
}
if($exqquery)
{
echo"<script>window.location.href='managemasters'</script>";
}
?>
<script type="text/javascript" src="jquery.validate.min.js"></script>




<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Dashboard >> </a>New Master</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <div class="inner_title">
   <div style="float:left; width:50%">New User Creation</div>
   </div>
	<form name="cms" id="cms" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> 
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
         									
          <tr>
            <td><strong>User Name</strong></td>
            <td><input type="text" name="username" maxlength="9" placeholder="User Name"/><div id="msg1" style="color:#FF0000"></div></td>
          </tr>
		  	
          <tr>
            <td><strong>Password</strong></td>
            <td><input type="password" name="password" maxlength="20" placeholder="Password"/><div id="msg2" style="color:#FF0000"></div></td>
          </tr>
		  
		   <tr>
            <td><strong>Mobile Number</strong><div id="msg1" style="color:#FF0000"></div></td>
            <td><input type="text" name="mobileno" maxlength="10" placeholder="Mobile Number"/><div id="msg3" style="color:#FF0000"></div></td>
          </tr>
		   <tr>
            <td><strong>Email</strong></td>
            <td><input type="text" name="email" maxlength="50" placeholder="Email"/><div id="msg4" style="color:#FF0000"></div></td>
          </tr>
		  
            <tr>
            <td>&nbsp;</td>
            <td><label>
              <input type="submit"  name="Register" value="Register" />
             <a href="main" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
            </label></td>
          </tr>
        </table>
      </form> <center><?php global $emsg; if($emsg!='') echo $emsg; ?></center></td>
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
var str=true;
document.getElementById("msg1").innerHTML="";
document.getElementById("msg2").innerHTML="";
document.getElementById("msg3").innerHTML="";
document.getElementById("msg4").innerHTML="";
var name=/^\w+([\s\.-]?\w+)*$/;
if (!(document.cms.username.value.match(name))) 
{
document.getElementById("msg1").innerHTML="Pls Enter Valid User Name";
str=false;
}
if(document.cms.username.value=='')
{
document.getElementById("msg1").innerHTML="Pls Enter Your User Name";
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
document.getElementById("msg3").innerHTML="Pls Enter Valid Mobile number";
str=false;
}
if(document.cms.mobileno.value=='')
{
document.getElementById("msg3").innerHTML="Pls Enter Your Mobile Number";
str=false;
}
var validate_char= /^[\w\-\.\+]+\@[a-zA-Z0-9\.\-]+\.[a-zA-z0-9]{2,4}$/;
if(!document.cms.email.value.match(validate_char))
{
document.getElementById("msg4").innerHTML="Please Enter Valid Email";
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
<?php include("footer.php");?>