<?php 
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
$clinicname=$_SESSION['clinicname'];
//echo $clinicname;
include 'header.php'; 
include 'config.php';
$da=date_default_timezone_set('Asia/Mumbai')
?>
 <?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >></a>Appointments</div><div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   
  
   <td align="left" valign="top" class="rightmidlarge">
   
   <div class="inner_title" ><div style="float:left; width:50%">Main Appointments</div></div>
   
   <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> 
      <table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="48%" height="10" align="right">&nbsp;</td>
    <td width="1%">&nbsp;</td>
    <td width="51%">&nbsp;</td>
  </tr>
  <tr>
    <td height="115" align="right">
	<div class="addon" onclick="location.href='newappointments'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Today Appoinments</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/appointment-new.png" width="70" height="70" /></td>
          </tr>
          <tr>
            <td height="41" align="left" valign="top">Fix your appointments here</td>
          </tr>
        </table>
      </div>
          </td>
    <td align="left">&nbsp;</td>
    <td align="left">
	<div class="addon" onclick="location.href='rescheduleappt'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Reschedule</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/appointment-missed.png" width="70" height="70" /></td>
          </tr>
          <tr>
            <td height="41" align="left" valign="top">Total<strong> &nbsp;:<? $sql1=mysql_query("select appointmentdate,clinicname,modifieddate from patientappointment where clinicname='$clinicname'and modifieddate!=''") or die("select error".mysql_error()); echo $res1=mysql_num_rows($sql1);?></strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Today<strong> &nbsp;:<? $sql2=mysql_query("select appointmentdate,clinicname,modifieddate from patientappointment where clinicname='$clinicname'and appointmentdate=curdate() and modifieddate!=''") or die("select error".mysql_error()); echo $res2=mysql_num_rows($sql2);?></strong></td>
          </tr>
        </table>
      </div>
         </td>
  </tr>
  <tr>
    <td height="115" align="right">
	<!--<div class="addon" onclick="location.href='appointment_search'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="87%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Display & Cancellation</spam>            </td>
            <td width="13%" rowspan="2" align="right" valign="middle"><img src="images/icon/display_on.png" width="70" height="70" /></td>
          </tr>
          <tr>
            <td height="41" align="left" valign="top">Total<strong> &nbsp;:<? $sql3=mysql_query("select appointmentdate,clinicname from patientappointment where clinicname='$clinicname'") or die("select error".mysql_error()); echo $res3=mysql_num_rows($sql3);?></strong></td>
          </tr>
        </table>
      </div>-->
          </td>
    <td align="left">&nbsp;</td>
    <td align="left">
	<? $res=mysql_query("select calender from pagesettings where username='$username' and clinicname='$clinicname'") or die("select error".mysql_error());
   $result=mysql_fetch_array($res);
   $rescal=$result['calender'];
   ?>
   
	<? if($rescal=='active'){?><!--<div class="addon" onclick="location.href='calendar_app'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="">Calendar</spam></td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/calendar1.png" alt="" width="64" height="64" /></td>
          </tr>
          <tr>
            <td height="41" align="left" valign="top">Total<strong> &nbsp;:
              <? $sql1=mysql_query("select appointmentdate,clinicname,modifieddate from patientappointment where clinicname='$clinicname'and modifieddate!=''") or die("select error".mysql_error()); echo $res1=mysql_num_rows($sql1);?>
              </strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Today<strong> &nbsp;:
                <? $sql2=mysql_query("select appointmentdate,clinicname,modifieddate from patientappointment where clinicname='$clinicname'and appointmentdate=curdate() and modifieddate!=''") or die("select error".mysql_error()); echo $res2=mysql_num_rows($sql2);?>
              </strong></td>
          </tr>
        </table>
      </div>-->
	  <? }?>
          </td>
  </tr>
  <tr>
    <td align="right">
         </td>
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
<? include('footer.php');?>