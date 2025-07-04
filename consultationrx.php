<?php 
session_start();
error_reporting(1);
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
$clinicname=$_SESSION['clinicname'];
include 'header1.php';
include 'config.php';
$_SESSION['patientid']=$_GET['patientid'];
$id=$_SESSION['patientid'];
$sql=mysqli_query($dbcnx, "select patientid,patientname,age,gender,createddate,clinicname,doctorname from patient_registeration where patientid='$id' and clinicname='$clinicname'") or die("select error".mysqli_error());
$result=mysqli_fetch_array($sql, MYSQLI_ASSOC);
$username=$_SESSION['username'];


$others = $_POST['text'];
$others1 = $_POST['text1'];
//echo $others;
$rad =$_POST['radio'];
$teeth=implode(',', $_POST['teeth']);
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
$patientid=$_POST['patientid'];
$patientname=$result['patientname'];
$result3=$result['clinicname'];
$cfteeth=$_POST['cfteeth'];
$treatmentdate=$_POST['treatmentdate'];
$treatmentname = $_POST['treatmentname'];
$treatmentname1=$_POST['treatmentname1'];
$doctorname = $_POST['doctorname'];
$clinicname=$_POST['clinicname'];
$amount=$_POST['amount'];
$resdp=$_POST['resdp'];
date_default_timezone_set('Asia/Calcutta');
 $sql1=mysqli_query($dbcnx, "select doctorname,clinicname from doctorinfo where  doctorname='$doctorname' and clinicname='$clinicname'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($exqquery ||  $exqqueryf || $exqqueryp || $exqqueryo || $exqquerye || $exqqueryr || $exqqueryfc || $exqquerypc || $exqqueryoc || $exqqueryec || $exqqueryrc && $res>0)
{
$emsg="<font color='#CC3300'>doctor information already exists</font>";
}
else if($exqquery || exqqueryf || $exqqueryp || $exqqueryo || $exqquerye || $exqqueryr || $exqqueryfc || $exqquerypc || $exqqueryoc || $exqqueryec || $exqqueryrc  && $res==0)
{
$ins1="insert into doctorinfo set
                 
				  doctorname='$doctorname',
				  clinicname='$result3',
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
if($exqquery || exqqueryf || $exqqueryp || $exqqueryo || $exqquerye || $exqqueryr || $exqqueryfc || $exqquerypc || $exqqueryoc || $exqqueryec || $exqqueryrc ||  $exqquery2)
{

}

if(isset($_GET['action'])=="submit")
{
$did=$_GET['patientid'];
$did1=$_GET['id'];

$sql="delete from treatmentplan where patientid='$did' and id='$did1'";
$exqquery4=mysqli_query($dbcnx, $sql) or die("delete error".mysqli_error());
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


    

<div id="centercontent">

 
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
   <form name="" method="post" id="cms" action="">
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
	 
  <div align="left"><strong>Findings</strong></div>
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
 
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
  $query1 ="select id,patientid,cfdate,teeth,note,note_other,auto_value,clinicname from totalpatientclinical where patientid='$id' and clinicname='$clinicname' order by id desc";
   $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());
	 $tbl_name="totalpatientclinical";    
     $targetpage = "consultationrx"; 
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
$date=$fet['cfdate'];
$teeth=$fet['teeth'];

$note=$fet['note'];
$noteother=$fet['note_other'];
$auto_value=$fet['auto_value'];
$res=substr_count($teeth, ',');
 //echo $res;?>
     <tr class='headinnertr'>
                                         
										   <td class='headinnerpad' ><?php echo $fet['cfdate'];?></td>
										    <td class='headinnerpad' ><?php echo $fet['note'];?></td>
											 <td class='headinnerpad'><?php echo"<div class='teet'><a href=\"javascript:alert('Tooth No: $teeth')\">$teeth</a></div>";?></td>
											  <td class='headinnerpad' ><?php echo $fet['auto_value'];?>  <?php echo $fet['noteother'];?><br></td>
											    <td class='headinnerpad' ><input type="checkbox"  name="cfteeth[]" value="<?php echo $fet['teeth'];?>" /></a></td>
											 										 	
											 										 	
											
				</tr>
						
  
   
  <?php  }} ?>
   <?php foreach($_POST['cfteeth'] as $cf)
  { $_SESSION['cfteeth']=$cf;  } ?>
