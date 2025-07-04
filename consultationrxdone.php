<?php 
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
$clinicname=$_SESSION['clinicname'];
include("config.php");
include 'header1.php'; 
error_reporting(1);
session_start();
$res3=implode(',', $_POST['others']);
$others =  $_POST['text'];
$others1 =  $_POST['text1'];
$rad = $_POST['radio'];
$res1=implode(',', $_POST['jqdemo']);
//echo $res1;
$fill = $_POST['filling'];
$prosthesis = $_POST['prosthesis'];
$ortho = $_POST['ortho'];
$esthetic = $_POST['esthetic'];
$RCT=$_POST['RCT'];
$RCT1=$_POST['RCT1'];
$fill1 = $_POST['filling1'];
$prosthesis1 = $_POST['prosthesis1'];
$ortho1 = $_POST['ortho1'];
$esthetic1 = $_POST['esthetic1'];

$_SESSION['patientid']=$_GET['patientid'];
$id=$_SESSION['patientid'];
$sql=mysqli_query($dbcnx, "select patientid,patientname,clinicname,age,gender,createddate,doctorname from patient_registeration where patientid='$id' and clinicname='$clinicname'") or die("select error".mysqli_error());
$result=mysqli_fetch_array($sql, MYSQLI_ASSOC);
$patientname=$result['patientname'];
$result1=$result['clinicname'];
$patientid=$_POST['patientid'];
$treatment = $_POST['treatment'];
$doctorname=$_POST['doctorname'];
$clinicname=$_POST['clinicname'];
$paymentdate=$_POST['paymentdate'];
$amount=$_POST['amount'];
$resdp=$_POST['resdp'];
$cfteeth=$_POST['cfteeth'];
date_default_timezone_set('Asia/Calcutta');

$sql21=mysqli_query($dbcnx, "select doctorname,clinicname,mobileno,email from doctorinfo where   doctorname='$doctorname' and  clinicname='$result1' and  mobileno='$mobileno' and  email='$email'") or die("select error".mysqli_error());
$res21=mysqli_num_rows($sql21);
if($exqquery ||  $exqqueryf || $exqqueryp || $exqqueryo || $exqquerye || $exqqueryr || $exqqueryfc || $exqquerypc || $exqqueryoc || $exqqueryec || $exqqueryrc && $res21>0)
{
$emsg="<font color='#CC3300'>doctor information already exists</font>";
}
else if($exqquery || exqqueryf || $exqqueryp || $exqqueryo || $exqquerye || $exqqueryr || $exqqueryfc || $exqquerypc || $exqqueryoc || $exqqueryec || $exqqueryrc &&  $res21==0)
{
$ins1="insert into doctorinfo set
                 
				  doctorname='$doctorname',
				  clinicname='$result1',
				  mobileno='$mobileno',
				  email='$email',
				  createddate=date('Y-M-D'),
				  createdperson='$username',
				  status='Active'";
$exqquery2=mysqli_query($dbcnx, $ins1) or die("insert error".mysqli_error());
}
else
{
}

if($exqquery || exqqueryf || $exqqueryp || $exqqueryo || $exqquerye || $exqqueryr || $exqqueryfc || $exqquerypc || $exqqueryoc || $exqqueryec || $exqqueryrc || $exqquery2 || $exqquery5)
{
}

