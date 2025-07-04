<?php

session_start();

error_reporting(1);

include('config.php');

if(isset($_POST['action'])=="login")

{

$username=$_REQUEST['username'];

$password=$_REQUEST['password'];


$sql_selusr="SELECT * from master_login where username='$username' and password='$password'  and status='Active'";

$rst_selusr=mysqli_query($dbcnx,$sql_selusr);

$num=mysqli_num_rows($rst_selusr);

$row_selusr=mysqli_fetch_array($rst_selusr,MYSQLI_ASSOC);

$_SESSION['master_id']=$row_selusr['master_id'];

$_SESSION['username']=$row_selusr['username'];

$_SESSION['role']=$row_selusr['role'];

$ip=$_SERVER['REMOTE_ADDR'];

if($num>0)

{

$master_id=$_SESSION['master_id'];

$username=$_SESSION['username'];

 $insq="insert into masterlogreport set 

        username='$username',

		status='Active',

		 ip='$ip',

		 logindate=date('Y-M-D')";

			  //echo $insq;

		$que=mysqli_query($dbcnx,$insq) or die("Ins error".mysqli_error());

		}	

		if($que)

		{

		$sql=mysqli_query($dbcnx,"select max(logid) as logid from masterlogreport where username='$username'") or die("select error".mysqli_error());

		$res=mysqli_fetch_array($sql,MYSQLI_ASSOC);

		$res1=$res['logid']; 

		$logid=$res1;

				$_SESSION['logid']=$logid;

				//echo $logid;

		@header("location:main");

		}

		else if($que && $username=="" && $password=="")

		{

 $emsg='<font color="#FF0000">Pls Enter Username And Password</font>';

}

else 

{

 $emsg='<font color="#FF0000">Pls Enter Valid Username And Password</font>';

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







<div id="header">

<div class="headerinner"> 



<div class="logo">



<div style="padding-left:20px; float:left; height:95px;">

 

  

  <img style="border:double #FFFFFF; border-radius:10px;" src="images/dmslogo.gif" width="100" height="70"/>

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

    <h2 style="padding-top:25px; padding-left:20px;

    font-weight:bold;

    text-shadow:2px 2px #000;

    color:#FFFFFF; 

    font-size:40px;

    float:left;"></h2></div>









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

<form name="cms" id="cms" method="post"  action="#"  onsubmit="return validate()">

<input type="hidden" name="action" value="Login"/>

<div  align="center"  style="background:url(images/drr.png) top right no-repeat"> 

<div style="border:#0066FF 0px solid; width:500px; border-radius:10px; ">



<table width=75% border="0" align="center" cellpadding="0" cellspacing="5" >

<tr>

<td height="5" colspan="3" align="left" valign="middle"> </td></tr>

<tr>

<tr>

<td height="36" colspan="3" align="left" valign="middle"><center><b><font size="+1">LOGIN</font></b></center></td></tr>

<tr>

<td width="76" align="left" valign="middle"><strong>User Name</strong></td>

<td colspan="2" align="left"><input type="text" name="username" autocomplete="off" width="" onCopy="return false" onPaste="return false" onDrag="return false" OnDrop="return false" placeholder="User Name"  maxlength="9" value="<?php echo $username;?>" ><div id="msg1" style="color:#FF0000"></div></td></tr>

<tr>

<td width="76" align="left" valign="middle"><strong>Password</strong></td>

<td colspan="2" align="left"><input type="password" name="password" autocomplete="off"  onCopy="return false" onPaste="return false" onDrag="return false" OnDrop="return false" placeholder="Password" maxlength="20"><div id="msg2" style="color:#FF0000"></div></td></tr>

<tr>

<td width="76" height="37"></td>

<td colspan="2" align="left" valign="middle"><input type="submit" name="submit" class="btn_01" value="Login"></td>

</tr>

<tr><td width="76"></td>

<td width="37" align="left" valign="middle"></td>

<td width="222" align="left" valign="middle">&nbsp;</td>

</tr>

<tr>

  <td></td>

  

</tr>

</table></DIV> <BR/></div><center><?php global $emsg; if($emsg!='') echo $emsg;?></center>

</form></td>

      </tr>

      

    </table></td>

  </tr>

  

  <tr>

    <td class="rightbot">&nbsp;</td>

  </tr>

</table>

</div>

<script language="javascript">

function validate()

{

var str=true;

document.getElementById("msg1").innerHTML="";

document.getElementById("msg2").innerHTML="";

if(document.cms.username.value=='')

{

document.getElementById("msg1").innerHTML="Pls Enter Your User Name";

str=false;

}

if(document.cms.password.value=='')

{

document.getElementById("msg2").innerHTML="Pls Enter Your Password";

str=false;

}

return str;

}

</script>

<?php include("footer.php");?>

