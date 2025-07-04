<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
$clinicname=$_SESSION['clinicname'];
$username=$_SESSION['username'];
//echo $clinicname;
include'config.php';
include'header.php';

?>



<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Main</a> >> Calculator</div>
<br />
 <div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>  
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="45%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
  
   <td align="left" valign="top" class="rightmidlarge">
      
        <div class="inner_title" > <div style="float:left; width:50%">Calculator</div></div>
   <div style="text-align:left" >
 <div style="border-radius:10px; overflow:hidden; margin:0 auto; vertical-align:top; padding:0px; background: #000000;   width :310px;   border:1px solid  #000000">
<table width="100%"  cellpadding="5" cellspacing="5">
<tr>
  <td >&nbsp;</td>
  <td><label><input id="screen" class="textbox" type="text"  value="" style="text-align:right"   onclick="this.value=''" placeholder=".0" readonly=""/></label></td></tr>
<tr>
  <td height="">&nbsp;</td>
  <td><label><input class="calc" onclick="pushButton(this.value);" type="button" value="1" /></label>
 <label> 
 <input class="calc" onclick="pushButton(this.value);" type="button" value="2" /></label>
  <label><input class="calc" onclick="pushButton(this.value);" type="button" value="3" /></label>
  <label>
  <input name="button" type="button" class="calc" onclick="pushButton(this.value);" value="/" />
</label></td>
  </tr>
<tr>
  <td height="">&nbsp;</td>
  <td><label><input class="calc" onclick="pushButton(this.value);" type="button" value="4" /></label>
  <label><input class="calc" onclick="pushButton(this.value);" type="button" value="5" /></label>
 <label><input class="calc" onclick="pushButton(this.value);" type="button" value="6" /></label>
 <label><input class="calc" onclick="pushButton(this.value);" type="button" value="*" />
</label></td>
</tr>
<tr>
  <td height="">&nbsp;</td>
  <td><label><input class="calc" onclick="pushButton(this.value);" type="button" value="7" /></label>
  <label><input class="calc" onclick="pushButton(this.value);" type="button" value="8" /></label>
  <label><input class="calc" onclick="pushButton(this.value);" type="button" value="9" /></label>
  <label><input class="calc" onclick="pushButton(this.value);" type="button" value="-" />
  </label></td>
  </tr>
<tr>
  <td height="">&nbsp;</td>
  <td><label><input class="calc" onclick="pushButton(this.value);" type="button" value="0" /></label>
<label> <input class="calc" onclick="pushButton(this.value);" type="button" value="." /></label>
  <label><input class="calc" onclick="pushButton(this.value);" type="button" value="C" /></label>
 <label> <input class="calc" onclick="pushButton(this.value);" type="button" value="+" /></label></td>
  </tr>

<tr>
  <td height="">&nbsp;</td>
  <td><label><input class="calc" onclick="calculate(document.getElementById('screen').value);" type="button" value="="  /></label> </td>
  </tr>
</table></div></div>
 
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
    <?php include("footer.php");?>
	
  
<script>

function pushButton(buttonValue) {
          if (buttonValue == 'C') {
                document.getElementById('screen').value = '';
            }
          else {
                document.getElementById('screen').value += buttonValue;
            }
        }
      function calculate(equation) {
          var answer = eval(equation);
          document.getElementById('screen').value = answer;
        }
</script>