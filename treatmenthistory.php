<?php 
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
$clinicname=$_SESSION['clinicname'];
include("config.php");
include 'header.php'; 
error_reporting(1);
session_start();
$res3=implode(',', isset($_POST['others']));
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

$id=$_SESSION['patientid'];
$sql=mysqli_query($dbcnx,"select patientid,patientname,clinicname,age,gender,createddate,doctorname from patient_registeration where patientid='$id' and clinicname='$clinicname'") or die("select error".mysqli_error());
$result=mysqli_fetch_array($sql,MYSQLI_ASSOC);
$patientname=$result['patientname'];
$result1=$result['clinicname'];
$patientid=$_POST['patientid'];
$treatment = $_POST['treatment'];
$doctorname=$_POST['doctorname'];
$clinicname=$_POST['clinicname'];
$paymentdate=$_POST['paymentdate'];
$amount=$_POST['amount'];
date_default_timezone_set('Asia/Calcutta');

$sql21=mysqli_query($dbcnx,"select doctorname,clinicname,mobileno,email from doctorinfo where   doctorname='$doctorname' and  clinicname='$result1' and  mobileno='$mobileno' and  email='$email'") or die("select error".mysqli_error());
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
$exqquery2=mysqli_query($dbcnx,$ins1) or die("insert error".mysqli_error());
}
else
{
}

if($exqquery || exqqueryf || $exqqueryp || $exqqueryo || $exqquerye || $exqqueryr || $exqqueryfc || $exqquerypc || $exqqueryoc || $exqqueryec || $exqqueryrc || $exqquery2 || $exqquery5)
{
echo"<script>window.location.href='treatmentdone?patientid='$id'</script>";
}