if(isset($_GET['action'])=="submit")
{
$did=$_GET['patientid'];
$did1=$_GET['id'];

$sql="delete from treatmentdone where patientid='$did' and id='$did1'";
$exqquery1=mysqli_query($dbcnx, $sql) or die("delete error".mysqli_error());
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

 

<div id="centercontent">
<div class="smallmenu"></div>

<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
 
   <td align="left" valign="top" class="rightmidlarge">
      
<style>
.error {
    color: #FB3A3A;
    display: inline-block;
    
	padding: 0;
    text-align: left;
   
}
</style>

   <form method="POST" id="cms" action="">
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
  <div align="left"><strong>Treatment Plan</strong></div>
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
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
	$id=$_SESSION['patientid'];
    $query1 ="select id,patientid,patientname,treatmentname,auto_value,teeth,doctorname,treatmentdate,note_other,clinicname,amount,estimateoption from totaltreatmentplan where patientid = '$id'  and clinicname='$clinicname' and estimateoption='' order by id desc" ;
  $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());
 
   $tbl_name="totaltreatmentplan";    
     $targetpage = "consultationrxdone.php"; 
	 include("pagefunction.php");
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
$teeth=$fet['teeth'];
$doctorname=$fet['doctorname']; 
$treatmentdate=$fet['treatmentdate'];
$note_other=$fet['note_other'];
$amount=$fet['amount'];

 ?>
   <tr class='headinnertr'>
                                              <td class='headinnerpad'><?php echo $fet['treatmentdate'];?></td>
											    <td class='headinnerpad'><?php echo $fet['doctorname'];?></td>
										   <td class='headinnerpad' ><?php echo $fet['treatmentname'];?></td>
										      <td class='headinnerpad' ><?php echo $fet['amount'];?></td>
										    <td class='headinnerpad'><?php echo"<div class='teet'><a href=\"javascript:alert('Tooth No: $teeth')\">$teeth</a></div>";?></td>
											<td class='headinnerpad'><?php echo $fet['auto_value'];?> <?php echo $fet['note_other'];?></td>
											  <td class='headinnerpad' ><input type="checkbox" name="cfteeth[]" value="<?php echo $fet['teeth'];?>" /></a></td>				  
											    
										 						 	
														 	
										
								</tr>
  
  
 
<?php  }} ?>
<?php foreach($_POST['cfteeth'] as $cf)
  { $_SESSION['cfteeth']=$cf;  } ?>
</table><center> <? if($Msg!='') echo $Msg; ?></center>
 
 
 <div align="left"><strong>Treatment Done</strong></div>
 <center><?php if($emsg!=''){ echo $emsg;}?></center>       
<table width="100%" border="0" cellpadding="0" cellspacing="0" >
  
  <tr>
    <td>
     <table width="100%" border="0" cellspacing="0" cellpadding="0" >
  
  <tr>
          
    
    	
  <tr>
     <td colspan="4" align="left"  style="padding:3px; border-left:1px solid #2A3F00 ;border-right:1px solid #2A3F00 ;border-top:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00">
	
	<table width="100%" border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td><strong>Notes</strong> <input type="text" name="text1"  id="note_other" placeholder="If, Any other notes to specify here..."   style="width:800px;height:20px;font-weight:bold;color:#9999FF"/> &nbsp; <a href="" onClick="<?php session_start(); $id=$_SESSION['patientid'];  $cfteeth=$_SESSION['cfteeth']; $sqlf=mysqli_query($dbcnx, "select pat_type from treatmentplan where patientid='$id'") or die("select error".mysqli_error());
		$resd=mysqli_fetch_array($sqlf, MYSQLI_ASSOC);
		$resdp=$resd['pat_type'];
