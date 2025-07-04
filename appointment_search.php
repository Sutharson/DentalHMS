<?php
session_start(); 
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
$clinic=$_SESSION['clinicname'];
error_reporting(E_ALL & ~E_NOTICE);
ini_set("display_errors",1);
include 'config.php';
include('header.php');
if(isset($_GET['action'])=="submit")
{
$did=$_GET['patientname'];
$did1=$_GET['appid'];

$sql="delete from patientappointment where patientname='$did' and appid='$did1'";
$exqquery=mysqli_query($dbcnx,  $sql) or die("delete error".mysqli_error());
}
if(isset($exqquery))
{
echo '<script type="text/javascript">';
echo 'alert("record successfully deleted")';
echo '</script>';
echo "<script>window.location.href='appointment_search'</script>";
}
?>
<?php
include 'config.php';
$doctorname = isset($_REQUEST['doctorname']);
$patientname = isset($_REQUEST['patientname']);
$appointmentdate =isset($_REQUEST['appointmentdate']);

if(empty($doctorname) && empty($patientname))
{
$query1 ="select * from patientappointment where appointmentdate like '%$appointmentdate%' ";
}
elseif(empty($appointmentdate) && empty($patientname))
{
	$query1 ="select * from patientappointment where doctorname like '%$doctorname%'";
}
elseif(empty($doctorname) && empty($appointmentdate))
{
	$query1 ="select * from patientappointment where patientname like '%$patientname%'";
}

elseif(empty($doctorname) && empty($appointmentdate) && empty($patientname))
{
	$query1 ="select * from patientappointment where clinicname='$clinicname'";
}

?>

<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<script type="text/javascript">
$().ready(function() {
	
	$("#doctorname").autocomplete("autodoctor", {
		width:240,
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
	
	$("#patientname").autocomplete("autopatientname", {
		width:240,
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

<?php include('menu.php');?>

<div id="centercontent">

<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home</a> >> <a href="mainappt" style="text-decoration:none;color:#000">Appointments</a> >> Search Your Appointments</div><div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>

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
<div align="right"><a href="generateappsearch" style="text-decoration:none"><img src="images/printButton.gif" /></a></div>
<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0">
   <tr class="headtr">
     <td width="20%" class="heading">&nbsp;Patient Name</td>
    <td width="15%" class="heading">&nbsp;Treatment Name</td>
	<td width="20%" class="heading">&nbsp;Doctor Name</td>
	<td width="10%" class="heading">&nbsp;Appt Date</td>
	<td width="15%" class="heading">&nbsp;Sepecification</td>
	<td width="5%" class="heading">&nbsp;Time</td>
    <td width="10%" class="heading">&nbsp;Mobile No</td>
	<td width="5%" class="heading">&nbsp;Manage</td>
	
      </tr>
	  <table width="100%" border="0"   align="center" cellpadding="0" cellspacing="0" style="border-left:1px solid #dddddd;border-right:1px solid #dddddd">
  <?php
  include 'config.php';
   if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
	 $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());
	  $tbl_name="patientappointment";    
     $targetpage = "appointment_search.php"; 
	 include("newapppagefunction.php");
    $check=mysqli_num_rows($result);
						if($check==0)
						{
						$Msg="<font color='#CC3300'>No Records Found!</font>";
		                 }else{						
  while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))
  {
  $patientid=$fet['patientid'];
  $appid=$fet['appid'];
  $patientname=$fet['patientname'];
  $treatmentname=$fet['treatmentname'];
  $doctorname=$fet['doctorname'];
  $customerspecification=$fet['customerspecification'];
  $time=$fet['time'];
  $mobileno=$fet['mobileno'];
   $appointmentdate=$fet['appointmentdate'];
	   
  echo "<tr class='headinnertr'>
										   <td class='headinnerpad' width='20%'>$patientname</td>
										    <td class='headinnerpad' width='15%'>$treatmentname</td>
											 <td class='headinnerpad' width='20%'>$doctorname</td>
											 <td class='headinnerpad' width='10%'>$appointmentdate</td>
											  <td class='headinnerpad' width='15%'>$customerspecification</td>
											  <td class='headinnerpad' width='5%'>$time</td>
											   <td class='headinnerpad' width='10%'>$mobileno</td>
											 
											 <td class='headinnerpad' width='5%'><a href=\"appointment_search?action=submit&patientname=$patientname&appid=$appid\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\">
					<img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>										
										 						 	
										
								</tr>";
								}
					}?>
								
				
 
</table>
<center> <? if($Msg!='') echo $Msg; ?></center></form>
 <?=$pagination ?>

   
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</table>
</div>


<? include('footer.php');?>
