<?php
session_start();
if (empty($_SESSION['username'])) echo "<script>window.location.href='index'</script>";
if (empty($_SESSION['clinicname'])) echo "<script>window.location.href='index'</script>";

error_reporting(1);

$clinicname = $_SESSION['clinicname'];

include ("config.php");
include ("header.php");

if (isset($_GET['action']) == "delete")
{
    $did = $_GET['patientid'];
    $sql = "delete from patient_registeration where patientid='$did'";
    $exqquery = mysqli_query($dbcnx, $sql) or die("delete error" . mysqli_error());
    $sql = "delete from patient_profile where patientid='$did'";
    $exqquery = mysqli_query($dbcnx, $sql) or die("delete error" . mysqli_error());
    $sql = "delete from patient_home where patientid='$did'";
    $exqquery = mysqli_query($dbcnx, $sql) or die("delete error" . mysqli_error());
    $sql = "delete from clinicalfinding where patientid='$did'";
    $exqquery = mysqli_query($dbcnx, $sql) or die("delete error" . mysqli_error());
    $sql = "delete from treatmentplan where patientid='$did'";
    $exqquery = mysqli_query($dbcnx, $sql) or die("delete error" . mysqli_error());
    $sql = "delete from treatmentdone where patientid='$did'";
    $exqquery = mysqli_query($dbcnx, $sql) or die("delete error" . mysqli_error());
    $sql = "delete from prescription where patientid='$did'";
    $exqquery = mysqli_query($dbcnx, $sql) or die("delete error" . mysqli_error());
    $sql = "delete from payments where patientid='$did'";
    $exqquery = mysqli_query($dbcnx, $sql) or die("delete error" . mysqli_error());
    $sql = "delete from patient_laborder where patientid='$did'";
    $exqquery = mysqli_query($dbcnx, $sql) or die("delete error" . mysqli_error());
    $sql = "delete from image where patientid='$did'";
    $exqquery = mysqli_query($dbcnx, $sql) or die("delete error" . mysqli_error());
    $sql = "delete from prepost_upload where patientid='$did'";
    $exqquery = mysqli_query($dbcnx, $sql) or die("delete error" . mysqli_error());
    $sql = "delete from patientappointment where patientid='$did'";
    $exqquery = mysqli_query($dbcnx, $sql) or die("delete error" . mysqli_error());
}

if ($exqquery)
{
    echo '<script type="text/javascript">';
    echo 'alert("record successfully deleted")';
    echo '</script>';
    echo "<script>window.location.href='pat_search'</script>";
}
?>

<?php
	$patientid = $_REQUEST['patientid'];
	$sdate = $_REQUEST['sdate'];
	$svar = $sdate;
	$sdate = str_replace('/', '-', $svar);
	$sdate = date('Y-m-d', strtotime($sdate));
	$edate = $_REQUEST['edate'];
	$evar = $edate;
	$edate = str_replace('/', '-', $evar);
	$edate = date('Y-m-d', strtotime($edate));
	$patientname = $_REQUEST['patientname'];
	$mobile = $_REQUEST['mobile'];
	$currentMonth = date("Y-m");

	$clinicname = $_SESSION['clinicname'];
	//echo $clinicname;
	$currentdate = date("Y-m-d");
	$query1 = "select *  from patientappointment  where appointmentdate = '$currentdate' order by appointmentdate desc ";
	if (isset($patientid))
	{

		if ($patientid != '') $condn = " and patientid ='$patientid '";
		if ($patientname != '') $condn .= " and patientname ='$patientname '";
		if ($mobile != '') $condn .= "  and mobileno ='$mobile '";
		$query1 = " SELECT * FROM patient_registeration where 1=1 $condn order by createddate ";
		if (empty($mobile) && empty($patientname) && empty($sdate) && empty($edate) ){

    }
		
	}

if(empty($patientid) && empty($name))
{
$query1 ="select patientid,patientname,clinicname,address,mobileno,createddate from patient_registeration where createddate BETWEEN '$sdate' AND '$edate' and mobileno like '%$mobile%' and clinicname='$clinicname' order by patientid desc ";
}
elseif(empty($mobile) && empty($name))
{
	$query1 ="select patientid,patientname,clinicname,address,mobileno,createddate from patient_registeration where createddate BETWEEN '$sdate' AND '$edate' and patientid = '$patientid' and clinicname='$clinicname' order by patientid desc limit 0,20";
}
elseif(empty($patientid) && empty($mobile))
{
$query1 ="select patientid,patientname,clinicname,address,mobileno,createddate from patient_registeration where  createddate BETWEEN '$sdate' AND '$edate' and patientname like '%$name%' and clinicname='$clinicname' order by patientid desc limit 0,20";
}
elseif(($sdate !='') && ($edate !=''))
{
$query1 ="select patientid,patientname,clinicname,address,mobileno,createddate from patient_registeration where  createddate BETWEEN '$sdate' AND '$edate' and clinicname='$clinicname' order by patientid desc ";
echo "select patientid,patientname,clinicname,address,mobileno,createddate from patient_registeration where  createddate BETWEEN '$sdate' AND '$edate' and clinicname='$clinicname' order by patientid desc ";
}
else
{
$query1 ="select patientid,patientname,clinicname,address,mobileno,createddate from patient_registeration where createddate BETWEEN '$sdate' AND '$edate' and clinicname='$clinicname' order by patientid desc limit 0,20";
echo "select patientid,patientname,clinicname,address,mobileno,createddate from patient_registeration where createddate BETWEEN '$sdate' AND '$edate' and clinicname='$clinicname' order by patientid desc limit 0,20";
}

?>

<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />

	<link rel="stylesheet" href="css/reveal.css">	
	  	
		<!-- Attach necessary scripts -->
		<!-- <script type="text/javascript" src="jquery-1.4.4.min.js"></script> -->
		
		