if(isset($_GET['action'])=="submit")
{
$did=$_GET['patientid'];
$did1=$_GET['id'];

$sql="delete from treatmentdone where patientid='$did' and id='$did1'";
$exqquery1=mysqli_query($dbcnx,$sql) or die("delete error".mysqli_error());
}
if($exqquery1)
{
echo "<script>window.location.href='treatmentdone?patientid='$did'</script>";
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

 <?php $patientid=$_SESSION['patientid']; if($patientid==''){?>  <?php include("menu.php");?> <?php }?><?php $patientid=$_SESSION['patientid'];if($patientid!=''){?>
	 <?php
	 include 'menu_admin_patient.php';
	  ?><?php }?>  

<div id="centercontent">
<div class="smallmenu"><a href="pat_index" style="text-decoration:none;color:#000">Home >> </a>Treatment Done</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>  
 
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

  <div class="inner_title" ><div style="float:left; width:35%">Treatment Done</div></div>
        
<table width="100%" border="0" cellpadding="0" cellspacing="0" >
  <tr>
    <td height="38">
      <input type="radio" name="radio"  checked="checked" id="radio" value="Adult" onClick="hide1(); show();" />
   Adult
    
      <input type="radio" name="radio" id="radio" value="Child" onClick="hide(); show1();"/>
   Child</td>
  </tr>
  <tr>
    <td>
    <div class="searchbg" id="adult" align=" center"  style="background:none; border:none; margin:5px; padding:5px 2px 5px 2px; "> <table width="100%" border="0" cellspacing="0" cellpadding="0" >
  <tr>
       <td width="49%" align="left"  style="padding:3px; border-left:2px solid #2A3F00 ;border-top:2px solid #2A3F00 ;border-bottom:1px solid  #2A3F00">

	
	
	<fieldset>
		
			<ul class="checklist"  style="float:right">
			
            <li>
					<input name="jqdemo[]" value="18" type="checkbox" id="choice_a"/>
					<label for="choice_a">18 <br/><img src="images/teeth1.png" title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="17" type="checkbox" id="choice_b"/>
					<label for="choice_b">17<br/><img src="images/teeth2.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="16" type="checkbox" id="choice_c" />
					<label for="choice_c">16<br/><img src="images/teeth3.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				
                
                <li>
					<input name="jqdemo[]" value="15" type="checkbox" id="choice_d"/>
					<label for="choice_d">15<br/><img src="images/teeth4.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    	<li>
					<input name="jqdemo[]" value="14" type="checkbox" id="choice_d"/>
					<label for="choice_d">14<br/><img src="images/teeth5.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    	<li>
					<input name="jqdemo[]" value="13" type="checkbox" id="choice_d"/>
					<label for="choice_d">13<br/><img src="images/teeth6.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    	<li>
					<input name="jqdemo[]" value="12" type="checkbox" id="choice_d"/>
					<label for="choice_d">12<br/><img src="images/teeth7.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    	<li>
					<input name="jqdemo[]" value="11" type="checkbox" id="choice_d"/>
					<label for="choice_d">11<br/><img src="images/teeth8.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			</ul>
		</fieldset></td>
            <td width="2%" align="center" valign="top" style="border-top:2px solid #2A3F00 ;border-bottom:1px solid #2A3F00 ;border-right:2px solid #2A3F00" >1</td>
    <td width="1%" align="right" valign="top" style="border-top:2px solid #2A3F00 ;border-bottom:1px solid #2A3F00;">2</td>
    <td width="49%" align="left"  style="padding:3px;border-top:2px solid #2A3F00;border-bottom:1px solid #2A3F00;border-right:2px solid #2A3F00">
	
	<fieldset>
		
			<ul class="checklist">
				<li>
					<input name="jqdemo[]" value="21" type="checkbox" id="choice_a"/>
					<label for="choice_a"> 21<br/><img src="images/teeth9.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="22" type="checkbox" id="choice_b"/>
					<label for="choice_b">22<br/><img src="images/teeth10.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="23" type="checkbox" id="choice_c" />
					<label for="choice_c">23<br/><img src="images/teeth11.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="24" type="checkbox" id="choice_d"/>
					<label for="choice_d">24<br/><img src="images/teeth12.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    	<li>
					<input name="jqdemo[]" value="25" type="checkbox" id="choice_d"/>
					<label for="choice_d">25<br/><img src="images/teeth13.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="26" type="checkbox" id="choice_d"/>
					<label for="choice_d">26<br/><img src="images/teeth14.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="27" type="checkbox" id="choice_d"/>
					<label for="choice_d">27<br/><img src="images/teeth15.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="28" type="checkbox" id="choice_d"/>
					<label for="choice_d">28<br/><img src="images/teeth16.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
			</ul>
		</fieldset></td>
  </tr>
  <tr>
     <td align="left"  style="padding:3px; border-left:2px solid #2A3F00 ;border-top:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00">
	
	<fieldset>
		
			<ul class="checklist"  style="float:right">
				<li>
					<input name="jqdemo[]" value="48" type="checkbox" id="choice_a"/>
					<label for="choice_a">48 <br/><img src="images/teeth17.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="47" type="checkbox" id="choice_b"/>
					<label for="choice_b">47<br/><img src="images/teeth18.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="46" type="checkbox" id="choice_c"/>
					<label for="choice_c">46<br/><img src="images/teeth19.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="45" type="checkbox" id="choice_d"/>
					<label for="choice_d">45<br/><img src="images/teeth20.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="44" type="checkbox" id="choice_d"/>
					<label for="choice_d">44<br/><img src="images/teeth21.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="43" type="checkbox" id="choice_d"/>
					<label for="choice_d">43<br/><img src="images/teeth22.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="42" type="checkbox" id="choice_d"/>
					<label for="choice_d">42<br/><img src="images/teeth23.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="41" type="checkbox" id="choice_d"/>
					<label for="choice_d">41<br/><img src="images/teeth24.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
			</ul>
		</fieldset>		</td>
        <td width="2%" align="center" valign="top" style="border-top:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00 ;border-right:2px solid #2A3F00"  >4</td>
    <td width="1%" align="right" valign="top" style="border-top:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00 ;" >3</td>
    <td align="left" valign="top"  style="padding:3px;border-top:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00 ;border-right:2px solid #2A3F00">
	
	
	<fieldset>
		
			<ul class="checklist">
				<li>
					<input name="jqdemo[]" value="31" type="checkbox" id="choice_a"/>
					<label for="choice_a">31 <br/><img src="images/teeth25.png" title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="32" type="checkbox" id="choice_b"/>
					<label for="choice_b">32<br/><img src="images/teeth26.png"  title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="33" type="checkbox" id="choice_c" />
					<label for="choice_c">33<br/><img src="images/teeth27.png" title="12"  /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="34" type="checkbox" id="choice_d"/>
					<label for="choice_d">34<br/><img src="images/teeth28.png" title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="35" type="checkbox" id="choice_d"/>
					<label for="choice_d">35<br/><img src="images/teeth29.png"  title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="36" type="checkbox" id="choice_d"/>
					<label for="choice_d">36<br/><img src="images/teeth30.png"  title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="37" type="checkbox" id="choice_d"/>
					<label for="choice_d">37<br/><img src="images/teeth31.png"  title="12"  /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="38" type="checkbox" id="choice_d"/>
					<label for="choice_d" >38<br/><img src="images/teeth32.png"  title="12"  alt="" width="25" height="46" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
			</ul>
		</fieldset>		</td>	
  <tr>
     <td colspan="4" align="left"  style="padding:3px; border-left:1px solid #2A3F00 ;border-right:1px solid #2A3F00 ;border-top:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00">
	
	<table width="100%" border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td><strong>Notes</strong> <input type="text" name="text1"  id="note_other" placeholder="If, Any other notes to specify here..."   style="width:800px;height:20px;font-weight:bold;color:#9999FF"/> &nbsp; <a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other='$others $others1'  and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['add'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other='$others $others1',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='$amount'";
$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());
}
?>"><input type="submit" name="add" id="add" value="Add"   style="width:55px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
        </tr>
      <tr>
        <td><table width="100%" border="0" cellpadding="0" cellspacing="5">
          <tr>
            <td width="5%">&nbsp;</td>
            <td width="20%"><a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Consultation' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Consultation'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Consultation',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='200'";
$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Consultation'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
?>">
              <input type="submit" name="Consultation"  id="Consultation" value="Consultation"  style="width:165px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/>
            </a></td>



			
            <td width="7%">&nbsp;</td>
            <td width="20%"><a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Extraction' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Extraction'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Extraction',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='1000'";
