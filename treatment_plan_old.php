<?php 

session_start();

error_reporting(1);



include 'config.php';


if(empty($_SESSION['username']))

echo"<script>window.location.href='index'</script>";

if(empty($_SESSION['clinicname']))

echo"<script>window.location.href='index'</script>";

$clinicname=$_SESSION['clinicname'];

include 'header.php'; 


$id=$_GET['patientid'];

$_SESSION['patientid']=$_GET['patientid'];


$sql=mysqli_query($dbcnx,"select patientid,patientname,age,gender,createddate,clinicname,doctorname from patient_registeration where patientid='$id' and clinicname='$clinicname'") or die("select error".mysqli_error());

$result=mysqli_fetch_array($sql, MYSQLI_ASSOC);

$username=$_SESSION['username'];

$others = $_POST['text'];

$others1 = $_POST['text1'];

//echo $others;

$rad =$_POST['radio'];

//$res1=implode(',', $_POST['jqdemo']);

$res1 = isset($_POST['jqdemo']) && is_array($_POST['jqdemo']) ? $_POST['jqdemo'] : [];
$res1 =implode(',', $res1);

//echo $res1;

$fill = $_POST['filling'];

$prosthesis = $_POST['prosthesis'];

$ortho = $_POST['ortho'];

$esthetic = $_POST['esthetic'];

$RCT=$_POST['RCT'];

$pulpotomy=$_POST['pulpotomy'];

$flapsurgery=$_POST['flapsurgery'];

$implant=$_POST['implant'];

$Splinting=$_POST['Splinting'];

$minorsurgery=$_POST['minorsurgery'];

$pulpectomy=$_POST['pulpectomy'];

$curettage=$_POST['curettage'];

$postcore=$_POST['postcore'];

$preventivemeasure=$_POST['preventivemeasure'];


$patientid=$_POST['patientid'];

$patientname=$result['patientname'];

$result3=$result['clinicname'];

$treatmentdate=$_POST['treatmentdate'];



$treatmentdate = str_replace('/', '-', $treatmentdate);

$treatmentdate = date('Y-m-d', strtotime($treatmentdate));

$treatmentname = $_POST['treatmentname'];

$treatmentname1=$_POST['treatmentname1'];

$doctorname = $_POST['doctorname'];

$clinicname=$_POST['clinicname'];

$auto_value=$_POST['auto_value'];

$amount=$_POST['amount'];

$cfteeth=$_POST['cfteeth'];

$resdp=$_POST['resdp'];


date_default_timezone_set('Asia/Calcutta');


if($exqquery || $exqqueryf || $exqqueryp || $exqqueryo || $exqquerye || $exqqueryr || $exqqueryfc || $exqquerypc || $exqqueryoc || $exqqueryec || $exqqueryrc)

{

echo"<script>window.location.href='treatment_plan_old?patientid='$id'</script>";

}

if(isset($_GET['action'])=="delete")

{

$did=$_GET['patientid'];

$did1=$_GET['id'];



$sql="delete from treatmentplan where patientid='$did' and id='$did1'";

$exqquery4=mysqli_query($dbcnx,$sql) or die("delete error".mysqli_error());


}

if($exqquery4)

{

echo "<script>window.location.href='treatment_plan_old?patientid='$did'</script>";

}

?>

<script type='text/javascript' src='js/jquery.autocomplete.js'></script>

<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />



<script type="text/javascript">

