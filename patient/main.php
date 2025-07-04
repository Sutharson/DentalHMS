<?php

error_reporting(E_ALL);
ini_set("display_errors",1);
 include('config.php');
include("header.php");

?>
<link rel="stylesheet" href="css/styles2.css">
<div id="modal2">
	
	<div id="content2">
	<p><? include 'welcomemessage.php' ?></p>
        

		<a href="#" class="msb close">Continue</a>
        <a href="logout.php" class="msb2 close">Cancel</a>
        <img style="position:absolute; margin:-150px 0px 0px -120px" src="images/Untitled-3.png" height="50" width="150" />
	</div>
</div>
	<script type="text/javascript">
	$(document).ready(function(){
  if (readCookie("hasVisitedBefore") == null){
    
		$(document).ready(function() {
			$('#button2').ready(function(e) { // Button which will activate our modal
			   	$('#modal2').reveal({ // The item which will be opened with reveal
				  	animation: 'fade',                   // fade, fadeAndPop, none
					animationspeed: 600,                       // how fast animtions are
					closeonbackgroundclick: false,              // if you click background will modal close?
					dismissmodalclass: 'close'    // the class of a button or element that will close an open modal
				});
				
			return true;
			});
		});
		
		}
  createCookie("hasVisitedBefore", "true");
});
	</script>

   <?php include('menu.php');?>


<div id="centercontent">
<table width="100%"  align="left"  border="0" cellpadding="0" cellspacing="0">
 <tr></tr>
  <tr>
    <td class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
    </td>
   <td align="left" valign="top" class="rightmidlarge">
     <div class="inner_title" ><div style="float:left; width:50%">Main</div></div>
   
  
   <table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="48%" height="36" align="right">&nbsp;</td>
    <td width="1%">&nbsp;</td>
    <td width="51%">&nbsp;</td>
  </tr>
  
 
  <tr>
    <td height="115" align="right">&nbsp;</td>
    <td align="left">&nbsp;</td>
    <td align="left">&nbsp;</td>
	  
  </tr>
  
 
  <tr>
    <td height="97" align="right">&nbsp;</td>
    <td align="left">&nbsp;</td>
    <td align="left">&nbsp;</td>
  </tr>
  <tr>
    <td align="right">&nbsp;</td>
    <td align="left">&nbsp;</td>
    <td align="left">&nbsp;</td>
  </tr>
</table> </td>
   </tr>
   </a>
  <tr>
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>


<? include('footer.php');?>