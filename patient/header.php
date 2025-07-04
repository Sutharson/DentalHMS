<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Dms</title>




<!-- Auto Complete Styles and Scripts -->
<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<link rel="stylesheet" href="css/autosugession.css" />
<!-- End Auto Complete Styles and Scripts -->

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
<script type="text/javascript" src="js/displayhide.js"></script>

<script src="js/jquery-ui.js"></script> 	
<link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" src="js/tcal.js"></script>




 
<script src="Scripts/AC_RunActiveContent.js" type="text/javascript"></script>

	<!--Stylesheets-->
	<link rel="stylesheet" href="css/styles.css">

	<!--HTML5 Shiv-->
	<!--[if lt IE 9]>
			<script src="//html5shiv.googlecode.com/svn/trunk/html5.js"></script>
	<![endif]-->
	


	
</head>

<body>

<form action="" method="post">
<div id="modal">
	<div id="heading">
		Are you sure you want to do that?
	</div>

	<div id="content">
		<p><b><font color="#009900">Sign Out</font> to close your application</b>.<br><b><font color="#009900">Backup</font> to download your current clinic information</b>.<br><b><font color="#FF0000">Cancel</font> to  exit from this window</b></p>

		<a href="logout" class="button green close"><img src="images/tick.png">Sign Out</a>
        <a href="#"  onclick="window.open(&quot;excel&quot;); window.open(&quot;excel2&quot;); window.open(&quot;excel3&quot;); window.open(&quot;excel4&quot;); window.open(&quot;excel5&quot;); window.open(&quot;excel6&quot;); window.open(&quot;excel7&quot;); window.open(&quot;excel8&quot;); window.open(&quot;excel9&quot;);  window.open(&quot;excel10&quot;);" class="button green close"><img src="images/tick.png">Backup</a>

		<a href="#" class="button red close"><img src="images/cross.png">Cancel</a>
	</div>
</div>


</form>

	<script src="js/jquery.reveal.js"></script>

	<script type="text/javascript">
		$(document).ready(function() {
			$('#buttonone').click(function(e) { // Button which will activate our modal
			   	$('#modal').reveal({ // The item which will be opened with reveal
				  	animation: 'fade',                   // fade, fadeAndPop, none
					animationspeed: 600,                       // how fast animtions are
					closeonbackgroundclick: true,              // if you click background will modal close?
					dismissmodalclass: 'close'    // the class of a button or element that will close an open modal
				});
			return false;
			});
		});
	</script>
<?
 @session_start();
  $clinicname=$_SESSION['clinicname'];
 //echo $_SESSION['clinicname'];
 
  include("config.php");
  $sql=mysql_query("select theme from bannerinfo where clinicname='$clinicname' and status='Active'") or die("select error".mysql_error());
  $res=mysql_fetch_array($sql);
  $res1=$res['theme'];
  //echo $res1;
  $res2="";
  ?>
<style>
  body
{
	font-family:Arial; background:url(images/uploaded/themes/<? if($res1!=''){ echo $res1;} else { echo $res2;}?>) top repeat !important; 
	font-size:12px;
	margin:0 auto;
}
</style>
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
<div class="logo">

<div style="padding-left:20px; float:left; height:95px;">
 
  <? @session_start();
   $clinicname=$_SESSION['clinicname'];
  include("config.php");
  $sql=mysql_query("select bannerimage from bannerinfo where clinicname='$clinicname' and status='Active'") or die("select error".mysql_error());
  $res=mysql_fetch_array($sql);
  $res3=$res['bannerimage'];
  //echo $res1;
  ?>
  <img  src="images/uploaded/bannerimages/<? if($res3!=''){ echo $res3;}  else { echo "1359055599_surgeon.png";}?>" width="70" height="70"/>
</div>
 

  <div style="font-size:10px; color:#FFFFFF"></div></div>
<div style="float:right; width:50%; padding-right:13px;">

<table width="100%" border="0" cellpadding="0"  cellspacing="0">
            <tr>
              <td width="6%"  class="signoutleft"  align="right" valign="top"><img src="images/menucurve1.png" width="36" height="27" /></td>
              <td width="60%" class="signout" align="center" valign="top"  style=" font-size:12px; padding-top:2px;"><span><strong>Hi</strong></span>&nbsp;<strong><? $patientname=$_SESSION['patientname']; if($patientname!=''){ echo $patientname;} ?><span style="font-size:11px;" >&nbsp;</span>&nbsp; <? include("config.php");  $sql=mysql_query("select max(logid) as logid from patientlogreport where patientname='$patientname' and logoutdate!='' order by logid desc") or die("select error".mysql_error());
 $res=mysql_fetch_array($sql); $res1=$res['logid']; $sql1=mysql_query("select logoutdate from patientlogreport where logid='$res1'") or die("select error".mysql_error()); $res2=mysql_fetch_array($sql1); $res4=mysql_num_rows($sql1);   if($res4!=''){echo  "|"."Last Login"."&nbsp;&nbsp;".$res3= date("d-m-Y h:i:s a", strtotime($res2['logoutdate']));} else
 {}?></strong></td>
              <td width="3%" align="right" valign="top"><img src="images/menucurve2.png" width="30" height="27" /></td>
              <td width="28%"  align="left" valign="top"><a href="logout"> <img src="images/authen.png" name="buttonone" width="130" height="27"/></a></td>
          </tr>
        </table></div>
        
		<div style="padding-top:0px;
    float:left;height:50px; width:58%;">
    <h2 class="logohead">
	<? 
    $clinicname=$_SESSION['clinicname'];  echo $clinicname;?></h2></div>
    
   
   
    

</div></div>
</div>
<!--jQuery-->
