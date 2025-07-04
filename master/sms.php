<?php 
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(0);
include("config.php");
include("header.php");
if(isset($_REQUEST['submit'])=="add")
{ 
  $mobileno=$_REQUEST['mobileno'];
  $message=$_REQUEST['message'];
     //user Email//
	 if($mobileno!='' && $message!='')
	 {
	  $ch = curl_init();
        $user="orangeonlineinformation@gmail.com:orange123";
		 
        $receipientno="<br>".$mobileno."<br>"; 
        $senderID="TEST SMS"; 
     $msgtxt="<br>".$message."<br>"; 
       curl_setopt($ch,CURLOPT_URL,  "http://api.mVaayoo.com/mvaayooapi/MessageCompose");
       curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
       curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "user=$user&senderID=$senderID&receipientno=$mobileno&msgtxt=$message");
       $buffer = curl_exec($ch);
       if(empty ($buffer))
    { echo " buffer is empty "; }
     else
     {  } 
       curl_close($ch);
		$emsg = '<small><b> Msg Has Been Sent!</b></small>';
		}
	}	   
		    ?>



<div id="centercontent">
<div class="smallmenu"><a href="main.php">Dashboard >> </a>Sms</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   
     <div class="inner_title" ><div style="float:left; width:50%">SMS</div></div>
   <form   name="" action="#" method="post">
  <input type="hidden" name="action" value="add">
<p>&nbsp;</p>

<table width="100%"  cellpadding="1" cellspacing="1" border="0" align="center"> 
  
  <tr bgcolor="#FFFFFF">
  <td height="25" align="right" valign="middle" class='content' style="padding-right:5px"><b>Mobile Number</b></td>
  <td align="left" valign="top" class='heading1' style="padding-left:5px;"><input class="txt_box" type="text" name="mobileno" value="" size="40"  autocomplete=off></td>
 </tr>  
 <tr bgcolor="#FFFFFF">
  <td height="25" align="right" valign="middle" class='content' style="padding-right:5px"><b>msg</b></td>
  <td align="left" valign="top" class='heading1' style="padding-left:5px;"><span class="heading1" >
    <textarea class="txt_box" id="message" name="message" rows="5" cols="40"></textarea>
  </span></td>
 </tr>   		
 <tr bgcolor="#FFFFFF" height="20">
  <td align="center">&nbsp;</td>
  <td align="center">&nbsp;</td>
 </tr>
			
 <tr bgcolor="#FFFFFF">
   <td align="center">&nbsp;</td>
   <td align="left"><a href="main.php" style="text-decoration:none">
     <input type="submit" name="submit" value="send" />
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

