<?php

	session_start(); 

	if(empty($_SESSION['username']))
	echo"<script>window.location.href='index'</script>";

	if(empty($_SESSION['clinicname']))
	echo"<script>window.location.href='index'</script>";

	error_reporting(1);

	date_default_timezone_set("Asia/Calcutta");

	$clinicname=$_SESSION['clinicname'];

	include 'config.php';
	include('header.php');

	$patientid=$_REQUEST['patientid'];

	$sdate=date('Y-m-d',strtotime($_REQUEST['sdate']));

	$edate=date('Y-m-d',strtotime($_REQUEST['edate']));

	$patientname =$_REQUEST['patientname'];

	$docname=$_REQUEST['docname'];

	$currentMonth=date("Y-m");

	$clinicname =$_SESSION['clinicname'];

?>

<script type='text/javascript' src='js/jquery.autocomplete.js'></script>

<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />

<link rel="stylesheet" href="css/reveal.css">	

<!-- Attach necessary scripts -->

<!-- <script type="text/javascript" src="jquery-1.4.4.min.js"></script> -->		

<script type="text/javascript">

	$().ready(function() {

		$('#Patient').addClass('active');

		$("#docname").autocomplete("autodoctorname", {

				width:240,

				matchContains: true,

				mustMatch: true,
				selectFirst: false

		});

		$("#docname").result(function(event, data, formatted) {

			$("#course_val1").val(data[1]);

		});

	});
</script>

<?php include('menu.php');?>

<div id="centercontent">

	<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home</a> >> <a href="pat_index" style="text-decoration:none;color:#000"> Patient Index</a> >> Dr Report</div><div class="gobackbutton"><a href="main" style="text-decoration:none" ><img src="images/homeicon.png" height="25" width="25" />&nbsp;<a style="float:right;" href="javascript:history.go(-1);">

   	 	<img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>

			<table width="100%" border="0" cellpadding="0" cellspacing="0">

  				<tr>

    				<td width="73%" class="righttoplarge">&nbsp;</td>

 				 </tr>

  				<tr>   

  					 <td align="left" valign="top" class="rightmidlarge">

  						<form name="cms" action="" onClick="delete()" onsubmit="return validate()">

							<div class="searchbg"><table width="88%" border="0" cellspacing="0" cellpadding="0">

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

	

	<table width="100%" border="0">

  <tr>

   


<td width="30%"> 

<?php

	$doc = mysqli_query($dbcnx, "SELECT distinct doctorname FROM doctorinfo where clinicname = '$clinicname' order by doctorid desc ")  or die("select error".mysqli_error());

?>

<select name="docname" style="height:28px;margin-left:200px;">

<option value=""> --Doctor Name-- </option>

 <?php

while($docname = mysqli_fetch_array($doc, MYSQLI_ASSOC))

	{

	$dname = $docname['doctorname']; 

	?>

<option value="<?php echo $dname; ?>">  <?php echo $dname; ?> </option>

<?php } ?>

</select>



</td>



	<td width="3%"></td>

    

     <td width="25%"><input class="tcal" type="text" style="width:140px;" name="sdate" placeholder="Date" required = 'required'/></td>

      <td width="25%"><input class="tcal" type="text" style="width:140px;" name="edate" placeholder="Date" required = 'required' /></td>

    <td width="25%"><input type="submit" value="Search" name="search" /></td>

  </tr>

</table>

</td>

    </tr>

  

</table>

</div>

<table width='100%' border='0'  align='center' cellpadding='0' cellspacing='0' style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
  
  
<?php 
include 'config.php';
$doctorname=$_GET['docname'];
$clinicname=$_SESSION['clinicname'];

$sdate=date('Y-m-d',strtotime($_GET['sdate']));
$edate=date('Y-m-d',strtotime($_GET['edate']));

$query = mysqli_query($dbcnx, "select sum(paid) as colamount from payments where paymentdate BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname' and doctorname = '$doctorname'") or die("select error".mysqli_error());
$collamount=mysqli_fetch_array($query, MYSQLI_ASSOC);
$colamountdata=$collamount['colamount'];

$check=mysqli_num_rows($query);


$query1=mysqli_query($dbcnx, "SELECT distinct patientid FROM patient_registeration where  createddate  BETWEEN '$sdate' AND '$edate' and clinicname = '$clinicname' and doctorname='$doctorname'") or die("select error".mysqli_erorr());

$newpat=mysqli_num_rows($query1);

$totq= mysqli_query($dbcnx, "SELECT distinct patientid FROM payments where paymentdate between '$sdate' AND '$edate'  and clinicname = '$clinicname' and doctorname = '$doctorname'"); 

$totpat = mysqli_num_rows($totq); 

$oldpat=$totpat - $newpat;

