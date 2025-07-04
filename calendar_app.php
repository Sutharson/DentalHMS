<?php 
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
$clinicname=$_SESSION['clinicname'];
//echo $clinicname;
include 'header.php'; 
include 'config.php';
//$da=date_default_timezone_set('Asia/Mumbai');   //#$// Need to fix
?>
 <?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a>Appointments</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   
   <td align="left" valign="top" class="rightmidlarge">
   
   <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> 

      <table width="100%" border="0" cellpadding="0" cellspacing="0">
	  
  <tr>
    <td width="100%" height="300" align="right">
	
    <iframe src="calendar.php" height="900" frameborder="0" width="100%"></iframe>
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