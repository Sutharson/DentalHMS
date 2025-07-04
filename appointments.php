<?php
error_reporting(0);
 include('config.php');
include("header.php");

$appointmentdate=$_REQUEST['appointmentdate'];
if($_REQUEST['submit'])
$sql=mysql_query("select * from patientappointment where appointmentdate = '$appointmentdate' ") or die("select error".mysql_error());
elseif($_REQUEST['show'])
$sql = mysql_query("select * from patientappointment");
?>
<link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" src="js/tcal.js"></script>
<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main.php">Home >> </a>Appointments</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <table width="100%" border="0" cellpadding="0" cellspacing="5">
	 <tr>
    <td align="center">Appointment date:
	<label><input type="text" name="appointmentdate" class="tcal"/></label>
 
 
  </tr><br />
             <tr>
            
            <td align="center"><label>
              <input type="submit"  name="submit" value="Search" />
              <input type="submit"  name="show" value="Showall" />
			  <input type="submit"  name="delete" value="Delete" />
            </label></td>
          </tr>  
                
        </table>
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
<? include("footer.php");?>

