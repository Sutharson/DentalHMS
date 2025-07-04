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

<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
    
   
   <td align="left" valign="top" class="rightmidlarge">
   <img src="images/welcome.png" width="700" height="435"><BR/> <BR/> <BR/> <BR/> <BR/> 
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
<? include('footer.php');?>