$().ready(function() {

	$('#treatmentplan').addClass('active');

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

	

	$("#note_other").autocomplete("autotreatmentplan", {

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

	

	$("#note_other1").autocomplete("autotreatmentplan", {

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

	

	$().ready(function() {

	

	$("#doctorname1").autocomplete("autodoctor", {

		width:150,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#doctorname1").result(function(event, data, formatted) {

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







	 <?php

	 include 'menu_admin_patient_old.php';

	  ?>

    



<div id="centercontent">

<div class="smallmenu"><a href="pat_index" style="text-decoration:none;color:#000">Home >> </a>Treatment Plan<a href="pat_search" style="text-decoration:none"><img src="images/icon/1355738418_search.png" width="25" height="25" title="Old patient"/></a>&nbsp;&nbsp;&nbsp;<a href="totalpatientreport" style="text-decoration:none"><img src="images/icon/1366210170_User Info.png" width="25" height="25"  title="Patient Total Profile"/></a>&nbsp;&nbsp;&nbsp;<a href="pendingcases" style="text-decoration:none"><img src="images/icon/pending.jpg" width="25" height="25"  title="Pending Cases"/></a>&nbsp;<a href="main" style="text-decoration:none"><img src="images/homeicon.png" height="25" width="25"  title="Main Page"  /></a>&nbsp;<a  style="cursor:pointer" onClick="window.open('profile?id=<?php echo $_SESSION['patientid'];?>','popup','width=1200,height=650,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/useredit.jpg" height="25" width="25"  title="update patient profile information"/></a></div>

<div class="gobackbutton"><a href="newpatient" style="text-decoration:none"><img src="images/icon/1355738137_contact-new.png" height="25" width="25"  title="New Patient"/></a><a style="float:right" href="javascript:history.go(-1)">

          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>  

 

<table width="100%" border="0" cellpadding="0" cellspacing="0">

  <tr>

   

    <td width="73%" class="righttoplarge">&nbsp;</td>

  </tr>

  <tr>

 


   <td align="left" valign="top" class="rightmidlarge">

   

   

     

<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>

<script type='text/javascript' src='js/jquery.autocomplete.js'></script>

<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />



<style>

.error {

    color: #FB3A3A;

    display: inline-block;

    

	padding: 0;

    text-align: left;

   

}

</style>

   <form name="" method="post" id="cms" action="" onSubmit="return sayHello()">

      <style type="text/css">

/* This class is placed on the HTML Panel Container element

 * whenever it is loading data.

 */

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

	 

  <div class="inner_title" ><div style="float:left; width:35%">Treatment Plan</div><div  style="float:left; width:65%">

  

  <table width="100%" border="0" cellpadding="0" cellspacing="5">

           <tr>

         <td style="width:50%" align="center"><b><?php echo $result['patientid'];?></b>&nbsp;&nbsp;<b><?php echo $result['patientname'];?></b></td>

           <td style="width:25%" align="center"><b><?php echo $result['age'];?>  <strong> / </strong> <?php echo $result['gender'];?></b></td>

                        <td style="width:25%" align="center"><b><?php echo date('d-m-Y',strtotime($result['createddate']));?></b></td>

           </tr>

       </table>

       

       

       

       

       

       

       

    

       </div></div><br />

	     <div align="left" style="font-weight:bold;">Findings</div>

   <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>

  <tr class="headtr">



     <td width="85" class="heading1">&nbsp;Date</td>

	   <td width="155"  class="heading1">Finding</td>

       <td width="126" class="heading1">Tooth No</td>

     <td width="208" class="heading1">Notes</td>

	

	<td width="85" class="heading1"></td>

  

      </tr>

	

  

  <?php

  

 include 'config.php';

 
 $id=$_GET['patientid'];


  
   date_default_timezone_set("Asia/Calcutta");

 mysqli_query($dbcnx,"DROP TABLE totalpatientclinical");

if(isset($_POST['name']))

    $names = explode(" ", $_POST['name']);

  $query1 ="create table totalpatientclinical(select id,patientid,cfdate,teeth,note,note_other,auto_value from clinicalfinding where patientid='$id' order by id desc)";

   $result=mysqli_query($dbcnx,$query1)or die("Select error".mysqli_error());

	 $tbl_name="totalpatientclinical";    

     $targetpage = "treatment_plan_old"; 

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

$date=$fet['cfdate'];

$teeth=$fet['teeth'];

$_SESSION['cfteeth']=$teeth;

$cfteeth=$_SESSION['cfteeth'];



$note=$fet['note'];

$noteother=$fet['note_other'];

$auto_value=$fet['auto_value'];

$res=substr_count($teeth, ',');

 //echo $res;

?> <tr class='headinnertr'>

                                         

										   <td class='headinnerpad' ><?php echo date('d-m-Y',strtotime($fet['cfdate']));?></td>

										    <td class='headinnerpad' ><?php echo $fet['note'];?></td>

											 <td class='headinnerpad'><?php echo"<div class='teet'><a href=\"javascript:alert('Tooth No: $teeth')\">$teeth</a></div>";?></td>

											  <td class='headinnerpad'><?php echo $auto_value;?>  <?php echo $noteother;?><br></td>

											  <td class='headinnerpad'> <input type="checkbox" name="cfteeth[]" value="<?php echo $fet['teeth'];?>" /></a></td>

											 										 	

											 	

				</tr>

						

 

   

  <?php  }} ?>

   <?php foreach($_POST['cfteeth'] as $cf)

  { $_SESSION['cfteeth']=$cf;  } ?>

</table>
<?=$pagination ?>

<center> <?php if($Msg!='') echo $Msg; ?></center>     
 

  <div align="left" style="font-weight:bold;">Treatment Plan</div>   

  

     <?php

	 $patientid=$_GET['patientid'];
	 
	 //scaling

	 if(isset($_POST['Scaling']))
	 {

	 $enter = mysqli_query($dbcnx,"select * from  scalingpendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Scaling'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 == 0)

	 {

	$query = mysqli_query($dbcnx,"insert into scalingpendingcases set patientid	= '$patientid',  patientname = '$patientname', clinicname='$result3',  note_other = '$others1', treatmentname = 'Scaling',  treatmentdate='$treatmentdate'");

	 }
	 
	 }
	 
	 //filling
	 if(isset($_POST['Filling']))
	 {

	 $enter = mysqli_query($dbcnx,"select * from  fillingpendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Filling' and  auto_value='$fill'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 == 0)

	 {

	$query = mysqli_query($dbcnx,"insert into fillingpendingcases set patientid	= '$patientid',  patientname = '$patientname', clinicname='$result3',  note_other = '$others1', treatmentname = 'Filling',  auto_value='$fill' ,treatmentdate='$treatmentdate'");

	 }
	 }
	 
	 //ortho
	 if(isset($_POST['Ortho']))
	 {

	 $enter = mysqli_query($dbcnx,"select * from  orthopendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Ortho' and   auto_value='$ortho'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 == 0)

	 {

	$query = mysqli_query($dbcnx,"insert into orthopendingcases set patientid	= '$patientid',  patientname = '$patientname', clinicname='$result3',  note_other = '$others1', treatmentname = 'Ortho',  auto_value='$ortho' ,treatmentdate='$treatmentdate'");

	 }
	 }
	 
	 //extraction
	 if(isset($_POST['Extraction']))
	 {

	 $enter = mysqli_query($dbcnx,"select * from  extractionpendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Extraction'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 == 0)

	 {

	$query = mysqli_query($dbcnx,"insert into extractionpendingcases set patientid	= '$patientid',  patientname = '$patientname', clinicname='$result3',  note_other = '$others1', treatmentname = 'Extraction' ,treatmentdate='$treatmentdate'");

	 }
	 }
	 
	 
	 //rct
	 if(isset($_POST['RCTad']))
	 {

	 $enter = mysqli_query($dbcnx,"select * from  rctpendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'RCT' and  auto_value='$RCT'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 == 0)

	 {

	$query = mysqli_query($dbcnx,"insert into rctpendingcases set patientid	= '$patientid',  patientname = '$patientname', clinicname='$result3',  note_other = '$others1', treatmentname = 'RCT',  auto_value='$RCT' ,treatmentdate='$treatmentdate'");

	 }
	 }
	 
	 //prosthesis
	 if(isset($_POST['Prosthesis']))
	 {

	 $enter = mysqli_query($dbcnx,"select * from  prosthesispendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Prosthesis' and auto_value='$prosthesis'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 == 0)

	 {

	$query = mysqli_query($dbcnx,"insert into prosthesispendingcases set patientid	= '$patientid',  patientname = '$patientname', clinicname='$result3',  note_other = '$others1', treatmentname = 'Prosthesis',  auto_value='$prosthesis' ,treatmentdate='$treatmentdate'");

	 }
	 }
	 
	 //minor surgery
	 if(isset($_POST['MS']))
	 {

	 $enter = mysqli_query($dbcnx,"select * from  mspendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Minor Surgery' and auto_value='$minorsurgery'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 == 0)

	 {

	$query = mysqli_query($dbcnx,"insert into mspendingcases set patientid	= '$patientid',  patientname = '$patientname', clinicname='$result3',  note_other = '$others1', treatmentname = 'Minor Surgery',  auto_value='$minorsurgery' ,treatmentdate='$treatmentdate'");

	 }
	 }
	 
	 
	 //flap surgery
	 if(isset($_POST['FlapSurgery']))
	 {

	 $enter = mysqli_query($dbcnx,"select * from  flapsurgerypendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Flap Surgery' and auto_value='$flapsurgery'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 == 0)

	 {

	$query = mysqli_query($dbcnx,"insert into flapsurgerypendingcases set patientid	= '$patientid',  patientname = '$patientname', clinicname='$result3',  note_other = '$others1', treatmentname = 'Flap Surgery',  auto_value='$flapsurgery' ,treatmentdate='$treatmentdate'");

	 }
	 }
	 
	 //curettage
	 
	 if(isset($_POST['Curettage']))
	 {

	 $enter = mysqli_query($dbcnx,"select * from  curettagependingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Curettage' and  auto_value='$curettage'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 == 0)

	 {

	$query = mysqli_query($dbcnx,"insert into curettagependingcases set patientid	= '$patientid',  patientname = '$patientname', clinicname='$result3',  note_other = '$others1', treatmentname = 'Curettage',  auto_value='$curettage' ,treatmentdate='$treatmentdate'");

	 }
	 }
	 //implant
	 
	 if(isset($_POST['Implant']))
	 {

	 $enter = mysqli_query($dbcnx,"select * from  implantpendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Implant' and auto_value='$implant'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 == 0)

	 {

	$query = mysqli_query($dbcnx,"insert into implantpendingcases set patientid	= '$patientid',  patientname = '$patientname', clinicname='$result3',  note_other = '$others1', treatmentname = 'Implant',  auto_value='$implant' ,treatmentdate='$treatmentdate'");

	 }
	 }
	 
	 //pulpotomy
	 if(isset($_POST['Pulpotomy']))
	 {

	 $enter = mysqli_query($dbcnx,"select * from  pulpotomypendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Pulpotomy' and auto_value='$pulpotomy'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 == 0)

	 {

	$query = mysqli_query($dbcnx,"insert into pulpotomypendingcases set patientid	= '$patientid',  patientname = '$patientname', clinicname='$result3',  note_other = '$others1', treatmentname = 'Pulpotomy',  auto_value='$pulpotomy' ,treatmentdate='$treatmentdate'");

	 }
	 }
	 
	 //pulpectomy
	 
	 if(isset($_POST['Pulpectomy']))
	 {

	 $enter = mysqli_query($dbcnx,"select * from  pulpectomypendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Pulpectomy' and auto_value='$pulpectomy'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 == 0)

	 {

	$query = mysqli_query($dbcnx,"insert into pulpectomypendingcases set patientid	= '$patientid',  patientname = '$patientname', clinicname='$result3',  note_other = '$others1', treatmentname = 'Pulpectomy',  auto_value='$pulpectomy' ,treatmentdate='$treatmentdate'");

	 }
	 }
	 
	 //splinting
	 if(isset($_POST['splinting']))
	 {

	 $enter = mysqli_query($dbcnx,"select * from  splintingpendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Splinting' and auto_value='$Splinting'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 == 0)

	 {

	$query = mysqli_query($dbcnx,"insert into splintingpendingcases set patientid	= '$patientid',  patientname = '$patientname', clinicname='$result3',  note_other = '$others1', treatmentname = 'Splinting',  auto_value='$Splinting' ,treatmentdate='$treatmentdate'");

	 }
	 }
	 //esthetic
	 if(isset($_POST['Esthetic']))
	 {

	 $enter = mysqli_query($dbcnx,"select * from  estheticpendingcases where patientid = $patientid and patientname = '$patientname'  and treatmentname = 'Esthetic' and  auto_value='$esthetic'");


	 $enter1=mysqli_num_rows($enter);


     if($enter1 == 0)

	 {

	$query = mysqli_query($dbcnx,"insert into estheticpendingcases set patientid	= '$patientid',  patientname = '$patientname', clinicname='$result3',  note_other = '$others1', treatmentname = 'Esthetic',  auto_value='$esthetic' ,treatmentdate='$treatmentdate'");

	 }
	 }
	 
	 ?>
  

     

<table width="100%" border="0" cellpadding="0" cellspacing="0" >

  

  <tr>

    <td>

    <table width="100%" border="0" cellspacing="0" cellpadding="0" >

  

  <tr>

      

    	

  <tr>

     <td colspan="4" align="left" style="padding:3px; border-left:1px solid #2A3F00 ;border-top:1px solid #2A3F00 ;border-right:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00" >

	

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

            <td>&nbsp;</td>

            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth'];  $id=$_GET['patientid']; 
			
			$sqlf=mysqli_query($dbcnx,"select pat_type from clinicalfinding where patientid='$id'") or die("select error".mysqli_error());

		$resd=mysqli_fetch_array($sqlf, MYSQLI_ASSOC);

		$resdp=$resd['pat_type'];
			
			
			$sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Consultation' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['Consultation'] && $res4==0 && $_POST['cfteeth']!='')

{

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='consultation'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$res4=$getsqlvalue['amount'];

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Consultation', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}

else if($_POST['Consultation'] && $res4==0 && $_POST['cfteeth']=='')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='consultation'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$res4=$getsqlvalue['amount'];

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Consultation', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}?>">

              <input type="submit" name="Consultation" id="Consultation"  value="Consultation"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>


               <td><label for="checkbox5"></label></td>

            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Teeth Whitening' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['Tw'] && $res4==0 && $_POST['cfteeth']!='')

{

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='teeth whitening'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restt=$getsqlvalue['amount'];

$res4=$restt;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Teeth Whitening', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}

else if($_POST['Tw'] && $res4==0 && $_POST['cfteeth']=='')

{

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='teeth whitening'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restt=$getsqlvalue['amount'];

$res4=$restt;

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Teeth Whitening', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}?>">

              <input type="submit" name="Tw" id="Tw"  value="Teeth Whitening"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>

			<td><label for="checkbox5"></label></td>

            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Impression' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['Impression'] && $res4==0 && $_POST['cfteeth']!='')

{

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='impression'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$res4=$getsqlvalue['amount'];



$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Impression', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";


$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}

else if($_POST['Impression'] && $res4==0 && $_POST['cfteeth']=='')

{

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='impression'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$res4=$getsqlvalue['amount'];



$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Impression', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}?>">

              <input type="submit" name="Impression" id="Impression"  value="Impression"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>

			
			<td> 
			  <a href="" onclick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Crown Lengthening' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['CL'] && $res4==0 && $_POST['cfteeth']!='')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='crown lengthening'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restsp=$getsqlvalue['amount'];

$res4=$res3*$restsp;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Crown Lengthening', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());



}

else if($_POST['CL'] && $res4==0 && $_POST['cfteeth']=='')

{

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='crown lengthening'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$res4=$getsqlvalue['amount'];


$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Crown Lengthening', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());



}?>">

              <input type="submit" name="CL" id="CL"  value="Crown Lengthening"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a>
	</td>

	</tr>

          <tr>

            <td width="5%">&nbsp;</td>

            <td width="20%"><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid'];
$id=$_GET['patientid'];
			


			

			

			$sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Scaling' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['Scaling'] && $res4==0 && $_POST['cfteeth']!='' )

{

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='scaling'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$res4=$getsqlvalue['amount'];

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Scaling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}else if($_POST['Scaling'] && $res4==0 && $_POST['cfteeth']=='' )

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='scaling'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$res4=$getsqlvalue['amount'];

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Scaling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}?>">

<input type="submit" name="Scaling" id="Scaling"  value="Scaling"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a> </td>







			

            <td width="7%">&nbsp;</td>

            <td width="20%"><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Extraction' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['Extraction'] && $res4==0 && $_POST['cfteeth']!='')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='extraction'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$reste=$getsqlvalue['amount'];


$res4=$res3*$reste;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Extraction', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}

else if($_POST['Extraction'] && $res4==0 && $_POST['cfteeth']=='')

{

/*$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='extraction'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$reste=$getsqlvalue['amount'];
*/
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Extraction', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount=''";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}

?>"><input type="submit" name="Extraction"  id="Extraction" value="Extraction"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a>  </td>







			

            <td width="7%">&nbsp;</td>

            <td width="20%"><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth'];  $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'RCT' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value = '$RCT'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['RCTad']  && $res4==0 && $_POST['cfteeth']!='')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='rct'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restr=$getsqlvalue['amount'];


$res4=$res3*$restr;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'RCT', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$RCT',amount='$res4'";

$exqqueryr=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}


else

{

}

?>"><input type="submit" name="RCTad" id="RCTad" value="RCT"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a> </td>





			 <td width="21%"><input type="text" name="RCT" id="RCTa" style="width:135px; height:20px;font-weight:bold;color:#9999FF;" autocomplete="off"/>

			   <a  style="cursor:pointer" onClick="window.open('updaterct','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false>&nbsp;</a></td>

            </tr>

          <tr>

            <td>&nbsp;</td>

            <td width="20%"><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid'];  $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Filling' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$fill'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['Filling'] &&   $res4==0 && $_POST['cfteeth']!='' && $fill=='gic')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='gic'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];


$res4=$res3*$restf;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Filling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$fill',amount='$res4'";

$exqqueryf=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Filling'] &&   $res4==0 && $_POST['cfteeth']!='' && $fill=='composite')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='composite'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];


$res4=$res3*$restf;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Filling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$fill',amount='$res4'";

$exqqueryf=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Filling'] &&   $res4==0 && $_POST['cfteeth']!='' && $fill=='temporary filling')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='temporary filling'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];


$res4=$res3*$restf;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Filling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$fill',amount='$res4'";

$exqqueryf=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Filling'] &&   $res4==0 && $_POST['cfteeth']!='' && $fill=='pedo filling')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='pedo filling'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];


$res4=$res3*$restf;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Filling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$fill',amount='$res4'";

$exqqueryf=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Filling'] &&   $res4==0 && $_POST['cfteeth']!='' && $fill=='LC anterior')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='LC anterior'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];


$res4=$res3*$restf;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Filling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$fill',amount='$res4'";

$exqqueryf=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Filling'] &&   $res4==0 && $_POST['cfteeth']!='' && $fill=='entrance filling')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='entrance filling'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];


$res4=$res3*$restf;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Filling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$fill',amount='$res4'";

$exqqueryf=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}

else{}

?>"><input type="submit" name="Filling"  id="Filling" value="Filling"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a>  </td>







            <td>&nbsp;</td>

            <td><input type="text" name="filling" id="filling"  style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/></td>

            <td><label for="checkbox5"></label></td>

            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Prosthesis' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'  and  auto_value='$prosthesis'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='complete denture(regular u/l)')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='complete denture(regular u/l)'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$rest4=$getsqlvalue['amount'];

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$rest4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='regular(single denture)')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='regular(single denture)'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$rest4=$getsqlvalue['amount'];

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$rest4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='regular(upper & lower dentures)')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='regular(upper & lower dentures)'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$rest4=$getsqlvalue['amount'];

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$rest4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis']   &&  $res4==0 && $prosthesis=='regular with iovoclor(u/l)')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='regular with iovoclor(u/l)'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql);
$rest4=$getsqlvalue['amount'];

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$rest4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis']  &&  $res4==0 && $prosthesis=='lucitone with iovoclor teeth set(u/l)')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='complete denture(regular u/l)'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$rest4=$getsqlvalue['amount'];

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$rest4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis']   &&  $res4==0 && $prosthesis=='BPS denture(u/l)')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='BPS denture(u/l)'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$rest4=$getsqlvalue['amount'];

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$rest4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis']   &&  $res4==0 && $prosthesis=='BPS with iovoclor(u/l)')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='BPS with iovoclor(u/l)'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$rest4=$getsqlvalue['amount'];

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$rest4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='metal crown')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='metal crown'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];

$res4=$res3*$restf;


$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$res4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}

else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='metal crown with warranty')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='metal crown with warranty'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];

$res4=$res3*$restf;


$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$res4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='ceramic facing')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='ceramic facing'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];

$res4=$res3*$restf;


$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$res4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='ceramic facing with warranty')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='ceramic facing with warranty'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];

$res4=$res3*$restf;


$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$res4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='pfm without warranty')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;


$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='pfm without warranty'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];

$rest4=$res3*$restf;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$rest4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}

else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='pfm with 10 yrs warranty')

{


$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='pfm with 10 yrs warranty'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];

$rest4=$res3*$restf;


$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$rest4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='pfm with 12 yrs warranty')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='pfm with 12 yrs warranty'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];

$rest4=$res3*$restf;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$rest4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='3M lava zirconia essential')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='3M lava zirconia essential'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];

$rest4=$res3*$restf;


$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$rest4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='3M lava zirconia classic')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;


$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='3M lava zirconia classic'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];

