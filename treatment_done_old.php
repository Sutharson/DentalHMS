<?php 

session_start();



include 'config.php';



if(empty($_SESSION['username']))

echo"<script>window.location.href='index'</script>";

if(empty($_SESSION['clinicname']))

echo"<script>window.location.href='index'</script>";

$clinicname=$_SESSION['clinicname'];

include("config.php");

include 'header.php'; 

error_reporting(1);

session_start();
date_default_timezone_set("Asia/Calcutta");

//$res3=implode(',', $_POST['others']);

$others =  $_POST['text'];

$others1 =  $_POST['text1'];

$rad = $_POST['radio'];

//$res1=implode(',', $_POST['jqdemo']);

//echo $res1;



$fill = $_POST['filling'];

$prosthesis = $_POST['prosthesis'];

$ortho = $_POST['ortho'];

$esthetic = $_POST['esthetic'];

$RCT=$_POST['RCT'];

$pulpotomy=$_POST['pulpotomy'];

$flapsurgery=$_POST['flapsurgery'];

$implant=$_POST['implant'];

$splinting=$_POST['splinting'];

$minorsurgery=$_POST['minorsurgery'];

$pulpectomy=$_POST['pulpectomy'];

$curettage=$_POST['curettage'];

$preventivemeasure=$_POST['preventivemeasure'];


$postcore=$_POST['postcore'];


/*$RCT1=$_POST['RCT1'];

$fill1 = $_POST['filling1'];

$prosthesis1 = $_POST['prosthesis1'];

$ortho1 = $_POST['ortho1'];

$esthetic1 = $_POST['esthetic1'];*/

$id=$_GET['patientid'];

$_SESSION['patientid']=$_GET['patientid'];

$sql=mysqli_query($dbcnx, "select  patientid,patientname,clinicname,age,gender,createddate,doctorname from patient_registeration where patientid='$id' and clinicname='$clinicname'") or die("select error".mysqli_error());

$result=mysqli_fetch_array($sql, MYSQLI_ASSOC);

$patientname=$result['patientname'];

$result1=$result['clinicname'];

$patientid=$_POST['patientid'];

$treatment = $_POST['treatment'];

$doctorname=$_POST['doctorname'];

$consultant=$_POST['consultant'];

$clinicname=$_POST['clinicname'];

$paymentdate=$_POST['paymentdate'];



$paymentdate = str_replace('/', '-', $paymentdate);

$paymentdate = date('Y-m-d', strtotime($paymentdate));





$amount=$_POST['amount'];

$fpayment=$_POST['fpayment'];

$resdp=$_POST['resdp'];

$cfteeth=$_POST['cfteeth'];

date_default_timezone_set('Asia/Calcutta');



////pat-green///

$green=$_POST['green'];

if($green == 'green')

{

	

$query =mysqli_query($dbcnx, "UPDATE patient_registeration SET status = 'deactive'  where patientid = '$id' ; ");	

	

	

	

	}




if($exqquery  || $exqqueryf || $exqqueryp || $exqqueryo || $exqquerye || $exqqueryr || $exqqueryfc || $exqquerypc || $exqqueryoc || $exqqueryec || $exqqueryrc || $exqquery5)

{

echo"<script>window.location.href='treatment_done_old?patientid='$patientid'</script>";

}

if(isset($_GET['action'])=="submit")

{

$did=$_GET['patientid'];

$did1=$_GET['id'];



$sql="delete from treatmentdone where patientid='$did' and id='$did1'";

$exqquery1=mysqli_query($dbcnx, $sql) or die("delete error".mysqli_error());

}

if($exqquery1)

{

echo "<script>window.location.href='treatment_done_old?patientid='$did'</script>";

}

?>

<script type='text/javascript' src='js/jquery.autocomplete.js'></script>

<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />



<script type="text/javascript">

