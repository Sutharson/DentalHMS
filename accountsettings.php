<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(1);
include('config.php');
include("header.php");
?>

<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main.php">Home >> </a>Account Settings</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> <fieldset><legend><b>Account Settings</b></legend>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
	 
	  <tr>
    <td width="77" align="center"><img src="images/doctor.png" title="treatmentadvised" /> <a href="managetreatmentadvised.php"><b>Treatment Advised</b></a></td>
    <td width="193" align="center"><img src="images/patient.jpg"  title="treatmentdone" /><a href="managetreatmentdone.php"><b>Treatment Done</b></a></td>
  </tr>
         
        </table>
      </fieldset> </form><center><?php if($emsg!='') echo $emsg; ?></center>
      
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>

<?php include("footer.php");?>