$rest4=$res3*$restf;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$rest4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='3M lava zirconia premium')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='3M lava zirconia premium'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];

$rest4=$res3*$restf;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$rest4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='Crown luting')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='Crown luting'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];

$rest4=$res3*$restf;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$rest4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='dentcare zirconia basic')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;


$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='dentcare zirconia basic'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];

$rest4=$res3*$restf;


$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$rest4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='monolith')

{
$res2=substr_count($cfteeth,',');

$res3=$res2+1;


$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='monolith'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];

$rest4=$res3*$restf;


$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$rest4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='acrylic')

{
$res2=substr_count($cfteeth,',');

$res3=$res2+1;


$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='acrylic'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];

$rest4=$res3*$restf;


$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$rest4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='precision')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='precision'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$rest4=$getsqlvalue['amount'];

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$rest4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='pfm with 15 yrs warranty')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='pfm with 15 yrs warranty'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$rest4=$getsqlvalue['amount'];

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$rest4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='removal partial denture')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='removal partial denture'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$rest4=$getsqlvalue['amount'];

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount=''";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='denture repair')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='denture repair'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$rest4=$getsqlvalue['amount'];

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount=''";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='implant supported overdenture')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='implant supported overdenture'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$rest4=$getsqlvalue['amount'];

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount=''";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='tooth supported overdenture')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='tooth supported overdenture'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$rest4=$getsqlvalue['amount'];

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount=''";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Prosthesis'] &&  $res4==0 && $prosthesis=='Precision Attachment')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='Precision Attachment'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$rest4=$getsqlvalue['amount'];

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',amount='$rest4'";

