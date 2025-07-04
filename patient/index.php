<?php
session_start();
ini_set('session.bug_compat_warn',0);
ini_set('session.bug_compat_42',0);
error_reporting(0);
include('config.php');
//if(isset($_REQUEST['ip1']))
global $que;
if(isset($_POST['action'])=="login")
{
$patientcode=$_REQUEST['patientcode'];
$ip1=$_REQUEST['ip1'];
$sql_selusr="SELECT patientid,patientname,patientcode,clinicname from patient_registeration where patientcode='$patientcode'";
$rst_selusr=mysql_query($sql_selusr);
$num=mysql_num_rows($rst_selusr);
$row_selusr=mysql_fetch_array($rst_selusr);
$_SESSION['patientid']=$row_selusr['patientid'];
$_SESSION['patientname']=$row_selusr['patientname'];
$_SESSION['patientcode']=$row_selusr['patientcode'];
$patientname1=$row_selusr['patientname'];
$_SESSION['clinicname']=$row_selusr['clinicname'];
$ip=$_SERVER['REMOTE_ADDR'];
if($num>0)
{
$patientid=$_SESSION['patientid'];
$patientname=$_SESSION['patientname'];
$clinicname=$_SESSION['clinicname'];
$role=$_SESSION['role'];
 $insq="insert into patientlogreport set 
        patientname='$patientname1',
        patientcode='$patientcode',
		clinicname='$clinicname',
		status='Active',
		 ip='$ip',
		 logindate=date('Y-M-D')";
			  //echo $insq;
		$que=mysql_query($insq) or die("Ins error".mysql_error());
		}
		
		$sql=mysql_query("select patientlogin from pagesettings where clinicname='$clinicname'") or die("select error".mysql_error());
		$res=mysql_fetch_array($sql);	
		if($que && $res['patientlogin']=='active')
		{
							
		@header("location:patientreport");
		}
		if($res['patientlogin']!='active')
		{
		$emsg="<font color='#FF0099'>Sorry..You Dont Have Login Privilege </font>";
		}
		
}


?>




<!DOCTYPE html>
<html>
<head>
<title>Dms Software</title>

<link href="css/style2.css" rel="stylesheet" type="text/css" />

<link rel="stylesheet" href="style.css" type="text/css" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/dark/style.css" title="styles1" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/red/style.css" title="styles2" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/orange/style.css" title="styles3" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/lightblue/style.css" title="styles4" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/green/style.css" title="styles5" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/brown/style.css" title="styles6" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/demo7/style.css" title="styles7" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/demo8/style.css" title="styles8" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/demo9/style.css" title="styles9" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/demo10/style.css" title="styles10" media="screen" />
<script type='text/javascript' src='script/jquery-1.6.2.min.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/jquery-ui-1.8.12.custom.min.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/jquery.fancybox-1.3.4.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/pirobox_extended.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/common.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/styleswitch.js?ver=3.2.1'></script>
<script src="Scripts/AC_RunActiveContent.js" type="text/javascript"></script>
</head>

<body>

<div class="hider"></div>
<div class="demo_wrap">
<p class="demo_text">SKINS</p>
	<ul class="demo_ul">
		<li class="demo_orange"><a href="" rel="styles1" class="styleswitch"></a></li>
		<li class="demo_green"><a href="" rel="styles2" class="styleswitch"></a></li>
		<li class="demo_per"><a href="" rel="styles3" class="styleswitch"></a></li>
		<li class="demo_blue"><a href="" rel="styles4" class="styleswitch"></a></li>
		<li class="demo_dark"><a href="" rel="styles5" class="styleswitch"></a></li>
		<li class="demo_lightgreen"><a href="" rel="styles6" class="styleswitch"></a></li>
		<li class="demo_7"><a href="" rel="styles7" class="styleswitch"></a></li>
		<li class="demo_8"><a href="" rel="styles8" class="styleswitch"></a></li>
		<li class="demo_9"><a href="" rel="styles9" class="styleswitch"></a></li>
		<li class="demo_10"><a href="" rel="styles10" class="styleswitch"></a></li>
	</ul>
</div>


<div class="home-posts">  
<div id="header">
<div class="shader">