$().ready(function() {

	$('#treatmentdone').addClass('active');

	$("#course").autocomplete("get_course_list1", {

		width: 110,

		matchContains: true,

		mustMatch:false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#course").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});

});

</script>

<script type="text/javascript">

$().ready(function() {

	

	$("#filling").autocomplete("note_fill", {

		width: 150,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#filling").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});
	
	$("#flapsurgery").autocomplete("note_flap", {

		width: 150,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#flapsurgery").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});
	
	
	
	
	$("#minorsurgery").autocomplete("note_msurgery", {

		width: 150,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#minorsurgery").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});
	
	
	$("#implant").autocomplete("note_implant", {

		width: 150,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#implant").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});
	
	
	$("#pulpotomy").autocomplete("note_pulpotomy", {

		width: 150,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#pulpotomy").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});
	
	
	$("#Splinting").autocomplete("note_splinting", {

		width: 150,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#Splinting").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});
	
	
	$("#pulpectomy").autocomplete("note_pulpectomy", {

		width: 150,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#pulpectomy").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});
	
	
	$("#curettage").autocomplete("note_curettage", {

		width: 150,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#curettage").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});
	
	$("#preventivemeasure").autocomplete("note_pmeasure", {

		width: 150,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#preventivemeasure").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});
	$("#postcore").autocomplete("note_pcore", {

		width: 150,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#postcore").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});


});

</script>

<script type="text/javascript">

$().ready(function() {

	

	$("#note_other").autocomplete("autotreatmentdone", {

		width:810,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#note_other").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});

});

</script>

<script type="text/javascript">

$().ready(function() {

	

	$("#note_other1").autocomplete("autotreatmentdone", {

		width:810,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#note_other1").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});

});

</script>

<script type="text/javascript">

$().ready(function() {

	

	$("#prosthesis").autocomplete("note_prosthesis", {

		width: 150,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#prosthesis").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});

});

</script>

<script type="text/javascript">

$().ready(function() {

	

	$("#ortho").autocomplete("note_ortho", {

		width: 150,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#ortho").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});

});

</script>

<script type="text/javascript">

$().ready(function() {

	

	$("#esthetic").autocomplete("note_esthetic", {

		width: 150,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#esthetic").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});

});

</script>

<script type="text/javascript">

$().ready(function() {

	

	$("#RCTa").autocomplete("note_rct", {

		width: 150,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#RCTa").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});

});

</script>



<script type="text/javascript">

$().ready(function() {

	

	$("#filling1").autocomplete("note_fill", {

		width: 150,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#filling1").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});

});

</script>

<script type="text/javascript">

$().ready(function() {

	

	$("#prosthesis1").autocomplete("note_prosthesis", {

		width: 150,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#prosthesis1").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});

});

</script>

<script type="text/javascript">

$().ready(function() {

	

	$("#ortho1").autocomplete("note_ortho", {

		width: 150,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#ortho1").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});

});

</script>

<script type="text/javascript">

$().ready(function() {

	

	$("#esthetic1").autocomplete("note_esthetic", {

		width: 150,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#esthetic1").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});

});

$().ready(function() {

	

	$("#RCT1").autocomplete("note_rct", {

		width: 150,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#RCT1").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});

});

	$().ready(function() {

	

	$("#doctorname").autocomplete("autodoctor", {

		width:145,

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

$().ready(function() {

	

	$("#date").autocomplete("autodate", {

		width: 40,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#date").result(function(event, data, formatted) {

		$("#course_val1").val(data[1]);

	});

});

$().ready(function() {

	

	$("#month").autocomplete("automonth", {

		width: 90,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#month").result(function(event, data, formatted) {

		$("#course_val11").val(data[1]);

	});

});

$().ready(function() {

	

	$("#year").autocomplete("autoyear", {

		width: 60,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#year").result(function(event, data, formatted) {

		$("#course_val21").val(data[1]);

	});

});

</script>



 <?php $patientid=$_SESSION['patientid']; if($patientid==''){?>  <?php include("menu.php");?> <?php }?><?php $patientid=$_SESSION['patientid'];if($patientid!=''){?>

	 <?php

	 include 'menu_admin_patient_old.php';

	  ?><?php }?>  



<div id="centercontent">

<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a>Treatment Done<a href="pat_search" style="text-decoration:none"><img src="images/icon/1355738418_search.png" width="25" height="25" title="Old patient"/></a>&nbsp;&nbsp;&nbsp;<a href="totalpatientreport" style="text-decoration:none"><img src="images/icon/1366210170_User Info.png" width="25" height="25"  title="Patient Total Profile"/></a>&nbsp;&nbsp;&nbsp;<a href="pendingcases" style="text-decoration:none"><img src="images/icon/pending.jpg" width="25" height="25"  title="Pending Cases"/></a>&nbsp;<a href="main" style="text-decoration:none"><img src="images/homeicon.png" height="25" width="25"  title="Main Page"  /></a>&nbsp;<a  style="cursor:pointer" onClick="window.open('profile_old?patientid=<?php echo $_GET['patientid'];?>','popup','width=1200,height=650,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/useredit.jpg" height="25" width="25"  title="update patient profile information"/></a></div>

<div class="gobackbutton"><a href="newpatient" style="text-decoration:none"><img src="images/icon/1355738137_contact-new.png" height="25" width="25"  title="New Patient"/></a><a style="float:right" href="javascript:history.go(-1)">

          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>  

 

<table width="100%" border="0" cellpadding="0" cellspacing="0">

  <tr>

   

    <td width="73%" class="righttoplarge">&nbsp;</td>

  </tr>

  <tr>

 

   <td align="left" valign="top" class="rightmidlarge">

            <link rel="stylesheet" type="text/css" href="style/tcal.css" />

<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>

<script type="text/javascript" src="js/tcal.js"></script>

<script type="text/javascript" src="jquery.valid ate.min.js"></script>

<style>

.error {

    color: #FB3A3A;

    display: inline-block;

    

	padding: 0;

    text-align: left;

   

}

</style>

<script type="text/javascript" src="js/valida tion.js"></script>

   <form method="POST" id="cms" action="" onSubmit="return sayHello()">

    <style type="text/css">

/* This class is placed on the HTML Panel Container element

 * whenever it is loading data.

 */

 

 .button {

	 background: rgb(28, 184, 65); 

	 width:200px;

	 height:70px;

	 

   

    

}

.teet

{ 

	width:105px;

	overflow:auto;

	text-align:center;

	   

}

.HTMLPanelLoading {

 background-color:#999999;

}

/* This class is placed on the HTML Panel Container element

 * when a load request has failed.

 */



.HTMLPanelError {

	background-color:#FF0000;

}

/* These classes are used to hide any HTML Panel state markup

 * within an HTML Panel container.

 */

.HTMLPanelLoadingContent, .HTMLPanelErrorContent {

	display: none;

}

</style>



<script>

$(document).ready(function(){

  $("p").dblclick(function(){

   alert("Session Passed Successfully");

  });

});

</script>



<script type="text/javascript">

	

$(document).ready(function() {

	

	/* see if anything is previously checked and reflect that in the view*/

	$(".checklist input:checked").parent().addClass("selected");

	

	/* handle the user selections */

	$(".checklist .checkbox-select").click(

		function(event) {

			event.preventDefault();

			$(this).parent().addClass("selected");

			$(this).parent().find(":checkbox").attr("checked","checked");

		}

	);

	

	$(".checklist .checkbox-deselect").click(

		function(event) {

			event.preventDefault();

			$(this).parent().removeClass("selected");

			$(this).parent().find(":checkbox").removeAttr("checked");

		}

	);

	

});

	

</script>

<script type="text/javascript">

	

$(document).ready(function() {

	

	/* see if anything is previously checked and reflect that in the view*/

	$(".checklist1 input:checked").parent().addClass("selected");

	

	/* handle the user selections */

	$(".checklist1 .checkbox-select").click(

		function(event) {

			event.preventDefault();

			$(this).parent().addClass("selected");

			$(this).parent().find(":checkbox").attr("checked","checked");

		}

	);

	

	$(".checklist1 .checkbox-deselect").click(

		function(event) {

			event.preventDefault();

			$(this).parent().removeClass("selected");

			$(this).parent().find(":checkbox").removeAttr("checked");

		}

	);

	

});

	

</script>

	

	



<script type="text/javascript">

        function show() { document.getElementById('adult').style.display = 'block'; }

        function hide() { document.getElementById('adult').style.display = 'none'; }

		function show1() { document.getElementById('child').style.display = 'block'; }

        function hide1() { document.getElementById('child').style.display = 'none'; }

		function show2() { document.getElementById('text').style.display = 'block'; }

        function hide2() { document.getElementById('text').style.display = 'none'; }

		

		function submitform()

{

  document.cart.submit();

}

      </script>



  <div class="inner_title"><div style="float:left; width:35%">Treatment Done</div><div  style="float:left; width:65%">

  

  <table width="100%" border="0" cellpadding="0" cellspacing="5">

           <tr>

         <td style="width:50%" align="center"><b><?php echo $result['patientid'];?></b>&nbsp;&nbsp;<b><?php echo $result['patientname'];?></b></td>

           <td style="width:25%" align="center"><b><?php echo $result['age'];?>  <strong> / </strong> <?php echo $result['gender'];?></b></td>

                        <td style="width:25%" align="center"><b><?php echo date('d-m-Y',strtotime($result['createddate']));?></b></td>

           </tr>

       </table>

       </div></div><br />

	   <div align="left"><strong>Estimate</strong></div>

        <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>

  <tr class="headtr">

 

	 <td width="8%" class="heading1">&nbsp;Date</td>

	 <td width="22%" class="heading1">&nbsp;Doctor Name</td>

      <td width="14%" class="heading1">&nbsp;Treatment Name</td>

	  <td width="10%" class="heading1">&nbsp;Amount</td>

	  <td width="15%" class="heading1">&nbsp;Tooth No </td>

        <td width="15%" class="heading1">&nbsp;Notes</td>

	  	 <td width="8%" align="center" class="heading1"></td>

  </tr>

 

  <?php

    include 'config.php';

	mysqli_query($dbcnx, "DROP TABLE totaltreatmentplan");

if(isset($_POST['name']))

    $names = explode(" ", $_POST['name']);

		$id=$_GET['patientid'];

$_SESSION['patientid']=$_GET['patientid'];

$clinicname=$_SESSION['clinicname'];

 $query1 ="create table totaltreatmentplan(select id,patientid,patientname,treatmentname,auto_value,teeth,doctorname,treatmentdate,note_other,clinicname,fpayment,estimateoption from treatmentplan where patientid = '$id'  and clinicname='$clinicname' and fpayment!='' order by id desc)" ;

  $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());

   $tbl_name="totaltreatmentplan";    

     $targetpage = "treatment_done_old.php"; 

	 include("oldpagefunction.php");
  

   $check=mysqli_num_rows($result);


  if($check==0)

						{

						$Msg="<font color='#CC3300'>No Records Found!</font>";

		              

		                 }else{	

while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))

{

$id=$fet['id'];

$patientid=$fet['patientid'];

$patientname=$fet['patientname'];

$treatmentname=$fet['treatmentname'];

$auto_value=$fet['auto_value'];

$note_other=$fet['note_other'];

$teeth=$fet['teeth'];

//

$doctorname=$fet['doctorname'];

$treatmentdate=date('d-m-Y',strtotime($fet['treatmentdate']));

$note_other=$fet['note_other'];

$fpayment=$fet['fpayment'];

?>

 

   <tr class='headinnertr'>

                                           

											<td class='headinnerpad'><?php echo date('d-m-Y',strtotime($fet['treatmentdate']));?></td>

										   <td class='headinnerpad'><?php echo $fet['doctorname'];?></td>

										   <td class='headinnerpad'><?php echo $fet['treatmentname'];?></td>

										    <td class='headinnerpad'><?php echo $fet['fpayment'];?></td>

										    <td class='headinnerpad'><?php echo"<div class='teet'><a href=\"javascript:alert('Tooth No: $teeth')\">$teeth</a></div>";?></td>

											 <td class='headinnerpad'><?php echo $fet['auto_value'];?><?php echo $fet['note_other'];?></td>

																				  

											    <td class='headinnerpadimage'><input type="checkbox" name="cfteeth[]" value="<?php echo $fet['teeth'];?>"/><input type="checkbox" name="fpayment[]" value="<?php echo $fet['fpayment'];?>"/></td>	

										 						 	

														 	

										

			</tr>

  

  

 

<?php  }} ?>

<?php foreach($_POST['cfteeth'] as $cf)

  { $_SESSION['cfteeth']=$cf;  } ?>
  
  <?php foreach($_POST['fpayment'] as $pa)

  { $_SESSION['fpayment']=$pa;  } ?>

</table>
<?=$pagination ?>
<center> <?php if($Msg!='') echo $Msg; ?></center> 

<br /><br />



 <?php
    $patientid=$_GET['patientid'];

	 
	 //scaling

	 if(isset($_POST['Scaling']))
	 {

	 $enter = mysqli_query($dbcnx, "select * from  scalingpendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Scaling'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 > 0)

	 {
    $query = mysqli_query($dbcnx, "delete from scalingpendingcases where patientname = '$patientname' and patientid = '$patientid' and treatmentname = 'Scaling'");
	
	 }
	 
	 }
	 
	 //filling
	 if(isset($_POST['Filling']))
	 {

	 $enter = mysqli_query($dbcnx, "select * from  fillingpendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Filling' and auto_value='$fill'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 > 0)

	 {
	   $query = mysqli_query($dbcnx, "delete from fillingpendingcases where patientname = '$patientname' and patientid = '$patientid' and treatmentname = 'Filling' and auto_value='$fill'");


	 }
	 }
	 
	 
	  //ortho
	 if(isset($_POST['Ortho']))
	 {

	 $enter = mysqli_query($dbcnx, "select * from  orthopendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Ortho' and auto_value='$ortho'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 > 0)

	 {
	 
	 $query = mysqli_query($dbcnx, "delete from orthopendingcases where patientname = '$patientname' and patientid = '$patientid' and treatmentname = 'Ortho' and auto_value='$ortho'");

	 }
	 }
	 
	 //extraction
	 if(isset($_POST['Extraction']))
	 {

	 $enter = mysqli_query($dbcnx, "select * from  extractionpendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Extraction'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 > 0)

	 {

 $query = mysqli_query($dbcnx, "delete from extractionpendingcases where patientname = '$patientname' and patientid = '$patientid' and treatmentname = 'Extraction'");
	
	 }
	 }
	 
	 
	 //rct
	 if(isset($_POST['RCTad']))
	 {

	 $enter = mysqli_query($dbcnx, "select * from  rctpendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'RCT' and auto_value='$RCT'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 > 0)

	 {

$query = mysqli_query($dbcnx, "delete from rctpendingcases where patientname = '$patientname' and patientid = '$patientid' and treatmentname = 'RCT' and auto_value='$RCT'");
	
	

	 }
	 }
	 
	 //prosthesis
	 if(isset($_POST['Prosthesis']))
	 {

	 $enter = mysqli_query($dbcnx, "select * from  prosthesispendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Prosthesis' and auto_value='$prosthesis'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 > 0)

	 {
	 
	 $query = mysqli_query($dbcnx, "delete from prosthesispendingcases where patientname = '$patientname' and patientid = '$patientid' and treatmentname = 'Prosthesis' and auto_value='$prosthesis'");

	 }
	 }
	 
	 //minor surgery
	 if(isset($_POST['MS']))
	 {

	 $enter = mysqli_query($dbcnx, "select * from  mspendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Minor Surgery' and  auto_value='$minorsurgery'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 > 0)

	 {

 $query = mysqli_query($dbcnx, "delete from mspendingcases where patientname = '$patientname' and patientid = '$patientid' and treatmentname = 'Minor Surgery' and auto_value='$minorsurgery'");

	
	 }
	 }
	 
	 
	 //flap surgery
	 if(isset($_POST['FlapSurgery']))
	 {

	 $enter = mysqli_query($dbcnx, "select * from  flapsurgerypendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Flap Surgery' and auto_value='$flapsurgery'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 > 0)

	 {
	 
	 $query = mysqli_query($dbcnx, "delete from flapsurgerypendingcases where patientname = '$patientname' and patientid = '$patientid' and treatmentname = 'Flap Surgery' and auto_value='$flapsurgery'");

	 }
	 }
	 
	 //curettage
	 
	 if(isset($_POST['Curettage']))
	 {

	 $enter = mysqli_query($dbcnx, "select * from  curettagependingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Curettage' and auto_value='$curettage'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 > 0)

	 {

	 $query = mysqli_query($dbcnx, "delete from curettagependingcases where patientname = '$patientname' and patientid = '$patientid' and treatmentname = 'Curettage' and auto_value='$curettage'");
	 
	}
	}
	 //implant
	 
	 if(isset($_POST['Implant']))
	 {

	 $enter = mysqli_query($dbcnx, "select * from  implantpendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Implant' and auto_value='$implant'");



	 $enter1=mysqli_num_rows($enter);


     if($enter1 > 0)

	 {
	 $query = mysqli_query($dbcnx, "delete from implantpendingcases where patientname = '$patientname' and patientid = '$patientid' and treatmentname = 'Implant' and auto_value='$implant'");
	
	 }
	 }
	 
	 //pulpotomy
	 if(isset($_POST['Pulpotomy']))
	 {

	 $enter = mysqli_query($dbcnx, "select * from  pulpotomypendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Pulpotomy' and auto_value='$pulpotomy'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 > 0)

	 {
	 $query = mysqli_query($dbcnx, "delete from pulpotomypendingcases where patientname = '$patientname' and patientid = '$patientid' and treatmentname = 'Pulpotomy' and auto_value='$pulpotomy'");
	

	 }
	 }
	 
	 //pulpectomy
	 
	 if(isset($_POST['Pulpectomy']))
	 {

	 $enter = mysqli_query($dbcnx, "select * from  pulpectomypendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Pulpectomy' and auto_value='$pulpectomy'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 > 0)

	 {
	 
	 $query = mysqli_query($dbcnx, "delete from pulpectomypendingcases where patientname = '$patientname' and patientid = '$patientid' and treatmentname = 'Pulpectomy' and auto_value='$pulpectomy'");
	
	 }
	 }
	 
	 //splinting
	 if(isset($_POST['splinting']))
	 {

	 $enter = mysqli_query($dbcnx, "select * from  splintingpendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Splinting' and auto_value='$Splinting'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 > 0)

	 {

$query = mysqli_query($dbcnx, "delete from splintingpendingcases where patientname = '$patientname' and patientid = '$patientid' and treatmentname = 'Splinting' and auto_value='$Splinting'");
	
	 }
	 }
	 //esthetic
	 if(isset($_POST['Esthetic']))
	 {

	 $enter = mysqli_query($dbcnx, "select * from  estheticpendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Esthetic' and auto_value='$esthetic'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 > 0)

	 {
	 
	 
$query = mysqli_query($dbcnx, "delete from estheticpendingcases where patientname = '$patientname' and patientid = '$patientid' and treatmentname = 'Esthetic' and auto_value='$esthetic'");

	 }
	 }
	
	 
	 ?>




 <table width="100%" border="0" cellpadding="0" cellspacing="0" >

 

  <tr>

    <td>

     <table width="100%" border="0" cellspacing="0" cellpadding="0" >

  

  <tr>

     

        

    

    	

  <tr>

     <td colspan="4" align="left"  style="padding:3px; border-left:1px solid #2A3F00 ;border-right:1px solid #2A3F00 ;border-top:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00">

	

	  <table width="100%" border="0" cellpadding="0" cellspacing="0">

	 <tr>

	   <!--<td align="center"><strong><font color="#FF0033">I--Treatment Advised-------------II--Next Option ----------------III--Temporary Option</font></strong></td>-->

	 </tr>

      <tr>

        <td><strong>Notes</strong> <input type="text" name="text1"  id="note_other" placeholder="If, Any other notes to specify here..."   style="width:850px;height:20px;font-weight:bold;color:#9999FF"/> </td>

        </tr>

      <tr>

        <td><table width="100%" border="0" cellpadding="0" cellspacing="5">
		
		<tr>

            <td width="5%">&nbsp;</td>

            <td width="20%"><a href="" onclick="<?php $cfteeth=$_SESSION['cfteeth']; $pa=$_SESSION['fpayment']; $id=$_GET['patientid'];
			
			$_SESSION['patientid']=$_GET['patientid'];

			$sqlf=mysqli_query($dbcnx, "select pat_type from treatmentplan where patientid='$id'") or die("select error".mysqli_error());

		$resd=mysqli_fetch_array($sqlf, MYSQLI_ASSOC);

		$resdp=$resd['pat_type'];
		
		$doctorname=$_POST['doctorname'];


$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Consultation' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id'") or die("select error".mysqli_error());

$res=mysqli_num_rows($sql1);

if($res>0)

{

}

else if($_POST['Consultation'] && $res==0 && $_POST['cfteeth']!='')

{


$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Consultation',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',amount='$pa'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'Consultation' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

else if($_POST['Consultation'] && $res==0 && $_POST['cfteeth']=='')

{


$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Consultation',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',amount='$pa'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'Consultation' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

?>">

              <input type="submit" name="Consultation"  id="Consultation" value="Consultation"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a></td>




               <td><label for="checkbox5"></label></td>

            <td><a href="" onclick="<?php $cfteeth=$_SESSION['cfteeth'];  $pa=$_SESSION['fpayment'];    $id=$_GET['patientid'];


$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Teeth Whitening' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and  patientid='$id'") or die("select error".mysqli_error());

$res=mysqli_num_rows($sql1);

if($res>0)

{

}

else if($_POST['TW'] && $res==0 && $_POST['cfteeth']!='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Teeth Whitening',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',amount='$pa'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'Teeth Whitening' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

else if($_POST['TW'] && $res==0 && $_POST['cfteeth']=='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Teeth Whitening',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',amount='$pa'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'Teeth Whitening' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

?>">

              <input type="submit" name="TW" id="TW"  value="Teeth Whitening"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a></td>

			<td><label for="checkbox5"></label></td>

            <td><a href="" onclick="<?php $cfteeth=$_SESSION['cfteeth']; $pa=$_SESSION['fpayment'];   $id=$_GET['patientid'];


$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Impression' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id'") or die("select error".mysqli_error());

$res=mysqli_num_rows($sql1);

if($res>0)

{

}

else if($_POST['Impression'] && $res==0 && $_POST['cfteeth']!='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Impression',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant',amount='$pa',patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'Impression' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

else if($_POST['Impression'] && $res==0 && $_POST['cfteeth']=='')

{


$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Impression',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant',amount='$pa',patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'Impression' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

?>">

              <input type="submit" name="Impression"  id="Impression" value="Impression"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a></td>

			
			<td><a href="" onclick="<?php $cfteeth=$_SESSION['cfteeth']; $pa=$_SESSION['fpayment']; $id=$_GET['patientid'];


$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Crown Lengthening' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id'") or die("select error".mysqli_error());

$res=mysqli_num_rows($sql1);

if($res>0)

{

}

else if($_POST['CL'] && $res==0 && $_POST['cfteeth']!='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Crown Lengthening',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', amount='$pa',patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'Crown Lengthening' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

else if($_POST['CL'] && $res==0 && $_POST['cfteeth']=='')

{


$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Crown Lengthening',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', amount='$pa',patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'Crown Lengthening' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

?>">

              <input type="submit" name="CL"  id="CL" value="Crown Lengthening"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a></td>

	</tr>

          <tr>

            <td width="5%">&nbsp;</td>

            <td><a href="" onclick="<?php $cfteeth=$_SESSION['cfteeth'];  $pa=$_SESSION['fpayment'];   $id=$_GET['patientid'];


$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Scaling' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id'") or die("select error".mysqli_error());

$res=mysqli_num_rows($sql1);

if($res>0)

{

}

else if($_POST['Scaling'] && $res==0 && $_POST['cfteeth']!='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Scaling',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',amount='$pa'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'Scaling' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

else if($_POST['Scaling'] && $res==0 && $_POST['cfteeth']=='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Scaling',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',amount='$pa'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'Scaling' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

?>">

              <input type="submit" name="Scaling" id="Scaling"  value="Scaling"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a></td>


            <td width="7%">&nbsp;</td>

            <td width="20%"><a href="" onclick="<?php $cfteeth=$_SESSION['cfteeth']; $pa=$_SESSION['fpayment'];  $id=$_GET['patientid'];

$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Extraction' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id'") or die("select error".mysqli_error());

$res=mysqli_num_rows($sql1);

if($res>0)

{

}

else if($_POST['Extraction'] && $res==0 && $_POST['cfteeth']!='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Extraction',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',amount='$pa'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'Extraction' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

else if($_POST['Extraction'] && $res==0 && $_POST['cfteeth']=='')

{


$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Extraction',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',amount='$pa'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'Extraction' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

?>">

              <input type="submit" name="Extraction"  id="Extraction" value="Extraction"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a></td>







			

            <td width="7%">&nbsp;</td>

            <td width="20%"><a href="" onclick="<?php $cfteeth=$_SESSION['cfteeth']; $pa=$_SESSION['fpayment'];  $id=$_GET['patientid'];


$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'RCT' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id' and auto_value = '$RCT'") or die("select error".mysqli_error());

$res=mysqli_num_rows($sql1);

if($res>0)

{

}

else if($_POST['RCTad'] && $res==0 && $_POST['cfteeth']!='')

{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'RCT',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',auto_value='$RCT',amount='$pa'";

$exqqueryr=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'RCT' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

else if($_POST['RCTad'] && $res==0 && $_POST['cfteeth']=='')

{



$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'RCT',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant',patientid='$id',auto_value='$RCT',amount='$pa'";

$exqqueryr=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'RCT' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}
else{}

?>"><input type="submit" name="RCTad" id="RCTad" value="RCT"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>





			 <td width="21%"><input type="text" name="RCT" id="RCTa" style="width:135px; height:20px;font-weight:bold;color:#9999FF;"/>

			   <a  style="cursor:pointer" onClick="window.open('updaterct','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false>&nbsp;</a></td>

            </tr>

          <tr>

            <td>&nbsp;</td>

            <td width="20%"><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $pa=$_SESSION['fpayment'];  $id=$_GET['patientid'];
			
			
			 $sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Filling' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id' and auto_value = '$fill'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentdone Information Already Exists";

}

else if($_POST['Filling'] &&   $res4==0 && $_POST['cfteeth']!='')

{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Filling',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant',patientid='$id',auto_value='$fill',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}
else if($_POST['Filling'] &&   $res4==0 && $_POST['cfteeth']=='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Filling',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',auto_value='$fill',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}


else{}

?>"><input type="submit" name="Filling"  id="Filling" value="Filling"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a>  </td>







            <td>&nbsp;</td>

            <td><input type="text" name="filling" id="filling"  style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/></td>

            <td><label for="checkbox5"></label></td>

            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $pa=$_SESSION['fpayment'];
			 $sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Prosthesis' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id' and auto_value = '$prosthesis'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentdone Information Already Exists";

}

else if($_POST['Prosthesis'] &&   $res4==0 && $_POST['cfteeth']!='')

{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1',
 treatment = 'Prosthesis',   clinicname='$result1',patname='$patientname',doctorname='$doctorname',consultant='$consultant',patientid='$id',auto_value='$prosthesis',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis'] &&   $res4==0 && $_POST['cfteeth']=='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Prosthesis',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',auto_value='$prosthesis',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}


else{}?>"><input type="submit" name="Prosthesis"  id="Prosthesis" value="Prosthesis"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a>  </td>





            

            <td colspan="2"><input type="text" name="prosthesis" id="prosthesis" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/></td>

            </tr>

            <tr>

            <td>&nbsp;</td>

            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $pa=$_SESSION['fpayment'];
			 $sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Ortho' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id' and auto_value = '$ortho'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentdone Information Already Exists";

}

else if($_POST['Ortho'] &&   $res4==0 && $_POST['cfteeth']!='')

{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',auto_value='$ortho',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}
else if($_POST['Ortho'] &&   $res4==0 && $_POST['cfteeth']=='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant',patientid='$id',auto_value='$ortho',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}


else{}?>">

              <input type="submit" name="Ortho" id="Ortho" value="Ortho"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>

            <td>&nbsp;</td>

            <td><input type="text" name="ortho" id="ortho" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/>&nbsp;</td>

            <td><label for="checkbox5"></label></td>

            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $pa=$_SESSION['fpayment'];
			 $sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Esthetic' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id' and auto_value = '$esthetic'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentdone Information Already Exists";

}

else if($_POST['Esthetic'] &&   $res4==0 && $_POST['cfteeth']!='')

{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Filling',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',auto_value='$esthetic',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}
else if($_POST['Esthetic'] &&   $res4==0 && $_POST['cfteeth']=='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Filling',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',auto_value='$esthetic',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}


else{}?>"><input type="submit" name="Esthetic" id="Esthetic"  value="Esthetic"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a>  </td>







            

            <td colspan="2"><input type="text" name="esthetic" id="esthetic" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/>&nbsp;&nbsp;</td>

            </tr>

               <tr>

            <td>&nbsp;</td>

            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $pa=$_SESSION['fpayment'];
			 $sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Laser' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentdone Information Already Exists";

}

else if($_POST['Laser'] &&   $res4==0 && $_POST['cfteeth']!='')

{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Laser',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}
else if($_POST['Laser'] &&   $res4==0 && $_POST['cfteeth']=='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Laser',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}


else{}?>">

              <input type="submit" name="Laser" id="Laser"  value="Laser"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>






               <td><label for="checkbox5"></label></td>

           <td><a href="" onclick="<?php $cfteeth=$_SESSION['cfteeth'];  $pa=$_SESSION['fpayment'];    $id=$_GET['patientid'];


$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'OPG' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id'") or die("select error".mysqli_error());

$res=mysqli_num_rows($sql1);

if($res>0)

{

}

else if($_POST['OPG'] && $res==0 && $_POST['cfteeth']!='')

{

$res6=$restop;


$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'OPG',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',amount='$pa'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'OPG' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

else if($_POST['OPG'] && $res==0 && $_POST['cfteeth']=='')

{

$res6=$restop;



$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'OPG',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',amount='$pa'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'OPG' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

?>"><input type="submit" name="OPG" id="OPG"  value="OPG"  style="width:85px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a> <a href="" onclick="<?php 

$cfteeth=$_SESSION['cfteeth'];  $pa=$_SESSION['fpayment'];   $id=$_GET['patientid'];
 $sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'IOPA' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id'") or die("select error".mysqli_error());

$res=mysqli_num_rows($sql1);

if($res>0)

{

}

else if($_POST['IOPA'] && $res==0 && $_POST['cfteeth']!='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'IOPA',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',amount='$pa'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'IOPA' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

else if($_POST['IOPA'] && $res==0 && $_POST['cfteeth']=='')

{




$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'IOPA',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',amount='$pa'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'IOPA' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

?>"><input type="submit" name="IOPA" id="IOPA"  value="IOPA"  style="width:85px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a> </td>

			<td><label for="checkbox5"></label></td>

            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $pa=$_SESSION['fpayment'];
			 $sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'splinting' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id' and auto_value = '$Splinting'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentdone Information Already Exists";

}

else if($_POST['splinting'] &&   $res4==0 && $_POST['cfteeth']!='')

{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'splinting',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant' ,patientid='$id',auto_value='$Splinting',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}
else if($_POST['splinting'] &&   $res4==0 && $_POST['cfteeth']=='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'splinting',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant',patientid='$id',auto_value='$Splinting',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}


else{}?>">

              <input type="submit" name="splinting" id="splinting"  value="Splinting"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a></td>

			
			<td><input type="text" name="Splinting" id="Splinting" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/> </td>

	</tr>
	
	           <tr>

            <td>&nbsp;</td>

            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $pa=$_SESSION['fpayment'];
			 $sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Surgery' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentdone Information Already Exists";

}

else if($_POST['Surgery'] &&   $res4==0 && $_POST['cfteeth']!='')

{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Surgery',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}
else if($_POST['Surgery'] &&   $res4==0 && $_POST['cfteeth']=='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Surgery',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant',patientid='$id',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}


else{}?>">

              <input type="submit" name="Surgery" id="Surgery"  value="Surgery"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a>  </td>
			
			
			

               <td><label for="checkbox5"></label></td>

            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $pa=$_SESSION['fpayment'];
			 $sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Suture Removal' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant'  and patientid='$id'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentdone Information Already Exists";

}

else if($_POST['SR'] &&   $res4==0 && $_POST['cfteeth']!='')

{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Suture Removal',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}
else if($_POST['SR'] &&   $res4==0 && $_POST['cfteeth']=='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Suture Removal',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}


else{}?>">

              <input type="submit" name="SR" id="SR"  value="Suture Removal"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>
			
			<td><label for="checkbox5"></label></td>

            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $pa=$_SESSION['fpayment'];
			 $sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Minor Surgery' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id' and auto_value = '$minorsurgery'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentdone Information Already Exists";

}

else if($_POST['MS'] &&   $res4==0 && $_POST['cfteeth']!='')

{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Minor Surgery',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant' ,patientid='$id',auto_value='$minorsurgery',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}
else if($_POST['MS'] &&   $res4==0 && $_POST['cfteeth']=='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Minor Surgery',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant',patientid='$id',auto_value='$minorsurgery',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}


else{}?>">

              <input type="submit" name="MS" id="MS"  value="Minor Surgery"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>

			 <td><input type="text" name="minorsurgery" id="minorsurgery" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/> </td>
	
			
			
			


	</tr>
	
	    <tr>

            <td>&nbsp;</td>

            <td><a href="" onclick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $pa=$_SESSION['fpayment'];
			 $sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Pulpotomy' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id' and auto_value = '$pulpotomy'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentdone Information Already Exists";

}

else if($_POST['Pulpotomy'] &&   $res4==0 && $_POST['cfteeth']!='')

{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Pulpotomy',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname', consultant='$consultant', patientid='$id',auto_value='$pulpotomy',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}
else if($_POST['Pulpotomy'] &&   $res4==0 && $_POST['cfteeth']=='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Pulpotomy',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',auto_value='$pulpotomy',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}


else{}?>">

              <input type="submit" name="Pulpotomy" id="Pulpotomy"  value="Pulpotomy"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>
			
			
               <td><label for="checkbox5"></label></td>

            <td><input type="text" name="pulpotomy" id="pulpotomy" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/>  </td>
			
			
			
               <td><label for="checkbox5"></label></td>

            <td><a href="" onclick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $pa=$_SESSION['fpayment'];
			 $sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Pulpectomy' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and   patientid='$id' and auto_value = '$pulpectomy'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentdone Information Already Exists";

}

else if($_POST['Pulpectomy'] &&   $res4==0 && $_POST['cfteeth']!='')

{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Pulpectomy',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant' ,patientid='$id',auto_value='$pulpectomy',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}
else if($_POST['Pulpectomy'] &&   $res4==0 && $_POST['cfteeth']=='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Pulpectomy',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',auto_value='$pulpectomy',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}


else{}?>">

              <input type="submit" name="Pulpectomy" id="Pulpectomy"  value="Pulpectomy"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>
			<td><input type="text" name="pulpectomy" id="pulpectomy" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/></td>



	</tr>
<tr>

            <td>&nbsp;</td>

            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $pa=$_SESSION['fpayment'];
			 $sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Flap Surgery' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id' and auto_value = '$flapsurgery'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentdone Information Already Exists";

}

else if($_POST['FlapSurgery'] &&   $res4==0 && $_POST['cfteeth']!='')

{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Flap Surgery',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant' ,patientid='$id',auto_value='$flapsurgery',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}
else if($_POST['FlapSurgery'] &&   $res4==0 && $_POST['cfteeth']=='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Flap Surgery',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant',patientid='$id',auto_value='$flapsurgery',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}


else{}?>">

              <input type="submit" name="FlapSurgery" id="FlapSurgery"  value="Flap Surgery"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>


               <td><label for="checkbox5"></label></td>

            <td><input type="text" name="flapsurgery" id="flapsurgery" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/></td>  

			<td><label for="checkbox5"></label></td>

            

     <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $pa=$_SESSION['fpayment'];
			 $sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Curettage' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id' and auto_value = '$curettage'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentdone Information Already Exists";

}

else if($_POST['Curettage'] &&   $res4==0 && $_POST['cfteeth']!='')

{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Curettage',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant' ,patientid='$id',auto_value='$curettage',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}
else if($_POST['Curettage'] &&   $res4==0 && $_POST['cfteeth']=='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Curettage',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',auto_value='$curettage',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}


else{}?>">

              <input type="submit" name="Curettage" id="Curettage"  value="Curettage"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>

			
			<td><input type="text" name="curettage" id="curettage" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/>
			
			 </td>

	</tr>
	
	<tr>

            <td>&nbsp;</td>

            <td><a href="" onclick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $pa=$_SESSION['fpayment'];
			 $sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Implant' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id' and auto_value = '$implant'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentdone Information Already Exists";

}

else if($_POST['Implant'] &&   $res4==0 && $_POST['cfteeth']!='')

{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Implant',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant',patientid='$id',auto_value='$implant',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}
else if($_POST['Implant'] &&   $res4==0 && $_POST['cfteeth']=='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Implant',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant',patientid='$id',auto_value='$implant',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}


else{}?>">

              <input type="submit" name="Implant" id="Implant"  value="Implant"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>


               <td><label for="checkbox5"></label></td>

            <td><input type="text" name="implant" id="implant" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/></td>  

			<td><label for="checkbox5"></label></td>

            

     <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $pa=$_SESSION['fpayment'];
			 $sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Preventive Measure' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id' and auto_value = '$preventivemeasure'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentdone Information Already Exists";

}

else if($_POST['Preventive Measure'] &&   $res4==0 && $_POST['cfteeth']!='')

{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Preventive Measure',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant' ,patientid='$id',auto_value='$preventivemeasure',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}
else if($_POST['Preventive Measure'] &&   $res4==0 && $_POST['cfteeth']=='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Preventive Measure',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',auto_value='$preventivemeasure',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}


else{}?>">

              <input type="submit" name="Preventive Measure" id="Preventive Measure"  value="Preventive Measure"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>

			
			<td><input type="text" name="preventivemeasure" id="preventivemeasure" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/>
			
			 </td>

	</tr>
	
	<tr>

            <td width="5%">&nbsp;</td>

            <td><a href="" onclick="<?php $cfteeth=$_SESSION['cfteeth']; $pa=$_SESSION['fpayment'];   $id=$_GET['patientid'];


$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Review' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id'") or die("select error".mysqli_error());

$res=mysqli_num_rows($sql1);

if($res>0)

{

}

else if($_POST['Review'] && $res==0 && $_POST['cfteeth']!='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Review',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant',amount='',patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'Review' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

else if($_POST['Review'] && $res==0 && $_POST['cfteeth']=='')

{


$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Review',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant',amount='',patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'Review' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

?>">

              <input type="submit" name="Review"  id="Review" value="Review"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a></td>
			
			 <td width="5%">&nbsp;</td>

            <td><a href="" onclick="<?php $cfteeth=$_SESSION['cfteeth']; $pa=$_SESSION['fpayment'];   $id=$_GET['patientid'];


$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Polishing' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant'  and patientid='$id'") or die("select error".mysqli_error());

$res=mysqli_num_rows($sql1);

if($res>0)

{

}

else if($_POST['Polishing'] && $res==0 && $_POST['cfteeth']!='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Polishing',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', amount='$pa',patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}

else if($_POST['Polishing'] && $res==0 && $_POST['cfteeth']=='')

{


$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Polishing',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', amount='$pa',patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}

?>">

              <input type="submit" name="Polishing"  id="Polishing" value="Polishing"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a></td>
			
			<td><label for="checkbox5"></label></td>

            

     <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $pa=$_SESSION['fpayment'];
			 $sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Post&Core' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id' and auto_value = '$postcore'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentdone Information Already Exists";

}

else if($_POST['PostCore'] &&   $res4==0 && $_POST['cfteeth']!='')

{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Post&Core',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',auto_value='$postcore',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}
else if($_POST['PostCore'] &&   $res4==0 && $_POST['cfteeth']=='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Post&Core',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',auto_value='$postcore',amount='$pa'";

$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

}


else{}?>">

              <input type="submit" name="PostCore" id="PostCore"  value="Post&Core"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>

			
			<td><input type="text" name="postcore" id="postcore" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/>
			
			 </td>



	</tr>
	
	<tr>

            <td width="5%">&nbsp;</td>

            <td width="20%"><a href="" onclick="<?php $cfteeth=$_SESSION['cfteeth']; $pa=$_SESSION['fpayment']; $id=$_GET['patientid'];
			
			$_SESSION['patientid']=$_GET['patientid'];

		
		$doctorname=$_POST['doctorname'];


$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Incision & Drainage' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant'  and patientid='$id'") or die("select error".mysqli_error());

$res=mysqli_num_rows($sql1);

if($res>0)

{

}

else if($_POST['ID'] && $res==0 && $_POST['cfteeth']!='')

{


$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Incision & Drainage',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant',patientid='$id',amount='$pa'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'Incision & Drainage' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

else if($_POST['ID'] && $res==0 && $_POST['cfteeth']=='')

{


$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Incision & Drainage',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',amount='$pa'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'Incision & Drainage' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

?>">

              <input type="submit" name="ID"  id="ID" value="Incision & Drainage"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a></td>




               <td><label for="checkbox5"></label></td>

            <td><a href="" onclick="<?php $cfteeth=$_SESSION['cfteeth'];  $pa=$_SESSION['fpayment'];    $id=$_GET['patientid'];


$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Operculectomy' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant' and patientid='$id'") or die("select error".mysqli_error());

$res=mysqli_num_rows($sql1);

if($res>0)

{

}

else if($_POST['Operculectomy'] && $res==0 && $_POST['cfteeth']!='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Operculectomy',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',amount='$pa'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'Operculectomy' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

else if($_POST['Operculectomy'] && $res==0 && $_POST['cfteeth']=='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Operculectomy',  clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', patientid='$id',amount='$pa'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'Operculectomy' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

?>">

              <input type="submit" name="Operculectomy" id="Operculectomy"  value="Operculectomy"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a></td>

			<td><label for="checkbox5"></label></td>

            <td><a href="" onclick="<?php $cfteeth=$_SESSION['cfteeth']; $pa=$_SESSION['fpayment'];   $id=$_GET['patientid'];


$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Gingivectomy' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and consultant='$consultant'  and patientid='$id'") or die("select error".mysqli_error());

$res=mysqli_num_rows($sql1);

if($res>0)

{

}

else if($_POST['Gingivectomy'] && $res==0 && $_POST['cfteeth']!='')

{

$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Gingivectomy',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant', amount='$pa',patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'Gingivectomy' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

else if($_POST['Gingivectomy'] && $res==0 && $_POST['cfteeth']=='')

{


$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Gingivectomy',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',consultant='$consultant',amount='$pa',patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());



$query ="delete from temptreatmentplan where  treatmentname = 'Gingivectomy' and patientid='$id'";

$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}

?>">

              <input type="submit" name="Gingivectomy"  id="Gingivectomy" value="Gingivectomy"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a></td>


	</tr>

          

        

        </table></td>

      </tr>

    </table>       </td>

      </table> 



 

</td>

  </tr>

  

</table>

<table align="center">



<tr><?php 

$_SESSION['patientid']=$_GET['patientid'];

$id=$_SESSION['patientid'];

$sql=mysqli_query($dbcnx, "select * from  treatmentplan where patientid='$id'") or die("select error".mysqli_error());

   //echo "select patientid,patientname,clinicname,age,gender,createddate,doctorname from patient_registeration where patientid='$id'";

   $result=mysqli_fetch_array($sql, MYSQLI_ASSOC);?>

   <td align="center"><a href="treatment_plan_old?patientid=<?php echo $_GET['patientid'];?>" style="text-decoration:none;color:#FFFFFF"></a>Date&nbsp;&nbsp;:&nbsp;&nbsp; <input type="text" name="paymentdate" class="tcal"  value="<?php date_default_timezone_set("Asia/Calcutta"); $clinicname=$_SESSION['clinicname'];  $resd=date('d-m-Y');
	$id=$_GET['patientid'];
	$sqldi=mysqli_query($dbcnx, "select max(id) as cid from treatmentdone where clinicname='$clinicname' and patientid='$id'")or die("select error".mysqli_error());
	$resdi=mysqli_fetch_array($sqldi, MYSQLI_ASSOC);
	$resdis=$resdi['cid'];
	 $sqld=mysqli_query($dbcnx, "select id,paymentdate,clinicname from treatmentdone where clinicname='$clinicname' and id='$resdis'")or die("select error".mysqli_error());
	$resdata=mysqli_fetch_array($sqld, MYSQLI_ASSOC);  if($resdata['paymentdate']==''){ echo $resd;} else{echo date('d-m-Y',strtotime($resdata['paymentdate'])); }?>" style="width:135px;height:20px;font-weight:bold;color:#9999FF;" />&nbsp;&nbsp;Doctor Name&nbsp;&nbsp; :&nbsp;&nbsp;<select name="doctorname"  style="width:200px;font-weight:bold;color:#333333"><option value="<?php echo $result['doctorname'];?>"><?php echo $result['doctorname'];?></option><?php $docsql=mysqli_query($dbcnx, "select doctorname from doctorinfo where status='Active'")or die("select error".mysqli_error()); while($docdata=mysqli_fetch_array($docsql, MYSQLI_ASSOC))
			{
			echo"<option value='{$docdata['doctorname']}'>{$docdata['doctorname']}</option>";
			}?>
			</select>

     &nbsp;&nbsp;&nbsp;Consultant&nbsp;&nbsp;:&nbsp;&nbsp;<select name="consultant" style="width:135px;height:30px;font-weight:bold;color:#333333;">
	 <option value="">Nil</option>
	 <?php $consql=mysqli_query($dbcnx, "select name from tbl_consultant_info") or die("select error".mysqli_error());
	 while($consultant=mysqli_fetch_array($consql, MYSQLI_ASSOC))
	 {
	 echo"<option value='{$consultant['name']}'>{$consultant['name']}</option>";
	 }
	 ?></select>    

	 


             </td>





       </tr>
<tr><td>&nbsp;&nbsp;</td></tr>
	   <tr><td  align="center"><a href="estimate_old?patientid=<?php echo $_GET['patientid'];?>"><input type="button" name="" value="Cancel" style="width:70px;height:30px;font-weight:bold;text-align:center;cursor:pointer" /></a>&nbsp;&nbsp;&nbsp;&nbsp;

		

		 <a href="prescription_old?patientid=<?php echo $_GET['patientid'];?>"> <input type="button" name="" value="Save"   style="width:70px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>

		 </tr>

         <tr height="15" align="center"><td  align="center" >

		

		  </td>

		 </tr>

         

         <tr align="center"><td  align="center" height="60" width="402">



		

		  </td>

		 </tr>

         


	   </table>




 <div align="right"><button href="#collapse2" class="nav-toggle" style="color:#666666"><font color="#9999FF;"><strong>Rx Done</strong></font><img src="images/viewdetails.png" height="18" width="18" title="View details" /></button><a href="treatmentdoneprint?patientid=<?php echo $_GET['patientid'];?>" style="text-decoration:none" target="_blank"><img src="images/printer.png" height="18" width="18" /></a></div>

 

 <div id="collapse2">

 <p>

<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>

  <tr class="headtr">

  

<td width="11%" class="heading1">&nbsp;Date</td>

   <td width="21%" class="heading1">Treatment Name </td>

   <td width="6%" class="heading1">Amount</td>

   <td width="15%" class="heading1">Doctor Name </td>
   
   <td width="15%" class="heading1">Cosultant</td>

    <td width="7%" class="heading1">Tooth No</td>

    <td width="15%" class="heading1">Notes</td>

   	<td width="5%" class="heading1" align="center">Delete</td>

    <td width="5%" class="heading1" align="center" >Print</td>

  </tr>

	

  <?php

  include 'config.php';
	mysqli_query($dbcnx, "DROP TABLE totaltreatmentdone");

if(isset($_POST['name']))

    $names = explode(" ", $_POST['name']);
   
$id = $_GET['patientid'];

	$clinicname=$_SESSION['clinicname'];

  $query1 ="create table totaltreatmentdone(select id,patname,patientid,treatment,teeth,note_other,auto_value,paymentdate,doctorname,consultant,clinicname,amount from treatmentdone where patientid='$id' order by id desc)";


   $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());
   
    $tbl_name="totaltreatmentdone";    

     $targetpage = "treatment_done_old.php"; 

	 include("oldpagefunction.php");


   $check=mysqli_num_rows($result);

  if($check==0)

						{

						$Msg1="<font color='#CC3300'>No  Records Found!</font>";

		              

		                 }else{	

while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))

{

$id=$fet['id'];

 $patname=$fet['patname']; 

 $patientid=$fet['patientid'];

   $treatment=$fet['treatment'];

   $doctorname=$fet['doctorname'];
   
   $consultant=$fet['consultant'];

 $teeth=$fet['teeth'];

 $note_other=$fet['note_other']; 

$auto_value=$fet['auto_value'];

$amount=$fet['amount'];



$paymentdate=str_replace('01-01-1970','-',date('d-m-Y',strtotime($fet['paymentdate'])));

  echo " <tr class='headinnertr'>

                                        

										   <td class='headinnerpad' >$paymentdate</td>

										    <td class='headinnerpad' >$treatment</td>

											<td class='headinnerpad' >$amount</td>

											 <td class='headinnerpad' >$doctorname</td>
											 
											  <td class='headinnerpad' >$consultant</td>

										    <td class='headinnerpad' ><div class='teet'><a href=\"javascript:alert('Tooth No: $teeth')\">$teeth</a></div></td>									<td class='headinnerpad' >$auto_value$note_other</td>

										 	  <td class='headinnerpadimage'><a href=\"treatment_done_old?action=delete&patientid=$patientid&id=$id\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>	

											  	  <td class='headinnerpadimage'><a href=\"treatdoneprint?id=$id\" target='_blank'><img src='images/printer.png' height='18' width='18'/></a></td>	

										 						 	

										

								</tr>";

  

  

 

 }} ?>

</table> <center> <?php if($Msg1!='') echo $Msg1; ?></center> </p></div>



</form>

<?=$pagination ?>

<br /><br /><br />

   </td>

   </tr>

  

  <tr>

  

    <td class="rightbotlarge">&nbsp;</td>

  </tr>

  

</table>

</div>

<?php include("footer.php");?>

 

 <script language="javascript">

function sayHello()

{

alert("Treatment Done Details Are Successfully Saved-Thank You");

return true;

}

</script>