$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}


else

{

}


?>"><input type="submit" name="Prosthesis"  id="Prosthesis" value="Prosthesis"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a>  </td>





            

            <td colspan="2"><input type="text" name="prosthesis" id="prosthesis" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/><a  style="cursor:pointer" onClick="window.open('updateprosthesis?patientid=<?php echo $_GET['patientid']; ?>','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false>&nbsp;&nbsp; </a></td>

            </tr>

            <tr>

            <td>&nbsp;</td>

            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value from treatmentplan where pat_type = '$resdp'  and  note_other = '$others $others1' and treatmentname = 'Ortho' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$ortho'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['Ortho'] &&  $res4==0  && $ortho=='metal')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='metal'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$resto=$getsqlvalue['amount'];

$res4=$resto;

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Ortho', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$ortho',amount='$res4'";

$exqqueryo=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Ortho'] &&  $res4==0  && $ortho=='bite block')

{
$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='bite block'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$resto=$getsqlvalue['amount'];

$res4=$resto * $res3;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth='$cfteeth',note_other = '$others $others1', treatmentname = 'Ortho', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$ortho',amount='$res4'";

$exqqueryo=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}

else if($_POST['Ortho'] &&  $res4==0  && $ortho=='ceramic')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='ceramic'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$resto=$getsqlvalue['amount'];

