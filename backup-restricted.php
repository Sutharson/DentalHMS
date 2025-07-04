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
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home </a> >> <a href="settings"  style="text-decoration:none;color:#000">Settings</a> >> Back Up Information</div><div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
    
   <td align="left" valign="top" class="rightmidlarge">
    <div class="inner_title" ><div style="float:left; width:50%"> Back Up Information</div></div>
    
   
   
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
      <a href="totalpatientdetails" target="_blank"><div class="addon">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="89%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Patient Reg Reports</spam>            </td>
            <td width="11%" rowspan="2" align="right" valign="middle"><img src="images/icon/1355738137_contact-new.png" width="63" height="56" /></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">Patient Registration Details</td>
          </tr>
        </table>
      </div></a>
    </td>
    <td align="left">&nbsp;</td>
    <td align="left">
      <a href="totaltreatmentdonehistory" target="_blank"><div class="addon">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Treatment Report</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/medicine.png" width="70" height="70" /></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">Treatment Details</td>
          </tr>
        </table>
      </div></a>
   </td>
  </tr>
  <tr>
    <td height="115" align="right">
      <a href="totalaccountsprint" target="_blank"><div class="addon">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Accounts Report</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/money.jpg" width="70" height="70" /></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">Prescription Details </td>
          </tr>
        </table>
      </div></a>
  </td>
    <td align="left">&nbsp;</td>
    <td align="left">
     <a href="totallaborderdetails" target="_blank"> <div class="addon">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Lab Orders Report</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/document.png" width="70" height="70" /></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">Lab Order Details</td>
          </tr>
        </table>
      </div></a>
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