<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
$username=$_SESSION['username'];
include('config.php');
include("header.php");
$sql=mysqli_query($dbcnx, "select password,email from admin_login where username='{$_SESSION['username']}'") or die("select error".mysqli_error);
$res=mysqli_fetch_array($sql, MYSQLI_ASSOC);
$res1=$res['password'];
if(isset($_POST['action'])=="submit")
{
$newpassword=$_POST['newpassword'];
$confirmpassword=$_POST['confirmpassword'];
$modifieddate=$_POST['modifieddate'];
if($newpassword=='')
{
$emsg="<font color='#CC3300'>Please Enter New Password and Confirm Password</font>";
}
else if($newpassword!=$confirmpassword)
{
$emsg="<font color='#CC3300'>Miss Matched.New Password And Confirm Password Must Be Same</font>";
}
else
{
$update="update admin_login set
              password='$newpassword',
			  password='$confirmpassword',
			  modifieddate=now()
			  where password='$res1' and username='$username'
			  ";
$exqquery=mysqli_query($dbcnx, $update) or die("update error".mysqli_error());
}
}
if($exqquery)
{
$emsg="<font color='#009900'>Your Password Successfully Updated</font>";
}			  
?>

<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>
<script type="text/javascript" src="jquery.validate.min.js"></script>

<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="adminsettings" style="text-decoration:none;color:#000"> Admin Settings</a> >> Change Password</div>  <div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div> 
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
  
	<form name="cms" id="cms" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/>
<div class="inner_title" ><div style="float:left; width:50%"> Edit password</div></div>
   
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
	  <tr>
	  <td><strong>Old Password</strong></td>
	  <td><label><input type="text" name="" value="<?php echo $res['password'];?>" readonly=""/></label></td>
	  </tr>
	  <tr>
	  <td><strong>New Password</strong></td>
	  <td><label><input type="text" name="newpassword" value="" maxlength="20"/><div id="msg1" style="color:#FF0000"></div></label></td>
	  </tr>
	   <tr>
	  <td><strong>Confirm Password</strong></td>
	  <td><label><input type="text" name="confirmpassword" value="" maxlength="20"/><div id="msg2" style="color:#FF0000"></div></label></td>
	  </tr>
               <tr>
            <td>&nbsp;</td>
            <td><label>
              <input type="submit"  name="Update" value="Update" />
             
            </label></td>
          </tr>  
         
        </table>
      </fieldset> </form><center><font color="#CC3300"><? if($emsg!='') echo $emsg; ?></font></center></td>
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
if(document.cms.newpassword.value=='')
{
document.getElementById("msg1").innerHTML="Pls Enter Your Newpassword";
str=false;
}
if(document.cms.confirmpassword.value=='')
{
document.getElementById("msg2").innerHTML="Pls Enter Your Confirmpassword";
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










	
      
      
      
   
<?php include('footer.php');?>




















