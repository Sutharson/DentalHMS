<?php 
include("config.php");
include 'header.php'; 
error_reporting(0);
session_start();

$res3=implode(',', $_POST['others']);

$others1 =  $_REQUEST['text1'];
$rad = $_REQUEST['radio'];
$res1=implode(',', $_POST['jqdemo']);
//echo $res1;
$res2=implode(',', $_POST['checkbox2']);
//echo $res2;
$fill = $_REQUEST['filling'];
$prosthesis = $_REQUEST['prosthesis'];
$ortho = $_REQUEST['ortho'];
$esthetic = $_REQUEST['esthetic'];

$fill1 = $_REQUEST['filling1'];
$prosthesis1 = $_REQUEST['prosthesis1'];
$ortho1 = $_REQUEST['ortho1'];
$esthetic1 = $_REQUEST['esthetic1'];

$id=$_GET['patientid'];
$sql=mysql_query("select * from patient_registeration where patientid='$id'") or die("select error".mysql_error());
$result=mysql_fetch_array($sql);
$patientname=$result['patientname'];
$result1=$result['clinicname'];
$patientid=$_REQUEST['patientid'];
$treatment = $_REQUEST['treatment'];
$total = $_REQUEST['total'];
$discount = $_REQUEST['discount'];
$paid = $_REQUEST['paid'];
$balance = $_REQUEST['balance'];
$paymentdate=$_REQUEST['paymentdate'];
$paymentmode=$_REQUEST['paymentmode'];
if($_REQUEST['submit'] && !empty($total))
{
 date_default_timezone_set('Asia/Calcutta');
$res6=date('d-m-y');
	$query ="insert into treatmentdone set treatment = '$res2', type = '$res3', clinicname='$result1', pat_type = '$rad', teeth = '$res1',totalamount = '$total', discount = '$discount', totalpaid = '$paid', balance = '$balance', paymentdate = '$res6',paymentmode='$paymentmode', patname = '$patientname',patientid='$id',note_other = '$res3 $others1',auto_value = 'filling($fill $fill1),prosthesis($prosthesis $prosthesis1), ortho($ortho $ortho1), esthetic($esthetic $esthetic1)'";
	$exqquery=mysql_query($query) or die("insert error".mysql_error());
}
if($exqquery)
{
echo"<script>window.location.href='treatment_done_old.php?patientid='$patientid'</script>";
}
if(isset($_GET['action'])=="submit")
{
$did=$_GET['patientid'];
$did1=$_GET['id'];

$sql="delete from treatmentdone where patientid='$did' and id='$did1'";
$exqquery1=mysql_query($sql) or die("delete error".mysql_error());
}
if($exqquery1)
{
echo '<script type="text/javascript">';
echo 'alert("record successfully deleted")';
echo '</script>';
echo "<script>window.location.href='treatment_done_old.php?patientid='$did'</script>";
}
?>
<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />

