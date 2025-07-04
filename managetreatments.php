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
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >></a><a href="clinicmanagement" style="text-decoration:none;color:#000"> Clinic Management</a> >> Manage Treatments</strong></div> <div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;	</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> 
      <div class="inner_title" ><div style="float:left; width:50%">Manage Treatments</div></div>
     
      <table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="48%" height="100" align="right"><a href="manageclinicalfindings" style="text-decoration:none">
      <div class="addon" onclick="location.href='manageclinicalfindings'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Clinical Findings</spam>
            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/1359224466_reports.png" width="70" height="70" /></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">New Clinical Findings</td>
          </tr>
        </table>
      </div>
    </a></td>
    <td width="1%" align="left">&nbsp;</td>
    <td width="51%" align="left"><a href="managemedicine"  style="text-decoration:none">
      <div class="addon" onclick="location.href='managemedicine'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Medicine</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/1359226224_Antivirus.png" width="70" height="70" /></td>
          </tr>
          <tr>
            <td height="41" align="left" valign="top">Add New Medicine</td>
          </tr>
        </table>
      </div>
    </a></td>
  </tr>
  <tr>
    <td height="97" align="right"><a href="treatmentdisplay" style="text-decoration:none">
      <div class="addon" onclick="location.href='treatmentdisplay'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">New Treatment</spam>
            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/treatment13.png" width="70" height="70" /></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">Add New Treatment</td>
          </tr>
        </table>
      </div>
    </a></td>
    <td align="left">&nbsp;</td>
    <td align="left"><a href="managetreatmentcharges" style="text-decoration:none">
      <div class="addon" onclick="location.href='managetreatmentcharges'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Treatment Charges</spam>
            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/money.jpg" width="70" height="70" /></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">Add Updated Treatment Charges</td>
          </tr>
        </table>
      </div>
    </a></td>
  </tr>
  <tr>
    <td height="99" align="right">&nbsp;</td>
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