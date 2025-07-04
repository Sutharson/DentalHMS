<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
include('config.php');
include('header.php');
error_reporting(1);
?>


<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color: #000">Home</a> >> Patient Index</div><div class="gobackbutton"><a href="main" style="text-decoration:none" ><img src="images/homeicon.png" height="25" width="25" />&nbsp;<a style="float:right" href="javascript:history.go(-1);">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" align="left"   border="0" cellpadding="0" cellspacing="0">
  <tr>
   <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
  <td align="left" valign="top" class="rightmidlarge">
   <div class="inner_title" ><div style="float:left; width:50%">Patient Index</div></div>
   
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
    <td height="115" align="right"><a href="totalpatientreport" style="text-decoration:none">
      <div class="addon" onclick="location.href='totalpatientreport'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Old Patient Reports </spam>
            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/1366210170_User Info.png" width="63" height="56" /></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">Patient Profile Details</td>
          </tr>
        </table>
      </div>
    </a></td>
    <td align="left">&nbsp;</td>
    <td align="left"><a href="pendingcases" style="text-decoration:none">
      <?php $res=mysqli_query($dbcnx, "select dailyreport,pendingcases from pagesettings where username='$username' and clinicname='$clinicname'") or die("select error".mysql_error());
   $result=mysqli_fetch_array($res, MYSQLI_ASSOC);
   $resdr=$result['dailyreport'];
   $respc=$result['pendingcases'];
   ?>
    <? if($respc=='active'){?><div class="addon" onclick="location.href='pendingcases'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Pending Cases</spam>
            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/pending.jpg" width="63" height="56" /></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">list of Pending Cases</td>
          </tr>
        </table><? }?>
      </div>
    </a></td>
  </tr>
  <tr>
    <td height="97" align="right"><a href="drreport" style="text-decoration:none">
      <div class="addon" onclick="location.href='drreport'">

        <table width="100%" border="0" cellpadding="0" cellspacing="0">

          <tr>

            <td width="80%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ;font-size:19px;color:#FFFFFF; font-weight:bold" > DR'S REPORT</spam>            </td>

            <td width="20%" rowspan="2" align="right" valign="middle"><img src="images/icon/drs.png" width="63" height="56" /></td>

          </tr>

          <tr align="left" valign="top">

           <td height="41">Dr's Report </td>

          </tr>

        </table>

      </div>
    </a> </td>
    <td align="left">&nbsp;</td>
    <td align="left"><div class="addon" onclick="location.href='groupsms'" >

      <a href="groupsms"><table width="100%" border="0" cellpadding="0" cellspacing="0">

          <tr>

            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" >Group SMS </spam>            </td>

            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/group-sms.jpg" width="68" height="59" /></td>

          </tr>

          <tr>

            <td height="41" valign="top">Send Group Sms</td>

          </tr>

        </table></a>

      </div>
    </td>
  </tr>
  <tr>
    <td height="97" align="right">
     
  <div class="addon" onclick="location.href='pat-green'" >

      <a href="pat-green"><table width="100%" border="0" cellpadding="0" cellspacing="0">

          <tr>

            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" >GREEN FILE </spam>            </td>

            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/green.png" width="68" height="59" /></td>

          </tr>

          <tr>

            <td height="41" valign="top">Greenfile patients</td>

          </tr>

        </table></a>

      </div></td>
    <td align="left">&nbsp;</td>
	<td align="left">
   <div class="addon" onclick="location.href='closedcases'">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Closed Cases</spam>
            </td>
            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/closed.jpg" width="63" height="56" /></td>
          </tr>
          <tr align="left">
            <td height="41" valign="top">List of Closed Cases</td>
          </tr>
        </table>
      </div>
    </td>
    <td align="left">&nbsp;</td>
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
<?php include('footer.php');?>