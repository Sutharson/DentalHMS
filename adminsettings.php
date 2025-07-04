<?php 
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
$role=$_SESSION['role'];
$username=$_SESSION['username'];
include 'header.php'; 
include 'config.php';
?>


<?php include('menu.php');?>

<div id="centercontent">
	<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="settings" style="text-decoration:none;color:#000">Settings</a> >> Reports</div><div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <div class="inner_title" ><div style="float:left; width:50%">Admin Settings</div></div>
   <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> 
      <table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="48%" height="36" align="right">&nbsp;</td>
    <td width="1%">&nbsp;</td>
    <td width="51%">&nbsp;</td>
  </tr>
  <tr>
    <td height="115" align="right">     
    <a href="changepassword"  style="text-decoration:none"> 
    
    <div class="addon" onclick="location.href='changepassword'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Change password</spam>            </td>
              <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/1359231269_keepassx.png" width="70" height="70" title="change password"/></td>
            </tr>
          <tr align="left">
            <td height="41" valign="top">Change your password here</td>
            </tr>
          </table>
      </div></a></td>
    <td align="left">&nbsp;</td>
    <td align="left"><a href="manageadmin"  style="text-decoration:none">
      <div class="addon" onclick="location.href='manageadmin'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Users Profile </spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/1359231605_testimonials.png" width="70" height="70" title="admin users" /></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">Old users</td>
          </tr>
        </table>
      </div>
    </a></td>
  </tr>
  <tr>
    <td height="115" align="right">     
    <a href="adminupdate"  style="text-decoration:none"> 
    
    <?php if($role=='Owner'){?><div class="addon" onclick="location.href='adminupdate'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Admin Profile</spam>            </td>
              <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/usersettings.png" width="70" height="70" title="change password"/></td>
            </tr>
          <tr align="left">
            <td height="41" valign="top">Change Your Details Here</td>
            </tr>
          </table>
      </div><?php }?></a></td>
    <td align="left">&nbsp;</td>
    <td align="left"></td>
  </tr>
  
  <tr>
    <td height="97" align="right">&nbsp;</td>
	
    <td align="left">&nbsp;</td>
    <td align="left">&nbsp;</td>
  </tr>
  <tr>
    <td align="right">&nbsp;</td>
    <td align="left">&nbsp;</td>
    <td align="left">&nbsp;</td>
  </tr>
</table>
      </form>
      
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>

 <script type="text/javascript">
$().ready(function() {
	   $('#Settings').addClass('active');
	});
</script>
      
      
      
      
<?php include('footer.php');?>