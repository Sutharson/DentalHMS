<?php

session_start(); 

if(empty($_SESSION['username']))

echo"<script>window.location.href='index'</script>";

if(empty($_SESSION['clinicname']))

echo"<script>window.location.href='index'</script>";

error_reporting(0);

$clinicname=$_SESSION['clinicname'];

include 'config.php';

include('header.php');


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


$().ready(function() {

	

	$("#doctorname").autocomplete("autodoctor", {

		width:150,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});
	$("#doctorname").result(function(event, data, formatted) {

		$("#course_val5").val(data[1]);

	});

	});



</script>
<?php include('menu.php');?>

<div id="centercontent">

<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home</a> >> <a href="pat_index" style="text-decoration:none;color:#000">Reports</a> >> Clinic and Doctor Reports</div><div class="gobackbutton"><a href="main" style="text-decoration:none" ><img src="images/homeicon.png" height="25" width="25" />&nbsp;<a style="float:right;" href="javascript:history.go(-1);">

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

    <td width="62%" align="left" valign="top"><div class="searchbgsmall">

      <table width="100%" border="0" cellspacing="0" cellpadding="0">

        <tr>

          <td class="bord-txt">Search By  </td>

          <td><img src="images/search.png" width="18" height="18" /></td>

          </tr>

      </table>

      </div></td>

    <td width="38%">&nbsp;</td>

    <td width="0%">&nbsp;</td>

    <td width="0%">&nbsp;</td>

  </tr>
  <tr>

  <td >
	<table width="146%" border="0" align="center">
  <tr>

   <!-- <td width="16%" height="40" align="right"><input style="width:140px;" type="text" name="patientid"  placeholder="Patient Id"/></td>

	<td width="14%"><input type="text" name="patientname"  id="patientname" style="width:140px;" placeholder="Patient Name"/></td>-->

	
	 <td width="20%">&nbsp;</td>
	 
     <td width="26%"><input class="tcal" type="text" style="width:140px;" name="sdate" placeholder="From Date" /></td>
	 
	 <td width="3%">&nbsp;</td>

      <td width="26%"><input class="tcal" type="text" style="width:140px;" name="edate" placeholder="End Date" /></td>

    <td width="8%"><input type="submit" value="Search" name="search" /></td>

  </tr>

</table></td>

    </tr>
</table>

</div>

<br />

<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">

 <tr class="headtr">

   <td width="17%">&nbsp;Patient Name</td>

   <td width="11%">&nbsp;Date</td>

    <td width="16%">&nbsp;Doctor Name</td>

    <td width="22%">&nbsp;Treatment </td>

    <td width="12%">&nbsp;Amt</td>

    <td width="22%">&nbsp;Mode</td>
	</tr>

   </table>

  <table width='100%' border='0'  align='center' cellpadding='0' cellspacing='0' style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>

<?php

include 'config.php';

$clinicname=$_SESSION['clinicname'];

$sdate=$_REQUEST['sdate'];

$svar = $sdate;

$sdate = str_replace('/', '-', $svar);

$sdate = date('Y-m-d', strtotime($sdate));

$edate=$_REQUEST['edate'];

$evar = $edate;

$edate = str_replace('/', '-', $evar);

$edate =date('Y-m-d', strtotime($edate));

$patientname =$_REQUEST['patientname'];

$mobile=$_REQUEST['mobile'];

$currentMonth=date("Y-m");



$clinicname =$_SESSION['clinicname'];

if ($sdate != '' && $edate != '' )

{

$query1 = mysqli_query($dbcnx,"SELECT * FROM payments where   paymentdate  BETWEEN '$sdate' AND '$edate'  order by paymentdate desc ") or die("select error".mysqli_error());

 //$cons = mysqli_query($dbcnx,"select sum(paid) as addtion from payments where paymentdate between '$sdate' and '$edate' ") or die("delete error".mysqli_error());

 }


	 $check=mysqli_num_rows($query1);

	       

  if($check==0)

	{

		 $Msg="<font color='#CC3300'>No Records Found!</font>";

    }else{	

       while($fet = mysqli_fetch_array(MYSQLI_ASSOC,$query1))

   {

	  $patientid=$fet['patientid'];

	  $paymentdate=date('d-m-Y',strtotime($fet['paymentdate']));

	  $patientname=$fet['patientname'];

	  $doctorname=$fet['doctorname'];

	  $treatmentname=$fet['treatmentname'];

	  $amt=$fet['paid'];

	  $year=$fet['year'];

	  $age=$fet['age'];

	  $gender=$fet['gender'];

	  $email=$fet['email'];

	  $createddate=$fet['createddate'];

	  $paymentmode=$fet['paymentmode'];

	  $mobileno=$fet['mobileno'];

	  $_SESSION['patientid']=$patientid;

  ?>
	<?php  echo "<tr class='headinnertr' onclick=window.location='patient_clinical_old?patientid=$patientid' style='cursor:pointer';>

										<td class='headinnerpad' width='16%'>$patientname</td>

										<td class='headinnerpad' width='10%'>$paymentdate</td>

										   <td class='headinnerpad' width='15%'>$doctorname</td>

										    <td class='headinnerpad' width='20%'>$treatmentname</td>

											 <td class='headinnerpad' width='10%'>$amt</td>

											 <td class='headinnerpad' width='20%'>$paymentmode</td>

								</tr>";
	}} ?>


</table>

<center> <?php if($Msg!='') echo $Msg; ?></center> 

</form>

<?php=$pagination ?> 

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



<?php include('footer.php');?>