$res4=$resto;

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Ortho', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$ortho',amount='$res4'";

$exqqueryo=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}


else if($_POST['Ortho'] &&  $res4==0  && $ortho=='self ligating metal')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='self ligating metal'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$resto=$getsqlvalue['amount'];

$res4=$resto;

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Ortho', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$ortho',amount='$res4'";

$exqqueryo=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}


else if($_POST['Ortho'] &&  $res4==0 && $ortho=='self ligating ceramic')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='self ligating ceramic'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$resto=$getsqlvalue['amount'];

$res4=$resto;

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Ortho', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$ortho',amount='$res4'";

$exqqueryo=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}


else if($_POST['Ortho'] &&  $res4==0 && $ortho=='lingual')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='lingual'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$resto=$getsqlvalue['amount'];

$res4=$resto;

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Ortho', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$ortho',amount='$res4'";

$exqqueryo=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}


else if($_POST['Ortho'] &&  $res4==0  && $ortho=='invisible')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='invisible'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$resto=$getsqlvalue['amount'];

$res4=$resto;

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Ortho', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$ortho',amount='$res4'";

$exqqueryo=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Ortho'] &&  $res4==0  && $ortho=='retainers(essix u/l)')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='retainers(essix u/l)'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$resto=$getsqlvalue['amount'];

$res4=$resto;

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Ortho', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$ortho',amount='$res4'";

$exqqueryo=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}

else if($_POST['Ortho'] &&  $res4==0  && $ortho=='retainers(fixed u/l)')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='retainers(fixed u/l)'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$resto=$getsqlvalue['amount'];

$res4=$resto;

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Ortho', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$ortho',amount='$res4'";

$exqqueryo=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Ortho'] &&  $res4==0  && $ortho=='essix retainers')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='essix retainers'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$resto=$getsqlvalue['amount'];

$res4=$resto;

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Ortho', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$ortho',amount='$res4'";

$exqqueryo=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Ortho'] &&  $res4==0  && $ortho=='habit breaking appliance')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='habit breaking appliance'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$resto=$getsqlvalue['amount'];

$res4=$resto;

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Ortho', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$ortho',amount='$res4'";

$exqqueryo=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}


else if($_POST['Ortho'] &&  $res4==0  && $ortho=='space maintainers')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='space maintainers'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$resto=$getsqlvalue['amount'];

$res4=$resto;

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Ortho', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$ortho',amount='$res4'";

$exqqueryo=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}

else if($_POST['Ortho'] &&  $res4==0  && $ortho=='retainer')

{

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Ortho', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$ortho',amount=''";

$exqqueryo=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['Ortho'] &&  $res4==0  && $ortho=='soft splint')

{

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Ortho', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$ortho',amount=''";

$exqqueryo=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}

else

{

}


?>">

              <input type="submit" name="Ortho" id="Ortho" value="Ortho"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>

            <td>&nbsp;</td>

            <td><input type="text" name="ortho" id="ortho" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/>&nbsp;<a  style="cursor:pointer" onClick="window.open('updateortho','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false> </a></td>

            <td><label for="checkbox5"></label></td>

            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Esthetic' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$esthetic'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['Esthetic'] &&  $res4==0 && $_POST['cfteeth']!='')

{

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Esthetic', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$esthetic'";

$exqquerye=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}

else if($_POST['Esthetic'] &&  $res4==0 && $_POST['cfteeth']=='')

{

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Esthetic', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$esthetic'";

$exqquerye=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}


?>"><input type="submit" name="Esthetic" id="Esthetic"  value="Esthetic"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a>  </td>







            

            <td colspan="2"><input type="text" name="esthetic" id="esthetic" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/>&nbsp;&nbsp;</td>

            </tr>

               <tr>

            <td>&nbsp;</td>

            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Laser' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['Laser'] && $res4==0 && $_POST['cfteeth']!='')

{

$res4=$restfp;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Laser', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}

else if($_POST['Laser'] && $res4==0 && $_POST['cfteeth']=='')

{

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Laser', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$amount'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}?>">

              <input type="submit" name="Laser" id="Laser"  value="Laser"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>


            </a> </td>


               <td><label for="checkbox5"></label></td>

           <td> <a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'OPG' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['OPG'] && $res4==0 && $_POST['cfteeth']!='')

{

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='opg'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$res4=$getsqlvalue['amount'];



$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'OPG', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}

else if($_POST['OPG'] && $res4==0 && $_POST['cfteeth']=='')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='opg'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$res4=$getsqlvalue['amount'];



$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'OPG', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}?>"><input type="submit" name="OPG" id="OPG"  value="OPG"  style="width:85px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a>
			
			 <a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'IOPA' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['IOPA'] && $res4==0 && $_POST['cfteeth']!='')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='iopa'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$res4=$getsqlvalue['amount'];


$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'IOPA', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}

else if($_POST['IOPA'] && $res4==0 && $_POST['cfteeth']=='')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='iopa'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$res4=$getsqlvalue['amount'];

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'IOPA', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}?>"><input type="submit" name="IOPA" id="IOPA"  value="IOPA"  style="width:85px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>

			<td><label for="checkbox5"></label></td>

            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Splinting' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$Splinting'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['splinting'] && $res4==0 && $Splinting=='splinting metal')