$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other='$others $others1'  and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['add'] && $res==0 && $_POST['cfteeth']!='')
{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other='$others $others1',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='$amount'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['add'] && $res==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other='$others $others1',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='$amount'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>"><input type="submit" name="add" id="add" value="Save"   style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
        </tr>
      <tr>
        <td><table width="100%" border="0" cellpadding="0" cellspacing="5">
          <tr>
            <td width="5%">&nbsp;</td>
            <td width="20%"><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth'];
			
			$sqlt=mysqli_query($dbcnx, "select * from treatmentcharges where clinicname='$clinicname' and username='$username'") or die("select error".mysqli_error());
			$rest=mysqli_fetch_array($sqlt, MYSQLI_ASSOC);
			$rests=$rest['cash1'];
			$restf=$rest['cash2'];
			$resto=$rest['cash3'];
			$restfp=$rest['cash4'];
			$reste=$rest['cash5'];
			$restt=$rest['cash6'];
			$restr=$rest['cash7'];
			$restp=$rest['cash8'];
			$restes=$rest['cash9'];
			$restsp=$rest['cash10'];
			$restc=$rest['cash11'];
			$restop=$rest['cash12'];
			$resti=$rest['cash13'];
			
			
			
$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Consultation' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Consultation'] && $res==0 && $_POST['cfteeth']!='')
{
$res6=$restc;
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Consultation',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='$res6'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Consultation'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
else if($_POST['Consultation'] && $res==0 && $_POST['cfteeth']=='')
{
$res6=$restc;
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Consultation',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='$res6'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Consultation'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
?>">
              <input type="submit" name="Consultation"  id="Consultation" value="Consultation"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>
            </a></td>



			
            <td width="7%">&nbsp;</td>
            <td width="20%"><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth'];
$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Extraction' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Extraction'] && $res==0 && $_POST['cfteeth']!='')
{
$res4=substr_count($cfteeth,',');
$res5=$res4+1;
$res6=$res5*$reste;
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Extraction',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='$res6'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Extraction'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
else if($_POST['Extraction'] && $res==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Extraction',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='$amount'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Extraction'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
?>"><input type="submit" name="Extraction"  id="Extraction" value="Extraction"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>





			
            <td width="7%">&nbsp;</td>
            <td width="20%"> <a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth'];
$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'RCT' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id' and auto_value = '$RCT'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['RCTad'] && $res==0 && $_POST['cfteeth']!='')
{
$res4=substr_count($cfteeth,',');
$res5=$res4+1;
$res6=$res5*$restr;
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'RCT',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value='$RCT',amount='$res6'";
$exqqueryr=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'RCT'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
else if($_POST['RCTad'] && $res==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'RCT',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value='$RCT',amount='$amount'";
$exqqueryr=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'RCT'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
$sql2=mysqli_query($dbcnx, "select clinicname,RCT,status from treat_plan_notes where clinicname='$result1' and RCT='$RCT' and status='Active' ") or die("select error".mysqli_error());
$res3=mysqli_num_rows($sql2);
if($exqqueryr && $res3>0)
{
}
else if($exqqueryr && $res3==0)
{
$ins2="insert into treat_plan_notes set

                    clinicname='$result1',
					 RCT='$RCT',
					 createddate=date('d-m-y'),
					 status='Active'
					 ";
$exqquery5=mysqli_query($dbcnx, $ins2) or die("insert error".mysqli_error());
}
else
{
}

?>"><input type="submit" name="RCTad" id="RCTad" value="RCT"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>


			 <td width="21%"><input type="text" name="RCT" id="RCT" style="width:135px; height:20px;font-weight:bold;color:#9999FF;"/>
			   <a  style="cursor:pointer" onClick="window.open('updaterct','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false>&nbsp;<img src="images/1349441595_document_edit.png" height="18" width="20" /></a></td>
            </tr>
          <tr>
            <td>&nbsp;</td>
            <td width="20%"><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth'];
$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Filling' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id' and auto_value='$fill'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Filling'] && $res==0 && $_POST['cfteeth']!='')
{
$res4=substr_count($cfteeth,',');
$res5=$res4+1;
$res6=$res5*$restf;
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Filling',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value='$fill',amount='$res6'";
$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Filling'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
else if($_POST['Filling'] && $res==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Filling',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value='$fill',amount='$amount'";
$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Filling'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
$sql2=mysqli_query($dbcnx, "select clinicname,filling,status from treat_plan_notes where clinicname='$result1' and filling='$fill' and status='Active' ") or die("select error".mysqli_error());
$res3=mysqli_num_rows($sql2);
if($exqqueryf && $res3>0)
{
}
else if($exqqueryf && $res3==0)
{
$ins2="insert into treat_plan_notes set

                    clinicname='$result1',
					filling='$fill',
					createddate=date('d-m-y'),
					 status='Active'
					 ";
$exqquery5=mysqli_query($dbcnx, $ins2) or die("insert error".mysqli_error());
}

?>"><input type="submit" name="Filling"  id="Filling" value="Filling"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>



            <td>&nbsp;</td>
            <td><input type="text" name="filling" id="filling"  style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/><a  style="cursor:pointer" onClick="window.open('updatefilling','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false>&nbsp;<img src="images/1349441595_document_edit.png" height="18" width="18" /></a></td>
            <td><label for="checkbox5"></label></td>
            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth'];
$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Prosthesis' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id' and  auto_value='$prosthesis'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Prosthesis'] && $res==0 && $_POST['cfteeth']!='')
{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Prosthesis',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value='$prosthesis'";
$exqqueryp=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Prosthesis'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
else if($_POST['Prosthesis'] && $res==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Prosthesis',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value='$prosthesis'";
$exqqueryp=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Prosthesis'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
$sql2=mysqli_query($dbcnx, "select clinicname,prosthesis,status from treat_plan_notes where clinicname='$result1'  and prosthesis='$prosthesis' and status='Active' ") or die("select error".mysqli_error());
$res3=mysqli_num_rows($sql2);
if($exqqueryp && $res3>0)
{
}
else if($exqqueryp && $res3==0)
{
$ins2="insert into treat_plan_notes set

                    clinicname='$result1',
					prosthesis='$prosthesis',
					 createddate=date('d-m-y'),
					 status='Active'
					 ";
$exqquery5=mysqli_query($dbcnx, $ins2) or die("insert error".mysqli_error());
}
else
{
}
?>"><input type="submit" name="Prosthesis"  id="Prosthesis" value="Prosthesis"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>


            
            <td colspan="2"><input type="text" name="prosthesis" id="prosthesis" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/><a  style="cursor:pointer" onClick="window.open('updateprosthesis?patientid=<?php echo $patientid; ?>','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false>&nbsp;&nbsp;<img src="images/1349441595_document_edit.png" height="18" width="18"> </a></td>
            </tr>
            <tr>
            <td>&nbsp;</td>
            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth'];
$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment='Ortho' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id' and auto_value='$ortho'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Ortho'] && $res==0 && $_POST['cfteeth']!='')
{
$res6=$resto;
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other='$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value='$ortho',amount='$res6'";
$exqqueryo=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
else if($_POST['Ortho'] && $res==0 && $_POST['cfteeth']=='')
{
$res6=$resto;
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other='$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value='$ortho',amount='$res6'";
$exqqueryo=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
else
{
}
$sql2=mysqli_query($dbcnx, "select clinicname,ortho,status from treat_plan_notes where clinicname='$result1' and ortho='$ortho' and status='Active' ") or die("select error".mysqli_error());
$res3=mysqli_num_rows($sql2);
if($exqqueryo && $res3>0)
{
}
else if($exqqueryo && $res3==0)
{
$ins2="insert into treat_plan_notes set

                    clinicname='$result1',
					ortho='$ortho',
					createddate=date('d-m-y'),
					 status='Active'
					 ";
$exqquery5=mysqli_query($dbcnx, $ins2) or die("insert error".mysqli_error());
}
else
{
}
?>"><input type="submit" name="Ortho" id="Ortho" value="Ortho"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
            <td>&nbsp;</td>
            <td><input type="text" name="ortho" id="ortho" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/>&nbsp;<a  style="cursor:pointer" onClick="window.open('updateortho','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/1349441595_document_edit.png" height="18" width="18"> </a></td>
            <td><label for="checkbox5"></label></td>
            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth'];
$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Esthetic' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id' and auto_value='$esthetic'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Esthetic'] && $res==0 && $_POST['cfteeth']!='')
{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Esthetic',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value='$esthetic'";
$exqquerye=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Esthetic'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
else if($_POST['Esthetic'] && $res==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Esthetic',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value='$esthetic'";
$exqquerye=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Esthetic'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
$sql2=mysqli_query($dbcnx, "select clinicname,esthetic,status from treat_plan_notes where clinicname='$result1'  and esthetic='$esthetic' and status='Active' ") or die("select error".mysqli_error());
$res3=mysqli_num_rows($sql2);
if($exqquerye && $res3>0)
{
}
else if($exqquerye && $res3==0)
{
$ins2="insert into treat_plan_notes set

                    clinicname='$result1',
					 esthetic='$esthetic',
					 createddate=date('d-m-y'),
					 status='Active'
					 ";
$exqquery5=mysqli_query($dbcnx, $ins2) or die("insert error".mysqli_error());
}
else
{
}
?>"><input type="submit" name="Esthetic" id="Esthetic"  value="Esthetic"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
            
            <td colspan="2"><input type="text" name="esthetic" id="esthetic" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/>&nbsp;&nbsp;<a  style="cursor:pointer" onClick="window.open('updateesthetic','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/1349441595_document_edit.png" height="18" width="18"> </a></td>
            </tr>
               <tr>
            <td>&nbsp;</td>
            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth'];
$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Scaling' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Scaling'] && $res==0 && $_POST['cfteeth']!='')
{
$res6=$rests;
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Scaling',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='$res6'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Scaling'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
else if($_POST['Scaling'] && $res==0 && $_POST['cfteeth']=='')
{
$res6=$rests;
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Scaling',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='$res6'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Scaling'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
?>">
              <input type="submit" name="Scaling" id="Scaling"  value="Scaling"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>
            </a></td>



               <td><label for="checkbox5"></label></td>
            <td><a href="" onclick="<?php $cfteeth=$_SESSION['cfteeth'];
$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Impression' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Impression'] && $res==0 && $_POST['cfteeth']!='')
{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Impression',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Impression'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
else if($_POST['Impression'] && $res==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Impression',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Impression'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
?>">
              <input type="submit" name="Impression"  id="Impression" value="Impression"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>
            </a></td>
			<td><label for="checkbox5"></label></td>
            <td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth'];
$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'OPG' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['OPG'] && $res==0 && $_POST['cfteeth']!='')
{
$res6=$restop;
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'OPG',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='$res6'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'OPG'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
else if($_POST['OPG'] && $res==0 && $_POST['cfteeth']=='')
{
$res6=$restop;
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'OPG',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='$res6'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'OPG'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
?>"><input type="submit" name="OPG" id="OPG"  value="OPG"  style="width:85px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a> <a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth'];
$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'IOPA' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['IOPA'] && $res==0 && $_POST['cfteeth']!='')
{
$res4=substr_count($cfteeth,',');
$res5=$res4+1;
$res6=$res5*$resti;
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'IOPA',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='$res6'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'IOPA'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
else if($_POST['IOPA'] && $res==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'IOPA',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='$amount'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'IOPA'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
?>"><input type="submit" name="IOPA" id="IOPA"  value="IOPA"  style="width:85px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a> </td>
			<td><a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth'];
$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Flap Surgery' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['FlapSurgery'] && $res==0 && $_POST['cfteeth']!='')
{
$res6=$restfp;
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Flap Surgery',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='$res6'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Flap Surgery'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
else if($_POST['FlapSurgery'] && $res==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Flap Surgery',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='$amount'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Flap Surgery'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
?>"><input type="submit" name="FlapSurgery" id="FlapSurgery"  value="Flap Surgery"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
	</tr>
          
        
        </table></td>
      </tr>
    </table>    </td>
      </table> 

</td>
  </tr>
  
</table>
<table align="center">
<tr>
      
	      <td><input type="text" name="paymentdate"  value="<?php echo date('d-m-Y');?>" style="width:135px;height:20px;font-weight:bold;color:#9999FF;" />&nbsp;&nbsp;<input type="text" name="doctorname" id="doctorname" value="<?php $id=$_SESSION['patientid']; $sql=mysqli_query($dbcnx, "select patientid,patientname,clinicname,age,gender,createddate,doctorname from patient_registeration where patientid='$id' and clinicname='$clinicname'") or die("select error".mysqli_error());
$result=mysqli_fetch_array($sql, MYSQLI_ASSOC);  echo $result['doctorname']; ?>"  placeholder="Doctorname" style="width:135px;height:20px;font-weight:bold;color:#9999FF;" /> <a  style="cursor:pointer" onClick="window.open('newdoctor','popup','width=810,height=450,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/1349441595_document_edit.png" height="18" width="22" /></a>&nbsp;</td>    
	 
             <td>&nbsp <a href="" onClick="<?php $cfteeth=$_SESSION['cfteeth'];
$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,note_other,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$resdp' and type = '$res3' and teeth = '$cfteeth' and  paymentdate = '$paymentdate' and  note_other='$others $others1'  and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['adds'] && $res==0 && $_POST['cfteeth']!='')
{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3',teeth = '$cfteeth', paymentdate = '$paymentdate', note_other='$others $others1',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='$amount'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['adds'] && $res==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentdone set pat_type = '$resdp',type = '$res3', paymentdate = '$paymentdate', note_other='$others $others1',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='$amount'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>"><input type="submit" name="adds" id="adds" value="Save"   style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a>&nbsp;&nbsp;<input type="button" name="" value="Close" onclick="window.close()" style="width:50px;height:30px;font-weight:bold;align:center" />
             </td>
       </tr>
	   </table>

</form>
<br />

  
 

<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
  <tr class="headtr">
 
   <td width="10%" class="heading1">&nbsp;Date</td>
   <td width="20%" class="heading1">Doctor Name </td>
   <td width="21%" class="heading1">Treatment Name </td>
   <td width="8%" class="heading1">Amount</td>
   <td width="10%" class="heading1">Tooth No</td>
    <td width="15%" class="heading1">Notes</td>
   	<td width="6%" class="heading1" align="center">Manage</td>
    <td width="10%" class="heading1" align="center" >Print</td>
  </tr>
	
  <?php
  include 'config.php';
   mysqli_query($dbcnx, "DROP TABLE totaltreatmentdone");
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
	$id=$_SESSION['patientid'];
  $query1 ="create table totaltreatmentdone(select id,patname,patientid,treatment,teeth,note_other,auto_value,paymentdate,doctorname,clinicname,amount from treatmentdone where patientid='$id' and clinicname='$clinicname' order by id desc)";
   $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());
    $tbl_name="totaltreatmentdone";    
     $targetpage = "consultationrxdone"; 
	 include("pagefunction.php");
   $check=mysqli_num_rows($result);
  if($check==0)
						{
						$Msg1="<font color='#CC3300'>No Records Found!</font>";
		              
		                 }else{	
while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))
{
$id=$fet['id'];
 $patname=$fet['patname']; 
 $patientid=$fet['patientid'];
   $treatment=$fet['treatment'];
 $teeth=$fet['teeth'];
 $note_other=$fet['note_other']; 
$auto_value=$fet['auto_value'];
$doctorname=$fet['doctorname'];
$amount=$fet['amount'];
  $paymentdate=str_replace('01-01-70','-',$fet['paymentdate']);
    echo " <tr class='headinnertr'>
                                           
										   <td class='headinnerpad' >$paymentdate</td>
										   <td class='headinnerpad' >$doctorname</td>
										    <td class='headinnerpad' >$treatment</td>
											 <td class='headinnerpad' >$amount</td>
											    <td class='headinnerpad' ><div class='teet'><a href=\"javascript:alert('Tooth No: $teeth')\">$teeth</a></div></td>									<td class='headinnerpad' >$auto_value$note_other</td>
											 										 	
											  <td class='headinnerpadimage'><a href=\"consultationrxdone?action=submit&patientid=$patientid&id=$id\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>	
											  	  <td class='headinnerpadimage'><a href=\"treatdoneprint?id=$id\" target='_blank'><img src='images/printer.png' height='18' width='18'/></a></td>	
										 						 	
										
								</tr>";
  
  
 
 }} ?>
</table><center> <? if($Msg1!='') echo $Msg1; ?></center>  

 
 
 
 

</form>
<br /><br /><br />
<?=$pagination ?>
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
