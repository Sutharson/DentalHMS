<?php
session_start(); 
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(E_ALL & ~E_NOTICE);
ini_set("display_errors",1);
include 'config.php';
include('header.php');
if(isset($_GET['action'])=="submit")
{
$did=$_GET['patientid'];
$sql="delete from patientappointment where patientid='$did'";
$exqquery=mysqli_query($dbcnx,$sql) or die("delete error".mysql_error());
}
if($exqquery)
{
echo '<script type="text/javascript">';
echo 'alert("record successfully deleted")';
echo '</script>';
echo "<script>window.location.href='appointment_search.php'</script>";
}
?>
<?php 
include 'config.php';
$doctorname = $_REQUEST['doctorname'];
$patientname = $_REQUEST['patientname'];
$appointmentdate = $_REQUEST['appointmentdate'];

if(empty($doctorname) && empty($patientname))
{
$query1 ="select * from patientappointment where appointmentdate like '%$appointmentdate%' and clinicname = '$clinicname'";
}
elseif(empty($appointmentdate) && empty($patientname))
{
	$query1 ="select * from patientappointment where doctorname like '%$doctorname%' and clinicname = '$clinicname'";
}
elseif(empty($doctorname) && empty($appointmentdate))
{
	$query1 ="select * from patientappointment where patientname like '%$patientname%' and clinicname = '$clinicname'";
}
elseif(empty($doctorname))
{
	$query1 ="select * from patientappointment where patientname like '%$patientname%' and  appointmentdate like '%$appointmentdate%' and clinicname = '$clinicname'";
}
elseif(empty($patientname))
{
	$query1 ="select * from patientappointment where doctorname like '%$doctorname%' and  appointmentdate like '%$appointmentdate%' and clinicname = '$clinicname'";
}

?>
<link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" src="js/tcal.js"></script>
<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<script type="text/javascript">
$().ready(function() {
	
	$("#doctorname").autocomplete("autodoctor.php", {
		width:190,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#doctorname").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
$().ready(function() {
	
	$("#patientname").autocomplete("autopatientname1.php", {
		width:190,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#patientname").result(function(event, data, formatted) {
		$("#course_val1").val(data[1]);
	});
});

</script>



<div id="centercontent">

<div class="smallmenu"><a href="main.php" style="text-decoration:none;color:#000">Home</a> >> <a href="mainappt.php" style="text-decoration:none;color:#000">Appointments</a> >> Search Your Appointments</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
  <form name="" action="" onClick="delete()">
  
  <div class="searchbg"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="10%" align="left" valign="top"><div class="searchbgsmall">
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td class="bord-txt">Search By  </td>
          <td><img src="images/search.png" width="18" height="18" /></td>
          </tr>
      </table>
      </div></td>
    <td width="72%">&nbsp;</td>
    <td width="9%">&nbsp;</td>
    <td width="9%">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="4">
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td width="34%" align="right" class="searchtxt"><input type="text" name="doctorname"  id="doctorname" placeholder="Dr name"/></td>
        <td width="7%" align="left">    <input type="hidden" name="course_val" id="course_val" /></td>
        <td width="25%" align="left"><input type="text" name="patientname"  id="patientname" placeholder="patient name"/></td>
        <td width="18%" align="left"><input type="text_box" name="appointmentdate" placeholder="Appointmentdate" class="tcal"  readonly=""/></td>
        <td width="16%" align="left"><input type="submit" value="Search" name="search" /></td>
      </tr>
      <tr>
        <td align="right">&nbsp;</td>
        <td align="right">&nbsp;</td>
        <td align="right">&nbsp;</td>
        <td align="center">&nbsp;</td>
        <td align="center">&nbsp;</td>
      </tr>
    </table></td>
    </tr>
  
</table>
</div>
  </form>
<br />
<div align="right"><a href="generateappsearch.php" style="text-decoration:none"><img src="images/printButton.gif" /></a></div>
<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0">
   <tr class="headtr">
     <td width="20%" class="heading">&nbsp;Patient Name</td>
    <td width="15%" class="heading">&nbsp;Treatment Name</td>
	<td width="20%" class="heading">&nbsp;Doctor Name</td>
	<td width="15%" class="heading">&nbsp;Appt Date</td>
	<td width="10%" class="heading">&nbsp;Time</td>
    <td width="15%" class="heading">&nbsp;Mobile No</td>
	<td width="5%" class="heading">&nbsp;Manage</td>
	
      </tr>
	  <table width="100%" border="0"   align="center" cellpadding="0" cellspacing="0" style="border-left:1px solid #dddddd;border-right:1px solid #dddddd">
  <?php
  include 'config.php';
   if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
	 $result=mysqli_query($dbcnx,$query1)or die("Enter Correct String to Search");
	  $tbl_name="patientappointment";    
     $targetpage = "appointment_search.php"; 
	 if(!isset($_REQUEST['search']))
	 {
	 include("pagefunction.php");
	 }
    $check=mysqli_num_rows($result);
						if($check==0)
						{
						$Msg="<font color='#CC3300'>No Records Found!</font>";
		                 }else{						
  while($fet = mysqli_fetch_array($result,MYSQLI_ASSOC))
  {
  $patientid=$fet['patientid'];
  $patientname=$fet['patientname'];
  $treatmentname=$fet['treatmentname'];
  $doctorname=$fet['doctorname'];
  $time=$fet['time'];
  $mobileno=$fet['mobileno'];
   $appointmentdate=date("d-m-y",strtotime($fet['appointmentdate']));
	   
  echo "<tr class='headinnertr'>
										   <td class='headinnerpad' width='20%'>$patientname</td>
										    <td class='headinnerpad' width='15%'>$treatmentname</td>
											 <td class='headinnerpad' width='20%'>$doctorname</td>
											 <td class='headinnerpad' width='15%'>$appointmentdate</td>
											  <td class='headinnerpad' width='10%'>$time</td>
											   <td class='headinnerpad' width='15%'>$mobileno</td>
											 
											 <td class='headinnerpad' width='5%'><a href=\"appointment_search.php?action=submit&patientid=$patientid\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\">
					<img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>										
										 						 	
										
								</tr>";
								}
					}?>
								
				
 
</table>
<center> <?php if($Msg!='') echo $Msg; ?></center></form>
 <?php=$pagination ?>

   
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</table>
</div>


<?php include('footer.php');?>