{


$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Splinting', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$Splinting',amount=''";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['splinting'] && $res4==0 && $Splinting=='c and b bonding')

{


$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Splinting', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$Splinting',amount=''";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['splinting'] && $res4==0 && $Splinting=='composite')

{


$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Splinting', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$Splinting',amount=''";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else if($_POST['splinting'] && $res4==0 && $Splinting=='fiber')

{


$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Splinting', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$Splinting',amount=''";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else{}
?>">

              <input type="submit" name="splinting" id="splinting"  value="Splinting"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a></td>

			
			<td><input type="text" name="Splinting" id="Splinting" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/> </td>

	</tr>
	
	           <tr>

            <td>&nbsp;</td>

            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Surgery' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['Surgery'] && $res4==0 && $_POST['cfteeth']!='')

{

$res4=$restfp;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Surgery', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}

else if($_POST['Surgery'] && $res4==0 && $_POST['cfteeth']=='')

{

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Surgery', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$amount'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}?>">

              <input type="submit" name="Surgery" id="Surgery"  value="Surgery"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a>  </td>
			
			
			

               <td><label for="checkbox5"></label></td>

            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Suture Removal' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['SR'] && $res4==0 && $_POST['cfteeth']!='')

{

$res4=$restt;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Suture Removal', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}

else if($_POST['SR'] && $res4==0 && $_POST['cfteeth']=='')

{

$res4=$restt;

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Suture Removal', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}?>">

              <input type="submit" name="SR" id="SR"  value="Suture Removal"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>
			
			<td><label for="checkbox5"></label></td>

            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth'];  $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Minor Surgery' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$minorsurgery'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['MS'] && $res4==0 && $_POST['cfteeth']!='' && $minorsurgery=='impaction')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='impaction'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restsp=$getsqlvalue['amount'];


$res4=$res3*$restsp;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Minor Surgery', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$minorsurgery',amount='$res4'";


$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}
else if($_POST['MS'] && $res4==0  && $minorsurgery=='periapical surgery')

{


$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='periapical surgery'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restsp=$getsqlvalue['amount'];


$res4=$restsp;

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Minor Surgery', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$minorsurgery',amount='$res4'";


$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}
else if($_POST['MS'] && $res4==0 && $minorsurgery=='mucocele')

{


$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='mucocele'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restsp=$getsqlvalue['amount'];


$res4=$restsp;

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Minor Surgery', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$minorsurgery',amount='$res4'";


$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());




}
else if($_POST['MS'] && $res4==0  && $minorsurgery=='surgical removal')

{

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='surgical removal'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restsp=$getsqlvalue['amount'];


$res4=$restsp;

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Minor Surgery', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$minorsurgery',amount='$res4'";


$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}
else if($_POST['MS'] && $res4==0  && $minorsurgery=='operculectomy')

{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Minor Surgery', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$minorsurgery',amount=''";



$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}else if($_POST['MS'] && $res4==0  && $minorsurgery=='Frenectomy')

{


$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Minor Surgery', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$minorsurgery',amount=''";


$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}
else{}

?>">

              <input type="submit" name="MS" id="MS"  value="Minor Surgery"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>

			 <td><input type="text" name="minorsurgery" id="minorsurgery" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/> </td>
	
			
			
			


	</tr>
	
	    <tr>

            <td>&nbsp;</td>

            <td><a href="" onclick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Pulpotomy' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$pulpotomy'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['Pulpotomy'] && $res4==0 && $_POST['cfteeth']!='' && $pulpotomy=='pulpotomy without crown')

{
$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='pulpotomy without crown'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];



$res4=$res3*$restf;



$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Pulpotomy', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$pulpotomy',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}
else if($_POST['Pulpotomy'] && $res4==0 && $_POST['cfteeth']!='' && $pulpotomy=='pulpotomy with ss crown')

{
$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='pulpotomy with ss crown'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];



$res4=$res3*$restf;


$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Pulpotomy', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$pulpotomy',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}

else if($_POST['Pulpotomy'] && $res4==0 && $_POST['cfteeth']!='' && $pulpotomy=='anterior strip crowns')

{
$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='anterior strip crowns'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];



$res4=$res3*$restf;


$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Pulpotomy', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$pulpotomy',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}
else{}
?>">

              <input type="submit" name="Pulpotomy" id="Pulpotomy"  value="Pulpotomy"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>
			
			
               <td><label for="checkbox5"></label></td>

            <td><input type="text" name="pulpotomy" id="pulpotomy" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/>  </td>
			
			
			
               <td><label for="checkbox5"></label></td>

            <td><a href="" onclick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Pulpectomy' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$pulpectomy'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['Pulpectomy'] && $res4==0 && $_POST['cfteeth']!='' && $pulpectomy=='pulpectomy without crown')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='pulpectomy without crown'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];



$res4=$res3*$restf;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Pulpectomy', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$pulpectomy',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}
else if($_POST['Pulpectomy'] && $res4==0 && $_POST['cfteeth']!='' && $pulpectomy=='pulpectomy with ss crown')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='pulpectomy with ss crown'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];



$res4=$res3*$restf;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Pulpectomy', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$pulpectomy',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}
else{}
?>">

              <input type="submit" name="Pulpectomy" id="Pulpectomy"  value="Pulpectomy"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>
			<td><input type="text" name="pulpectomy" id="pulpectomy" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/></td>



	</tr>
<tr>

            <td>&nbsp;</td>

            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp'  and  note_other = '$others $others1' and treatmentname = 'Flap Surgery' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$flapsurgery'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['FlapSurgery'] && $res4==0 && $flapsurgery=='')

{


$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$res4=$res3 * 2000;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Flap Surgery', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$flapsurgery',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}

else if($_POST['FlapSurgery'] && $res4==0  && $flapsurgery=='full mouth')

{

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='flap surgery full mouth'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];


$res4=$restf;

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Flap Surgery', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$flapsurgery',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}
else if($_POST['FlapSurgery'] && $res4==0  && $flapsurgery=='sectional')

{

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='flap sectional'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];


$res4=$restf;

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Flap Surgery', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$flapsurgery',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}
else if($_POST['FlapSurgery'] && $res4==0  && $flapsurgery=='bone graft')

{

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='bone graft'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];


$res4=$restf;

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Flap Surgery', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$flapsurgery',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}
else{}
?>">

              <input type="submit" name="FlapSurgery" id="FlapSurgery"  value="Flap Surgery"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>


               <td><label for="checkbox5"></label></td>

            <td><input type="text" name="flapsurgery" id="flapsurgery" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/></td>  

			<td><label for="checkbox5"></label></td>

            

     <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth'];  $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and  note_other = '$others $others1' and treatmentname = 'Curettage' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$curettage'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['Curettage'] && $res4==0 && $curettage=='')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$res4=$res3*1500;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Curettage', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$curettage',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}
