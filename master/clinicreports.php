<?php 
session_start();

$_SESSION['username'] =  'cdc-ady';
$_SESSION['clinicname'] =  'cdc-ady';

/*if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";*/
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
   <div class="inner_title" ><div style="float:left; width:50%">Reports</div></div>
   
   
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
      <div class="addon" onclick="location.href='../accounts'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Accounts</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><!--<img src="images/icon/1359230569_account.png" width="70" height="70" />--></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">Accounts Search</td>
          </tr>
        </table>
        
        
      </div>
    </td>
    <td align="left">&nbsp;</td>
    <td align="left">
      <div class="addon" onclick="location.href='../dr_search.php'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Clinic Report </spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><!--<img src="images/icon/1359227501_text-x-log.png" width="70" height="70" />--></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">Clinic / Doctor Report</td>
          </tr>
        </table>
      </div>
  </td>
	
    
  </tr>
  
  
  
  
  
  <tr>
    <td height="115" align="right">
      <div class="addon" onclick="location.href='../docs-accounts'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">DOCTORS</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><!--<img src="images/icon/1359230569_account.png" width="70" height="70" />--></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">DOCTOR'S REVENUE </td>
          </tr>
        </table>
        
        
      </div>
    </td>
    <td align="left">&nbsp;</td>
    <td align="left">
      <div class="addon" onclick="location.href='../sms'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">SMS </spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><!--<img src="images/icon/1359227501_text-x-log.png" width="70" height="70" />--></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">For Doctors And Patients</td>
          </tr>
        </table>
      </div>
  </td>
	
    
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

      
      
      
      
<? include('footer.php');?>