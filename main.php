<?php

      session_start();

     // $_SESSION['username']="";

      if(empty($_SESSION['username']))

          echo"<script>window.location.href='index.php'</script>";

      if(empty($_SESSION['clinicname']))

          echo"<script>window.location.href='index.php'</script>";

          error_reporting(E_ALL);

      ini_set("display_errors",1);

      $clinicname=$_SESSION['clinicname'];

      include('config.php');

      include("header.php");



?>

<link rel="stylesheet" href="css/styles2.css">

<div id="modal2">

	

	<div id="content2">

	<br/><br/>

	<p><?php include 'welcomemessage.php' ?></p>

	</div>

	<a href="#" class="msb close">Continue</a>

        <a href="logout.php" class="msb2 close">Cancel</a>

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

$().ready(function() {
	   $('#Main').addClass('active');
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

    <td height="97" align="right"><div class="addon" onclick="location.href='online-appt'">

        <table width="100%" border="0" cellpadding="0" cellspacing="0">

          <tr>

            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ;font-size:19px;color:#FFFFFF; font-weight:bold" >Online Appointments</spam>            </td>

            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/reminders.png" width="63" height="56" /></td>

          </tr>

          <tr align="left" valign="top">

          <td height="41">Online Appointments</td>

          </tr>

        </table>

      </div></td>

    <td align="left">&nbsp;</td>

    <td align="left">

    

      <div class="addon" onclick="location.href='newappointments'" >

    <table width="100%" border="0" cellpadding="0" cellspacing="0">

          <tr>

            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" >Today Appointments</spam>            </td>

            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/appointment-new.png" width="68" height="59" /></td>

          </tr>

          <tr>

            <td height="41" valign="top">Today Appointments</td>

          </tr>

        </table>

      </div>

	 
    

    </td>

  </tr>
  

  <tr>

    <td height="97" align="right"><div class="addon" onclick="location.href='newpatient'">

        <table width="100%" border="0" cellpadding="0" cellspacing="0">

          <tr>

            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ;font-size:19px;color:#FFFFFF; font-weight:bold" > New Patient</spam>            </td>

            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/1355738137_contact-new.png" width="63" height="56" /></td>

          </tr>

          <tr align="left" valign="top">

            <a href="newpatient"><td height="41">New Patient</td></a>

          </tr>

        </table>

      </div></td>

    <td align="left">&nbsp;</td>

    <td align="left">

    

      <div class="addon" onclick="location.href='pat_search'" >

    <table width="100%" border="0" cellpadding="0" cellspacing="0">

          <tr>

            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" >Old Patients </spam>            </td>

            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/oldpatient.png" width="68" height="59" /></td>

          </tr>

          <tr>

            <td height="41" valign="top">Old Patients</td>

          </tr>

        </table>

      </div>

	 
    

    </td>

  </tr>
  
    
  <tr>

    <td height="97" align="right"><div class="addon" onclick="location.href='reviewcalls'">

        <table width="100%" border="0" cellpadding="0" cellspacing="0">

          <tr>

            <td width="79%" height="41" align="left" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ;font-size:19px;color:#FFFFFF; font-weight:bold" > Review Calls</spam>            </td>

            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/phonering.png" width="63" height="56" /></td>

          </tr>

          <tr align="left" valign="top">

            <a href="reviewcalls"><td height="41">Review Calls</td></a>

          </tr>

        </table>

      </div></td>

    <td align="left">&nbsp;</td>

 <td align="left">

    

      <div class="addon" onclick="location.href='consultantpay'" >

    <table width="100%" border="0" cellpadding="0" cellspacing="0">

          <tr>

            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" > Consultant Payment </spam>            </td>

            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/payment1.png" width="68" height="59" /></td>

          </tr>

          <tr>

            <td height="41" valign="top">Consultant Payment</td>

          </tr>

        </table>

      </div>

	 
    

    </td>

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



<?php include('footer.php');?>