else if($_POST['Curettage'] && $res4==0  && $curettage=='full mouth')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='curettage full mouth'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];


$res4=$restf;

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Curettage', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$curettage',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}
else if($_POST['Curettage'] && $res4==0 && $curettage=='sectional')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='curettage sectional'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];


$res4=$restf;

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Curettage', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$curettage',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}
else{}
?>">

              <input type="submit" name="Curettage" id="Curettage"  value="Curettage"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>

			
			<td><input type="text" name="curettage" id="curettage" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/>
			
			 </td>

	</tr>
	
	<tr>

            <td>&nbsp;</td>

            <td><a href="" onclick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Implant' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$implant'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['Implant'] && $res4==0 && $implant=='ADIN')

{


$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='ADIN'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];

$res4=$restf * $res3;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Implant', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$implant',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());



}
else if($_POST['Implant'] && $res4==0 && $implant=='noble biocare')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='noble biocare'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];
$res4=$restf * $res3;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Implant', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$implant',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());



}
else if($_POST['Implant'] && $res4==0 && $implant=='bone graft')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='bone graft'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];
$res4=$restf * $res3;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Implant', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$implant',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());




}

else{}
?>">

              <input type="submit" name="Implant" id="Implant"  value="Implant"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>


               <td><label for="checkbox5"></label></td>

            <td><input type="text" name="implant" id="implant" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/></td>  

			<td><label for="checkbox5"></label></td>

            

     <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth'];  $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and  note_other = '$others $others1' and treatmentname = 'Preventive Measure' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$preventivemeasure'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['Preventive Measure'] && $res4==0  && $preventivemeasure=='fluoride application')

{

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='fluoride application'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$rest4=$getsqlvalue['amount'];


$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Preventive Measure', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}
else if($_POST['Preventive Measure'] && $res4==0  && $preventivemeasure=='pit and fissure sealent')

{

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='pit and fissure sealent'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$rest4=$getsqlvalue['amount'];


$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Preventive Measure', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}
else{}
?>">

              <input type="submit" name="Preventive Measure" id="Preventive Measure"  value="Preventive Measure"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>

			
			<td><input type="text" name="preventivemeasure" id="preventivemeasure" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/>
			
			 </td>

	</tr>
	
	
	<tr>

            <td>&nbsp;</td>

            <td><a href="" onclick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Implant' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$implant'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['PostCore'] && $res4==0 && $postcore=='screw')

{
$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='screw'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];
$res4=$restf * $res3;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Post&Core', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$postcore',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());



}
else if($_POST['PostCore'] && $res4==0 && $postcore=='fiber')

{

$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='fiber'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restf=$getsqlvalue['amount'];
$res4=$restf * $res3;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Post&Core', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$postcore',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());



}

else{}
?>">

              <input type="submit" name="PostCore" id="PostCore"  value="Post&Core"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>


               <td><label for="checkbox5"></label></td>

            <td><input type="text" name="postcore" id="postcore" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/></td>  

			<td><label for="checkbox5"></label></td>

            

     <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth'];  $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and  note_other = '$others $others1' and treatmentname = 'Polishing' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['Polishing'] && $res4==0)

{

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='polishing'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$rest4=$getsqlvalue['amount'];

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Polishing', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$rest4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}

else{}
?>">

              <input type="submit" name="Polishing" id="Polishing"  value="Polishing"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>
			
			<td> 
			  <a href="" onclick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Incision & Drainage' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['ID'] && $res4==0 && $_POST['cfteeth']!='')

{

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='incision & drainage'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$res4=$getsqlvalue['amount'];

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Incision & Drainage', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());



}

else if($_POST['ID'] && $res4==0 && $_POST['cfteeth']=='')

{

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='incision & drainage'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$res4=$getsqlvalue['amount'];


$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Incision & Drainage', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());



}?>">

              <input type="submit" name="ID" id="ID"  value="Incision & Drainage"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a>
	</td>

		

	</tr>
	
	<tr>

            <td>&nbsp;</td>

            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth'];  $id=$_GET['patientid']; 
			
			
			
			
			$sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Operculectomy' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['Operculectomy'] && $res4==0 && $_POST['cfteeth']!='')

{

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='operculectomy'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$res4=$getsqlvalue['amount'];

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Operculectomy', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}

else if($_POST['Operculectomy'] && $res4==0 && $_POST['cfteeth']=='')

{
$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='operculectomy'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$res4=$getsqlvalue['amount'];

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Operculectomy', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

}?>">

              <input type="submit" name="Operculectomy" id="Operculectomy"  value="Operculectomy"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>


               <td><label for="checkbox5"></label></td>

            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth']; $id=$_GET['patientid']; $sql1=mysqli_query($dbcnx,"select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Gingivectomy' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());

$res4=mysqli_num_rows($sql1);

if($res4>0)

{

$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";

}

else if($_POST['Gingivectomy'] && $res4==0 && $_POST['cfteeth']!='')

{



$res2=substr_count($cfteeth,',');

$res3=$res2+1;

$getsql=mysqli_query($dbcnx,"select amount from treatmentcharges where treatmentname='gingivectomy'") or die("select error".mysqli_error());
$getsqlvalue=mysqli_fetch_array($getsql, MYSQLI_ASSOC);
$restt=$getsqlvalue['amount'];

$res4=$restt * $res3;

$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Gingivectomy', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";

$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());


}

else{}?>">

              <input type="submit" name="Gingivectomy" id="Gingivectomy"  value="Gingivectomy"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>

            </a> </td>

					
			

	</tr>

          

        

        </table></td>

      </tr>

    </table>  </td>

      </table> 

   





</td>

  </tr>

</table>



<table align="center">

 <tr>

<td>

 </a>Date&nbsp;&nbsp; :&nbsp;&nbsp;<input type="text_box" name="treatmentdate" class="tcal"  value="<?php date_default_timezone_set("Asia/Calcutta"); $clinicname=$_SESSION['clinicname'];  $resd=date('d-m-Y');
	$id=$_GET['patientid'];
	$sqldi=mysqli_query($dbcnx,"select max(id) as cid from treatmentplan where clinicname='$clinicname' and patientid='$id'")or die("select error".mysqli_error());
	$resdi=mysqli_fetch_array($sqldi, MYSQLI_ASSOC);
	$resdis=$resdi['cid'];
	 $sqld=mysqli_query($dbcnx,"select id,treatmentdate,clinicname from treatmentplan where clinicname='$clinicname' and id='$resdis'")or die("select error".mysqli_error());
	$resdata=mysqli_fetch_array($sqld, MYSQLI_ASSOC);  if($resdata['treatmentdate']==''){ echo $resd;} else{echo date('d-m-Y',strtotime($resdata['treatmentdate'])); }?>" style="width:135px;height:30px;font-weight:bold;color:#9999FF;" />&nbsp;&nbsp; </td>  

      <td>Doctor Name &nbsp;&nbsp;:&nbsp;&nbsp;<select name="doctorname" style="width:155px;height:40px;font-weight:bold;color:#333333"> <option value="<?php $id=$_GET['patientid']; 

