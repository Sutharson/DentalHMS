<?php 
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
include("config.php");
error_reporting(1);
include("header.php");
if(isset($_REQUEST['submit'])!="")
{ 
  $mobileno=$_REQUEST['mobileno'];
  $msgtxt=$_REQUEST['message'];

  //echo "$msgtxt";
     //user Email//
	 $ch = curl_init();
$user="chennaidentalcare@gmail.com:orange123";
$receipientno="$mobileno"; 
$senderID="TEST SMS"; 
curl_setopt($ch,CURLOPT_URL,  "http://api.mVaayoo.com/mvaayooapi/MessageCompose");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, "user=$user&senderID=$senderID&receipientno=$receipientno&msgtxt=$msgtxt");
$buffer = curl_exec($ch);
if(empty ($buffer))
{ 
//echo " buffer is empty ";
 }
else
{ 
//echo $buffer;
 } 
curl_close($ch);
		$emsg = '<small><b> Msg Has Been Sent!</b></small>';
				
	}	   
		    ?>

<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a>Sms</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>  
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
      <div class="inner_title" ><div style="float:left; width:50%">Sms</div></div>
   <form   name="" action="sms.php" method="post">
  <input type="hidden" name="action" value="add">
<p>&nbsp;</p>

<table width="100%"  cellpadding="1" cellspacing="1" border="0" align="center"> 
  
  <tr bgcolor="#FFFFFF">
  <td height="25" align="right" valign="middle" class='content' style="padding-right:5px"><b>Mobile Number</b></td>
  <td align="left" valign="top" class='heading1' style="padding-left:5px;"><input class="txt_box" type="text" name="mobileno" value="" size="40"  autocomplete="off" placeholder="Mobile Number"></td>
 </tr>  
 <tr bgcolor="#FFFFFF">
  <td height="25" align="right" valign="middle" class='content' style="padding-right:5px"><b>Msg</b></td>
  <td align="left" valign="top" class='heading1' style="padding-left:5px;"><span class="heading1" >
    <textarea class="txt_box" id="message" name="message" rows="5" cols="40" placeholder="Type Your Message Here"></textarea>
  </span></td>
 </tr>   		
 <tr bgcolor="#FFFFFF" height="20">
  <td align="center">&nbsp;</td>
  <td align="center">&nbsp;</td>
 </tr>
			
 <tr bgcolor="#FFFFFF">
   <td align="center">&nbsp;</td>
   <td align="left"><input type="submit" name="submit" value="send" />
     <a href="main" style="text-decoration:none">
     <input type="button" name="cancel" value="Cancel" />
     </a></td>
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