</table>
<center> <?php if($Msg!='') echo $Msg; ?></center>
<?=$pagination ?>
   <div align="left"><strong>Treatment Plan</strong></div>     
 <center><?php if($emsg!=''){ echo $emsg; } ?></center>       
<table width="100%" border="0" cellpadding="0" cellspacing="0" >
  
  <tr>
    <td>
   <table width="100%" border="0" cellspacing="0" cellpadding="0" >
  
  <tr>
        
    
    	
  <tr>
     <td colspan="4" align="left" style="padding:3px; border-left:1px solid #2A3F00 ;border-top:1px solid #2A3F00 ;border-right:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00" >
	
	 <table width="100%" border="0" cellpadding="0" cellspacing="0">
	 <tr><td align="center"><strong><font color="#FF0000">I--Treatment Advised-----------------II--Next Option-----------------III--Temporary Option</font></strong></td></tr>
      <tr>
        <td><strong>Notes</strong> <input type="text" name="text1"  id="note_other" placeholder="Enter Your Notes first after click Your treatment Option..."   style="width:800px;height:20px;font-weight:bold;color:#9999FF"/> &nbsp;<a href="" onClick="<?php session_start(); $id=$_SESSION['patientid'];  $cfteeth=$_SESSION['cfteeth']; $sqlf=mysqli_query($dbcnx, "select pat_type from clinicalfinding where patientid='$id'") or die("select error".mysqli_error());
		$resd=mysqli_fetch_array($sqlf, MYSQLI_ASSOC);
		$resdp=$resd['pat_type'];
		$sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth'  and note_other='$others $others1' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['add'] && $res4==0 && $_POST['cfteeth']!='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
} else if($_POST['add'] && $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?>"><input type="submit" name="add" id="add" value="Save"   style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
        </tr>
      <tr>
        <td><table width="100%" border="0" cellpadding="0" cellspacing="5">
          <tr>
            <td width="5%">&nbsp;</td>
            <td width="20%"><a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth'];
			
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
			
			
			
			
			
			
			  $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Scaling' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Scaling'] && $res4==0 && $_POST['cfteeth']!='')
{
$res4=$rests;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Scaling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
} else if($_POST['Scaling'] && $res4==0 && $_POST['cfteeth']=='')
{
$res4=$rests;
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Scaling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?>">
<input type="submit" name="Scaling" id="Scaling"  value="Scaling"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Scaling' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and estimateoption='I'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Scalingta'] && $res4==0 && $_POST['cfteeth']!='')
{
$res4=$rests;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Scaling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4',estimateoption='I'";
$exqquerysta=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Scalingta'] && $res4==0 && $_POST['cfteeth']=='')
{
$res4=$rests;
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Scaling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4',estimateoption='I'";
$exqquerysta=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?>">
<input type="submit" name="Scalingta" id="Scalingta"  value="I"   style="width:3px;height:20px;"/></a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Scaling' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and estimateoption='II'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Scalingno'] && $res4==0 && $_POST['cfteeth']!='')
{
$res4=$rests;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Scaling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4',estimateoption='II'";
$exqquerysno=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}else if($_POST['Scalingno'] && $res4==0 && $_POST['cfteeth']=='')
{
$res4=$rests;
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Scaling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4',estimateoption='II'";
$exqquerysno=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?>">
<input type="submit" name="Scalingno" id="Scalingno"  value="II"   style="width:3px;height:20px;"/></a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Scaling' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and estimateoption='III'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Scalingto'] && $res4==0 && $_POST['cfteeth']!='')
{
$res4=$rests;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Scaling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4',estimateoption='III'";
$exqquerysto=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Scalingto'] && $res4==0 && $_POST['cfteeth']=='')
{
$res4=$rests;
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Scaling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4',estimateoption='III'";
$exqquerysto=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?>">
<input type="submit" name="Scalingto" id="Scalingto"  value="III"   style="width:3px;height:20px;"/></a></td>



			
            <td width="7%">&nbsp;</td>
            <td width="20%"><a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Extraction' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Extraction'] && $res4==0 && $_POST['cfteeth']!='')
{
$res2=substr_count($cfteeth,',');
$res3=$res2+1;
$res4=$res3*$reste;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Extraction', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Extraction'] && $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Extraction', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$amount'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?>"><input type="submit" name="Extraction"  id="Extraction" value="Extraction"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Extraction' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and estimateoption='I'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Extractionta'] && $res4==0 && $_POST['cfteeth']!='')
{
$res2=substr_count($cfteeth,',');
$res3=$res2+1;
$res4=$res3*$reste;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Extraction', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4',estimateoption='I'";
$exqqueryeta=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Extractionta'] && $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Extraction', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$amount',estimateoption='I'";
$exqqueryeta=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?>"><input type="submit" name="Extractionta"  id="Extractionta" value="I"   style="width:3px;height:20px;"/></a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Extraction' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and estimateoption='II'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Extractionno'] && $res4==0 && $_POST['cfteeth']!='')
{
$res2=substr_count($cfteeth,',');
$res3=$res2+1;
$res4=$res3*$reste;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Extraction', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4',estimateoption='II'";
$exqqueryeno=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Extractionno'] && $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Extraction', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$amount',estimateoption='II'";
$exqqueryeno=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?>"><input type="submit" name="Extractionno"  id="Extractionno" value="II"   style="width:3px;height:20px;"/></a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Extraction' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and estimateoption='III'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Extractionto'] && $res4==0 && $_POST['cfteeth']!='')
{
$res2=substr_count($cfteeth,',');
$res3=$res2+1;
$res4=$res3*$reste;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Extraction', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4',estimateoption='III'";
$exqqueryeto=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Extractionto'] && $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Extraction', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$amount',estimateoption='III'";
$exqqueryeto=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?>"><input type="submit" name="Extractionto"  id="Extractionto" value="III"  style="width:3px;height:20px;"/></a></td>



			
            <td width="7%">&nbsp;</td>
            <td width="20%"><a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'RCT' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value = '$RCT'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['RCTad']  && $res4==0 && $_POST['cfteeth']!='')
{
$res2=substr_count($cfteeth,',');
$res3=$res2+1;
$res4=$res3*$restr;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'RCT', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$RCT',amount='$res4'";
$exqqueryr=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['RCTad']  && $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'RCT', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$RCT',amount='$amount'";
$exqqueryr=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}

else
{
}
$sql2=mysqli_query($dbcnx, "select clinicname,RCT,status from treat_plan_notes where clinicname='$result1' and RCT='$RCT'  and  status='Active' ") or die("select error".mysqli_error());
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
}?>"><input type="submit" name="RCTad" id="RCTad" value="RCT"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'RCT' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value = '$RCT' and estimateoption='I'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['RCTadta']  && $res4==0 && $_POST['cfteeth']!='')
{
$res2=substr_count($cfteeth,',');
$res3=$res2+1;
$res4=$res3*$restr;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'RCT', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$RCT',amount='$res4',estimateoption='I'";
$exqqueryrta=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['RCTadta']  && $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'RCT', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$RCT',amount='$amount',estimateoption='I'";
$exqqueryrta=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>"><input type="submit" name="RCTadta" id="RCTadta" value="I"  style="width:3px;height:20px;"/></a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'RCT' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value = '$RCT' and estimateoption='II'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['RCTadno']  && $res4==0 && $_POST['cfteeth']!='')
{
$res2=substr_count($cfteeth,',');
$res3=$res2+1;
$res4=$res3*$restr;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'RCT', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$RCT',amount='$res4',estimateoption='II'";
$exqqueryrno=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['RCTadno']  && $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'RCT', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$RCT',amount='$amount',estimateoption='II'";
$exqqueryrno=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>"><input type="submit" name="RCTadno" id="RCTadno" value="II"  style="width:3px;height:20px;"/></a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'RCT' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value = '$RCT' and estimateoption='III'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['RCTadto']  && $res4==0 && $_POST['cfteeth']!='')
{
$res2=substr_count($cfteeth,',');
$res3=$res2+1;
$res4=$res3*$restr;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'RCT', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$RCT',amount='$res4',estimateoption='III'";
$exqqueryrto=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['RCTadto']  && $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'RCT', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$RCT',amount='$amount',estimateoption='III'";
$exqqueryrto=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>"><input type="submit" name="RCTadto" id="RCTadto" value="III"  style="width:3px;height:20px;"/></a>  </td>


			 <td width="21%"><input type="text" name="RCT" id="RCTa" style="width:135px; height:20px;font-weight:bold;color:#9999FF;"/>
			   <a  style="cursor:pointer" onClick="window.open('updaterct','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false>&nbsp;<img src="images/1349441595_document_edit.png" height="18" width="20" /></a></td>
            </tr>
          <tr>
            <td>&nbsp;</td>
            <td width="20%"><a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Filling' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$fill'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Filling'] &&   $res4==0 && $_POST['cfteeth']!='')
{
$res2=substr_count($cfteeth,',');
$res3=$res2+1;
$res4=$res3*$restf;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Filling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$fill',amount='$res4'";
$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Filling'] &&   $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Filling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$fill',amount='$amount'";
$exqqueryf=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
$sql2=mysqli_query($dbcnx, "select clinicname,filling,status from treat_plan_notes where clinicname='$result1' and filling='$fill'  and  status='Active' ") or die("select error".mysqli_error());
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
else
{
}

?>"><input type="submit" name="Filling"  id="Filling" value="Filling"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Filling' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$fill' and estimateoption='I'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Fillingta'] &&   $res4==0 && $_POST['cfteeth']!='')
{
$res2=substr_count($cfteeth,',');
$res3=$res2+1;
$res4=$res3*$restf;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Filling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$fill',amount='$res4',estimateoption='I'";
$exqqueryfta=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Fillingta'] &&   $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Filling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$fill',amount='$amount',estimateoption='I'";
$exqqueryfta=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>"><input type="submit" name="Fillingta"  id="Fillingta" value="I"  style="width:3px;height:20px;"/></a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Filling' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$fill' and estimateoption='II'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Fillingno'] &&   $res4==0 && $_POST['cfteeth']!='')
{
$res2=substr_count($cfteeth,',');
$res3=$res2+1;
$res4=$res3*$restf;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Filling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$fill',amount='$res4',estimateoption='II'";
$exqqueryfno=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Fillingno'] &&   $res4==0 && $_POST['cfteeth']=='')
{

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Filling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$fill',amount='$amount',estimateoption='II'";
$exqqueryfno=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>"><input type="submit" name="Fillingno"  id="Fillingno" value="II"  style="width:3px;height:20px;"/></a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Filling' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$fill' and estimateoption='III'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Fillingto'] &&   $res4==0 && $_POST['cfteeth']!='')
{
$res2=substr_count($cfteeth,',');
$res3=$res2+1;
$res4=$res3*$restf;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Filling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$fill',amount='$res4',estimateoption='III'";
$exqqueryfto=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Fillingto'] &&   $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Filling', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$fill',amount='$amount',estimateoption='III'";
$exqqueryfto=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>"><input type="submit" name="Fillingto"  id="Fillingto" value="III" style="width:3px;height:20px;"/></a></td>



            <td>&nbsp;</td>
            <td><input type="text" name="filling" id="filling"  style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/><a  style="cursor:pointer" onClick="window.open('updatefilling','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false>&nbsp;<img src="images/1349441595_document_edit.png" height="18" width="18" /></a></td>
            <td><label for="checkbox5"></label></td>
            <td><a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Prosthesis' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'  and  auto_value='$prosthesis'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}

else if($_POST['Prosthesis'] &&  $res4==0  && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis'";
$exqqueryp=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else
{
}
$sql2=mysqli_query($dbcnx, "select clinicname,prosthesis,status from treat_plan_notes where clinicname='$result1'  and prosthesis='$prosthesis'  and  status='Active' ") or die("select error".mysqli_error());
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
?>"><input type="submit" name="Prosthesis"  id="Prosthesis" value="Prosthesis"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Prosthesis' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'  and  auto_value='$prosthesis' and estimateoption='I'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Prosthesista'] &&  $res4==0  && $_POST['cfteeth']!='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',estimateoption='I'";
$exqquerypta=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Prosthesista'] &&  $res4==0  && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',estimateoption='I'";
$exqquerypta=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>"><input type="submit" name="Prosthesista"  id="Prosthesista" value="I"  style="width:3px;height:20px;"/></a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Prosthesis' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'  and  auto_value='$prosthesis' and estimateoption='II'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Prosthesisno'] &&  $res4==0 && $_POST['cfteeth']!='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',estimateoption='II'";
$exqquerypno=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Prosthesisno'] &&  $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',estimateoption='II'";
$exqquerypno=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>"><input type="submit" name="Prosthesisno"  id="Prosthesisno" value="II"  style="width:3px;height:20px;"/></a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Prosthesis' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'  and  auto_value='$prosthesis' and estimateoption='III'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Prosthesisto'] &&  $res4==0 && $_POST['cfteeth']!='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',estimateoption='III'";
$exqquerypto=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Prosthesisto'] &&  $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Prosthesis', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$prosthesis',estimateoption='III'";
$exqquerypto=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>"><input type="submit" name="Prosthesisto"  id="Prosthesisto" value="III"  style="width:3px;height:20px;"/></a> </td>


            
            <td colspan="2"><input type="text" name="prosthesis" id="prosthesis" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/><a  style="cursor:pointer" onClick="window.open('updateprosthesis?patientid=<?php echo $patientid; ?>','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false>&nbsp;&nbsp;<img src="images/1349441595_document_edit.png" height="18" width="18"> </a></td>
            </tr>
            <tr>
            <td>&nbsp;</td>
            <td><a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Ortho' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$ortho'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Ortho'] &&  $res4==0 && $_POST['cfteeth']!='')
{
$res4=$resto;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Ortho', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$ortho',amount='$res4'";
$exqqueryo=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Ortho'] &&  $res4==0 && $_POST['cfteeth']=='')
{
$res4=$resto;
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Ortho', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$ortho',amount='$res4'";
$exqqueryo=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else
{
}
$sql2=mysqli_query($dbcnx, "select clinicname,ortho,status from treat_plan_notes where clinicname='$result1' and ortho='$ortho'  and  status='Active' ") or die("select error".mysqli_error());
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
?>"><input type="submit" name="Ortho" id="Ortho" value="Ortho"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>
            </a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value ,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Ortho' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$ortho' and estimateoption='I'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Orthota'] &&  $res4==0  && $_POST['cfteeth']!='')
{
$res4=$resto;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Ortho', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$ortho',amount='$res4',estimateoption='I'";
$exqqueryo=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Orthota'] &&  $res4==0  && $_POST['cfteeth']=='')
{
$res4=$resto;
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Ortho', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$ortho',amount='$res4',estimateoption='I'";
$exqqueryo=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>"><input type="submit" name="Orthota" id="Orthota" value="I"  style="width:3px;height:20px;"/>
            </a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value ,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Ortho' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$ortho' and estimateoption='II'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Orthono'] &&  $res4==0 && $_POST['cfteeth']!='')
{
$res4=$resto;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Ortho', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$ortho',amount='$res4',estimateoption='II'";
$exqqueryono=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Orthono'] &&  $res4==0 && $_POST['cfteeth']=='')
{
$res4=$resto;
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Ortho', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$ortho',amount='$res4',estimateoption='II'";
$exqqueryono=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>"><input type="submit" name="Orthono" id="Orthono" value="II"  style="width:3px;height:20px;"/>
            </a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value ,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Ortho' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$ortho' and estimateoption='III'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Orthoto'] &&  $res4==0 && $_POST['cfteeth']!='')
{
$res4=$resto;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Ortho', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$ortho',amount='$res4',estimateoption='III'";
$exqqueryoto=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Orthoto'] &&  $res4==0 && $_POST['cfteeth']=='')
{
$res4=$resto;
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Ortho', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$ortho',amount='$res4',estimateoption='III'";
$exqqueryoto=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>"><input type="submit" name="Orthoto" id="Orthoto" value="III"  style="width:3px;height:20px;"/>
            </a> </td>
            <td>&nbsp;</td>
            <td><input type="text" name="ortho" id="ortho" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/>&nbsp;<a  style="cursor:pointer" onClick="window.open('updateortho','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/1349441595_document_edit.png" height="18" width="18"> </a></td>
            <td><label for="checkbox5"></label></td>
            <td><a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Esthetic' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$esthetic'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Esthetic'] &&  $res4==0 && $_POST['cfteeth']!='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Esthetic', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$esthetic'";
$exqquerye=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Esthetic'] &&  $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Esthetic', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$esthetic'";
$exqquerye=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
$sql2=mysqli_query($dbcnx, "select clinicname,esthetic,status from treat_plan_notes where clinicname='$result1' and esthetic='$esthetic'  and status='Active' ") or die("select error".mysqli_error());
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
?>"><input type="submit" name="Esthetic" id="Esthetic"  value="Esthetic"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a>  <a href="" onClick="<?php $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Esthetic' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$esthetic' and estimateoption='I'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Estheticta'] &&  $res4==0 && $_POST['cfteeth']!='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Esthetic', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$esthetic',estimateoption='I'";
$exqqueryeta=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Estheticta'] &&  $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Esthetic', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$esthetic',estimateoption='I'";
$exqqueryeta=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>"><input type="submit" name="Estheticta" id="Estheticta"  value="I" style="width:3px;height:20px;"/></a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Esthetic' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$esthetic' and estimateoption='II'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Estheticno'] &&  $res4==0 && $_POST['cfteeth']!='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Esthetic', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$esthetic',estimateoption='II'";
$exqqueryeno=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Estheticno'] &&  $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Esthetic', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$esthetic',estimateoption='II'";
$exqqueryeno=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>"><input type="submit" name="Estheticno" id="Estheticno"  value="II"  style="width:3px;height:20px;"/></a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,auto_value,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Esthetic' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and auto_value='$esthetic' and estimateoption='III'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Estheticto'] &&  $res4==0 && $_POST['cfteeth']!='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Esthetic', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$esthetic',estimateoption='III'";
$exqqueryeto=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Estheticto'] &&  $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Esthetic', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',auto_value='$esthetic',estimateoption='III'";
$exqqueryeto=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>"><input type="submit" name="Estheticto" id="Estheticto"  value="III"  style="width:3px;height:20px;"/></a></td>



            
            <td colspan="2"><input type="text" name="esthetic" id="esthetic" style="width:135px;height:20px;font-weight:bold;color:#9999FF;"/>&nbsp;&nbsp;<a  style="cursor:pointer" onClick="window.open('updateesthetic','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/1349441595_document_edit.png" height="18" width="18"> </a></td>
            </tr>
               <tr>
            <td>&nbsp;</td>
            <td><a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Flap Surgery' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['FlapSurgery'] && $res4==0 && $_POST['cfteeth']!='')
{

$res4=$restfp;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Flap Surgery', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['FlapSurgery'] && $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Flap Surgery', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$amount'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>">
              <input type="submit" name="FlapSurgery" id="FlapSurgery"  value="Flap Surgery"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>
            </a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Flap Surgery' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and estimateoption='I'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['FlapSurgeryta'] && $res4==0 && $_POST['cfteeth']!='')
{
$res4=$restfp;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Flap Surgery', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4',estimateoption='I'";
$exqqueryfsta=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
} 
else if($_POST['FlapSurgeryta'] && $res4==0 && $_POST['cfteeth']=='')
{

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Flap Surgery', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$amount',estimateoption='I'";
$exqqueryfsta=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?>">
              <input type="submit" name="FlapSurgeryta" id="FlapSurgeryta"  value="I"  style="width:3px;height:20px;"/>
            </a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Flap Surgery' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and estimateoption='II'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['FlapSurgeryno'] && $res4==0 && $_POST['cfteeth']!='')
{
$res4=$restfp;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Flap Surgery', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4',estimateoption='II'";
$exqqueryfsta=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['FlapSurgeryno'] && $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Flap Surgery', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$amount',estimateoption='II'";
$exqqueryfsta=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?>">
              <input type="submit" name="FlapSurgeryno" id="FlapSurgeryno"  value="II"  style="width:3px;height:20px;"/>
            </a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Flap Surgery' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and estimateoption='III'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['FlapSurgeryto'] && $res4==0 && $_POST['cfteeth']!='')
{
$res4=$restfp;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Flap Surgery', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4',estimateoption='III'";
$exqqueryfsto=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['FlapSurgeryto'] && $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Flap Surgery', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$amount',estimateoption='III'";
$exqqueryfsto=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>">
              <input type="submit" name="FlapSurgeryto" id="FlapSurgeryto"  value="III" style="width:3px;height:20px;"/>
            </a></td>



               <td><label for="checkbox5"></label></td>
            <td><a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Teeth Whitening' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Tw'] && $res4==0 && $_POST['cfteeth']!='')
{
$res4=$restt;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Teeth Whitening', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Tw'] && $res4==0 && $_POST['cfteeth']=='')
{
$res4=$restt;
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Teeth Whitening', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?>">
              <input type="submit" name="Tw" id="Tw"  value="Teeth Whitening"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>
            </a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Teeth Whitening' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and estimateoption='I'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Twta'] && $res4==0 && $_POST['cfteeth']!='')
{
$res4=$restt;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Teeth Whitening', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4',estimateoption='I'";
$exqquerytwta=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Twta'] && $res4==0 && $_POST['cfteeth']=='')
{
$res4=$restt;
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Teeth Whitening', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4',estimateoption='I'";
$exqquerytwta=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>">
              <input type="submit" name="Twta" id="Twta"  value="I"  style="width:3px;height:20px;"/>
            </a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Teeth Whitening' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and estimateoption='II'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Twno'] && $res4==0 && $_POST['cfteeth']!='')
{
$res4=$restt;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Teeth Whitening', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4',estimateoption='II'";
$exqquerytwno=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Twno'] && $res4==0 && $_POST['cfteeth']=='')
{
$res4=$restt;
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Teeth Whitening', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4',estimateoption='II'";
$exqquerytwno=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>">
              <input type="submit" name="Twno" id="Twno"  value="II"  style="width:3px;height:20px;"/>
            </a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Teeth Whitening' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and estimateoption='III'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['Twto'] && $res4==0 && $_POST['cfteeth']!='')
{
$res4=$restt;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Teeth Whitening', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4',estimateoption='III'";
$exqquerytwto=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['Twto'] && $res4==0 && $_POST['cfteeth']=='')
{
$res4=$restt;
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Teeth Whitening', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4',estimateoption='III'";
$exqquerytwto=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>">
              <input type="submit" name="Twto" id="Twto"  value="III" style="width:3px;height:20px;"/>
            </a></td>
			<td><label for="checkbox5"></label></td>
            <td><a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Splinting' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['splinting'] && $res4==0  && $_POST['cfteeth']!='')
{
$res2=substr_count($cfteeth,',');
$res3=$res2+1;
$res4=$res3*$restsp;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Splinting', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['splinting'] && $res4==0  && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Splinting', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$amount'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>">
              <input type="submit" name="splinting" id="splinting"  value="Splinting"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>
            </a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Splinting' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and estimateoption='I'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['splintingta'] && $res4==0 && $_POST['cfteeth']!='')
{
$res2=substr_count($cfteeth,',');
$res3=$res2+1;
$res4=$res3*$restsp;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Splinting', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4',estimateoption='I'";
$exqqueryspta=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['splintingta'] && $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Splinting', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$amount',estimateoption='I'";
$exqqueryspta=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>">
              <input type="submit" name="splintingta" id="splintingta"  value="I"  style="width:3px;height:20px;"/>
            </a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Splinting' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and estimateoption='II'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['splintingno'] && $res4==0 && $_POST['cfteeth']!='')
{
$res2=substr_count($cfteeth,',');
$res3=$res2+1;
$res4=$res3*$restsp;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Splinting', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4',estimateoption='II'";
$exqqueryspta=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['splintingno'] && $res4==0 && $_POST['cfteeth']=='')
{

$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Splinting', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$amount',estimateoption='II'";
$exqqueryspta=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>">
              <input type="submit" name="splintingno" id="splintingno"  value="II" style="width:3px;height:20px;"/>
            </a>  <a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,treatmentname,doctorname,treatmentdate,clinicname,patientid,estimateoption from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth' and  note_other = '$others $others1' and treatmentname = 'Splinting' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id' and estimateoption='III'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['splintingto'] && $res4==0 && $_POST['cfteeth']!='')
{
$res2=substr_count($cfteeth,',');
$res3=$res2+1;
$res4=$res3*$restsp;
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', treatmentname = 'Splinting', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$res4',estimateoption='III'";
$exqqueryspto=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['splintingto'] && $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', treatmentname = 'Splinting', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id',amount='$amount',estimateoption='III'";
$exqqueryspto=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
?>">
              <input type="submit" name="splintingto" id="splintingto"  value="III"  style="width:3px;height:20px;"/>
            </a></td>
			<td>&nbsp;</td>
	</tr>
          
        
        </table></td>
      </tr>
    </table> </td>
      </table> 
   


</td>
  </tr>
</table>

<table align="center">
<tr>
<td>&nbsp;</td>
      
           <td><input type="text" name="treatmentdate"  value="<?php echo date('d-m-Y');?>" style="width:135px;height:20px;font-weight:bold;color:#9999FF;" />&nbsp;&nbsp;<input type="text" name="doctorname" id="doctorname" value="<?php echo $result['doctorname'];?>"  placeholder="Doctorname" style="width:135px;height:20px;font-weight:bold;color:#9999FF;" /> <a  style="cursor:pointer" onClick="window.open('newdoctor','popup','width=810,height=450,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/1349441595_document_edit.png" height="18" width="22" /></a>&nbsp;<a href="" onClick="<?php  $cfteeth=$_SESSION['cfteeth']; $sql1=mysqli_query($dbcnx, "select pat_type,teeth,note_other,doctorname,treatmentdate,clinicname,patientid from treatmentplan where pat_type = '$resdp' and teeth = '$cfteeth'  and note_other = '$others $others1' and doctorname = '$doctorname' and treatmentdate='$treatmentdate' and clinicname='$result3' and patientname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());
$res4=mysqli_num_rows($sql1);
if($res4>0)
{
$emsg="<font color='#FF3366'>Treatmentplan Information Already Exists";
}
else if($_POST['adds'] && $res4==0 && $_POST['cfteeth']!='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',teeth = '$cfteeth',note_other = '$others $others1', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
else if($_POST['adds'] && $res4==0 && $_POST['cfteeth']=='')
{
$query ="insert into treatmentplan set pat_type = '$resdp',note_other = '$others $others1', doctorname = '$doctorname', treatmentdate='$treatmentdate',clinicname='$result3', patientname = '$patientname',patientid='$id'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?>" ><input type="submit" name="adds" value="Save" style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a>&nbsp;<input type="button" name="" value="Close" onclick="window.close()" style="width:50px;height:30px;font-weight:bold;align:center" /></td>  
      <td>&nbsp;</td>
       </tr>
	   </table>
</form>

<br /><br /><br />

<div align="right"><a href="estimateprint?patientid=<?php echo $_SESSION['patientid'];?>" target="_blank"><button>Estimate</button></a></div>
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
	mysqli_query($dbcnx, "DROP TABLE totaltreatmentplan");
	mysqli_query($dbcnx, "DROP TABLE temptreatmentplan");
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
	$id=$_GET['patientid'];
  $query2 ="create table temptreatmentplan(select id,patientid,patientname,treatmentname,auto_value,teeth,doctorname,treatmentdate,note_other,clinicname,amount,estimateoption from treatmentplan  where  clinicname='$clinicname' and estimateoption='' order by id desc)" ;
  $result1=mysqli_query($dbcnx, $query2)or die("Select error".mysqli_error());
  
  $query1 ="create table totaltreatmentplan(select id,patientid,patientname,treatmentname,auto_value,teeth,doctorname,treatmentdate,note_other,clinicname,amount,estimateoption from treatmentplan where patientid = '$id'  and clinicname='$clinicname'  and estimateoption='' order by id desc)" ;
  $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());
   $tbl_name="totaltreatmentplan";    
     $targetpage = "consultationrx.php"; 
	 include("pagefunction.php");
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
$treatmentdate=$fet['treatmentdate'];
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
											  <a href=\"consultationrx?action=submit&patientid=$patientid & id=$id\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>	
											  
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
											  <a href=\"consultationrx?action=submit&patientid=$patientid & id=$id\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>	
											  
											    <td class='headinnerpadimage'><a href=\"treatprint?id=$id\" target='_blank'><img src='images/printer.png' height='18' width='18' /></a></td>	
										 						 	
														 	
										
								</tr>";
								}
								else
								{
								}
								
  
  
 
 }} ?>
</table>
<center> <? if($Msg1!='') echo $Msg1; ?></center> 
<br /><br /><br />
<?=$pagination ?>
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>

