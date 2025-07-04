<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Dms</title>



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


<div id="header">
<div class="shader">
<div class="headerinner"> 
<div>


<div style="padding-left:20px; float:left; height:95px;">  <img style="border:double #FFFFFF; border-radius:10px;"   src="images/dmslogo.gif" width="100" height="70"/>



<div style="font-size:10px; color:#FFFFFF"></div></div>


<div style="padding-top:0px;
    float:left;height:50px; width:360px;">
    <h2 style="padding-top:30px;
    font-weight:bold;
    text-shadow:2px 2px #000;
    color:#FFFFFF; 
    font-size:35px;
    float:left;"></h2></div>

<div style="float:right; width:50%; padding-right:13px;">
<table width="100%" border="0" cellpadding="0" cellspacing="0">
            <tr>
              <td width="6%"  align="right" valign="top"><img src="images/menucurve1.png" width="36" height="27" /></td>
              <td width="60%"  align="center" valign="top"  style="background:url(images/menucurvere.png) repeat-x;font-size:11.4px; padding-top:2px;"><span >Hi</span>&nbsp;<?php @session_start(); $username=$_SESSION['username']; if($username!=''){ echo $username;} ?>&nbsp;&nbsp;&nbsp;<?php include("config.php");  $sql=mysqli_query($dbcnx, "select max(logid) as logid from masterlogreport where username='$username' and logoutdate!='' order by logid desc") or die("select error".mysqli_error());
 $res=mysqli_fetch_array($sql, MYSQLI_ASSOC); $res1=$res['logid']; $sql1=mysqli_query($dbcnx, "select logoutdate from masterlogreport where logid='$res1'") or die("select error".mysqli_error()); $res2=mysqli_fetch_array($sql1, MYSQLI_ASSOC); $res4=mysqli_num_rows($sql1);   if($res4!=''){echo "Last Login"."&nbsp;&nbsp;".$res3= date("d-m-Y h:i:s a", strtotime($res2['logoutdate']));} else
 {}?></td>    <td width="3%"  align="right" valign="top"><img src="images/menucurve2.png" width="33" height="27" /></td>
              <td width="28%"  align="left" valign="top"><a href="logout"><img src="images/authen.png" width="130" height="27" /></a></td>
            </tr>
        </table></div>
		
    <div style="float:right; padding-top:24px; width:130px; border:0px solid  #141414">

    
    <div style="float:left;width:27px;">
    <a href="mail.php" style="text-decoration:none">
    <img src="images/mail.png" width="24" height="24" title="email"/>
    </a></div>
    <div style="float:left;padding-top:5px;width:30px"> <a style="color:#FFFFFF" href="mail.php">Mail</a> </div>
    
    <div style="float:left;width:24px;">
    <a href="sms.php" style="text-decoration:none">
    <img src="images/msg.png" width="24" height="24" title="message"/></a>
    </div>
    <div style="float:left;padding-top:5px;width:40px">
    <a style="color:#FFFFFF" href="sms.php">SMS</a>
    </div>
	
	
    </div>

</div>

</div></div>

</div>

