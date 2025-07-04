<?php
  session_start();

  error_reporting(1);

  include('config.php');
  
  if(isset($_POST['action'])=="login")
  {
    $patientid=$_REQUEST['patientid'];
    $sql_selusr="SELECT * from patient_registeration where patientid='$patientid' ";
    $rst_selusr=mysql_query($sql_selusr);
    $num=mysql_num_rows($rst_selusr);
    $row_selusr=mysql_fetch_array($rst_selusr);
    $_SESSION['patientid']=$row_selusr['patientid'];

    $ip=$_SERVER['REMOTE_ADDR'];

      if($num>0)
      {
        $patientid=$_SESSION['patientid'];
        $insq="insert into patientlogreport  set     
          patientid='$patientid',
          ip='$ip',
          status='Active', 		 
          logindate=date('Y-M-D')";
			  //echo $insq;
        $que=mysqli_query($dbcnx, $insq) or die("Ins error".mysqli_error());
        }	
          if($que)
          {
            @header("location:patient_main.php");
          }
          else if($que && $patientid=="")
          {
            $emsg='<small><font color="#FF0000">Please Enter Your ID</font></small>';
          }
        else 
        {
        $emsg='<small><font color="#FF0000">Please Enter Valid ID</font></small>';
        }
}

?>


<!DOCTYPE html>
<html>
<head>
<title>Chennai Dental Software , Best Dental Clinics In Chennai</title>

<link href="css/style.css" rel="stylesheet" type="text/css" />

<link rel="stylesheet" href="style.css" type="text/css" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/dark/style.css" title="styles1" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/red/style.css" title="styles2" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/orange/style.css" title="styles3" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/lightblue/style.css" title="styles4" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/green/style.css" title="styles5" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/brown/style.css" title="styles6" media="screen" />
<script type='text/javascript' src='script/jquery-1.6.2.min.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/jquery-ui-1.8.12.custom.min.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/jquery.fancybox-1.3.4.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/pirobox_extended.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/common.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/styleswitch.js?ver=3.2.1'></script>



<script src="Scripts/AC_RunActiveContent.js" type="text/javascript"></script>
</head>

<body>





</head>

<body >

<table width="1003" border="0" align="center" cellpadding="0" cellspacing="0" style="background:url(images/headerbg.png) no-repeat">
   <tr>
    <td>
<table width="100%" border="0"  cellpadding="0" cellspacing="0">
      <tr>
        <td height="125" align="left" valign="top" ><table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="19%"  align="left" valign="top"><table width="100%" border="0" cellpadding="0" cellspacing="0">
                <tr>
                  <td style="padding:4px 0px 0px 47px"><object classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000" codebase="http://download.macromedia.com/pub/shockwave/cabs/flash/swflash.cab#version=7,0,19,0" width="100" height="100">
                      <param name="movie" value="images/logo2.swf" />
                      <param name="quality" value="high" />
                      <embed src="images/logo2.swf" quality="high" pluginspage="http://www.macromedia.com/go/getflashplayer" type="application/x-shockwave-flash" width="100" height="100"></embed>
                  </object></td>
                </tr>
                <tr>
            <td colspan="4" align="left" valign="top" class="white">Dentistry@international Standards </td>
          </tr>
            </table></td>
            <td width="81%" align="left" valign="top"><table width="100%" border="0" cellpadding="0" cellspacing="0">
                <tr>
                  <td width="81%" style="padding:10px 0px 0px 0px "><img src="images/cdc.jpg" width="649" height="66" /></td>
                  <td width="19%" rowspan="2" align="left" valign="top"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                      <tr>
                        <td colspan="4">&nbsp;</td>
                      </tr>
                      <tr>
                        <td width="36%">&nbsp;</td>
                         <td width="20%" align="center"><a href="http://www.facebook.com/chennaidentalcentre/"><img src="images/facebook.png" width="27" height="27" border="0" /></a></td>
                        <td width="30%" align="center"><a href="http://twitter.com/chennaidental/"><img src="images/twitter.png" width="26" height="27" border="0" /></a></td>
                        <td width="14%">&nbsp;</td>
                      </tr>
                      <tr>
                        <td>&nbsp;</td>
                        <td align="center">&nbsp;</td>
                        <td align="center">&nbsp;</td>
                        <td>&nbsp;</td>
                      </tr>
                      <tr>
                        <td height="24" colspan="4" valign="top" class="forappoint" >For Appointments</td>
                      </tr>
                      <tr>
                        <td colspan="4"><table width="100%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td width="9%" height="24"><img src="images/1329986951_contact.png" width="24" height="24" /></td>
                              <td width="91%"><span class="callus">+91 93833 70890 </span></td>
                            </tr>
                        </table></td>
                      </tr>
                  </table></td>
                </tr>
                <tr>
                  <td><table width="75%" border="0" cellpadding="0" cellspacing="0">
                      <tr>
                        <td width="69%" style="padding-left:50px;"><table width="74%" border="0" cellspacing="0" cellpadding="0">
                            <tr>
                              <td width="69%"><div class="marque-bar">
                                  <script type="text/jscript">
    function function2(){
        document.all.myMarquee.direction = "left";
    }
    function function3(){
        document.all.myMarquee.direction = "right";
    }
                        </script>
                                  <div style="float:left;width:505px;margin:0px;display:inline;">
                                    <div style="float:left;width:10px;text-align:right;"> <a  onclick='function2();'></a> </div>
                                    <div style="float:left;width:485px; font-size:14px;">
                                      <marquee id="myMarquee" behavior="alternate" direction="left" scrolldelay="5" scrollamount="2">
                                      <b>An ISO 9001:2008 certified Centre</b>
                                      </marquee>
                                    </div>
                                    <div style="float:left;width:10px;"> <a onclick='function3();'> </a> </div>
                                  </div>
                              </div></td>
                              <td width="31%" align="left" valign="top">&nbsp;</td>
                            </tr>
                        </table></td>
                      </tr>
                  </table></td>
                </tr>
            </table></td>
          </tr>
          
        </table></td>
      </tr>
    </table></td></tr></table>
<?php
// include('menu.php');?>

<div id="centercontent">
<!--<div id="leftcont">
<div class="lefttop">  </div>
<div class="leftmid">  </div>
<div class="leftbot">  </div>

</div>
<div id="rightcont">

<div class="righttoplarge">  </div>
<div class="rightmidlarge">  </div>
<div class="rightbotlarge">  </div>



</div>-->

<body>
<form name="" method="post"  action="patient_index" >
<input type="hidden" name="action" value="Login"/>
<div  align="center"><BR/><BR/><BR/><BR/><BR/><DIV  style="border:#0066FF 1px solid; width:500px; background:#FFFFFF; border-radius:10px;  "><table width=65% border="0" align="center" cellpadding="0" cellspacing="5" >
<tr>
<td height="36" colspan="2"><h2>PATIENT LOGIN PAGE</h2></td></tr>
<tr>
<td width="26"><strong>Patient Id</strong></td>
<td width="72"><input height="50" type="number" name="patientid" onCopy="retun false" onDrag="return false" onPaste="return false" onDrop="return false"  autocomplete="off"></td></tr>
<td width="26"></td>
<td width="72"><input type="submit" name="submit" value="Login"></td>
</tr>
<tr><td width="26"></td>
<td width="72"></td></tr>
</table></DIV></div>
</form>

<BR/>


<BR/><BR/><BR/><BR/><BR/><BR/><BR/><BR/>
<?php 
//include('footer.php');?>