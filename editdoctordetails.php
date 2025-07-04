<?php
  session_start();

  if(empty($_SESSION['username']))
  echo"<script>window.location.href='index'</script>";

  if(empty($_SESSION['clinicname']))
  echo"<script>window.location.href='index'</script>";

  error_reporting(1);

  $username=$_SESSION['username'];

  include('config.php');
  include('header.php');

  $doctorid=$_GET['doctorid'];
  $sql=mysqli_query($dbcnx, "select * from doctorinfo where  doctorid='$doctorid'") or die("select error".mysqli_error());
  $res=mysqli_fetch_array($sql, MYSQLI_ASSOC);
  $res1=$res['doctorname'];

  if(isset($_POST['action'])=="Register")
  { 
    $registerno=$_POST['registerno'];
    $doctorname=$_POST['doctorname'];
    $clinicname=$_POST['clinicname'];
    $address=$_POST['address'];
    $mobileno=$_POST['mobileno'];
    $email=$_POST['email'];
    $modifieddate=$_POST['modifieddate'];
    $createdperson=$_POST['createdperson'];
    $status=$_POST['status'];
      if($doctorname=='')
      { 
        $emsg="<font color='#CC3300'>Please Enter Your Doctor Name</font>";
      }
      else
      {
        $ins="update doctorinfo set                    
              registerno='$registerno',
              doctorname='$doctorname',
              clinicname='$clinicname',
              address='$address',
              mobileno='$mobileno',
              email='$email',
              modifieddate=now(),
              createdperson='$username'
              where doctorid='$doctorid' and doctorname='$res1' ";
          $exqquery=mysqli_query($dbcnx, $ins) or die("Doctor Information insert error".mysqli_error());
        }
      if($exqquery)
      {
        $emsg="<font color='#009900'>Doctor Profile information Successfully Updated</font>";
        echo"<script>window.location.href='managedoctors'</script>";
      }
}				  
?>

<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="managedoctors" style="text-decoration:none;color:#000">Manage Doctors</a> >> Update doctor Profile </div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
   <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> <fieldset><legend><b>Update Doctor Details</b></legend>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
         
		 <tr>
            <td width="26%"><strong>Doctor Name</strong></td>
            <td width="74%"><label><input type="text" name="doctorname" value="<?php echo $res['doctorname'];?>" maxlength="20"/>
			<div id="msg1" style="color:#FF0000"></div></label></td>
			</tr> 
			<tr>
            <td width="26%"><strong>Clinic Name</strong></td>
            <td width="74%"><label><input type="text" name="clinicname" value="<?php echo $res['clinicname'];?>" readonly=""/>
			</label></td>
			</tr> 
			 <tr>
            <td width="26%"><strong>Register No</strong></td>
            <td width="74%"><label><input type="text" name="registerno" value="<?php echo $res['registerno'];?>" maxlength="20"/>
			</label></td>
			</tr>
			 
			 <tr>
            <td width="26%"><strong>Address</strong></td>
            <td width="74%"><label><textarea name="address" rows="5" cols="15"><?php echo $res['address'];?></textarea>
			</label></td>
			</tr> 
			 <tr>
            <td width="26%"><strong>Mobile No</strong></td>
            <td width="74%"><label><input type="text" name="mobileno" value="<?php echo $res['mobileno'];?>" maxlength="10"/>
			<div id="msg2" style="color:#FF0000"></div></label></td>
			</tr> 
			<tr>
            <td width="26%"><strong>Email</strong></td>
            <td width="74%"><label><input type="text" name="email" value="<?php echo $res['email'];?>" maxlength="50"/>
			<div id="msg3" style="color:#FF0000"></div></label></td>
			</tr> 
			 
			 <tr>
            <tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="Register" value="Update" />&nbsp;&nbsp;
             <a href="managedoctors" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
            </td>
          </tr>
        </table>
   </fieldset> </form><center><? if($emsg!='') echo $emsg; ?></center>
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
var name=/^\w+([\s\.-]?\w+)*$/;
if (!(document.newpatient.doctorname.value.match(name))) 
{
document.getElementById("msg1").innerHTML="Pls Enter Valid Doctor Name";
str=false;
}
if(document.newpatient.doctorname.value=='')
{
document.getElementById("msg1").innerHTML="Pls Enter Your Doctor Name";
str=false;
}
var number=/^[1-9]{1}[0-9]{9}$/;
if (!(document.newpatient.mobileno.value.match(number))) 
{
document.getElementById("msg2").innerHTML="Pls Enter Valid Mobile No";
str=false;
}
if(document.newpatient.mobileno.value=='')
{
document.getElementById("msg2").innerHTML="Pls Enter Your Mobile No";
str=false;
}
var validate_char= /^[\w\-\.\+]+\@[a-zA-Z0-9\.\-]+\.[a-zA-z0-9]{2,4}$/;
if(!document.newpatient.email.value.match(validate_char))
{
document.getElementById("msg3").innerHTML="Pls Enter Valid Email";
str=false;
}
if(document.newpatient.email.value=='')
{
document.getElementById("msg3").innerHTML="Pls Enter Your Email";
str=false;
}
return str;
}
</script>
<?php include("footer.php");?>
























