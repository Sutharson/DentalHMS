<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(1);
include 'header.php'; 
include 'config.php';
$mailid =$_REQUEST['mailid'];
$subject=$_REQUEST['subject'];
$message = $_REQUEST['message'];
$from=$_REQUEST['from'];
$result=ereg("^[^@ ]+@[^@ ]+\.[^@ ]+$",$mailid);
if(empty($mailid) && isset($_REQUEST['submit']))
{
	$emsg="<font color='#F00'>Please enter Your Mail Id</font>";
}
elseif(!$result && isset($_REQUEST['submit']))
{
	$emsg="<font color='#F00'>Please enter valid Mail Id</font>";
} elseif(!empty($message) && !empty($mailid) && isset($_REQUEST['submit']))
{
	mail($mailid,$subject,$message, $from);
	echo "<strong style='color:#00CC00'>Mail Sent Successfully</strong>";
}
?>
<script type="text/javascript" src="js/nicEdit.js"></script>
<script type="text/javascript">
	bkLib.onDomLoaded(function() { nicEditors.allTextAreas() });
</script>




<div id="centercontent">
<div class="smallmenu"><a href="main.php">Dashboard >></a>Mail</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
        <div class="inner_title" ><div style="float:left; width:50%">Mail</div></div>
   
   
	 <center><?php if($emsg!='') echo $emsg; ?></center>   
     <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> 
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
	  <tr>
<td>From:&nbsp;&nbsp;
<label><input type="text" name="from"  placeholder="Your mail id"/></label></td>
</tr>
<tr>
<td>To:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<label><input type="text" name="mailid" size="40"   placeholder="Recipient Mail id" /></label></td>
</tr>
<tr>
<td>Subject:
<label><input type="text" name="subject" size="40"  placeholder="subject"/></label></td>
</tr>
<tr>
<td>Body Content:
<label><textarea name="message" style="width:600px; height:300px" placeholder="type your message here"></textarea><label></td>
</tr> 
  <tr>
          
            <td>
              <input type ="submit" name="submit" value="Send" />&nbsp;&nbsp;<input type="submit" name="reset" value="Reset"/>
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
    <?php include("footer.php");?>
  
      