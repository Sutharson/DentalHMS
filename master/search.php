<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
include('config.php');
include("header.php");

?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none">Dashboard</a>>><a href="cdcsettings" style="text-decoration:none">CDC Settings</a>>>Search</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   
   <div class="inner_title" ><div style="float:left; width:50%">Settings</div></div>
   <form name="newpatient" action="#" method="post" onSubmit="return validate()">
<input type="hidden" name="action" value="Register"/> 
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="48%" height="99" align="right"> <a href="dailysheet"  style="text-decoration:none"> <div class="addon">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Appointment</spam>
            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/calendar1.png" width="63" height="56" /></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top"> </td>
          </tr>
        </table>
      </div></a></td>
    <td width="1%" align="left">&nbsp;</td>
    <td width="51%" align="left"><a href="attendance"  style="text-decoration:none">
      <div class="addon">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" >Attendance</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/attendance.jpg" width="70" height="70" /></td>
          </tr>
          <tr>
            <td height="41" valign="top"></td>
          </tr>
        </table>
      </div></a>
    </a></td>
  </tr>
  <tr>
    <td height="98" align="right">
	<a href="pendingcases"  style="text-decoration:none">
      <div class="addon">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold">Pending Cases </spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/pending.jpg" width="70" height="70"  /></td>
          </tr>
          <tr>
            <td height="41" valign="top"></td>
          </tr>
        </table>
      </div>
    </td>
    <td align="left">&nbsp;</td>
    <td align="left">
	<a href="closedcases"  style="text-decoration:none">
      <div class="addon">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" >Closed Cases  </spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/closed.jpg" width="70" height="70" border="0" /></td>
          </tr>
          <tr>
            <td height="41" valign="top"></td>
          </tr>
        </table>
      </div></a>
    </td>
  </tr>
  <tr>
    <td height="98" align="right">
      <a href="" target="_blank"><a href="totalcollection" style="text-decoration:none" target="_blank">
	  <div class="addon">

        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold">Collection Amount</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/money.png" width="70" height="70" border="0"/></td>
          </tr>
          <tr>
            <td height="41" valign="top">&nbsp;</td>
          </tr>
        </table>
      </div></a>
    </td>
    <td align="left">&nbsp;</td>
    <td align="left">
	<a href="totalcollection" style="text-decoration:none" target="_blank">
	<div class="addon">
      <table width="100%" border="0" cellpadding="0" cellspacing="0">
        <tr>
          <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold">Search</spam>
          </td>
          <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/drr.png" width="70" height="70" border="0"/></td>
        </tr>
        <tr>
          <td height="41" valign="top">&nbsp;</td>
        </tr>
      </table>
    </div></a></td>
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