$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Extraction'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
?>"><input type="submit" name="Extraction"  id="Extraction" value="Extraction"  style="width:165px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>





			
            <td width="7%">&nbsp;</td>
            <td width="20%"><a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'RCT' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id' and auto_value = '$RCT'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['RCT'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'RCT',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value='$RCT',amount='3500'";
$exqqueryr=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'RCT'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
$sql2=mysqli_query($dbcnx,"select clinicname,RCT,status from treat_plan_notes where clinicname='$result1' and RCT='$RCT' and status='Active' ") or die("select error".mysqli_error());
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
$exqquery5=mysqli_query($dbcnx,$ins2) or die("insert error".mysqli_error());
}
else
{
}

?>"><input type="submit" name="RCT" id="RCT" value="RCT"  style="width:165px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>


			 <td width="21%"><input type="text" name="RCT" id="RCTa" style="width:135px; height:35px;font-weight:bold;color:#9999FF;"/>
			   <a  style="cursor:pointer" onClick="window.open('updaterct','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false>&nbsp;<img src="images/1349441595_document_edit.png" height="18" width="20" /></a></td>
            </tr>
          <tr>
            <td>&nbsp;</td>
            <td width="20%"><a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Filling' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id' and auto_value='$fill'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Filling'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Filling',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value='$fill',amount='800'";
$exqqueryf=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Filling'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
$sql2=mysqli_query($dbcnx,"select clinicname,filling,status from treat_plan_notes where clinicname='$result1' and filling='$fill' and status='Active' ") or die("select error".mysqli_error());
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
$exqquery5=mysqli_query($dbcnx,$ins2) or die("insert error".mysqli_error());
}

?>"><input type="submit" name="Filling"  id="Filling" value="Filling"  style="width:165px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>



            <td>&nbsp;</td>
            <td><input type="text" name="filling" id="filling"  style="width:135px;height:35px;font-weight:bold;color:#9999FF;"/><a  style="cursor:pointer" onClick="window.open('updatefilling','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false>&nbsp;<img src="images/1349441595_document_edit.png" height="18" width="18" /></a></td>
            <td><label for="checkbox5"></label></td>
            <td><a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Prosthesis' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id' and  auto_value='$prosthesis'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Prosthesis'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Prosthesis',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value='$prosthesis'";
$exqqueryp=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Prosthesis'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
$sql2=mysqli_query($dbcnx,"select clinicname,prosthesis,status from treat_plan_notes where clinicname='$result1'  and prosthesis='$prosthesis' and status='Active' ") or die("select error".mysqli_error());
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
$exqquery5=mysqli_query($dbcnx,$ins2) or die("insert error".mysqli_error());
}
else
{
}
?>"><input type="submit" name="Prosthesis"  id="Prosthesis" value="Prosthesis"  style="width:165px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>


            
            <td colspan="2"><input type="text" name="prosthesis" id="prosthesis" style="width:135px;height:35px;font-weight:bold;color:#9999FF;"/><a  style="cursor:pointer" onClick="window.open('updateprosthesis?patientid=<?phpphp echo $patientid; ?>','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false>&nbsp;&nbsp;<img src="images/1349441595_document_edit.png" height="18" width="18"> </a></td>
            </tr>
            <tr>
            <td>&nbsp;</td>
            <td><a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment='Ortho' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id' and auto_value='$ortho'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Ortho'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other='$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value='$ortho',amount='60000'";
$exqqueryo=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
else
{
}
$sql2=mysqli_query($dbcnx,"select clinicname,ortho,status from treat_plan_notes where clinicname='$result1' and ortho='$ortho' and status='Active' ") or die("select error".mysqli_error());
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
$exqquery5=mysqli_query($dbcnx,$ins2) or die("insert error".mysqli_error());
}
else
{
}
?>"><input type="submit" name="Ortho" id="Ortho" value="Ortho"  style="width:165px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
            <td>&nbsp;</td>
            <td><input type="text" name="ortho" id="ortho" style="width:135px;height:35px;font-weight:bold;color:#9999FF;"/>&nbsp;<a  style="cursor:pointer" onClick="window.open('updateortho','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/1349441595_document_edit.png" height="18" width="18"> </a></td>
            <td><label for="checkbox5"></label></td>
            <td><a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Esthetic' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id' and auto_value='$esthetic'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Esthetic'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Esthetic',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value='$esthetic'";
$exqquerye=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Esthetic'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
$sql2=mysqli_query($dbcnx,"select clinicname,esthetic,status from treat_plan_notes where clinicname='$result1'  and esthetic='$esthetic' and status='Active' ") or die("select error".mysqli_error());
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
$exqquery5=mysqli_query($dbcnx,$ins2) or die("insert error".mysqli_error());
}
else
{
}
?>"><input type="submit" name="Esthetic" id="Esthetic"  value="Esthetic"  style="width:165px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
            
            <td colspan="2"><input type="text" name="esthetic" id="esthetic" style="width:135px;height:35px;font-weight:bold;color:#9999FF;"/>&nbsp;&nbsp;<a  style="cursor:pointer" onClick="window.open('updateesthetic','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/1349441595_document_edit.png" height="18" width="18"> </a></td>
            </tr>
               <tr>
            <td>&nbsp;</td>
            <td><a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Scaling' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Scaling'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Scaling',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='1200'";