$sql=mysqli_query($dbcnx,"select patientid,doctorname from patient_registeration where patientid='$id'") or die("select error".mysqli_error());

$result=mysqli_fetch_array($sql); echo $result['doctorname'];?>"><?php echo $result['doctorname'];?></option><?php $docsql=mysqli_query($dbcnx,"select doctorname from doctorinfo where status='Active'") or die("select error".mysqli_error());
while($docdata=mysqli_fetch_array($docsql, MYSQLI_ASSOC))
{
echo"<option value='{$docdata['doctorname']}'>{$docdata['doctorname']}</option>";
}?>
</select>  </td>

        </tr>

	   <tr> <td align="center"> <a href="patient_clinical_old?id=<?php echo $_GET['patientid'];?>"><input type="button" name="" value="Cancel"  style="width:70px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<td align="center"><a href="estimate_old?patientid=<?php echo $_GET['patientid'];?>" style="cursor:pointer;"><input type="button" name="" value="Save" style="width:70px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td> </tr>

	   </table>

</form>









 <div align="right"><button href="#collapse2" class="nav-toggle" style="color:#666666"><font color="#9999FF"><strong>Rx Plan</strong></font><img src="images/viewdetails.png" height="18" width="18" title="View details" /></button><a href="treatmentplanprint?patientid=<?php echo $_GET['patientid'];?>" style="text-decoration:none" target='_blank'><img src="images/printer.png" height="18" width="18" /></a></div>

 <div id="collapse2" style="display:block;">

 <p>

<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>

  <tr class="headtr">

     <td width="8%" class="heading1">&nbsp;Date</td>

	 <td width="22%" class="heading1">&nbsp;Doctor Name</td>

      <td width="14%" class="heading1">&nbsp;Treatment Name</td>

	  <td width="10%" class="heading1">&nbsp;Amount</td>

	  <td width="15%" class="heading1">&nbsp;Tooth No </td>

          <td width="15%" class="heading1">&nbsp;Notes</td>

	    <td width="8%"  align="center" class="heading1">Delete</td>

		 <td width="8%" align="center" class="heading1">Print</td>

  </tr>

 

  <?php

    include 'config.php';

   date_default_timezone_set("Asia/Calcutta");
	mysqli_query($dbcnx,"DROP TABLE totaltreatmentplan");

	mysqli_query($dbcnx,"DROP TABLE temptreatmentplan");

if(isset($_POST['name']))

    $names = explode(" ", $_POST['name']);

	$id=$_GET['patientid'];

  $query2 ="create table temptreatmentplan(select id,patientid,patientname,treatmentname,auto_value,teeth,doctorname,treatmentdate,note_other,clinicname,amount from treatmentplan  where  clinicname='$clinicname'  order by id desc)" ;

  $result1=mysqli_query($dbcnx,$query2)or die("Select error".mysqli_error());

	$clinicname=$_SESSION['clinicname'];

  
  $query1 ="create table totaltreatmentplan(select id,patientid,patientname,treatmentname,auto_value,teeth,doctorname,treatmentdate,note_other,clinicname,amount,estimateoption from treatmentplan where patientid = '$id'  and clinicname='$clinicname'  order by id desc)" ;

  $result=mysqli_query($dbcnx,$query1)or die("Select error".mysqli_error());

   $tbl_name="totaltreatmentplan";    

     $targetpage = "treatment_plan_old"; 

	 include("oldpagefunction.php");

   $check=mysqli_num_rows($result);

  if($check==0)

						{

						$Msg1="<font color='#CC3300'>No Records Found!</font>";

		              

		                 }else{	

while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))

{

$id=$fet['id'];

$patientid=$fet['patientid'];

$patientname=$fet['patientname'];

$treatmentname=$fet['treatmentname'];

$auto_value=$fet['auto_value'];

$teeth=$fet['teeth'];

$doctorname=$fet['doctorname']; 

$treatmentdate=date('d-m-Y',strtotime($fet['treatmentdate']));

$note_other=$fet['note_other'];

$amount=$fet['amount'];



 if($treatmentname=='' && $note_other!='')

 {

   echo " <tr class='headinnertr'>

                                              <td class='headinnerpad'>$treatmentdate</td>


											    <td class='headinnerpad'>$doctorname</td>

										   <td class='headinnerpad' >$note_other</td>

										    <td class='headinnerpad' >$amount</td>

										    <td class='headinnerpad'><div class='teet'><a href=\"javascript:alert('Tooth No: $teeth')\">$teeth</a></div></td>

											<td class='headinnerpad'>$auto_value</td>

											  <td class='headinnerpadimage'>

											  <a href=\"treatment_plan_old?action=delete&patientid=$patientid&id=$id\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>	

											  

											    <td class='headinnerpadimage'><a href=\"treatprint?id=$id\" target='_blank'><img src='images/printer.png' height='18' width='18' /></a></td>	

										 						 	

														 	

										

								</tr>";

								}

								else if($treatmentname!='' && $note_other!='')

								{

								echo " <tr class='headinnertr'>

                                              <td class='headinnerpad'>$treatmentdate</td>

											    <td class='headinnerpad'>$doctorname</td>

										   <td class='headinnerpad' >$treatmentname</td>

										     <td class='headinnerpad' >$amount</td>

										    <td class='headinnerpad'><div class='teet'><a href=\"javascript:alert('Tooth No: $teeth')\">$teeth</a></div></td>

											<td class='headinnerpad'>$auto_value $note_other</td>

											  <td class='headinnerpadimage'>

											  <a href=\"treatment_plan_old?action=delete&patientid=$patientid&id=$id\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>	

											  

											    <td class='headinnerpadimage'><a href=\"treatprint?id=$id\" target='_blank'><img src='images/printer.png' height='18' width='18' /></a></td>	

										 						 	

														 	

										

								</tr>";

								}

								else

								{

								}

								

  

  

 

 }} ?>

</table>

<center> <?php if($Msg1!='') echo $Msg1; ?></center> 

</form>

<?=$pagination ?> </p></div>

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

alert("Treatment Plan Details Are Successfully Saved-Thank You");

return true;

}
</script>