<script type="text/javascript">

$().ready(function() {
	 $('#Patient').addClass('active');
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

<?php include ('menu.php'); ?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home</a> >> <a href="pat_index" style="text-decoration:none;color:#000">Patient Index</a> >> Patient Search</div><div class="gobackbutton"><a href="main" style="text-decoration:none" ><img src="images/homeicon.png" height="25" width="25" />&nbsp;<a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
  <form name="cms" action="" onClick="delete()" onsubmit="return validate()">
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
    <td >
	
	<table width="100%" border="0" align="center">
 
  <tr>
    <td width="16%" height="40" align="right"><input style="width:140px;" type="text" name="patientid"  placeholder="Patient Id"/></td>
	<td width="14%"><input type="text" name="patientname"  id="patientname" style="width:140px;" placeholder="Patient Name"/></td>
	<td width="3%"><input type="hidden" name="courseval1"   value="courseval1" /></td>
    <td width="13%"><input type="text" name="mobile" style="width:140px;" placeholder="Mobile No" /></td>
     <td width="13%"><input class="tcal" type="text" style="width:140px;" name="sdate" placeholder="Date" /></td>
      <td width="15%"><input class="tcal" type="text" style="width:140px;" name="edate" placeholder="Date" /></td>
    <td width="26%"><input type="submit" value="Search" name="search" /></td>
  </tr>
</table></td>
    </tr>
  
</table>
</div>

Total Patients:<strong><?php
$currentdate = date("Y-m-d");

$sql = mysqli_query($dbcnx, "select *  from patientappointment  where appointmentdate = '$currentdate' order by appointmentdate desc ") or die("select error" . mysqli_error());
echo $res = mysqli_num_rows($sql); ?></strong>

<br />

<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
 <tr class="headtr">
   <td width="7%">&nbsp;Patient ID</td>
   <td width="11%">&nbsp;Date</td>
    <td width="13%">&nbsp;Patient Name</td>
    <td width="9%">&nbsp;Treatment</td>
    <td width="13%">&nbsp;Mobile No</td>
    <td width="13%">&nbsp;Doctor Name</td>
    <td width="10%">&nbsp;Doctor Mess</td>
    <td width="12%">&nbsp;Reminder Mess</td>
    
    <td width="12%">&nbsp;Delete</td>

	  </tr>
  </table>
 
  <table width='100%' border='0'  align='center' cellpadding='0' cellspacing='0' style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>

  <?php
$currentdate = date("Y-m-d");
$sql = mysqli_query($dbcnx, "select *  from patientappointment  where appointmentdate = '$currentdate' order by appointmentdate desc ") or die("select error" . mysqli_error());


if (isset($_POST['name'])) $names = explode(" ", $_POST['name']);
$clinicname = $_SESSION['clinicname'];
//echo $clinicname;
$result = mysqli_query($dbcnx, $query1) or die("Select error" . mysqli_error());
/*	if(!isset($_REQUEST['search']))
	{
	 $tbl_name="patient_registeration";    
     $targetpage = "pat_search"; 
	$sql = "SELECT patientid,patientname,clinicname,address,mobileno FROM  $tbl_name where clinicname='$clinicname'  order by patientid desc LIMIT $start, $limit";
    $result = mysqli_query($dbcnx, $query1);
	
	 include("pagefunction.php");
	}*/
$check = mysqli_num_rows($result);


if ($check == 0)
{
    $Msg = "<font color='#CC3300'>No Records Found!</font>";

}
else
{
    while ($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))
    {

        $patientid = $fet['patientid'];
        $cdate = $fet['createddate'];
        $patientname = $fet['patientname'];
        $date = $fet['appointmentdate'];
        $month = $fet['month'];
        $year = $fet['year'];
        $age = $fet['age'];
        $gender = $fet['gender'];
        $email = $fet['email'];
        $doctorname = $fet['doctorname'];
        $treatment = $fet['treatmentname'];
        $mobileno = $fet['mobileno'];
        $_SESSION['patientid'] = $patientid;
    

?>

<?php echo "<tr class='headinnertr' onclick=window.location='patient_clinical_old?patientid=$patientid'  style='cursor:pointer';>
										<td class='headinnerpad' width='8%'>$patientid</td>
										<td class='headinnerpad' width='12%'>$date</td>
										   <td class='headinnerpad' width='14%'>$patientname</td>
										    <td class='headinnerpad' width='10%'>$treatment</td>
											<td class='headinnerpad' width='12%'>$mobileno</td>
											 <td class='headinnerpad' width='10%'>$doctorname</td>
											 <td width='13%'>&nbsp;<a href=\"dmsg?patientid=$patientid\"><input type='button' value='Message'  /></a></td>
                                             <td width='13'>&nbsp;<a href=\"pmsg?patientid=$patientid\"><input type='button' value='Message'  /></a></td>
											 
											 <td class='headinnerpad' width='10%'><a href=\"pat_search?action=delete&patientid=$patientid\" onClick=\"if( confirm('Do You Want To Delete Total Information OF This Patient?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></td>
																														 
											 
								</tr>";

    }
} //echo $fet = mysql_num_rows($result);
 ?>

</table><center> <?php if ($Msg != '') echo $Msg; ?></center> 
</form>

<?=$pagination
?> 


  
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>

</div>

<script type="text/javascript">
function validate()
{
var a=document.cms.id.value;
var b=document.cms.name.value;
var c=document.cms.mobile.value;

if(a=="" && b=="" && c=="")
{
alert("Please Enter Any One Field For Your Search");
return false;
}
return true;
}
</script>	

<!-- <?php include ('footer.php'); ?> -->
	