$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Scaling'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
?>">
              <input type="submit" name="Scaling" id="Scaling"  value="Scaling"  style="width:165px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/>
            </a></td>



               <td><label for="checkbox5"></label></td>
            <td><a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Impression' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Impression'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Impression',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='100'";
$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Impression'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
?>"><input type="submit" name="Impression"  id="Impression" value="Impression"  style="width:165px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
			<td><label for="checkbox5"></label></td>
            <td><a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'OPG' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['OPG'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'OPG',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='500'";
$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'OPG'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
?>"><input type="submit" name="OPG" id="OPG"  value="OPG"  style="width:85px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a> <a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'IOPA' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['IOPA'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'IOPA',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='200'";
$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'IOPA'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
?>"><input type="submit" name="IOPA" id="IOPA"  value="IOPA"  style="width:85px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a> </td>
			<td><a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Flap Surgery' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['FlapSurgery'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Flap Surgery',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='16000'";
$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Flap Surgery'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
?>"><input type="submit" name="FlapSurgery" id="FlapSurgery"  value="Flap Surgery"  style="width:165px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
	</tr>
          
        
        </table></td>
      </tr>
    </table>    </td>
      </table> 
</div>
<div class="searchbg" id="child" align=" center"  style="background:none; border:none; margin:5px; padding:5px 2px 5px 2px; display:none;"> <table width="100%" border="0" cellspacing="0" cellpadding="0" >
  <tr>
    <td width="47%" align="left" style="padding:3px; border-left:2px solid #2A3F00 ;border-top:2px solid #2A3F00 ;border-bottom:1px solid  #2A3F00">
    <fieldset>
		
			<ul class="checklist1" style="float:right">
				<li >
					<input name="jqdemo[]" value="55" type="checkbox" id="choice_a"/>
					<label for="choice_a">55<br/> <img src="images/childteeth1.png"title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			<li >
					<input name="jqdemo[]" value="54" type="checkbox" id="choice_b"/>
					<label for="choice_b">54<br/><img src="images/childteeth2.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			<li >
					<input name="jqdemo[]" value="53" type="checkbox" id="choice_c" />
					<label for="choice_c">53<br/><img src="images/childteeth3.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			<li >
					<input name="jqdemo[]" value="52" type="checkbox" id="choice_d"/>
					<label for="choice_d">52<br/><img src="images/childteeth4.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
            <li >
					<input name="jqdemo[]" value="51" type="checkbox" id="choice_d"/>
					<label for="choice_d">51<br/><img src="images/childteeth5.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			</ul>
		</fieldset></td>
    
    <td width="3%" align="center" valign="top" style="border-top:2px solid #2A3F00 ;border-bottom:1px solid #2A3F00 ;border-right:2px solid #2A3F00" >5</td>
    <td width="2%" align="right" valign="top"   style="border-top:2px solid #2A3F00 ;border-bottom:1px solid #2A3F00;" >6</td>
    <td width="49%" align="left"  style="padding:3px;border-top:2px solid #2A3F00;border-bottom:1px solid #2A3F00;border-right:2px solid #2A3F00">
    <fieldset>
		
			<ul class="checklist1">
			<li >
					<input name="jqdemo[]" value="61" type="checkbox" id="choice_a"/>
					<label for="choice_a"> 61<br/><img src="images/childteeth6.png"  title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li >
					<input name="jqdemo[]" value="62" type="checkbox" id="choice_b"/>
					<label for="choice_b">62<br/><img src="images/childteeth7.png"  title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li >
					<input name="jqdemo[]" value="63" type="checkbox" id="choice_c" />
					<label for="choice_c">63<br/><img src="images/childteeth8.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li >
					<input name="jqdemo[]" value="64" type="checkbox" id="choice_d"/>
					<label for="choice_d">64<br/><img src="images/childteeth9.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    <li >
					<input name="jqdemo[]" value="65" type="checkbox" id="choice_d"/>
					<label for="choice_d">65<br/><img src="images/childteeth10.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			</ul>
		</fieldset></td>
  </tr>
  <tr>
    <td align="left"  style="padding:3px; border-left:2px solid #2A3F00 ;border-top:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00">
    <fieldset>
		
			<ul class="checklist1"  style="float:right">
				<li >
					<input name="jqdemo[]" value="85" type="checkbox" id="choice_a"/>
					<label for="choice_a">85<br/><img src="images/childteeth11.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li >
					<input name="jqdemo[]" value="84" type="checkbox" id="choice_b"/>
					<label for="choice_b">84<br/><img src="images/childteeth12.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li >
					<input name="jqdemo[]" value="83" type="checkbox" id="choice_c" />
					<label for="choice_c">83<br/><img src="images/childteeth13.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li >
					<input name="jqdemo[]" value="82" type="checkbox" id="choice_d"/>
					<label for="choice_d">82<br/><img src="images/childteeth14.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                 <li >
					<input name="jqdemo[]" value="81" type="checkbox" id="choice_d"/>
					<label for="choice_d">81<br/><img src="images/childteeth15.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			</ul>
		</fieldset></td>
        

        
    <td width="3%" align="center" valign="top" style="border-top:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00 ;border-right:2px solid #2A3F00"  >8</td>
    <td width="2%" align="right" valign="top" style="border-top:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00 ;" >7</td>
    <td align="left" valign="top"  style="padding:3px;border-top:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00 ;border-right:2px solid #2A3F00">
    <fieldset>
			<ul class="checklist1">
				<li >
					<input name="jqdemo[]" value="71" type="checkbox" id="choice_a"/>
					<label for="choice_a">71<br/><img src="images/childteeth16.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
				<li >
					<input name="jqdemo[]" value="72" type="checkbox" id="choice_b"/>
					<label for="choice_b">72<br/><img src="images/childteeth17.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
				<li >
					<input name="jqdemo[]" value="73" type="checkbox" id="choice_c"/>
					<label for="choice_c">73<br/><img src="images/childteeth18.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
				<li >
					<input name="jqdemo[]" value="74" type="checkbox" id="choice_d"/>
					<label for="choice_d">74<br/><img src="images/childteeth19.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
                   <li >
					<input name="jqdemo[]" value="75" type="checkbox" id="choice_d"/>
					<label for="choice_d">75<br/><img src="images/childteeth20.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
			</ul>
		</fieldset></td>
  </tr>
  <td colspan="4" align="left"  style="padding:3px; border-left:1px solid #2A3F00 ;border-right:1px solid #2A3F00 ;border-top:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00">
  <table width="100%" border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td><strong>Notes</strong> <input type="text" name="text"  id="note_other1" placeholder="If, Any other notes to specify here..."  style="width:800px;height:20px;font-weight:bold;color:#9999FF"/> &nbsp;<a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1'  and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['addc'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='$amount'";
$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());
}

