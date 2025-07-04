<?php 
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
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a>Settings</div> <div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
    
   <td align="left" valign="top" class="rightmidlarge">
   <div class="inner_title" ><div style="float:left; width:50%">Settings</div></div>
  
   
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
      <div class="addon" onclick="location.href='clinicmanagement'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Clinic Management</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/1359224659_hospital.png" width="70" height="70" /></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">Clinical Management</td>
          </tr>
        </table>
      </div>
    </td>
    <td align="left">&nbsp;</td>
    <td align="left">
	 <?php 
   $res=mysqli_query($dbcnx,"select reports,lab,backup from pagesettings where username='$username' and clinicname='$clinicname'") or die("select error".mysqli_error());
   $result=mysqli_fetch_array($res,MYSQLI_ASSOC);
   $resr=isset($result['reports']);
   $reslab=isset($result['lab']);
   $resbackup=isset($result['backup']);
   ?>
     <?php if($reslab != 'active'){?> <div class="addon" onclick="location.href='laborders'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Lab</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/medicine.png" width="70" height="70" /></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">Lab Order Search</td>
          </tr>
        </table>
      </div><?php }?>
   </td>
  </tr>
  <tr>
    <td height="115" align="right">
      <?php if($resr !='active'){?><div class="addon" onclick="location.href='reports'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Reports</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/1359224466_reports.png" width="70" height="70" /></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">Logreports and Accounts Search</td>
          </tr>
        </table>
      </div><?php }?>
   </td>
    <td align="left">&nbsp;</td>
    <td align="left">
      <?php if($resbackup=='active'){?><!--<div class="addon" onclick="location.href='backup'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Backup</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/1359808625_Blue_Backup_B.png" width="70" height="70" /></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">Current Backup Of Your Information</td>
          </tr>
        </table>
      </div>--><?php }?>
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


     
 <script type="text/javascript">
$().ready(function() {
	   $('#Settings').addClass('active');
	});
</script>


   
  
      
      
<?php include('footer.php');?>