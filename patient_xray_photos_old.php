<?php

  session_start(); 

  if(empty($_SESSION['username']))
  echo"<script>window.location.href='index'</script>";

  if(empty($_SESSION['clinicname']))
  echo"<script>window.location.href='index'</script>";

  $clinicname=$_SESSION['clinicname'];

  error_reporting(1);

  include("config.php");
  include("header.php");

  $patientid=$_GET['patientid'];

  $sql=mysqli_query($dbcnx, "select patientname,patientid,age,gender,address,mobileno,createddate from patient_registeration where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysql_error());

  $result=mysqli_fetch_array($sql, MYSQLI_ASSOC);

  $patient = $result['patientname'];


  $username=$_SESSION['username'];

  $date = $_REQUEST['date'];

?>

<?php 
  $patientid=$_SESSION['patientid']; 
  if($patientid==''){
    ?>  
    <?php 
      include("menu.php");
    ?> 
    <?php
       }
    ?>
    <?php 
      $patientid=$_SESSION['patientid'];
      
      if($patientid!=''){
    ?>
    <?php
	    include 'menu_admin_patient_old.php';
    ?>

    <?php 
      }
    ?>

<script type="text/javascript">

$().ready(function() {

	 $('#xray').addClass('active');

	$("#medication").autocomplete("", {

		width: 240,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#medication").result(function(event, data, formatted) {

		$("#course_val2").val(data[1]);

	});

});

</script>

   

<div id="centercontent">

<div class="smallmenu"><a href="pat_index" style="text-decoration:none;color:#000">Home >> </a>Patient X-ray / Photos<a href="pat_search" style="text-decoration:none"><img src="images/icon/1355738418_search.png" width="25" height="25" title="Old patient"/></a>&nbsp;&nbsp;&nbsp;<a href="totalpatientreport" style="text-decoration:none"><img src="images/icon/1366210170_User Info.png" width="25" height="25"  title="Patient Total Profile"/></a>&nbsp;&nbsp;&nbsp;<a href="pendingcases" style="text-decoration:none"><img src="images/icon/pending.jpg" width="25" height="25"  title="Pending Cases"/></a>&nbsp;<a href="main" style="text-decoration:none"><img src="images/homeicon.png" height="25" width="25"  title="Main Page"  /></a>&nbsp;<a  style="cursor:pointer" onClick="window.open('profile_old?patientid=<?php echo $_GET['patientid'];?>','popup','width=1200,height=650,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/useredit.jpg" height="25" width="25"  title="update patient profile information"/></a></div>

<div class="gobackbutton"><a href="newpatient" style="text-decoration:none"><img src="images/icon/1355738137_contact-new.png" height="25" width="25"  title="New Patient"/></a><a style="float:right" href="javascript:history.go(-1)">

          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>

  

<table width="100%" border="0" cellpadding="0" cellspacing="0">

  <tr>

	<td width="73%" class="righttoplarge">&nbsp;</td>

  </tr>

  <tr>

  <td align="left" valign="top" class="rightmidlarge">



        <div class="inner_title" ><div style="float:left; width:35%">Photos</div><div  style="float:left; width:65%">

  

  <table width="100%" border="0" cellpadding="0" cellspacing="5">

           <tr>

         <td style="width:50%" align="center"><b><?php echo $result['patientid'];?></b>&nbsp;&nbsp;<b><?php echo $result['patientname'];?></b></td>

           <td style="width:25%" align="center"><b><?php echo $result['age'];?>  <strong> / </strong> <?php echo $result['gender'];?></b></td>

                        <td style="width:25%" align="center"><b><?php echo date('d-m-Y',strtotime($result['createddate']));?></b></td>

           </tr>

       </table>

       </div></div>

    

    

    

    <table width="100%" border="0" cellpadding="0" cellspacing="0">

  <tr>

    <td width="48%" height="36" align="right">&nbsp;</td>

    <td width="1%">&nbsp;</td>

    <td width="51%">&nbsp;</td>

  </tr>

  <tr>

    <td height="115" align="right"><a href="patient_xray_old?patientid=<?php echo $patientid;?>" style="text-decoration:none">

      <div class="addon" >

        <table width="100%" border="0" cellpadding="0" cellspacing="0">

          <tr>

            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#"><label>X-Ray Photos</label></spam>            </td>

            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/xray.png" width="82" height="82" /></td>

          </tr>

          <tr>

            <td height="41" valign="top">Patient Registeration</td>

          </tr>

        </table>

      </div>

    </a></td>

    <td align="left">&nbsp;</td>

    <td align="left"><a href="patient_prepost_old?patientid=<?php echo $patientid;?>"  style="text-decoration:none">

      <div class="addon" >

        <table width="100%" border="0" cellpadding="0" cellspacing="0">

          <tr>

            <td width="79%" height="41" valign="bottom"><spam  style="font-family:Arial, Helvetica, sans-serif ; font-size:19px ; color:#FFFFFF; font-weight:bold" href="#">Treatment Photos</spam>            </td>

            <td width="21%" rowspan="2" align="right" valign="middle"><img src="images/icon/1355738137_contact-new.png" width="63" height="56" /></td>

          </tr>

          <tr>

            <td height="41" valign="top">Patient Search</td>

          </tr>

        </table>

      </div>

    </a></td>

  </tr>

  <tr>

    <td height="97" align="right">Back<a href="patient_clinical_old?patientid=<?php echo $patientid;?>" style="text-decoration:none;color:#FFFFFF"><img src="images/icon/back.png" height="30" width="30" title="Back" /></a></td>

    <td align="left">&nbsp;</td>

    <td align="left">Next<a href="treatment_plan_old?patientid=<?php echo $patientid;?>" style="text-decoration:none;color:#FFFFFF"><img src="images/icon/next.png" height="30" width="30" title="Next" /></a></td>

  </tr>

  <tr>

    <td align="right">&nbsp;</td>

    <td align="left">&nbsp;</td>

    <td align="left">&nbsp;</td>

  </tr>

</table>







   

    

    

    

    

   </td>

   </tr>

  <tr>

    <td class="rightbotlarge">&nbsp;</td>

  </tr>

</table>

</div>

<?php include("footer.php");?>