?>"><input type="submit" name="addc" id="addc" value="Add"   style="width:55px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
        </tr>
      <tr>
        <td><table width="100%" border="0" cellpadding="0" cellspacing="5">
          <tr>
            <td width="5%">&nbsp;</td>
            
            <td width="20%"><a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Consultation' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Consultationc'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Consultation',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='200'";
$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Consultation'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
?>">
              <input type="submit" name="Consultationc" id="Consultationc" value="Consultation"  style="width:165px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/>
            </a></td>
			
             <td width="7%">&nbsp;</td>
            <td width="20%"><a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Extraction' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Extractionc'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Extraction',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='1000'";
$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Extraction'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
?>"><input type="submit" name="Extractionc" id="Extractionc" value="Extraction"  style="width:165px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
			
            <td width="7%">&nbsp;</td>
            <td width="20%"><a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'RCT' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id' and auto_value='$RCT1'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['RCTc'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'RCT',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value='$RCT1',amount='3500'";
$exqqueryrc=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'RCT'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
$sql2=mysqli_query($dbcnx,"select clinicname,RCT,status from treat_plan_notes where clinicname='$result1'  and RCT='RCT1' and status='Active' ") or die("select error".mysqli_error());
$res3=mysqli_num_rows($sql2);
if($exqqueryrc && $res3>0)
{
}
else if($exqqueryrc && $res3==0)
{
$ins2="insert into treat_plan_notes set

                    clinicname='$result1',
					RCT='$RCT1',
					 createddate=date('d-m-y'),
					 status='Active'
					 ";
$exqquery5=mysqli_query($dbcnx,$ins2) or die("insert error".mysqli_error());
}
else
{
}
?>"><input type="submit" name="RCTc" id="RCTc"  value="RCT"  style="width:165px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
			 <td width="21%"><input type="text" name="RCT1" id="RCT1" style="width:135px; height:35px;font-weight:bold;color:#9999FF;"/>
			   <a  style="cursor:pointer" onClick="window.open('updaterct','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false>&nbsp;<img src="images/1349441595_document_edit.png" height="18" width="20" /></a></td>
            </tr>
            <td>&nbsp;</td>
            <td width="20%"><a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Filling' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id' and auto_value='$fill1'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Fillingc'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Filling',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value='$fill1',amount='800'";
$exqqueryfc=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Filling'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
$sql2=mysqli_query($dbcnx,"select clinicname,filling,status from treat_plan_notes where clinicname='$result1' and filling='$fill1' and status='Active' ") or die("select error".mysqli_error());
$res3=mysqli_num_rows($sql2);
if($exqqueryfc && $res3>0)
{
}
else if($exqqueryfc && $res3==0)
{
$ins2="insert into treat_plan_notes set

                    clinicname='$result1',
					filling='$fill1',
				 createddate=date('d-m-y'),
					 status='Active'
					 ";
$exqquery5=mysqli_query($dbcnx,$ins2) or die("insert error".mysqli_error());
}
else
{
}
?>"><input type="submit" name="Fillingc" id="Fillingc" value="Filling"  style="width:165px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>

            <td>&nbsp;</td>
            <td><input type="text" name="filling1" id="filling1"  style="width:135px;height:35px;font-weight:bold;color:#9999FF;"/><a  style="cursor:pointer" onClick="window.open('updatefilling','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false>&nbsp;<img src="images/1349441595_document_edit.png" height="18" width="18" /></a></td>
            <td><label for="checkbox5"></label></td>
            <td><a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Prosthesis' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id' and auto_value='prosthesis( $prosthesis $prosthesis1)'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Prosthesisc'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Prosthesis',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value='$prosthesis1'";
