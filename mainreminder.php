<?php 
error_reporting(1);
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
include 'header.php'; 
include 'config.php';
?>
<?php include('menu.php');?>
<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a>Reminder</div><div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   <td align="left" valign="top" class="rightmidlarge">
      <div class="inner_title" ><div style="float:left; width:50%">Main Reminder</div></div>
	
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
     <div class="addon" onclick="location.href='newreminder'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">New </spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/reminders.png" width="70" height="70" /></td>
          </tr>
          <tr>
            <td height="41" align="left" valign="top">Add Your Reminders</td>
          </tr>
        </table>
      </div> 
   </td>
    <td align="left">&nbsp;</td>
    <td align="left">
     <div class="addon" onclick="location.href='remainderdisplay'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Display and Delete</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/display_on.png" width="70" height="70" /></td>
          </tr>
          <tr>
            <td height="41" align="left" valign="top">Total:<strong> &nbsp;:<?php $sql3=mysqli_query($dbcnx, "select * from remainder where clinicname='$clinicname'") or die("select error".mysqli_error()); echo $res3=mysql_num_rows($sql3);?></strong>&nbsp;&nbsp;&nbsp;<strong>Rescheduled:<?php $sql2=mysqli_query($dbcnx, "select reminderdate,clinicname,modifieddate from remainder where clinicname='$clinicname' and  modifieddate!=''") or die("select error".mysqli_error()); echo $res2=mysql_num_rows($sql2);?></strong></td>
          </tr>
        </table>
      </div> 
 </td>
  </tr>
  <tr>
    <td height="115" align="right">
      
  </td>
    <td align="left">&nbsp;</td>
    <td align="left">
      
    </td>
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
 
<?php include('footer.php');?>