//OPG
$opgq= mysqli_query($dbcnx, "SELECT distinct patientid FROM payments where paymentdate between '$sdate' AND '$edate'  and clinicname = '$clinicname' and treatmentname='OPG' and doctorname = '$doctorname'"); 

$opgpat = mysqli_num_rows($opgq); 


$opga=mysqli_query($dbcnx, "SELECT sum(paid) as opgam FROM payments where paymentdate between '$sdate' AND '$edate'  and clinicname = '$clinicname' and treatmentname='OPG' and doctorname = '$doctorname'");

$opgamount=mysqli_fetch_array($opga, MYSQLI_ASSOC);

$opgamountdata=$opgamount['opgam'];

//Scalling
$fmopq= mysqli_query($dbcnx,"SELECT distinct patientid FROM payments where paymentdate between '$sdate' AND '$edate'  and clinicname = '$clinicname' and treatmentname='Scaling' and doctorname = '$doctorname'"); 

$fmoppat = mysqli_num_rows($fmopq); 

$fmopa=mysqli_query($dbcnx, "SELECT sum(paid) as fmopam FROM payments where paymentdate between '$sdate' AND '$edate'  and clinicname = '$clinicname' and treatmentname='Scaling' and doctorname = '$doctorname'");

$fmopamount=mysqli_fetch_array($fmopa);

$fmopamountdata=$fmopamount['fmopam'];


//Consultation

$consq= mysqli_query($dbcnx, "SELECT distinct patientid FROM payments where paymentdate between '$sdate' AND '$edate'  and clinicname = '$clinicname' and treatmentname='Consultation' and doctorname = '$doctorname'"); 

$conspat = mysqli_num_rows($consq);

$consa=mysqli_query($dbcnx, "SELECT sum(paid) as consam FROM payments where paymentdate between '$sdate' AND '$edate'  and clinicname = '$clinicname' and treatmentname='Consultation' and doctorname = '$doctorname'");

$consamount=mysqli_fetch_array($consa, MYSQLI_ASSOC);

$consamountdata=$consamount['consam'];


//RCT


$rctq= mysqli_query($dbcnx, "SELECT distinct patientid FROM payments where paymentdate between '$sdate' AND '$edate'  and clinicname = '$clinicname' and treatmentname='RCT' and doctorname = '$doctorname'"); 

$rctpat = mysqli_num_rows($rctq);

$rcta=mysqli_query($dbcnx, "SELECT sum(paid) as rctam FROM payments where paymentdate between '$sdate' AND '$edate'  and clinicname = '$clinicname' and treatmentname='RCT' and doctorname = '$doctorname'");

$rctamount=mysqli_fetch_array($rcta, MYSQLI_ASSOC);

$rctamountdata=$rctamount['rctam'];



//IOPA


$iopaq= mysqli_query($dbcnx, "SELECT distinct patientid FROM payments where paymentdate between '$sdate' AND '$edate'  and clinicname = '$clinicname' and treatmentname='IOPA' and doctorname = '$doctorname'"); 

$iopapat = mysqli_num_rows($iopaq);

$iopaa=mysqli_query($dbcnx, "SELECT sum(paid) as iopaam FROM payments where paymentdate between '$sdate' AND '$edate'  and clinicname = '$clinicname' and treatmentname='IOPA' and doctorname = '$doctorname'");

$iopaamount=mysqli_fetch_array($iopaa, MYSQLI_ASSOC);

$iopaamountdata=$iopaamount['iopaam'];


//Filling


$fillq= mysqli_query($dbcnx, "SELECT distinct patientid FROM payments where paymentdate between '$sdate' AND '$edate'  and clinicname = '$clinicname' and treatmentname='Filling' and doctorname = '$doctorname'"); 

$fillpat = mysqli_num_rows($fillq);

$filla=mysqli_query($dbcnx, "SELECT sum(paid) as fillam FROM payments where paymentdate between '$sdate' AND '$edate'  and clinicname = '$clinicname' and treatmentname='Filling' and doctorname = '$doctorname'");

$fillamount=mysqli_fetch_array($filla, MYSQLI_ASSOC);

$fillamountdata=$fillamount['fillam'];

//Extraction


$extq= mysqli_query($dbcnx,"SELECT distinct patientid FROM payments where paymentdate between '$sdate' AND '$edate'  and clinicname = '$clinicname' and treatmentname='Extraction' and doctorname = '$doctorname'"); 

$extpat = mysqli_num_rows($extq);

$exta=mysqli_query($dbcnx, "SELECT sum(paid) as extam FROM payments where paymentdate between '$sdate' AND '$edate'  and clinicname = '$clinicname' and treatmentname='Extraction' and doctorname = '$doctorname'");

$extamount=mysqli_fetch_array($exta, MYSQLI_ASSOC);

$extaamountdata=$extamount['extam'];


//Prosthesis