$exqquerypc=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Prosthesis'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
$sql2=mysqli_query($dbcnx,"select clinicname,prosthesis,status from treat_plan_notes where clinicname='$result1'  and prosthesis='$prosthesis1' and status='Active' ") or die("select error".mysqli_error());
$res3=mysqli_num_rows($sql2);
if($exqquerypc && $res3>0)
{
}
else if($exqquerypc && $res3==0)
{
$ins2="insert into treat_plan_notes set

                    clinicname='$result1',
					prosthesis='$prosthesis1',
					createddate=date('d-m-y'),
					 status='Active'
					 ";
$exqquery5=mysqli_query($dbcnx,$ins2) or die("insert error".mysqli_error());
}
else
{
}
?>"><input type="submit" name="Prosthesisc" id="Prosthesisc"  value="Prosthesis"  style="width:165px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
            
            <td colspan="2"><input type="text" name="prosthesis1" id="prosthesis1" style="width:135px;height:35px;font-weight:bold;color:#9999FF;"/><a  style="cursor:pointer" onClick="window.open('updateprosthesis?patientid=<?phpphp echo $patientid; ?>','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false>&nbsp;&nbsp;<img src="images/1349441595_document_edit.png" height="18" width="18"> </a></td>
            </tr>
            <tr>
            <td>&nbsp;</td>
            <td><a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Ortho' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id' and auto_value='$ortho1'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Orthoc'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value='$ortho1',amount='60000'";
$exqqueryoc=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
$sql2=mysqli_query($dbcnx,"select clinicname,ortho,status from treat_plan_notes where clinicname='$result1' and  ortho='$ortho1'  and status='Active' ") or die("select error".mysqli_error());
$res3=mysqli_num_rows($sql2);
if($exqqueryoc && $res3>0)
{
}
else if($exqqueryoc && $res3==0)
{
$ins2="insert into treat_plan_notes set

                    clinicname='$result1',
				
					ortho='$ortho1',
					 createddate=date('d-m-y'),
					 status='Active'
					 ";
$exqquery5=mysqli_query($dbcnx,$ins2) or die("insert error".mysqli_error());
}
else
{
}
?>"><input type="submit" name="Orthoc" id="Orthoc" value="Ortho" style="width:165px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
            <td>&nbsp;</td>
            <td><input type="text" name="ortho1" id="ortho1" style="width:135px;height:35px;font-weight:bold;color:#9999FF;"/>&nbsp;<a  style="cursor:pointer" onClick="window.open('updateortho','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/1349441595_document_edit.png" height="18" width="18"> </a></td>
            <td><label for="checkbox5"></label></td>
            <td><a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid,auto_value from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Esthetic' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id' and auto_value='$esthetic1'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Estheticc'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Esthetic',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value='$esthetic1'";
$exqqueryec=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Esthetic'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
$sql2=mysqli_query($dbcnx,"select clinicname,esthetic,status from treat_plan_notes where clinicname='$result1'  and esthetic='$esthetic1'  and status='Active' ") or die("select error".mysqli_error());
$res3=mysqli_num_rows($sql2);
if($exqqueryec && $res3>0)
{
}
else if($exqqueryec && $res3==0)
{
$ins2="insert into treat_plan_notes set

                    clinicname='$result1',
					
					 esthetic='$esthetic1',
					
					 createddate=date('d-m-y'),
					 status='Active'
					 ";
$exqquery5=mysqli_query($dbcnx,$ins2) or die("insert error".mysqli_error());
}
else
{
}
?>"><input type="submit" name="Estheticc" id="Estheticc" value="Esthetic"  style="width:165px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
            
            <td colspan="2"><input type="text" name="esthetic1" id="esthetic1" style="width:135px;height:35px;font-weight:bold;color:#9999FF;"/>&nbsp;&nbsp;<a  style="cursor:pointer" onClick="window.open('updateesthetic','popup','width=810,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/1349441595_document_edit.png" height="18" width="18"> </a></td>
            </tr>
               <tr>
            <td>&nbsp;</td>
            <td><a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Scaling' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Scalingc'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Scaling',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='1200'";
$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Scaling'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
?>">
              <input type="submit" name="Scalingc" id="Scalingc"  value="Scaling"  style="width:165px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/>
            </a></td>




               <td><label for="checkbox5"></label></td>
            <td><a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Impression' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Impressionc'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Impression',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='100'";
