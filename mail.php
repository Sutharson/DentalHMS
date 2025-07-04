<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
$clinicname=$_SESSION['clinicname'];
error_reporting(0);
include 'config.php';
include 'header.php'; 
$mailid = $_REQUEST['mailid'];
$subject=$_REQUEST['subject'];
$message = str_replace('<br> &nbsp;','',$_REQUEST['message']);
$from=$_REQUEST['from'];
$result=$mailid;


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
	echo "<script type='text/javascript'>;alert('Mail Sent Successfully');</script>";
}
?>
<script type="text/javascript" src="js/nicEdit.js"></script>
<script type="text/javascript">
	bkLib.onDomLoaded(function() { nicEditors.allTextAreas() });
</script>


<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a>Mail</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>  
		  
<table width="100%" border="0" cellpadding="0" cellspacing="0" align="center">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
        <div class="inner_title" ><div style="float:left; width:50%">Mail</div></div>
   
	 <center><? if($emsg!='') echo $emsg; ?></center>  <fieldset>
	 <legend></legend> 
	 <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> 
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
	  <tr>
<td><strong>From</strong>
<input type="text" name="from"  placeholder="Your Mail Id" value="" style="width:280px;"/>

<strong>To</strong>
<input type="text" name="mailid"   placeholder="Recipient Mail id"  style="width:280px;"/></td></tr>
<tr><td>&nbsp;&nbsp;</td></tr>
<tr><td>
<strong>Subject</strong>
<input type="text" name="subject"   placeholder="Subject" style="width:580px;"/></td>
</tr>
<tr><td>&nbsp;&nbsp;</td></tr>
<tr>
<td><strong>Body Content</strong>
<textarea name="message" style="width:600px; height:300px" placeholder="Type Your Message Here"></textarea></td>
</tr> 
  <tr>
          
            <td><label>
              <input type ="submit" name="submit" value="Send"  style="width:60px;height:50px;font-weight:bold;"/>&nbsp;&nbsp;<input type="submit" name="refresh" value="refresh" onclick="window.reload()" style="width:70px;height:50px;font-weight:bold;"/>
            </label></td>
          </tr>
         
        </table>
      </fieldset> </form>      
  
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
    <? include("footer.php");?>
  
      