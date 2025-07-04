<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
include 'config.php';
include 'header.php'; 
if(isset($_POST['action'])=="print")
{
$message=$_SESSION['message']=$_REQUEST['message'];
}
?>
<script type="text/javascript" src="js/nicEdit.js"></script>
<script type="text/javascript">
	bkLib.onDomLoaded(function() { nicEditors.allTextAreas()});
</script>


<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a>Word Document</div>
<br />
 <div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>  
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
     
      <div class="inner_title" ><div style="float:left; width:50%">Word Document</div></div>
	 <center><?php if($emsg!='') echo $emsg; ?></center>
	 <form name="" action="" method="post">
	 <input type="hidden" name="action" value="Print" />
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
	
Body Content:
<textarea name="message" style="width:600px; height:300px;"></textarea>

  <tr>
          
            <td><label>
            <input type="submit" name="print" value="print" onclick="window.open('printdoc')"/>
            </label></td>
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
    <?php include("footer.php");?>
  
      