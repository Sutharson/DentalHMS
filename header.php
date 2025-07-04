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

<?php

 @session_start();

  $clinicname=$_SESSION['clinicname'];

 echo $_SESSION['clinicname'];

 

  include("config.php");

  $sql=mysqli_query($dbcnx, "select theme from bannerinfo where clinicname='$clinicname' and status='Active'") or die("select error".mysqli_error());

  $res=mysqli_fetch_array($sql, MYSQLI_ASSOC);

  $res1=isset($res['theme']);

  //echo $res1;

  $res2="";

  ?>

<style>

  body

{

	font-family:Arial; background:url(images/uploaded/themes/<?php if($res1!=''){ echo $res1;} else { echo $res2;}?>) top repeat !important; 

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

 

  <?php @session_start();

   $clinicname=$_SESSION['clinicname'];

  include("config.php");

  $sql=mysqli_query($dbcnx,"select bannerimage from bannerinfo where clinicname='$clinicname' and status='Active'") or die("select error".mysqli_error());

  $res=mysqli_fetch_array($sql, MYSQLI_ASSOC);

  $res3=isset($res['bannerimage']);

  //echo $res1;

  ?>

  <img  src="images/uploaded/bannerimages/<?php if($res3!=''){ echo $res3;}  else { echo "1359055599_surgeon.png";}?>" width="70" height="70"/>

</div>

  <div style="font-size:10px; color:#FFFFFF"></div></div>

<div style="float:right; width:50%; padding-right:13px;">

<table width="100%" border="0" cellpadding="0"  cellspacing="0">

            <tr>

              <td width="6%"  class="signoutleft"  align="right" valign="top"><img src="images/menucurve1.png" width="36" height="27" /></td>

              <td width="60%" class="signout" align="center" valign="top"  style=" font-size:12px; padding-top:2px;"><span>Hi</span>&nbsp;<?php
			   $username = $_SESSION["username"];
			   if($username!='')
			   		{ echo $username;}
			 ?><span style="font-size:11px;" >&nbsp;</span>&nbsp; <?php include("config.php");  date_default_timezone_set("Asia/Calcutta"); $sql=mysqli_query($dbcnx, "select max(logid) as logid from logreport where username='$username' and logoutdate!='' order by logid desc") or die("select error".mysqli_error());

 $res=mysqli_fetch_array($sql, MYSQLI_ASSOC); $res1=$res['logid']-1; $sql1=mysqli_query($dbcnx, "select logindate from logreport where logid='$res1'") or die("select error".mysqli_error()); $res2=mysqli_fetch_array($sql1, MYSQLI_ASSOC); $res4=mysqli_num_rows($sql1);   if($res4!=''){echo  "|"."Last Login"."&nbsp;&nbsp;".$res3= date("d-m-Y h:i:s a", strtotime($res2['logindate']));} else

 {}?></td>

  



              <td width="3%" align="right" valign="top"><img src="images/menucurve2.png" width="30" height="27" />
			  
			  

              <td width="28%"  align="left" valign="top"><a href="index" > <img src="images/authen.png" name="buttonone" width="130" height="27" id="buttonone" /></a></td>

          </tr>

        </table></div>

        

		<div style="padding-top:0px;

    float:left;height:50px; width:58%;">

    <h2 class="logohead">

	<?php 

    $clinicname=$_SESSION['clinicname'];  echo "Chennai Dental Centre";?></h2></div>

    

     <?php $rcalc=mysqli_query($dbcnx, "select calc,word,mail1,sms,username,clinicname from pagesettings where username='$username' and clinicname='$clinicname'") or die("select error".mysqli_error());

			$rescalc=mysqli_fetch_array($rcalc, MYSQLI_ASSOC);

			$resultcalc=isset($rescalc['calc']);

			$resultword=isset($rescalc['word']);

			$resultmail=isset($rescalc['mail1']);

			$resultsms=isset($rescalc['sms']);?>

   

    <div style="float:right; padding-top:24px; width:240px; border:0px solid  #141414">

     <?php if($resultcalc=='active'){?>  <div style="float:left;width:25px;">

    <a href="calc" style="text-decoration:none">

    <img src="images/icon/1361623047_CALCULATOR.png" width="22" height="22" title="Calculator"/></a>

    </div>

  <div style="float:left;padding-top:3px;width:35px">

<a href="calc" style="color:#000;font-size:11px;">Calc</a>

</div><?php }?>

	     

	

  <?php if($resultword=='active'){?> <div style="float:left;width:23px;">

    <a href="word" style="text-decoration:none">

    <img src="images/icon/Office-Word-icon.png" width="20" height="20" title="Microsoft Word"/></a></div>

    <div style="float:left;padding-top:3px;width:37px">

	<a href="word" style="color:#000;font-size:11px;">Word</a>

	</div><?php }?>



    

	

  <?php if($resultmail=='active'){?>

  <div style="float:left;width:24px;">

	<a style="text-decoration:none;font-size:11px;" href="mail">

	<img width="22" height="22" title="email" src="images/mail.png">

	</a>

	</div>

	<div style="float:left;padding-top:3px;width:30px">

	<a href="mail" style="color:#000;font-size:11px;">Mail</a>

	</div><?php }?>

	

	

  <?php if($resultsms=='active'){?><div style="float:left;width:22px;">

	<a style="text-decoration:none;font-size:11px;" href="sms">

	<img width="22" height="22" title="message" src="images/msg.png">

	</a>

	</div>

	<div style="float:left;padding-top:3px;width:40px">

	<a href="sms" style="color:#000; font-size:10px;">SMS</a>

	</div><?php }?>

	

	</div>



</div></div>

</div>

<!--jQuery-->