<div class="headerinner"> 
<div>
<div class="logo">

<div style="padding-left:20px; float:right; height:95px;">
 
  <? @session_start();
   $clinicname=$_SESSION['clinicname'];
  include("config.php");
  $sql=mysql_query("select bannerimage from bannerinfo where clinicname='$clinicname' and status='Active'") or die("select error".mysql_error());
  $res=mysql_fetch_array($sql);
  $res1=$res['bannerimage'];
  //echo $res1;
  ?>
  <img style="border:double #FFFFFF; border-radius:10px;" src="images/icon/<? if($res1!=''){ echo $res1;}  else { echo "dmslogo.gif";}?>" width="100" height="70"/>
</div>

  <div style="font-size:10px; color:#FFFFFF"></div></div>
<div style="float:right; padding-right:13px;"><table width="100%" border="0" cellpadding="0" cellspacing="0">
            <tr>
              <td width="6%"  align="right" valign="top"></td>
              <td width="60%"  align="center" valign="top"  >&nbsp;</td>
              <td width="3%"  align="right" valign="top">&nbsp;</td>
              <td width="28%"  align="left" valign="top">&nbsp;</td>
          </tr>
        </table></div>
		<div style="padding-top:0px;
    float:left;height:50px; width:58%;">
    
    <h2 style="padding-top:26px;
    font-weight:bold;
    text-shadow:2px 2px #000;
    color:#FFFFFF; 
    font-size:40px;
    float:left;">&nbsp;</h2>
    
    </div>
    </div>
</div></div>
</div>

</div>

<div id="centercontent">
<br/><br/><br/>

<table width="74%" border="0" align="center" cellpadding="0" cellspacing="0">

  <tr>
    <td width="73%" class="righttop">&nbsp;</td>
  </tr>
  
  <tr>
    <td height="140"  align="center" valign="top" class="rightmid">
    
    <table width="100%" border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td>
	<? if($emsg!=''){ echo "<marquee scrollamount='1'><font color='#FF0099'>Pls Contcat Your Clinic</font></marquee>";}?>	
<form name="cms" id="cms" method="post"  action="#" >
<input type="hidden" name="action" value="Login"/>
<div  align="center"  style="background:url(images/drr.png) 542px 2px no-repeat"> 
<div style="border:#0066FF 0px solid; width:500px; border-radius:10px; ">
<link href="css/popup.css" rel="stylesheet"/>

<table width=75% border="0" align="center" cellpadding="0" cellspacing="5" >
<tr>
<td height="5" colspan="3" align="left" valign="middle"> </td></tr>
<tr>
<tr>
<td height="36" colspan="3" align="left" valign="middle"><center><b><font size="+1">LOGIN</font></b></center></td></tr>
<tr>
<td width="76" align="left" valign="middle"><strong>Username</strong></td>
<td colspan="2" align="left"><input type="text" name="patientcode" autocomplete="off" width="" onCopy="return false" onPaste="return false" onDrag="return false" OnDrop="return false" placeholder="User Name"></td></tr>

<tr>
<td width="76" height="37"></td>
<td colspan="2" align="left" valign="middle"> <input type="submit" name="submit" class="btn_01" value="Login"><br></td>
<td colspan="2" align="left" valign="middle"></td>
</tr><center><? if($emsg!='') echo $emsg;?></center>
<tr>
  <td></td>
  
</tr>
</table></div> </div>
</form></td>
      </tr>
      
    </table></td>
  </tr>
  
  <tr>
    <td class="rightbot">&nbsp;</td>
  </tr>
</table>
</div>



<div id="footer">
<div class="footerinner">&copy; 2015, Find The Doctors.info All Rights Reserved. <div style="width:100px; padding-right:20px; float:right">
<a href="https://www.facebook.com/" target="blank"><img src="images/icon/facebook.png" width="24" height="24" alt=""/></a>&nbsp; &nbsp; 
<a href="http://www.in.com/" target="blank"><img src="images/icon/in.jpeg"  width="24" height="24" alt=""/></a>&nbsp; &nbsp; 
<a href="https://twitter.com/" target="blank"><img src="images/icon/twitter.png" width="24" height="24" alt=""/></a>
 </div>
</div>
</div>