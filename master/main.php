<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
include('config.php');
include("header.php");

?>



<div id="centercontent">


<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   
   <div class="inner_title" ><div style="float:left; width:50%">Dash Board</div></div>
   <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> 
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="48%" height="99" align="right"> <a href="newuser"  style="text-decoration:none"> <div class="addon">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" valign="bottom"><spam style="font-family:Arial, Helvetica, sans-serif;font-size:19px;color:#FFFFFF;font-weight:bold" >New User</spam>            </td>
              <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/user-group-new.png" width="70" height="70" border="0" /></td>
            </tr>
          <tr>
            <td height="41" valign="top">New User Creation</td>
            </tr>
          </table>
      </div></a></td>
    <td width="1%" align="left">&nbsp;</td>
    <td width="51%" align="left"><a href="managemasters"  style="text-decoration:none">
      <div class="addon" onclick="location.href='newappointments'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" >Master</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/Admin.png" width="70" height="70" border="0" /></td>
          </tr>
          <tr>
            <td height="41" valign="top">New Master Creation</td>
          </tr>
        </table>
      </div>
    </a></td>
  </tr>
  <tr>
    <td height="98" align="right">
      <div class="addon" onclick="location.href='finduser'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold">Old Users</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/user search.png" width="70" height="70" border="0" /></td>
          </tr>
          <tr>
            <td height="41" valign="top">User Search</td>
          </tr>
        </table>
      </div>
    </td>
    <td align="left">&nbsp;</td>
    <td align="left">
      <div class="addon" onclick="location.href='activeusers'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" >Active Users:<?php $sql1=mysqli_query($dbcnx,"select * from admin_login where status='Active'") or die("select error".mysqlierror());
	echo $res1=mysqli_num_rows($sql1);?> </spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/active users.png" width="70" height="70" border="0" /></td>
          </tr>
          <tr>
            <td height="41" valign="top">Active Users</td>
          </tr>
        </table>
      </div>
    </td>
  </tr>
  <tr>
    <td height="98" align="right">
      <div class="addon" onclick="location.href='totalusers'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold">Total Users:<?php $sql=mysqli_query($dbcnx,"select * from admin_login") or die("select error".mysqlierror());
	echo $res=mysqli_num_rows($sql);?></spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/total users.png" width="70" height="70" border="0"/></td>
          </tr>
          <tr>
            <td height="41" valign="top">Total Users</td>
          </tr>
        </table>
      </div>
    </td>
    <td align="left">&nbsp;</td>
    <td align="left">
      <div class="addon" onclick="location.href='activationqueue'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" >Queue:<?php $sql2=mysqli_query($dbcnx,"select * from admin_login where status='Inactive'") or die("select error".mysqlierror());
	echo $res2=mysqli_num_rows($sql2);?></spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/activation queue.png" width="70" height="70" border="0" /></td>
          </tr>
          <tr>
            <td height="41" valign="top">Activation Queue</td>
          </tr>
        </table>
      </div>
    </td>
  </tr>
  <tr>
    <td height="103" align="right">
      <div class="addon" onclick="location.href='download'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold">Export Data</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/download-database.png" width="70" height="70" border="0"/></td>
          </tr>
          <tr>
            <td height="41" valign="top">Export data and update DB </td>
          </tr>
        </table>
      </div>
    </td>
    <td align="left">&nbsp;</td>
    <td align="left">
      <div class="addon" onclick="location.href='settings'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" >Settings
			</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/1372247051_HP-Control-Dock-512.png" width="70" height="70" border="0" /></td>
          </tr>
          <tr>
            <td height="41" valign="top">User  Settings</td>
          </tr>
        </table>
      </div>
    </td>
  </tr>
  
  
  
  <tr>
    <td align="right">
      <div class="addon" onclick="location.href='download'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold">STOCK</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/download-database.png" width="70" height="70" border="0"/></td>
          </tr>
          <tr>
            <td height="41" valign="top"> </td>
          </tr>
        </table>
      </div>
    </td>
    <td align="left">&nbsp;</td>
    <td align="left">
      <div class="addon" onclick="location.href='clinicreports'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" >CLINIC REPORT
			</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/1372247051_HP-Control-Dock-512.png" width="70" height="70" border="0" /></td>
          </tr>
          <tr>
            <td height="41" valign="top">Clinic and Doctors Report  </td>
          </tr>
        </table>
      </div>
    </td>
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
