<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
include('config.php');
include('header.php');
if(isset($_POST['action'])=="register")
{
$username=$_POST['username'];
$password=$_POST['password'];
$code=$_POST['code'];
$clinicname=$_POST['clinicname'];
$role=$_POST['role'];
$mobileno=$_POST['mobileno'];
$email=$_POST['email'];
$createddate=$_POST['createddate'];
$status=$_POST['status'];
$sql=mysqli_query($dbcnx, "select username,clinicname from admin_login where username='$username' and clinicname='$clinicname'") or die("select error".mysqli_error());
$check=mysqli_num_rows($sql);
if($check>0)
{
$emsg="<font color='#CC3300'>User Information Already Exists</font>";
}
else if(($username=='') && ($clinicname==''))
{
$emsg="<font color='#CC3300'>Please Enter Your Username and Clinicname</font>";
}
else
{
$ins="insert into admin_login set
username='$username',
password='$password',
code='$code',
clinicname='$clinicname',
role='$role',
mobileno='$mobileno',
email='$email',
createddate=date('Y-M-D'),
status='Inactive'
";
$exqquery=mysqli_query($dbcnx, $ins) or die("select error".mysqli_error());
}
}
global $exqquery;
if($exqquery)
{
$to = $email;
$email1="findthedoctors@gmail.com";
$subject = "New User Creation";
$message = "Hi,<br><br>";
$message = "Welcome To Dms";
$message.= "<br>Username :".$username."<br>";
$message.= "<br>Password :".$password."<br>";
$message.= "<br>Mobileno :".$mobileno."<br>";
$message.= "<br>Email    :".$email."<br>";
$message;
$headers = "MIME-Version: 1.0\r\n";
$headers .="Content-Type:text/html; charset=ISO-8859-1\r\n"; 
$headers .= "From: <".$email1."> \r\n";
//echo $message; exit();
mail($to, $subject, $message, $headers);
//Send Email Code -- End//	
}
if($message!='')
{
 $emsg= ' Username and Password Has Been Sent!';
 echo "<script>window.location.href='activationqueue'</script>";
}
		 
?>



<link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>
<script type="text/javascript" src="js/tcal.js"></script>
<script type="text/javascript" src="jquery.vali  date.min.js"></script>
<style>
.error {
    color: #FB3A3A;
    display: inline-block;
    
  
    text-align: left;
    
}
</style>
<script type="text/javascript" src="js/valid   ation.js"></script>



<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000000">Dashboard >> </a>New User</div>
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
    
    
	<form name="cms" id="cms" action="#" method="post" onsubmit="return validate()" >
<input type="hidden" name="action" value="Register"/> 
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
          					
          <tr>
            <td><strong>User Name</strong></td>
            <td><input type="text" name="username"  value="" maxlength="9" placeholder="User Name" autocomplete="off" /><div id="msg1" style="color:#FF0000"></div></td>
          </tr>
		  	
          <tr>
            <td><strong>Password</strong></td>
            <td><input type="password" name="password"  value="" maxlength="20" placeholder="Password"/><div id="msg2" style="color:#FF0000"></div></td>
          </tr>
		  <tr>
            <td><strong>Clinic Name</strong></td>
            <td><input type="text" name="clinicname" value="" maxlength="19" placeholder="Clinic Name" /><div id="msg3" style="color:#FF0000"></div></td>
          </tr>
		  <tr>
            <td><strong>Clinic Code</strong></td>
            <td><input type="text" name="code" value="" maxlength="19" placeholder="Clinic Code" /><div id="msg3" style="color:#FF0000"></div></td>
          </tr>
		   <tr>
            <td><strong>Role</strong></td>
            <td><input type="text" name="role" value="Owner" maxlength="50"  readonly="" placeholder="Role"/></td>
          </tr>
		   
		   <tr>
            <td><strong>Mobile Number</strong></td>
            <td> <input type="text" name="mobileno" value=""  maxlength="10"   /><div id="msg4" style="color:#FF0000"></div></td>
          </tr>
		   <tr>
            <td><strong>Email</strong></td>
            <td><input type="text" name="email" value=""  maxlength="50" placeholder="Email"/><div id="msg5" style="color:#FF0000"></div></td>
          </tr>
		  
            <tr>
            <td>&nbsp;</td>
            <td><label>
              <input type="submit"  name="Register" value="Register" />
              <a href="main" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
            </label></td>
          </tr>
        </table>
       </form> <center><?php global $emsg;
	  if($emsg!='') echo $emsg; ?></center></td>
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
document.getElementById("msg5").innerHTML="";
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
if(document.cms.clinicname.value=='')
{
document.getElementById("msg3").innerHTML="Pls Enter Your Clinic Name";
str=false;
}
var number=/^[1-9]{1}[0-9]{9}$/;
if (!(document.cms.mobileno.value.match(number))) 
{
document.getElementById("msg4").innerHTML="Pls Enter Valid Mobile Number";
str=false;
}
if(document.cms.mobileno.value=='')
{
document.getElementById("msg4").innerHTML="Pls Enter Your Mobile Number";
str=false;
}
var validate_char= /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
if(!document.cms.email.value.match(validate_char))
{
document.getElementById("msg5").innerHTML="Please Enter Valid Email";
str=false;
}
if(document.cms.email.value=='')
{
document.getElementById("msg5").innerHTML="Pls Enter Your Email";
str=false;
}
return str;
}
</script>
<?php include("footer.php");?>