$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Impression'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
?>"><input type="submit" name="Impressionc" id="Impressionc"  value="Impression"  style="width:165px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>


			<td><label for="checkbox5"></label></td>
            <td><a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'OPG' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['OPGc'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'OPG',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='500'";
$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'OPG'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
?>"><input type="submit" name="OPGc"  id="OPGc" value="OPG"  style="width:85px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a> <a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'IOPA' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['IOPAc'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'IOPA',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='200'";
$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'IOPA'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
?>"><input type="submit" name="IOPAc"  id="IOPAc" value="IOPA"  style="width:85px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>


			<td><a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,treatment,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other = '$others $others1' and  treatment = 'Flap Surgery' and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['FlapSurgeryc'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other = '$others $others1', treatment = 'Flap Surgery',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='16000'";
$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());

$query ="delete from totaltreatmentplan where  treatmentname = 'Flap Surgery'";
$exqquery=mysqli_query($dbcnx,$query) or die("delete error".mysqli_error());
}
?>"><input type="submit" name="FlapSurgeryc" id="FlapSurgeryc"  value="Flap Surgery"  style="width:165px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
	</tr>
          
        
        
        </table></td>
      </tr>
    </table>  </td>
  </table>
</div></td>
  </tr>
  
</table>
<table align="center">
<tr>
      <td>Back<a href="treatment_plan?patientid=<?php echo $_SESSION['patientid'];?>" style="text-decoration:none;color:#FFFFFF"><img src="images/icon/back.png" title="Back" height="30" width="30"/></a></td>
	      <td><input type="text" name="paymentdate"  value="<?php echo date('d-m-Y');?>" style="width:135px;height:30px;font-weight:bold;color:#9999FF;" />&nbsp;&nbsp;<input type="text" name="doctorname" id="doctorname" value="<?php if($result['doctorname']!=''){ echo $result['doctorname']; } else { echo "Uma Magesh";}?>"  placeholder="Doctorname" style="width:135px;height:30px;font-weight:bold;color:#9999FF;" /> <a  style="cursor:pointer" onClick="window.open('newdoctor','popup','width=810,height=450,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/1349441595_document_edit.png" height="18" width="22" /></a>&nbsp;</td>    
	 
            <td>&nbsp <a href="" onClick="<?php 
$sql1=mysqli_query($dbcnx,"select pat_type,type,teeth,paymentdate,note_other,clinicname,patname,doctorname,patientid from treatmentdone where  pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$paymentdate' and  note_other='$others $others1'  and  clinicname='$result1' and  patname = '$patientname' and doctorname='$doctorname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['adds'] && $res==0)
{
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$paymentdate', note_other='$others $others1',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',amount='$amount'";
$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());
}
?>"><input type="submit" name="adds" id="adds" value="Add"   style="width:55px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/>
             </a></td>
       </tr>
	   </table>
	   <form name="cms" id="cms" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Add"/>

 <table width="100%" border="0" cellpadding="0" cellspacing="5">
        
			
			 <tr>
            <td><strong>Rx</strong></td>
            <td><label>
             <textarea name="medicinename" rows="2" cols="10"  id="tags" style="width:850px;font-weight:bold;color:#9999FF;"  placeholder="Medicine Name"></textarea>
			
			
            </label>&nbsp;&nbsp;&nbsp;<a href="" onclick="window.open('pop','popup','width=825,height=290,scrollbars=no,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280'); return false"><img src="images/1349441595_document_edit.png" height="18" width="18"></a></td>
            
          </tr>
		  <tr><td>&nbsp;&nbsp;</td>
		  </tr>
			<tr>
            <td><strong>no's</strong></td>
            <td>
              <input type="text" name="no" value="" maxlength="2" style="width:30px;font-weight:bold;color:#9999FF;"/>&nbsp;&nbsp;<strong>Days</strong>&nbsp;&nbsp;<input type="text" name="days"  maxlength="2" style="width:50px;font-weight:bold;color:#9999FF;" />&nbsp;&nbsp;<strong>BID</strong><input type="checkbox" name="BID" value="BID">&nbsp;&nbsp;<strong>TID</strong><input type="checkbox" name="TID" value="TID">&nbsp;&nbsp;<strong>OD</strong><input type="checkbox" name="OD" value="OD">&nbsp;&nbsp;<strong>SOS</strong><input type="checkbox" name="SOS" value="SOS"> &nbsp;&nbsp;<strong>Notes</strong>&nbsp;&nbsp;<textarea name="notes"  style="width:500px;height:20px;font-weight:bold;color:#9999FF;" value=""></textarea>
            </td>
          </tr>
		  
		<tr><td></td><td><a href="" onclick="<?php $sql1=mysqli_query($dbcnx,"select patientid,patientname,clinicname,medicinename,no,BID,TID,OD,SOS,days,notes from prescription where patientid = '$id' and  patientname = '$result1' and clinicname='$result2' and  medicinename='Cap NOVACLOX,Tab FLAGYL-400mg,Tab ZERODOL-P' and  no = '6' and BID = '1' and TID = '$TID' and OD = '$OD' and SOS='$sos' and days = '3' and notes = 'After Food'") or die("select error".mysqli_error());
$resn=mysqli_num_rows($sql1);
if($resn>0)
{
}
else if($_POST['NOVACLOX'] && $resn==0)
{
$qry = "insert into prescription set patientid = '$id', patientname = '$result1',clinicname='$result2', medicinename = 'Cap NOVACLOX,Tab FLAGYL-400mg,Tab ZERODOL-P', no = '6', BID = '1', TID = '$TID', OD = '$OD', SOS='$SOS',days = '3', notes = 'After Food'";
	$exqqueryn=mysqli_query($dbcnx,$qry) or die("insert error".mysqli_error());
}	

?>"><input type="submit" name="NOVACLOX" id="NOVACLOX" value="NOVACLOX,FLAGYL-400mg,ZERODOL-P" style="width:450px;height:60px;font-weight:bold;text-align:center" /></a>&nbsp;



<a href="" onclick="<?php $sql1=mysqli_query($dbcnx,"select patientid,patientname,clinicname,medicinename,no,BID,TID,OD,SOS,days,notes from prescription where patientid = '$id' and  patientname = '$result1' and clinicname='$result2' and  medicinename='Cap NOVACLOX,Tab FLAGYL-400mg,Tab P-650' and  no = '6' and BID = '1' and TID = '$TID' and OD = '$OD' and SOS='$SOS' and days = '3' and notes = 'After Food'") or die("select error".mysqli_error());
$resn=mysqli_num_rows($sql1);
if($resn>0)
{
}
else if($_POST['FLAGYL'] && $resn==0)
{
$qry = "insert into prescription set patientid = '$id', patientname = '$result1',clinicname='$result2', medicinename = 'Cap NOVACLOX,Tab FLAGYL-400mg,Tab P-650', no = '6', BID = '1', TID = '$TID', OD = '$OD', SOS='$SOS',days = '3', notes = 'After Food'";
	$exqqueryf=mysqli_query($dbcnx,$qry) or die("insert error".mysqli_error());
}	

?>"><input type="submit" name="FLAGYL" id="FLAGYL"  value="NOVACLOX,FLAGYL-400mg,P-650" style="width:450px;height:60px;font-weight:bold;text-align:center" /></a></td></tr>

<tr><td></td><td></td></tr>
		
			<tr><td></td><td><a href="" onclick="<?php $sql1=mysqli_query($dbcnx,"select patientid,patientname,clinicname,medicinename,no,BID,TID,OD,SOS,days,notes from prescription where patientid = '$id' and  patientname = '$result1' and clinicname='$result2' and  medicinename='Tab MOXIKIND_CV_625Mg,Tab FLAGYL-400mg,Tab ZERODOL-P,Tab MULTIVITAMIN A  To Z' and  no = '6' and BID = '1' and TID = '$TID' and OD = '$OD' and SOS='$SOS' and days = '3' and notes = 'After Food'") or die("select error".mysqli_error());
$resn=mysqli_num_rows($sql1);
if($resn>0)
{
}
else if($_POST['MOXIKIND'] && $resn==0)
{
$qry = "insert into prescription set patientid = '$id', patientname = '$result1',clinicname='$result2', medicinename = 'Tab MOXIKIND_CV_625Mg,Tab FLAGYL-400mg,Tab ZERODOL-P,Tab MULTIVITAMIN A  To Z', no = '6', BID = '1', TID = '$TID', OD = '$OD', SOS='$sos',days = '3', notes = 'After Food'";
	$exqquerym=mysqli_query($dbcnx,$qry) or die("insert error".mysqli_error());
}	

?>"><input type="submit" name="MOXIKIND" id="MOXIKIND"  value="MOXIKIND_CV_625Mg,FLAGYL-400mg,ZERODOL-P,MULTIVITAMIN" style="width:450px;height:60px;font-weight:bold;text-align:center" /></a>&nbsp;





<a href="" onclick="<?php $sql1=mysqli_query($dbcnx,"select patientid,patientname,clinicname,medicinename,no,BID,TID,OD,SOS,days,notes from prescription where patientid = '$id' and  patientname = '$result1' and clinicname='$result2' and  medicinename='Tab MOXIKIND_CV_625Mg,Tab FLAGYL-400mg,Tab HIFENAC_P,Tab RANTAC-150mg' and  no = '6' and BID = '1' and TID = '$TID' and OD = '$OD' and SOS='$SOS' and days = '3' and notes = 'After Food'") or die("select error".mysqli_error());
$resn=mysqli_num_rows($sql1);
if($resn>0)
{
}
else if($_POST['HIFENAC'] && $resn==0)
{
$qry = "insert into prescription set patientid = '$id', patientname = '$result1',clinicname='$result2', medicinename = 'Tab MOXIKIND_CV_625Mg,Tab FLAGYL-400mg,Tab HIFENAC_P,Tab RANTAC-150mg', no = '6', BID = '1', TID = '$TID', OD = '$OD', SOS='$sos',days = '3', notes = 'After Food'";
	$exqqueryh=mysqli_query($dbcnx,$qry) or die("insert error".mysqli_error());
}	

?>"><input type="submit" name="HIFENAC" id="HIFENAC"  value="MOXIKIND_CV_625Mg,FLAGYL-400mg,HIFENAC_P,RANTAC-150mg" style="width:450px;height:60px;font-weight:bold;text-align:center" /></a></td></tr>
			
		       <tr>
  <td>&nbsp;&nbsp;</td>
  
    <td>Back<a href="payments?patientid=<?php echo $_SESSION['patientid'];?>" style="text-decoration:none;color:#FFFFFF"><img src="images/icon/back.png" title="Back" height="30" width="30"/></a>&nbsp;&nbsp;<input type="submit" name="Add" id="Add" value="Add" style="width:100px;height:50px;font-weight:bold;"/>&nbsp;&nbsp;Next<a href="fixappointments?patientid=<?php echo $_SESSION['patientid'];?>" style="text-decoration:none;color:#FFFFFF"><img src="images/icon/next.png" title="Next" height="30" width="30" /></a></td>
  </tr>
        </table>
       </form>

</form>
<br />

</form>
<?php=$pagination ?>
<br /><br /><br />
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
<?php include("footer.php");?>
 