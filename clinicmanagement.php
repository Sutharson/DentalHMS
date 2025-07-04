<?php 
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
$clinicname=$_SESSION['clinicname'];
error_reporting(1);
include 'header.php'; 
include 'config.php';
?>


<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="settings" style="text-decoration:none;color:#000">Settings</a> >> Clinic Management</div><div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <div class="inner_title" ><div style="float:left; width:50%">Clinic Management</div></div>
   
   <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> 
      
      <table width="100%" border="0" cellpadding="0" cellspacing="0">
        <tr>
    <td align="right">&nbsp;</td>
    <td align="left">&nbsp;</td>
    <td align="left">&nbsp;</td>
  </tr>
  <tr>
    <td width="48%" height="100" align="right">
      <div class="addon" onclick="location.href='managedoctors'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Doctor</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/1359226687_doctor.png" width="70" height="70" /></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">New Doctor Registeration</td>
          </tr>
        </table>
      </div>
    </td>
    <td width="1%" align="left">&nbsp;</td>
    <td width="51%" align="left">
    <div class="addon" onclick="location.href='adminsettings'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Admin settings</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/usersettings.png" width="70" height="70" /></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">Change Password And Admin Creation</td>
          </tr>
        </table>
      </div>
      
    </td>
  </tr>
  <tr>
    <td height="97" align="right">
	<?php $res=mysqli_query($dbcnx, "select importdata,treatment from pagesettings where username='$username' and clinicname='$clinicname'") or die("select error".mysql_error());
   $result=mysqli_fetch_array($res, MYSQLI_ASSOC);
   $resimport=$result['importdata'];
   $restreatment=$result['treatment'];
   
   ?>
      <? if($restreatment=='active'){?><div class="addon" onclick="location.href='managetreatments'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Treatment</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/1359224659_hospital.png" width="70" height="70" /></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">Treatment Related Information</td>
          </tr>
        </table>
      </div><? }?>
    </td>
    <td align="left">&nbsp;</td>
    <td align="left">
	<?php $res=mysqli_query($dbcnx, "select managebanners from pagesettings where username='$username' and clinicname='$clinicname'") or die("select error".mysql_error());
   $result=mysqli_fetch_array($res, MYSQLI_ASSOC);
   $resbanner=$result['managebanners'];
     ?>
     <? if($resbanner=='active'){?> <div class="addon" onclick="location.href='managebanners'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Logo or Profile Image</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/1359226506_banner_design.png" width="70" height="70" /></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">Add Profile Image</td>
          </tr>
        </table>
      </div><? }?>
    </td>
  </tr>
  <tr>
    <td height="97" align="right">
	<? if($resimport=='active'){?><div class="addon" onclick="location.href='import_data'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Import Your Information</spam></td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/1362680487_db_comit.png" width="70" height="70" /></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">Upload Your Information To Database</td>
          </tr>
        </table>
      </div><? }?>
      
    </td>
     <td align="left">&nbsp;</td>
    <td align="left"><div class="addon" onclick="location.href='attendance'">
      <table width="100%" border="0" cellpadding="0" cellspacing="0">
        <tr>
          <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Attendance</spam></td>
          <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/calendar1.png" width="70" height="70" /></td>
        </tr>
        <tr align="left">
          <td height="41" valign="top">Add Attendance Details</td>
        </tr>
      </table>
    </div>   </td>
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