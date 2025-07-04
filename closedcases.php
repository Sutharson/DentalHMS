<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
include('config.php');
include('header.php');
error_reporting(0);
?>


<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color: #000">Home</a> >><a href="pat_index" style="text-decoration:none;color:#000">Patient Index</a>>>Closed Cases</div> <div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" align="left"   border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
    <div class="inner_title" ><div style="float:left; width:50%">Pending Cases</div></div>
    
  
  <table width="100%" border="0">
  <tr>
    <td align="center" valign="top"> 
      <table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="48%" height="36" align="right">&nbsp;</td>
    <td width="1%">&nbsp;</td>
    <td width="51%">&nbsp;</td>
  </tr>
  <tr>
    <td height="115" align="right"><a href="scallingclosedcases" style="text-decoration:none" target="_blank">
      <div class="addon">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Scaling</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">List of Scaling Closed Cases</td>
          </tr>
        </table>
      </div>
    </a></td>
    <td align="left">&nbsp;</td>
    <td align="left"><a href="extractionclosedcases"  style="text-decoration:none" target="_blank">
      <div class="addon">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Extraction</spam>            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">List of Extraction Closed Cases</td>
          </tr>
        </table>
      </div>
    </a></td>
  </tr>
  <tr>
    <td height="97" align="right"><a href="rctclosedcases" style="text-decoration:none" target="_blank">
      <div class="addon">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">RCT</spam>
            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">List of RCT Closed Cases</td>
          </tr>
        </table>
      </div>
    </a></td>
    <td align="left">&nbsp;</td>
    <td align="left"><a href="flapsurgeryclosedcases" style="text-decoration:none" target="_blank">
     <div class="addon">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Flap Surgery</spam>
            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">List of Flap Surgery Closed Cases</td>
          </tr>
        </table>
      </div>
    </a></td>
  </tr>
  <tr>
    <td height="97" align="right"><a href="fillingclosedcases" style="text-decoration:none" target="_blank">
    <div class="addon">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Filling</spam>
            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">List of Filling Closed Cases</td>
          </tr>
        </table>
      </div>
    </a></td>
    <td align="left">&nbsp;</td>
    <td align="left"><a href="prosthesisclosedcases" style="text-decoration:none" target="_blank">
     <div class="addon">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Prosthesis</spam>
            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">List of Prosthesis Closed Cases</td>
          </tr>
        </table>
      </div>
    </a></td>
  </tr>
  <tr>
    <td height="97" align="right"><a href="orthoclosedcases" style="text-decoration:none"  target="_blank">
      <div class="addon">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Ortho</spam>
            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">List of Ortho Closed Cases</td>
          </tr>
        </table>
      </div>
    </a></td>
    <td align="left">&nbsp;</td>
    <td align="left"><a href="estheticclosedcases" style="text-decoration:none" target="_blank">
     <div class="addon">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Esthetic</spam>
            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">List of Esthetic Closed Cases</td>
          </tr>
        </table>
      </div>
    </a></td>
  </tr>
  
  
  
</table></td>
  </tr>
</table>
   </td>
   </tr>
  
  <tr>
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
  
 <script type="text/javascript">
$().ready(function() {
	   $('#Patient').addClass('active');
	});
</script>







<? include('footer.php');?>