$prosq= mysqli_query($dbcnx, "SELECT distinct patientid FROM payments where paymentdate between '$sdate' AND '$edate'  and clinicname = '$clinicname' and treatmentname='Prosthesis' and doctorname = '$doctorname'"); 

$prospat = mysqli_num_rows($prosq);

$prosa=mysqli_query($dbcnx, "SELECT sum(paid) as prosam FROM payments where paymentdate between '$sdate' AND '$edate'  and clinicname = '$clinicname' and treatmentname='Prosthesis' and doctorname = '$doctorname'");

$prosamount=mysqli_fetch_array($prosa, MYSQLI_ASSOC);

$prosamountdata=$prosamount['prosam'];

//Others

$otq= mysqli_query($dbcnx, "SELECT distinct patientid FROM payments where paymentdate between '$sdate' AND '$edate'  and clinicname = '$clinicname' and treatmentname!='Consultation' and treatmentname!='OPG' and treatmentname!='Scaling' and treatmentname!='RCT' and treatmentname!='IOPA' and treatmentname!='Filling' and treatmentname!='Extraction' and treatmentname!='Prosthesis' and doctorname = '$doctorname'"); 

$otpat = mysqli_num_rows($otq);

$ota=mysqli_query($dbcnx, "SELECT sum(paid) as otam FROM payments where paymentdate between '$sdate' AND '$edate'  and clinicname = '$clinicname' and treatmentname!='Consultation' and treatmentname!='OPG' and treatmentname!='Scaling' and treatmentname!='RCT' and treatmentname!='IOPA' and treatmentname!='Filling' and treatmentname!='Extraction' and treatmentname!='Prosthesis' and  doctorname = '$doctorname'");

$otamount=mysqli_fetch_array($ota,MYSQLI_ASSOC);

$otamountdata=$otamount['otam'];


	       
  if($check==0)
						{
						$Msg="<font color='#CC3300'>No Records Found!</font>";
		              
		                 }
						 else
						 {
 ?>
 
   <tr class="headinnertr">
										<td class="headinnerpad" width="30%">From Date:<b><?php if($sdate=='1970-01-01'){ echo "";} else{ echo $sdate;}?></b></td>
										<td class="headinnerpad" width="30%">To Date:<b><?php if($edate=='1970-01-01'){echo "";} else{ echo $edate;}?></b></td>
										   <?php echo"<td class='headinnerpad' width='40%'>Doctor Name:<b>$doctorname</b></td>
										    														 
											 
								</tr>";
								 echo "<tr class='headinnertr'>
										<td class='headinnerpad' width='30%'>Collection Amount:<b>$colamountdata</b></td>
										<td class='headinnerpad' width='30%'>Orange File:</td>
										   <td class='headinnerpad' width='40%'>Green File:</td>
										    														 
											 
								</tr>";
								 echo "<tr class='headinnertr'>
										<td class='headinnerpad' width='30%'>Total Patient's:<b>$totpat</b></td>
										<td class='headinnerpad' width='30%'>Old Patient's:<b>$oldpat</b></td>
										   <td class='headinnerpad' width='40%'>New Patient's:<b>$newpat</b></td>
										    														 
											 
								</tr>";
								 echo "<tr class='headinnertr'>
										<td class='headinnerpad' width='30%'>Consultation No's:<b>$conspat</b> / Rs:<b>$consamountdata</b></td>
										<td class='headinnerpad' width='30%'>OPG No's:<b>$opgpat</b> /  Rs:<b>$opgamountdata</b></td>
										   <td class='headinnerpad' width='40%'>FMOP:<b>$fmoppat</b>  /  Rs:<b>$fmopamountdata</b></td>
										    														 
											 
								</tr>";
								 echo "<tr class='headinnertr'>
										<td class='headinnerpad' width='30%'>IOPA No's:<b>$iopapat</b> / Rs:<b>$iopaamountdata</b></td>
										<td class='headinnerpad' width='30%'>RCT No's:<b>$rctpat</b>  / Rs:<b>$rctamountdata</b></td>
										   <td class='headinnerpad' width='40%'>Filling No's:<b>$fillpat</b>  / Rs:<b>$fillamountdata</b></td>
										    														 
											 
								</tr>";
								 echo "<tr class='headinnertr'>
										<td class='headinnerpad' width='30%'>Extraction No's:<b>$extpat</b> / Rs:<b>$extaamountdata</b></td>
										<td class='headinnerpad' width='30%'>Prosthesis No's:<b>$prospat</b> / Rs:<b>$prosamountdata</b></td>
										   <td class='headinnerpad' width='40%'>Others No's:<b>$otpat</b> / Rs:<b>$otamountdata</b></td>
										    														 
											 
								</tr>";
								
								}
					?>
	
	
		
      
</table>


  <center> <? if($Msg!='') echo $Msg; ?></center> 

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



<!-- <?php 

	include('footer.php');

?> -->