<script type="text/javascript">
$().ready(function() {
	
	$("#course").autocomplete("get_course_list1.php", {
		width: 110,
		matchContains: true,
		mustMatch: true,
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
	
	$("#filling").autocomplete("note_fill.php", {
		width: 110,
		matchContains: true,
		mustMatch: true,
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
	
	$("#prosthesis").autocomplete("note_prosthesis.php", {
		width: 110,
		matchContains: true,
		mustMatch: true,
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
	
	$("#ortho").autocomplete("note_ortho.php", {
		width: 110,
		matchContains: true,
		mustMatch: true,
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
	
	$("#esthetic").autocomplete("note_esthetic.php", {
		width: 110,
		matchContains: true,
		mustMatch: true,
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
	
	$("#filling1").autocomplete("note_fill.php", {
		width: 110,
		matchContains: true,
		mustMatch: true,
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
	
	$("#prosthesis1").autocomplete("note_prosthesis.php", {
		width: 110,
		matchContains: true,
		mustMatch: true,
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
	
	$("#ortho1").autocomplete("note_ortho.php", {
		width: 110,
		matchContains: true,
		mustMatch: true,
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
	
	$("#esthetic1").autocomplete("note_esthetic.php", {
		width: 110,
		matchContains: true,
		mustMatch: true,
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
	
	$("#doctorname").autocomplete("autodoctor.php", {
		width: 110,
		matchContains: true,
		mustMatch: true,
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
<script type="text/javascript">
function Add()
{
  var a=parseInt(document.getElementById("total").value);
  var b=parseInt(document.getElementById("discount").value);
  
  document.getElementById("need").value=a * (100-b)/100;
}
function Bal()
{
  var c=parseInt(document.getElementById("need").value);
  var d=parseInt(document.getElementById("paid").value);
  
  document.getElementById("balance").value=c-d;
}
</script>

 <? $patientid=$_SESSION['patientid']; if($patientid==''){?>  <? include("menu.php");?> <? }?><? $patientid=$_SESSION['patientid'];if($patientid!=''){?>
	 <?
	 include 'menu_admin_patient_old.php';
	  ?><? }?>  

<div id="centercontent">
<div class="smallmenu"><a href="main.php" style="text-decoration:none;color:#000">Home >> </a>Treatment Done</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
 
   <td align="left" valign="top" class="rightmidlarge">
            <link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>
<script type="text/javascript" src="js/tcal.js"></script>
<script type="text/javascript" src="jquery.validate.min.js"></script>
<style>
.error {
    color: #FB3A3A;
    display: inline-block;
    
	padding: 0;
    text-align: left;
   
}
</style>
<script type="text/javascript" src="js/validation.js"></script>
   <form method="POST" id="cms" action="">
    <style type="text/css">
/* This class is placed on the HTML Panel Container element
 * whenever it is loading data.
 */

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
	
	
<style type="text/css">



legend {
	font-size: 17px;
}

fieldset {
	border: 0; float:left; width:100%;
}

.checklist {
	list-style: none;
	margin: 0;
	padding: 0;
}
.checklist1 {
	list-style: none;
	margin: 0;
	padding: 0;
}

.checklist li {
	float: left; padding-top:2px; border:1px solid  #CCCCCC; border-radius:2px; 
	margin-right: 3px;
	
	width: 35px;  
	height: 80px;
	position: relative; 
	font: normal 11px/1.3 "Lucida Grande","Lucida","Arial",Sans-serif;
}
.checklist1 li {
	float: left; padding-top:2px; border:1px solid  #CCCCCC; border-radius:2px; 
	margin-right: 3px;
	
	width: 25px;  
	height: 80px;
	position: relative; 
	font: normal 11px/1.3 "Lucida Grande","Lucida","Arial",Sans-serif;
}

.checklist li.selected {
background:url(i/tick.png) no-repeat 0 0;
	background-position: 15px 60px;
	
}
.checklist1 li.selected {
background:url(i/tick.png) no-repeat 0 0;
	background-position: 2px 65px;
	
}

.checklist li.selected .checkbox-select {
	display: none;
}
.checklist1 li.selected .checkbox-select {
	display: none;
}

.checkbox-select {
	display: block;
	float: left; border:0px solid #993300;
	position: absolute;
	top:0px;
	left:0px;
	width:25px;
	height: 80px;
	background:url(i/se lect.gif) no-repeat 0 0;
	text-indent:-99999px;
	
}

.checklist li input {
	display: none;	
}
.checklist1 li input {
	display: none;	
}
a.checkbox-deselect {
	display: none;
	color: white;
	font-weight: normal  ;
	text-decoration: none;
	position:absolute;
	top: 00px; border:0px solid #66FF00; height: 80px; width:45px; text-indent:-99999px;
	
}
.checklist li.selected a.checkbox-deselect {
	display: block;
}
.checklist1 li.selected a.checkbox-deselect {
	display: block;
}
.checklist li label {
	display: block;
	text-align: center;
	padding: 2px;
}
.checklist1 li label {
	display: block;
	text-align: center;
	padding: 2px;
}
</style>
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
</head>


   
<body>
<table width="100%" border="0" cellpadding="0" cellspacing="5">
	    <tr>
          <td style="width:25%" align="center"><b><? echo $result['patientname'];?></b></td>
            <td style="width:50%" align="center"><b><? echo $result['age'];?>&nbsp;&nbsp;<strong>\ </strong> <? echo $result['gender'];?></b></td>
			 <td style="width:25%" align="center"><b><? echo date('d-F-y',strtotime($result['createddate']));?></b></td>
            </tr>
        </table>
<table width="100%" border="0" cellpadding="0" cellspacing="0" >
  <tr>
    <td height="38">
      <input type="radio" checked="checked" name="radio" id="radio" value="Adult" onClick="hide1(); show();" />
   Adult
    
      <input type="radio" name="radio" id="radio" value="Child" onClick="hide(); show1();"/>
   Child</td>
  </tr>
  <tr>
    <td>
    <div class="searchbg" id="adult" align=" center"  style="background:none; margin:5px; padding:5px 2px 5px 2px; "> <table width="100%" border="0" cellspacing="0" cellpadding="0" >
  <tr>
       <td width="49%" align="left"  style="padding:3px; border-left:2px solid #2A3F00 ;border-top:2px solid #2A3F00 ;border-bottom:1px solid  #2A3F00">

	
	
	<fieldset>
		
			<ul class="checklist">
			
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
            <td width="1%" align="left" valign="top" style="border-top:2px solid #2A3F00 ;border-bottom:1px solid #2A3F00 ;border-right:2px solid #2A3F00" >1</td>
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
		
			<ul class="checklist">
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

		
      
			
		</fieldset>
		
		</td>
        <td width="1%" align="left" valign="top" style="border-top:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00 ;border-right:2px solid #2A3F00"  >4</td>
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
		
      
			
		</fieldset>
		
		</td>	
  <tr>
     <td colspan="4" align="left"  style="padding:3px; border-left:1px solid #2A3F00 ;border-top:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00">
	
	<table width="100%" border="1">
      <tr>
        <td><strong>Notes</strong></td>
        
        </tr>
      <tr>
        <td><table width="100%" border="0" cellpadding="0" cellspacing="5">
          <tr>
            <td width="3%">&nbsp;</td>
            <td width="4%"><input type="checkbox" value="Scaling" name="checkbox2[]" id="checkbox1" />
              <label for="checkbox3"></label></td>
            <td width="20%"><strong>Scaling</strong></td>
            <td width="3%"><input type="checkbox" value="Extraction" name="checkbox2[]" id="checkbox2" /></td>
            <td width="20%"><strong>Extraction</strong></td>
            <td width="3%"><input type="checkbox" value="RCT" name="checkbox2[]" id="checkbox3" /></td>
            <td width="20%"><strong>RCT</strong></td>
             <td width="3%"><input type="checkbox" value="Flap Surgery" name="checkbox2[]" id="checkbox4" /></td>
            <td width="20%"><strong>Flap Surgery</strong></td>
            </tr>
          <tr>
            <td>&nbsp;</td>
            <td><input type="checkbox" value="Filling" name="checkbox2[]" id="checkbox5" />
              <label for="checkbox5"></label></td>
            <td><strong>Filling</strong></td>
            
            <td colspan="2"><input type="text" name="filling" id="filling" style="width:100px"/><a  style="cursor:pointer" onclick="window.open('treat_plan_note.php?patientid=<?php echo $patientid; ?>','popup','width=750,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/add.png" height="18" width="18"> </a></td>
            <td><input type="checkbox" value="Prosthesis" name="checkbox2[]" id="checkbox6" />
              <label for="checkbox5"></label></td>
            <td><strong>Prosthesis</strong></td>
            
            <td colspan="2"><input type="text" name="prosthesis" id="prosthesis" style="width:100px"/><a  style="cursor:pointer" onclick="window.open('treat_plan_note.php?patientid=<?php echo $patientid; ?>','popup','width=750,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/add.png" height="18" width="18"> </a></td>
            </tr>
            <tr>
            <td>&nbsp;</td>
            <td><input type="checkbox" value="Ortho" name="checkbox2[]" id="checkbox7" />
              <label for="checkbox5"></label></td>
            <td><strong>Ortho</strong></td>
            
            <td colspan="2"><input type="text" name="ortho" id="ortho" style="width:100px"/><a  style="cursor:pointer" onclick="window.open('treat_plan_note.php?patientid=<?php echo $patientid; ?>','popup','width=750,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/add.png" height="18" width="18"> </a></td>
            <td><input type="checkbox" value="Esthetic" name="checkbox2[]" id="checkbox8" />
              <label for="checkbox5"></label></td>
            <td><strong>Esthetic</strong></td>
            
            <td colspan="2"><input type="text" name="esthetic" id="esthetic" style="width:100px"/><a  style="cursor:pointer" onclick="window.open('treat_plan_note.php?patientid=<?php echo $patientid; ?>','popup','width=750,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/add.png" height="18" width="18"> </a></td>
            </tr>
            
          
          
          <tr>
             <td></td>
            <td colspan="7"><input type="text" name="text1" placeholder="If, Any other notes to specify here..." autocomplete="off" style="width:263px"/></td>
            
            </tr>
        </table></td>
      </tr>
    </table></td>
      </table> 
   
</div>
<div class="searchbg" id="child" align=" center"  style="background:none; padding:10px 10px 10px 15px; display:none;"> <table width="100%" border="0" cellspacing="0" cellpadding="0" >
  <tr>
    <td width="47%" align="left"  style="padding:5px 5px 5px 40px ;border-left:1px solid #CCCCCC ;border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC">
    <fieldset>
		
			<ul class="checklist1">
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="55" type="checkbox" id="choice_a"/>
					<label for="choice_a">55 <img src="images/childteeth1.png"title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			<li style="margin-right:25px">
					<input name="jqdemo[]" value="54" type="checkbox" id="choice_b"/>
					<label for="choice_b">54<img src="images/childteeth2.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			<li style="margin-right:25px">
					<input name="jqdemo[]" value="53" type="checkbox" id="choice_c" />
					<label for="choice_c">53<img src="images/childteeth3.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			<li style="margin-right:25px">
					<input name="jqdemo[]" value="52" type="checkbox" id="choice_d"/>
					<label for="choice_d">52<img src="images/childteeth4.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
            <li style="margin-right:25px">
					<input name="jqdemo[]" value="51" type="checkbox" id="choice_d"/>
					<label for="choice_d">51<img src="images/childteeth5.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			</ul>
		
      
			
		</fieldset></td>
    <td width="2%" align="left" valign="top" style="border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC ;border-right:1px solid #CCCCCC" >5</td>
    <td width="2%" align="right" valign="top"  style="border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC ;" >6</td>
    <td width="49%" align="left"  style="padding:5px 5px 5px 40px; border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC ;border-right:1px solid #CCCCCC"><fieldset>
		
			<ul class="checklist1">
			<li style="margin-right:25px">
					<input name="jqdemo[]" value="61" type="checkbox" id="choice_a"/>
					<label for="choice_a"> 61<img src="images/childteeth6.png"  title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="62" type="checkbox" id="choice_b"/>
					<label for="choice_b">62<img src="images/childteeth7.png"  title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="63" type="checkbox" id="choice_c" />
					<label for="choice_c">63<img src="images/childteeth8.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="64" type="checkbox" id="choice_d"/>
					<label for="choice_d">64<img src="images/childteeth9.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    <li style="margin-right:25px">
					<input name="jqdemo[]" value="65" type="checkbox" id="choice_d"/>
					<label for="choice_d">65<img src="images/childteeth10.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			</ul>
		
      
			
		</fieldset></td>
  </tr>
  <tr>
    <td align="left"  style="padding:5px 5px 5px 40px; border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC ;border-left:1px solid #CCCCCC"><fieldset>
		
			<ul class="checklist1">
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="85" type="checkbox" id="choice_a"/>
					<label for="choice_a">85<img src="images/childteeth11.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="84" type="checkbox" id="choice_b"/>
					<label for="choice_b">84<img src="images/childteeth12.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="83" type="checkbox" id="choice_c" />
					<label for="choice_c">83<img src="images/childteeth13.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="82" type="checkbox" id="choice_d"/>
					<label for="choice_d">82<img src="images/childteeth14.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                 <li style="margin-right:25px">
					<input name="jqdemo[]" value="81" type="checkbox" id="choice_d"/>
					<label for="choice_d">81<img src="images/childteeth15.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			</ul>
		</fieldset></td>
    <td width="2%" align="left" valign="top" style="border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC ;border-right:1px solid #CCCCCC"  >8</td>
    <td width="2%" align="right" valign="top" style="border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC ;" >7</td>
    <td align="left" valign="top"  style="padding:5px 5px 5px 40px; border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC ;border-right:1px solid #CCCCCC"><fieldset>
			<ul class="checklist1">
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="71" type="checkbox" id="choice_a"/>
					<label for="choice_a">71<img src="images/childteeth16.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="72" type="checkbox" id="choice_b"/>
					<label for="choice_b">72<img src="images/childteeth17.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="73" type="checkbox" id="choice_c"/>
					<label for="choice_c">73<img src="images/childteeth18.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
				<li style="margin-right:25px">
					<input name="jqdemo[]" value="74" type="checkbox" id="choice_d"/>
					<label for="choice_d">74<img src="images/childteeth19.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
                   <li style="margin-right:25px">
					<input name="jqdemo[]" value="75" type="checkbox" id="choice_d"/>
					<label for="choice_d">75<img src="images/childteeth20.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
			</ul>
		</fieldset></td>
  </tr>
  <td colspan="4" align="left"  style="padding:3px; border-left:1px solid #CCCCCC ;border-top:1px solid #CCCCCC ;border-bottom:1px solid #CCCCCC"><table width="100%" border="1">
      <tr>
        <td><strong>Notes</strong></td>
        
        </tr>
      <tr>
        <td><table width="100%" border="0" cellpadding="0" cellspacing="5">
          <tr>
            <td width="3%">&nbsp;</td>
            <td width="4%"><input type="checkbox" value="Scaling" name="checkbox2[]" id="checkbox1" />
              <label for="checkbox3"></label></td>
            <td width="20%"><strong>Scaling</strong></td>
            <td width="3%"><input type="checkbox" value="Extraction" name="checkbox2[]" id="checkbox2" /></td>
            <td width="20%"><strong>Extraction</strong></td>
            <td width="3%"><input type="checkbox" value="RCT" name="checkbox2[]" id="checkbox3" /></td>
            <td width="20%"><strong>RCT</strong></td>
             <td width="3%"><input type="checkbox" value="Flap Surgery" name="checkbox2[]" id="checkbox4" /></td>
            <td width="20%"><strong>Flap Surgery</strong></td>
            </tr>
          <tr>
            <td>&nbsp;</td>
            <td><input type="checkbox" value="Filling" name="checkbox2[]" id="checkbox5" />
              <label for="checkbox5"></label></td>
            <td><strong>Filling</strong></td>
            
            <td colspan="2"><input type="text" name="filling1" id="filling1" style="width:100px"/></td>
            <td><input type="checkbox" value="Prosthesis" name="checkbox2[]" id="checkbox6" />
              <label for="checkbox5"></label></td>
            <td><strong>Prosthesis</strong></td>
            
            <td colspan="2"><input type="text" name="prosthesis1" id="prosthesis1" style="width:100px"/></td>
            </tr>
            <tr>
            <td>&nbsp;</td>
            <td><input type="checkbox" value="Ortho" name="checkbox2[]" id="checkbox7" />
              <label for="checkbox5"></label></td>
            <td><strong>Ortho</strong></td>
            
            <td colspan="2"><input type="text" name="ortho1" id="ortho1" style="width:100px"/></td>
            <td><input type="checkbox" value="Esthetic" name="checkbox2[]" id="checkbox8" />
              <label for="checkbox5"></label></td>
            <td><strong>Esthetic</strong></td>
            
            <td colspan="2"><input type="text" name="esthetic1" id="esthetic1" style="width:100px"/></td>
            </tr>
            
          
          
          <tr>
             <td></td>
            <td colspan="7"><input  type="text" name="text" placeholder="If, Any other notes to specify here..." autocomplete="off" style="width:263px"/></td>
            <td><a href onclick="window.open('treat_plan_note.php?patientid=<?php echo $patientid; ?>','popup','width=700,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,left=200,top=200,');" return false><strong>Add Notes Here</strong> >> </a></td>
            </tr>
        </table></td>
      </tr>
    </table></td>
  </table>
  
</div>
</td>
  </tr>
</table>
<table width="100%">
<tr align="center">
<td colspan="3"></td>
</tr>
  <tr>
    <td width="213"></td>
    <td width="239"></td>
    <td width="318"><label></label><input type="checkbox" name="others[]" value="Consultation" /><strong>Consultation</strong> &nbsp;&nbsp;
			<input type="checkbox" name="others[]" value="Scalling"   /><strong>Scalling</strong> &nbsp;&nbsp;
			<input type="checkbox" name="others[]" value="Impression"  /><strong>Impression</strong> </td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td><strong>Estimate</strong></td>
    <td><input type="text" name="total" autocomplete="off" id = "total" onkeyup="Add()"/></td>
  
    <td width="179"><strong>Discount</strong></td>
    <td width="321"><select name="discount" id="discount" onchange="Add()">
    			<option value="0" >---Select---</option>
				<option value="0" >Nil</option>
				<option value="2" >2%</option> 
				<option value="3" >3%</option>
				<option value="5" >5%</option>
				<option value="10" >10%</option>
				<option value="N">Full Discount</option>
			</select></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td><strong>Need to PAY</strong></td>
    <td><input type="text" name="need" id="need" readonly="readonly" onkeyup="Bal()" /></td>
  
    <td><strong>Total Paid Amount</strong></td>
    <td><input type="text" name="paid" id="paid" onkeyup="Bal()" /></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td><strong>Balance Amount</strong></td>
    <td><input type="text" name="balance" id="balance" readonly="readonly" /></td>
   
    <td><strong>Payment Mode</strong></td>
    <td><select name="paymentmode" id="paymentmode">
	<option value="">Payment Type</option>
	<option value="Card">Card</option>
	<option value="Cash">Cash</option></select></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  <td>&nbsp;&nbsp;</td>
  <td></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
  <td>&nbsp;</td>
       <td> Back<a href="treatment_plan_old.php?patientid=<? echo $patientid;?>" style="text-decoration:none;color:#FFFFFF"><img src="images/icon/back.png" title="Back" height="30" width="30"/></a>&nbsp;&nbsp; 
         <input type="submit" name="submit" value="update" />&nbsp;&nbsp;Next<a href="prescription_old.php?patientid=<? echo $patientid;?>" style="text-decoration:none;color:#FFFFFF"><img src="images/icon/next.png" title="Next" height="30" width="30" /></a></td>
  </tr>
</table>

</form>

 <div align="right"><a href="treatmentdoneprint.php" style="text-decoration:none"><img src="images/printer.png" height="18" width="18" /></a></div>
<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
  <tr class="headtr">
   <td width="9%" class="heading1">S.No</td>
   <td width="9%" class="heading1">TDate</td>
   <td width="16%" class="heading1">Treatment Name </td>
    <td width="15%" class="heading1">Tooth No</td>
    <td width="14%" class="heading1">Total</td>
    <td width="13%" class="heading1">Paid</td>
    <td width="10%" class="heading1">Balance</td>
	<td width="7%" class="heading1">Manage</td>
    <td width="7%" class="heading1">Print</td>
  </tr>
	</table>
	<table width='100%' border='0'   align='center' cellpadding='0' cellspacing='0'  style='border-left:1px solid #dddddd;border-right:1px solid #dddddd'>
  <?
  include 'config.php';
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
  $query1 ="select * from treatmentdone where patname='$patientname'";
   $result=mysql_query($query1)or die("Select error".mysql_error());
    $tbl_name="treatmentdone";    
     $targetpage = "treatment_done_old.php"; 
	 include("pagefunction.php");
   $check=mysql_num_rows($result);
  if($check==0)
						{
						$Msg="<font color='#CC3300'>No Records Found!</font>";
		              
		                 }else{	
while($fet = mysql_fetch_array($result))
{
$id=$fet['id'];
 $patname=$fet['patname']; 
 $patientid=$fet['patientid'];
   $treatment=$fet['treatment'];
 $teeth=$fet['teeth'];
    $note=$fet['note'];
$note_other=$fet['note_other']; 
  $totalamount=$fet['totalamount']; 
$totalpaid=$fet['totalpaid']; 
$balance=$fet['balance'];
$paymentdate=$fet['paymentdate'];
    echo " <tr class='headinnertr'>
                                           <td class='headinnerpad' width='9%'>$id</td>
										   <td class='headinnerpad' width='9%'>$paymentdate</td>
										    <td class='headinnerpad' width='16%'>$treatment</td>
										    <td class='headinnerpad' width='15%'>$teeth</td>
											  <td class='headinnerpad' width='14%'>$totalamount</td>
											  <td class='headinnerpad' width='13%'>$totalpaid</td>
											  <td class='headinnerpad' width='10%'>$balance</td>
										 	
											  <td class='headinnerpad' width='7%'><a href=\"treatment_done_old.php?action=submit&patientid=$patientid & id=$id\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>	
											  	  <td class='headinnerpad' width='7%'><input type='checkbox' name='' value=''></td>	
										 						 	
										
								</tr>";
  
  
 
 }} ?>
</table>
<center> <? if($Msg!='') echo $Msg; ?></center> 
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
<? include("footer.php");?>
 