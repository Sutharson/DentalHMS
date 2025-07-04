<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
error_reporting(0);
include('config.php');
include("header.php");

?>



<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none">Dashboard</a>>>Settings</div>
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
    <td width="48%" height="99" align="right"> <a href="managemedicine"  style="text-decoration:none"> <div class="addon">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" valign="bottom"><spam style="font-family:Arial, Helvetica, sans-serif;font-size:19px;color:#FFFFFF;font-weight:bold" >Medicine</spam>            </td>
              <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/medicine.png" width="70" height="70" /></td>
            </tr>
          <tr>
            <td height="41" valign="top">New Medicine Details </td>
            </tr>
          </table>
      </div></a></td>
    <td width="1%" align="left">&nbsp;</td>
    <td width="51%" align="left"><a href="treatmentlist"  style="text-decoration:none">
      <div class="addon" onClick="location.href='treatmentlist'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" >Treatments</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/1359224659_hospital.png" width="70" height="70" /></td>
          </tr>
          <tr>
            <td height="41" valign="top">New Treatment Details</td>
          </tr>
        </table>
      </div>
    </a></td>
  </tr>
  <tr>
    <td height="98" align="right">
      <div class="addon" onClick="location.href='news'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold">News and Events</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/news.png" width="70" height="70" border="0" /></td>
          </tr>
          <tr>
            <td height="41" valign="top">Add news and Events</td>
          </tr>
        </table>
      </div>
    </td>
    <td align="left">&nbsp;</td>
    <td align="left">
      <div class="addon" onClick="location.href='medicinetypelist'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" >Medicine Type </spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/1372247872_medical_pot_pills.png" width="70" height="70" border="0" /></td>
          </tr>
          <tr>
            <td height="41" valign="top">New Medicine Type </td>
          </tr>
        </table>
      </div>
    </td>
  </tr>
  <tr>
    <td height="98" align="right">
      <div class="addon" onClick="location.href='pagesettings'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold">Page Settings</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/configuration_settings.png" width="70" height="70" border="0"/></td>
          </tr>
          <tr>
            <td height="41" valign="top">User Page Settings</td>
          </tr>
        </table>
      </div>
    </td>
    <td align="left">&nbsp;</td>
    <td align="left"><div class="addon" onclick="location.href='cdcsettings'">
      <table width="100%" border="0" cellpadding="0" cellspacing="0">
        <tr>
          <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold">CDC</spam>
          </td>
          <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/cdc.png" width="70" height="70" border="0"/></td>
        </tr>
        <tr>
          <td height="41" valign="top">CDC Settings</td>
        </tr>
      </table>
    </div></td>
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
