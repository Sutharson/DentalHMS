<?php
	session_start();

	if (empty($_SESSION['username']))
	echo "<script>window.location.href='index'</script>";

	if (empty($_SESSION['clinicname']))
	echo "<script>window.location.href='index'</script>";

	error_reporting(1);

	$clinicname = $_SESSION['clinicname'];

	include('config.php');
	include("header.php");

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
	$occupation = $_REQUEST['occupation'];
	$currentMonth = date("Y-m");
	$clinicname = $_SESSION['clinicname'];
	//echo $clinicname;
	$query1 = "SELECT * FROM patient_registeration where clinicname = '$clinicname' order by patientid desc  ";

	if (isset($patientid))
	{

		if ($sdate != '' && $edate != '')
		$query1 = "SELECT * FROM patient_registeration where  createddate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname'  order by createddate desc ";

		if ($occupation != '')
		$query1 = "SELECT * FROM patient_registeration where occupation like  '%$occupation' order by createddate  ";

		if ($patientid != '')
		$query1 = "SELECT * FROM patient_registeration where patientid='$patientid' order by createddate  ";

		if ($patientname != '')
		$query1 = "SELECT * FROM patient_registeration where patientname like '%$patientname' order by createddate  ";

		if ($mobile != '')
		$query1 = "SELECT * FROM patient_registeration where mobileno like '%$mobile' order by createddate  ";

}

?>


<?php
	if (isset($_GET['action']) && ($_GET['action'] == "update"))
	{

		$pid = $_GET['patientid'];
		$sql = mysqli_query($dbcnx, "select status from patient_registeration where patientid='$pid '") or die("select error" . mysqli_error());
		$result = mysql_fetch_array($sql, MYSQLI_ASSOC);
		$result1 = $result['status'];

		if ($result1 == 'Active')
		{
			$delsql = "update patient_registeration  set status='Inactive' where patientid='$pid '";
			$delquery = mysqli_query($dbcnx, $delsql) or die("Patient Information Update Error" . mysqli_error());
    	}
    	else
    	{
			$delsql = "update patient_registeration set status='Active'  where patientid='$pid '";
			$delquery = mysqli_query($dbcnx, $delsql) or die("Patient  Information Update Error" . mysqli_error());
    	}

	}

	if ($delquery)
	{

		echo '<script type="text/javascript">';
		echo 'alert("record successfully Updated")';
		echo '</script>';
		echo "<script>window.location.href='pat_search'</script>";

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
	
	$("#occupation").autocomplete("autooccupation", {

		width:240,

		matchContains: true,

		mustMatch: true,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#occupation").result(function(event, data, formatted) {

		$("#course_val2").val(data[1]);

	});

});



</script>





<?php include ('menu.php'); ?>



<div id="centercontent">

<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home</a> >> <a href="pat_index" style="text-decoration:none;color:#000">Patient Index</a> >> Patient Search</div><div class="gobackbutton"><a href="main" style="text-decoration:none" ><img src="images/homeicon.png" height="25" width="25" />&nbsp;<a style="float:right" href="javascript:history.go(-1);">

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

    <td width="6%" height="40" align="right"><input style="width:60px;" type="text" name="patientid"  id="patientid"  placeholder="Patient Id"/></td>
	
	<td width="14%"><input style="width:140px;" type="text" name="patientname"  id="patientname"  placeholder="Patient Name"/></td>
	
	<td width="13%"><input type="text" name="mobile" style="width:140px;" placeholder="Mobile No" /></td>

	<td width="14%"><input type="text" name="occupation" id="occupation"  style="width:140px;" placeholder="Occupation"/></td>

	<td width="3%"><input type="hidden" name="courseval1"   value="courseval1" /></td>

     <td width="13%"><input class="tcal" type="text" style="width:140px;" name="sdate" placeholder="Date" /></td>

      <td width="15%"><input class="tcal" type="text" style="width:140px;" name="edate" placeholder="Date" /></td>

    <td width="26%"><input type="submit" value="Search" name="search" /></td>

  </tr>

</table></td>

    </tr>

  

</table>

</div>



Total Patients:<strong><?php $sql = mysqli_query($dbcnx, "select *  from patient_registeration  where clinicname='$clinicname' order by Patientid desc ") or die("select error" . mysqli_error());

echo $res = mysqli_num_rows($sql); ?></strong>



<br />



<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">

 <tr class="headtr">

<td width="10%">Patient ID</td>
   
   <td width="10%">Date</td>

      <td width="25%">Patient Name</td>
	
	<td width="20%">Occupation</td>

 
    <td width="15%">Mobno</td>
	
	  <td width="10%">Status</td>

    <td width="10%">Delete</td>
	

	  </tr>

  </table>

 

  <table width='100%' border='0'  align='center' cellpadding='0' cellspacing='0' style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>

  

  

<?php

	include 'config.php';

	if (isset($_POST['name']))
	$names = explode(" ", $_POST['name']);
	$clinicname = $_SESSION['clinicname'];
	$result = mysqli_query($dbcnx, $query1) or die("Select error" . mysqli_error());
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
			$date = $fet['date'];
			$month = $fet['month'];
			$year = $fet['year'];
			$age = $fet['age'];
			$gender = $fet['gender'];
			$email = $fet['email'];
			$status = $fet['status'];
			$createddate = date('d-m-y', strtotime($fet['createddate']));
			$occupation = $fet['occupation'];
			$address = $fet['address'];
			$mobileno = $fet['mobileno'];
			$_SESSION['patientid'] = $patientid;

	?>


	<?php echo "<tr class='headinnertr'  style='cursor:pointer';>
			<td class='headinnerpad'onclick=window.location='patient_clinical_old?patientid=$patientid'   width='10%'>$patientid</td>
			<td class='headinnerpad' onclick=window.location='patient_clinical_old?patientid=$patientid'  width='10%'>$createddate</td>
			<td class='headinnerpad' onclick=window.location='patient_clinical_old?patientid=$patientid'   width='25%'>$patientname</td>
			<td class='headinnerpad 'onclick=window.location='patient_clinical_old?patientid=$patientid'   width='20%'>$occupation</td>
			<td class='headinnerpad' onclick=window.location='patient_clinical_old?patientid=$patientid'  width='15%'>$mobileno</td>
			<td class='headinnerpad' width='10%'><a href='pat_search?action=update&patientid=$patientid'>$status</a></td>
			<td class='headinnerpad' width='10%'><a href='rmpatient?action=delete&patientid=$patientid'><img src='images/icon/1355122016_delete.png' height='18' width='18'></td>																				 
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



<?php include ('footer.php'); ?>
