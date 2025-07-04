<?php

session_start(); 

if(empty($_SESSION['username']))
	echo"<script>window.location.href='index'</script>";

if(empty($_SESSION['clinicname']))
	echo"<script>window.location.href='index'</script>";

error_reporting(1);

$clinicname=$_SESSION['clinicname'];

include 'config.php';

include('header.php');


?>

<?php

$patientid=$_REQUEST['patientid'];

$sdate=date('Y-m-d',strtotime("-3 months"));

$edate=date('Y-m-d',strtotime("-6 months"));


$query1 = "SELECT * FROM patient_registeration where  createddate  BETWEEN '$edate' AND '$sdate' and clinicname = '$clinicname'  order by createddate desc ";
$query1=mysqli_query($dbcnx, $query1);


?>

<script type='text/javascript' src='js/jquery.autocomplete.js'></script>

<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />



	<link rel="stylesheet" href="css/reveal.css">	

	  	

		<!-- Attach necessary scripts -->

		<!-- <script type="text/javascript" src="jquery-1.4.4.min.js"></script> -->

		

		

<script type="text/javascript">



$().ready(function() {

	 $('#Main').addClass('active');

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

<?php include('menu.php');?>



<div id="centercontent">

<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home</a> >> Review Calls</div><a href="reviewcallsprint" style="text-decoration:none" target="_blank"><img src='images/printer.png' height='25' width='25' /></a>&nbsp;&nbsp;<div class="gobackbutton"><a href="main" style="text-decoration:none" ><img src="images/homeicon.png" height="25" width="25" />&nbsp;<a style="float:right;" href="javascript:history.go(-1)">

          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>

<table width="100%" border="0" cellpadding="0" cellspacing="0">

  <tr>

   

    <td width="73%" class="righttoplarge">&nbsp;</td>

  </tr>

  <tr>

   

   <td align="left" valign="top" class="rightmidlarge">

  <form name="cms" action="" onClick="delete()" onsubmit="return validate()">





Total Patients:<strong><?php $sql=mysqli_query($dbcnx, "select *  from patient_registeration where  createddate  BETWEEN '$edate' AND '$sdate' and clinicname = '$clinicname'  order by patientid desc " ) or die("select error".mysqli_error());

echo $res=mysqli_num_rows($sql);?></strong></div>



<br />



<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">

 <tr class="headtr">

   <td width="10%">&nbsp;Patient ID</td>

   <td width="10%">&nbsp;Date</td>

    <td width="20%">&nbsp;Patient Name</td>
	
	<td width="10%">&nbsp;Occupation</td>

    <td width="40%">&nbsp;Address</td>

    <td width="10%">&nbsp;Mobile No</td>


	  </tr>

  </table>

 

  <table width='100%' border='0'  align='center' cellpadding='0' cellspacing='0' style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>

  <?php

include 'config.php';

if(isset($_POST['name']))

    $names = explode(" ", $_POST['name']);

	$clinicname=$_SESSION['clinicname'];

	$patientid=$_REQUEST['patientid'];

	$sdate=date('Y-m-d',strtotime("-3 months"));

	$edate=date('Y-m-d',strtotime("-6 months"));                 //#$// Need to fix


	$query1 = "SELECT * FROM patient_registeration where  createddate  BETWEEN '$edate' AND '$sdate' and clinicname = '$clinicname'  order by createddate desc ";


	 $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());

	 $check=mysqli_num_rows($result);

	       

  if($check==0)

						{

						$Msg="<font color='#CC3300'>No Records Found!</font>";

		              

		                 }else{	

  while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))

  {

   

  

	  $patientid=$fet['patientid'];

	  $cdate=$fet['createddate'];

	  $patientname=$fet['patientname'];

	  $date=$fet['date'];

	  $month=$fet['month'];

	  $year=$fet['year'];

	  $age=$fet['age'];

	  $gender=$fet['gender'];

	  $email=$fet['email'];

	  $createddate=date('d-m-Y',strtotime($fet['createddate']));
	  
	  $occupation=$fet['occupation'];

	  $address=$fet['address'];

	  $mobileno=$fet['mobileno'];

	  $_SESSION['patientid']=$patientid;

  

  ?>

<tr class='headinnertr' onclick=window.location='patient_clinical_old?patientid=<?php echo $patientid;?>'  style='cursor:pointer';>

<td class='headinnerpad' width='10%'><?php echo $patientid;?></td>

<td class='headinnerpad'><?php echo $createddate;?></td>

   <td class='headinnerpad' width='20%'><?php echo $patientname;?></td>
   
	<td class='headinnerpad' width='10%'><?php echo $occupation;?></td>

	<td class='headinnerpad' width='40%'><?php echo $address;?></td>

	 <td class='headinnerpad' width='10%'><?php echo $mobileno;?></td>

</tr>





<?php }} ?>


</table><center> <? if($Msg!='') echo $Msg; ?></center> 

</form>



<?=$pagination ?> 





  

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
		
<!-- <?php include('footer.php');?>    //#$// Need to fix -->					


