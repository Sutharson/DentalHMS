<?php 
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
$clinicname=$_SESSION['clinicname'];
include("config.php");
include 'header.php'; 
error_reporting(0);
session_start();
$res3=implode(',', $_POST['others']);
$others =  $_POST['text'];
$others1 =  $_POST['text1'];
$rad = $_POST['radio'];
$res1=implode(',', $_POST['jqdemo']);
//echo $res1;
$res2=implode("<br />", $_POST['checkbox2']);
//echo $res2;
$fill = $_POST['filling'];
$prosthesis = $_POST['prosthesis'];
$ortho = $_POST['ortho'];
$esthetic = $_POST['esthetic'];

$fill1 = $_POST['filling1'];
$prosthesis1 = $_POST['prosthesis1'];
$ortho1 = $_POST['ortho1'];
$esthetic1 = $_POST['esthetic1'];
$id=$_GET['patientid'];
$_SESSION['patientid']=$_GET['patientid'];
$sql=mysql_query("select  patientid,patientname,clinicname,age,gender,createddate from patient_registeration where patientid='$id' and clinicname='$clinicname'") or die("select error".mysql_error());
$result=mysql_fetch_array($sql);
$patientname=$result['patientname'];
$result1=$result['clinicname'];
$patientid=$_POST['patientid'];
$date=$_POST['date'];
$month=$_POST['month'];
$year=$_POST['year'];
$treatment = $_POST['treatment'];
$doctorname=$_POST['doctorname'];
$clinicname=$_POST['clinicname'];
$paymentdate=$_POST['paymentdate'];
$result6=$date.$month.$year;
$res6=date('d-m-y',strtotime($result6));

$sql1=mysql_query("select pat_type,type,teeth,paymentdate,treatment,clinicname,patname,patientid  from treatmentdone where pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$res6'  and  treatment = '$res2' and  clinicname='$result1' and patname = '$patientname' and patientid='$id'") or die("select error".mysql_error());
$res=mysql_num_rows($sql1);
if($res>0)
{
}
else if(isset($_POST['submit']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1)) ) 
{
$result6=$date.$month.$year;
$res6=date('d-m-y',strtotime($result6));

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$res6', note_other = '$others $others1', treatment = '$res2',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />prosthesis( $prosthesis $prosthesis1)<br />ortho($ortho $ortho1)<br /> esthetic($esthetic $esthetic1)<br />'";
$exqquery=mysql_query($query) or die("insert error".mysql_error());
}
elseif(isset($_POST['submit']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (empty($esthetic) || empty($esthetic1)) ) 
{
$result6=$date.$month.$year;
$res6=date('d-m-y',strtotime($result6));
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$res6', note_other = '$others $others1', treatment = '$res2',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />prosthesis( $prosthesis $prosthesis1)<br />ortho($ortho $ortho1)<br />'";
$exqquery=mysql_query($query) or die("insert error".mysql_error());
}
elseif(isset($_POST['submit']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1)) ) 
{
$result6=$date.$month.$year;
$res6=date('d-m-y',strtotime($result6));
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$res6', note_other = '$others $others1', treatment = '$res2',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />prosthesis( $prosthesis $prosthesis1)<br />esthetic($esthetic $esthetic1) <br />'";
$exqquery=mysql_query($query) or die("insert error".mysql_error());
}
elseif(isset($_POST['submit']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1)) ) 
{
$result6=$date.$month.$year;
$res6=date('d-m-y',strtotime($result6));
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$res6', note_other = '$others $others1', treatment = '$res2',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />ortho($ortho $ortho1)<br />esthetic($esthetic $esthetic1)<br />'";
$exqquery=mysql_query($query) or die("insert error".mysql_error());
}
elseif(isset($_POST['submit']) && $res==0 &&  (empty($fill) || empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1)) ) 
{
$result6=$date.$month.$year;
$res6=date('d-m-y',strtotime($result6));
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$res6', note_other = '$others $others1', treatment = '$res2',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'prosthesis( $prosthesis $prosthesis1)<br />ortho($ortho $ortho1)<br />esthetic($esthetic $esthetic1) <br />'";
$exqquery=mysql_query($query) or die("insert error".mysql_error());
}

elseif(isset($_POST['submit']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (empty($esthetic) || empty($esthetic1)) ) 
{
$result6=$date.$month.$year;
$res6=date('d-m-y',strtotime($result6));
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$res6', note_other = '$others $others1', treatment = '$res2',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />prosthesis( $prosthesis $prosthesis1)<br />'";
$exqquery=mysql_query($query) or die("insert error".mysql_error());
}
elseif(isset($_POST['submit']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (empty($esthetic) || empty($esthetic1)) ) 
{
$result6=$date.$month.$year;
$res6=date('d-m-y',strtotime($result6));
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$res6', note_other = '$others $others1', treatment = '$res2',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />ortho($ortho $ortho1)<br />'";
$exqquery=mysql_query($query) or die("insert error".mysql_error());
}
elseif(isset($_POST['submit']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1)) ) 
{
$result6=$date.$month.$year;
$res6=date('d-m-y',strtotime($result6));
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$res6', note_other = '$others $others1', treatment = '$res2',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />esthetic($esthetic $esthetic1)<br />'";
$exqquery=mysql_query($query) or die("insert error".mysql_error());
}

elseif(isset($_POST['submit']) &&  $res==0 && (empty($fill) || empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (empty($esthetic) || empty($esthetic1)) ) 
{
$result6=$date.$month.$year;
$res6=date('d-m-y',strtotime($result6));
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$res6', note_other = '$others $others1', treatment = '$res2',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'prosthesis( $prosthesis $prosthesis1)<br />ortho($ortho $ortho1)<br />'";
$exqquery=mysql_query($query) or die("insert error".mysql_error());
}
elseif(isset($_POST['submit']) &&  $res==0 && (empty($fill) || empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1)) ) 
{
$result6=$date.$month.$year;
$res6=date('d-m-y',strtotime($result6));
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$res6', note_other = '$others $others1', treatment = '$res2',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = '<br />prosthesis( $prosthesis $prosthesis1)<br />ortho($ortho $ortho1)<br />'";
$exqquery=mysql_query($query) or die("insert error".mysql_error());
}
elseif(isset($_POST['submit']) && $res==0 &&  (empty($fill) || empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1)) ) 
{
$result6=$date.$month.$year;
$res6=date('d-m-y',strtotime($result6));
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$res6', note_other = '$others $others1', treatment = '$res2',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling(ortho($ortho $ortho1)<br /> esthetic($esthetic $esthetic1)<br />'";
$exqquery=mysql_query($query) or die("insert error".mysql_error());
}

elseif(isset($_POST['submit']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (empty($esthetic) || empty($esthetic1)) ) 
{
$result6=$date.$month.$year;
$res6=date('d-m-y',strtotime($result6));
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$res6', note_other = '$others $others1', treatment = '$res2',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />'";
$exqquery=mysql_query($query) or die("insert error".mysql_error());
}elseif(isset($_POST['submit']) && $res==0 &&  (empty($fill) || empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (empty($esthetic) || empty($esthetic1)) ) 
{
$result6=$date.$month.$year;
$res6=date('d-m-y',strtotime($result6));
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$res6', note_other = '$others $others1', treatment = '$res2',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'prosthesis( $prosthesis $prosthesis1)<br />'";
$exqquery=mysql_query($query) or die("insert error".mysql_error());
}elseif(isset($_POST['submit']) &&  $res==0 && (empty($fill) || empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (empty($esthetic) || empty($esthetic1)) ) 
{
$result6=$date.$month.$year;
$res6=date('d-m-y',strtotime($result6));
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$res6', note_other = '$others $others1', treatment = '$res2',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'ortho($ortho $ortho1)<br />'";
$exqquery=mysql_query($query) or die("insert error".mysql_error());
}elseif(isset($_POST['submit']) &&  $res==0 && (empty($fill) || empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1)) ) 
{
$result6=$date.$month.$year;
$res6=date('d-m-y',strtotime($result6));
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$res6', note_other = '$others $others1', treatment = '$res2',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'esthetic($esthetic $esthetic1)<br />'";
$exqquery=mysql_query($query) or die("insert error".mysql_error());
}elseif(isset($_POST['submit']) &&  $res==0 && (empty($fill) || empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (empty($esthetic) || empty($esthetic1)) ) 
{
$result6=$date.$month.$year;
$res6=date('d-m-y',strtotime($result6));
$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$res6', note_other = '$others $others1', treatment = '$res2',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id'";
$exqquery=mysql_query($query) or die("insert error".mysql_error());
}

$sql21=mysql_query("select doctorname,clinicname,mobileno,email from doctorinfo where   doctorname='$doctorname' and  clinicname='$result1' and  mobileno='$mobileno' and  email='$email'") or die("select error".mysql_error());
$res21=mysql_num_rows($sql21);
if($exqquery && $res21>0)
{
$emsg="<font color='#CC3300'>doctor information already exists</font>";
}
else if($exqquery && $res21==0)
{
$ins1="insert into doctorinfo set
                 
				  doctorname='$doctorname',
				  clinicname='$result1',
				  mobileno='$mobileno',
				  email='$email',
				  createddate=date('Y-M-D'),
				  createdperson='$username',
				  status='Active'";
$exqquery2=mysql_query($ins1) or die("insert error".mysql_error());
}
else
{
}
$sql2=mysql_query("select clinicname,filling,ortho,prosthesis,esthetic,status from treat_plan_notes where clinicname='$result1' and filling='$fill $fill1' and ortho='$ortho $ortho1' and prosthesis='$prosthesis $prosthesis1' and esthetic='$esthetic $esthetic1'  and status='Active' ") or die("select error".mysql_error());
$res3=mysql_num_rows($sql2);
if($exqquery && $res3>0)
{
}
else if($exqquery && $res3==0)
{
$ins2="insert into treat_plan_notes set

                    clinicname='$result1',
					filling='$fill $fill1',
					ortho='$ortho $ortho1',
					prosthesis='$prosthesis $prosthesis1',
					 esthetic='$esthetic $esthetic1',
					 createddate=date('d-m-y'),
					 status='Active'
					 ";
$exqquery5=mysql_query($ins2) or die("insert error".mysql_error());
}
else
{
}					 

if($exqquery || $exqquery2 ||  $exqquery5)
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
echo "<script>window.location.href='treatment_done_old.php?patientid='$did'</script>";
}
?>
<script type='text/javascript' src='../apr18/js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="../apr18/css/jquery.autocomplete.css" />

<script type="text/javascript">
$().ready(function() {
	
	$("#course").autocomplete("get_course_list1.php", {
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
	
	$("#filling").autocomplete("note_fill.php", {
		width: 110,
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
	
	$("#note_other").autocomplete("autotreatmentdone.php", {
		width:276,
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
	
	$("#prosthesis").autocomplete("note_prosthesis.php", {
		width: 110,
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
	
	$("#ortho").autocomplete("note_ortho.php", {
		width: 110,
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
	
	$("#esthetic").autocomplete("note_esthetic.php", {
		width: 110,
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
	
	$("#filling1").autocomplete("note_fill.php", {
		width: 110,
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
	
	$("#prosthesis1").autocomplete("note_prosthesis.php", {
		width: 110,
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
	
	$("#ortho1").autocomplete("note_ortho.php", {
		width: 110,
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
	
	$("#esthetic1").autocomplete("note_esthetic.php", {
		width: 110,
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
	
	$("#doctorname").autocomplete("autodoctor.php", {
		width:240,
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
	
	$("#date").autocomplete("autodate.php", {
		width: 40,
		matchContains: true,
		mustMatch: true,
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
	
	$("#month").autocomplete("automonth.php", {
		width: 90,
		matchContains: true,
		mustMatch: true,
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
	
	$("#year").autocomplete("autoyear.php", {
		width: 60,
		matchContains: true,
		mustMatch: true,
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
<div class="smallmenu"><a href="../apr18/main.php" style="text-decoration:none;color:#000">Home >> </a>Treatment Done</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="../apr18/images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>  
 
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
 
   <td align="left" valign="top" class="rightmidlarge">
            <link rel="stylesheet" type="text/css" href="../apr18/style/tcal.css" />
<script type="text/javascript" language="javascript" src="../apr18/JScript/autosuggestapp.js"></script>
<script type="text/javascript" src="../apr18/js/tcal.js"></script>
<script type="text/javascript" src="../apr18/jquery.valid ate.min.js"></script>
<style>
.error {
    color: #FB3A3A;
    display: inline-block;
    
	padding: 0;
    text-align: left;
   
}
</style>
<script type="text/javascript" src="../apr18/js/valida tion.js"></script>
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

  <div class="inner_title"><div style="float:left; width:35%">Treatment Done</div><div  style="float:left; width:65%">
  
  <table width="100%" border="0" cellpadding="0" cellspacing="5">
           <tr>
         <td style="width:50%" align="center"><b><? echo $result['patientname'];?></b></td>
           <td style="width:25%" align="center"><b><? echo $result['age'];?>  <strong> / </strong> <? echo $result['gender'];?></b></td>
                        <td style="width:25%" align="center"><b><? echo $result['createddate'];?></b></td>
           </tr>
       </table>
       </div></div>
        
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
    <div class="searchbg" id="adult" align=" center"  style="background:none; border:none; margin:5px; padding:5px 2px 5px 2px; "> <table width="100%" border="0" cellspacing="0" cellpadding="0" >
  <tr>
       <td width="49%" align="left"  style="padding:3px; border-left:2px solid #2A3F00 ;border-top:2px solid #2A3F00 ;border-bottom:1px solid  #2A3F00">

	
	
	<fieldset>
		
			<ul class="checklist"  style="float:right">
			
            <li>
					<input name="jqdemo[]" value="18" type="checkbox" id="choice_a"/>
					<label for="choice_a">18 <br/><img src="../apr18/images/teeth1.png" title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="17" type="checkbox" id="choice_b"/>
					<label for="choice_b">17<br/><img src="../apr18/images/teeth2.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="16" type="checkbox" id="choice_c" />
					<label for="choice_c">16<br/><img src="../apr18/images/teeth3.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				
                
                <li>
					<input name="jqdemo[]" value="15" type="checkbox" id="choice_d"/>
					<label for="choice_d">15<br/><img src="../apr18/images/teeth4.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    	<li>
					<input name="jqdemo[]" value="14" type="checkbox" id="choice_d"/>
					<label for="choice_d">14<br/><img src="../apr18/images/teeth5.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    	<li>
					<input name="jqdemo[]" value="13" type="checkbox" id="choice_d"/>
					<label for="choice_d">13<br/><img src="../apr18/images/teeth6.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    	<li>
					<input name="jqdemo[]" value="12" type="checkbox" id="choice_d"/>
					<label for="choice_d">12<br/><img src="../apr18/images/teeth7.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    	<li>
					<input name="jqdemo[]" value="11" type="checkbox" id="choice_d"/>
					<label for="choice_d">11<br/><img src="../apr18/images/teeth8.png" title="12"/></label>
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
					<label for="choice_a"> 21<br/><img src="../apr18/images/teeth9.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="22" type="checkbox" id="choice_b"/>
					<label for="choice_b">22<br/><img src="../apr18/images/teeth10.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="23" type="checkbox" id="choice_c" />
					<label for="choice_c">23<br/><img src="../apr18/images/teeth11.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="24" type="checkbox" id="choice_d"/>
					<label for="choice_d">24<br/><img src="../apr18/images/teeth12.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    	<li>
					<input name="jqdemo[]" value="25" type="checkbox" id="choice_d"/>
					<label for="choice_d">25<br/><img src="../apr18/images/teeth13.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="26" type="checkbox" id="choice_d"/>
					<label for="choice_d">26<br/><img src="../apr18/images/teeth14.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="27" type="checkbox" id="choice_d"/>
					<label for="choice_d">27<br/><img src="../apr18/images/teeth15.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="28" type="checkbox" id="choice_d"/>
					<label for="choice_d">28<br/><img src="../apr18/images/teeth16.png" title="12"/></label>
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
					<label for="choice_a">48 <br/><img src="../apr18/images/teeth17.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="47" type="checkbox" id="choice_b"/>
					<label for="choice_b">47<br/><img src="../apr18/images/teeth18.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="46" type="checkbox" id="choice_c"/>
					<label for="choice_c">46<br/><img src="../apr18/images/teeth19.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="45" type="checkbox" id="choice_d"/>
					<label for="choice_d">45<br/><img src="../apr18/images/teeth20.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="44" type="checkbox" id="choice_d"/>
					<label for="choice_d">44<br/><img src="../apr18/images/teeth21.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="43" type="checkbox" id="choice_d"/>
					<label for="choice_d">43<br/><img src="../apr18/images/teeth22.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="42" type="checkbox" id="choice_d"/>
					<label for="choice_d">42<br/><img src="../apr18/images/teeth23.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="41" type="checkbox" id="choice_d"/>
					<label for="choice_d">41<br/><img src="../apr18/images/teeth24.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
			</ul>

		
      
			
		</fieldset>
		
		</td>
        <td width="2%" align="center" valign="top" style="border-top:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00 ;border-right:2px solid #2A3F00"  >4</td>
    <td width="1%" align="right" valign="top" style="border-top:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00 ;" >3</td>
    <td align="left" valign="top"  style="padding:3px;border-top:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00 ;border-right:2px solid #2A3F00">
	
	
	<fieldset>
		
			<ul class="checklist">
				<li>
					<input name="jqdemo[]" value="31" type="checkbox" id="choice_a"/>
					<label for="choice_a">31 <br/><img src="../apr18/images/teeth25.png" title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="32" type="checkbox" id="choice_b"/>
					<label for="choice_b">32<br/><img src="../apr18/images/teeth26.png"  title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="33" type="checkbox" id="choice_c" />
					<label for="choice_c">33<br/><img src="../apr18/images/teeth27.png" title="12"  /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="34" type="checkbox" id="choice_d"/>
					<label for="choice_d">34<br/><img src="../apr18/images/teeth28.png" title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="35" type="checkbox" id="choice_d"/>
					<label for="choice_d">35<br/><img src="../apr18/images/teeth29.png"  title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="36" type="checkbox" id="choice_d"/>
					<label for="choice_d">36<br/><img src="../apr18/images/teeth30.png"  title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="37" type="checkbox" id="choice_d"/>
					<label for="choice_d">37<br/><img src="../apr18/images/teeth31.png"  title="12"  /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="38" type="checkbox" id="choice_d"/>
					<label for="choice_d" >38<br/><img src="../apr18/images/teeth32.png"  title="12"  alt="" width="25" height="46" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
			</ul>
		
      
			
		</fieldset>
		
		</td>	
  <tr>
     <td colspan="4" align="left"  style="padding:3px; border-left:1px solid #2A3F00 ;border-right:1px solid #2A3F00 ;border-top:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00">
	
	<table width="100%" border="0" cellpadding="0" cellspacing="0">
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
            
            <td colspan="2"><input type="text" name="filling" id="filling" style="width:100px"/><a  style="cursor:pointer" onClick="window.open('updatefilling.php','popup','width=750,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="../apr18/images/1349441595_document_edit.png" height="18" width="18"> </a></td>
            <td><input type="checkbox" value="Prosthesis" name="checkbox2[]" id="checkbox6" />
              <label for="checkbox5"></label></td>
            <td><strong>Prosthesis</strong></td>
            
            <td colspan="2"><input type="text" name="prosthesis" id="prosthesis" style="width:100px"/><a  style="cursor:pointer" onClick="window.open('updateprosthesis.php','popup','width=750,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="../apr18/images/1349441595_document_edit.png" height="18" width="18"> </a></td>
            </tr>
            <tr>
            <td>&nbsp;</td>
            <td><input type="checkbox" value="Ortho" name="checkbox2[]" id="checkbox7" />
              <label for="checkbox5"></label></td>
            <td><strong>Ortho</strong></td>
            
            <td colspan="2"><input type="text" name="ortho" id="ortho" style="width:100px"/><a  style="cursor:pointer" onClick="window.open('updateortho.php','popup','width=750,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="../apr18/images/1349441595_document_edit.png" height="18" width="18"> </a></td>
            <td><input type="checkbox" value="Esthetic" name="checkbox2[]" id="checkbox8" />
              <label for="checkbox5"></label></td>
            <td><strong>Esthetic</strong></td>
            
            <td colspan="2"><input type="text" name="esthetic" id="esthetic" style="width:100px"/><a  style="cursor:pointer" onClick="window.open('updateesthetic.php','popup','width=750,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="../apr18/images/1349441595_document_edit.png" height="18" width="18"> </a></td>
            </tr>
            <tr>
            <td>&nbsp;</td>
            <td><input type="checkbox" value="Consultation" name="checkbox2[]" id="checkbox9" />
              <label for="checkbox5"></label></td>
            <td><strong>Consultation</strong></td>
               <td><input type="checkbox" value="Impression" name="checkbox2[]" id="checkbox10" />
              <label for="checkbox5"></label></td>
            <td><strong>Impression</strong></td>
			<td><input type="checkbox" value="OPG/IOPA" name="checkbox2[]" id="checkbox9" />
              <label for="checkbox5"></label></td>
            <td><strong>OPG / IOPA</strong></td>
         			
	</tr>
          
          
          <tr>
             <td></td>
            <td colspan="7"><input type="text" name="text1" placeholder="If, Any other notes to specify here..." id="note_other"  style="width:263px"/></td>
            
            </tr>
        </table></td>
      </tr>
    </table></td>
      </table> 
   
</div>
<div class="searchbg" id="child" align=" center"  style="background:none; border:none; margin:5px; padding:5px 2px 5px 2px; display:none;"> <table width="100%" border="0" cellspacing="0" cellpadding="0" >
  <tr>
    <td width="47%" align="left" style="padding:3px; border-left:2px solid #2A3F00 ;border-top:2px solid #2A3F00 ;border-bottom:1px solid  #2A3F00">
    <fieldset>
		
			<ul class="checklist1" style="float:right">
				<li >
					<input name="jqdemo[]" value="55" type="checkbox" id="choice_a"/>
					<label for="choice_a">55<br/> <img src="../apr18/images/childteeth1.png"title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			<li >
					<input name="jqdemo[]" value="54" type="checkbox" id="choice_b"/>
					<label for="choice_b">54<br/><img src="../apr18/images/childteeth2.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			<li >
					<input name="jqdemo[]" value="53" type="checkbox" id="choice_c" />
					<label for="choice_c">53<br/><img src="../apr18/images/childteeth3.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			<li >
					<input name="jqdemo[]" value="52" type="checkbox" id="choice_d"/>
					<label for="choice_d">52<br/><img src="../apr18/images/childteeth4.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
            <li >
					<input name="jqdemo[]" value="51" type="checkbox" id="choice_d"/>
					<label for="choice_d">51<br/><img src="../apr18/images/childteeth5.png" title="12"/></label>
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
					<label for="choice_a"> 61<br/><img src="../apr18/images/childteeth6.png"  title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li >
					<input name="jqdemo[]" value="62" type="checkbox" id="choice_b"/>
					<label for="choice_b">62<br/><img src="../apr18/images/childteeth7.png"  title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li >
					<input name="jqdemo[]" value="63" type="checkbox" id="choice_c" />
					<label for="choice_c">63<br/><img src="../apr18/images/childteeth8.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li >
					<input name="jqdemo[]" value="64" type="checkbox" id="choice_d"/>
					<label for="choice_d">64<br/><img src="../apr18/images/childteeth9.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    <li >
					<input name="jqdemo[]" value="65" type="checkbox" id="choice_d"/>
					<label for="choice_d">65<br/><img src="../apr18/images/childteeth10.png" title="12"/></label>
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
					<label for="choice_a">85<br/><img src="../apr18/images/childteeth11.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li >
					<input name="jqdemo[]" value="84" type="checkbox" id="choice_b"/>
					<label for="choice_b">84<br/><img src="../apr18/images/childteeth12.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li >
					<input name="jqdemo[]" value="83" type="checkbox" id="choice_c" />
					<label for="choice_c">83<br/><img src="../apr18/images/childteeth13.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li >
					<input name="jqdemo[]" value="82" type="checkbox" id="choice_d"/>
					<label for="choice_d">82<br/><img src="../apr18/images/childteeth14.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                 <li >
					<input name="jqdemo[]" value="81" type="checkbox" id="choice_d"/>
					<label for="choice_d">81<br/><img src="../apr18/images/childteeth15.png" title="12"/></label>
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
					<label for="choice_a">71<br/><img src="../apr18/images/childteeth16.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
				<li >
					<input name="jqdemo[]" value="72" type="checkbox" id="choice_b"/>
					<label for="choice_b">72<br/><img src="../apr18/images/childteeth17.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
				<li >
					<input name="jqdemo[]" value="73" type="checkbox" id="choice_c"/>
					<label for="choice_c">73<br/><img src="../apr18/images/childteeth18.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
				<li >
					<input name="jqdemo[]" value="74" type="checkbox" id="choice_d"/>
					<label for="choice_d">74<br/><img src="../apr18/images/childteeth19.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
                   <li >
					<input name="jqdemo[]" value="75" type="checkbox" id="choice_d"/>
					<label for="choice_d">75<br/><img src="../apr18/images/childteeth20.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
			</ul>
		</fieldset></td>
  </tr>
  <td colspan="4" align="left"  style="padding:3px; border-left:1px solid #2A3F00 ;border-right:1px solid #2A3F00 ;border-top:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00">
  <table width="100%" border="0" cellpadding="0" cellspacing="0">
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
            
            <td colspan="2"><input type="text" name="filling1" id="filling1" style="width:100px"/><a  style="cursor:pointer" onClick="window.open('updatefilling.php','popup','width=750,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="../apr18/images/1349441595_document_edit.png" height="18" width="18"> </a></td>
            <td><input type="checkbox" value="Prosthesis" name="checkbox2[]" id="checkbox6" />
              <label for="checkbox5"></label></td>
            <td><strong>Prosthesis</strong></td>
            
            <td colspan="2"><input type="text" name="prosthesis1" id="prosthesis1" style="width:100px"/><a  style="cursor:pointer" onClick="window.open('updateprosthesis.php','popup','width=750,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="../apr18/images/1349441595_document_edit.png" height="18" width="18"> </a></td>
            </tr>
            <tr>
            <td>&nbsp;</td>
            <td><input type="checkbox" value="Ortho" name="checkbox2[]" id="checkbox7" />
              <label for="checkbox5"></label></td>
            <td><strong>Ortho</strong></td>
            
            <td colspan="2"><input type="text" name="ortho1" id="ortho1" style="width:100px"/><a  style="cursor:pointer" onClick="window.open('updateortho.php','popup','width=750,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="../apr18/images/1349441595_document_edit.png" height="18" width="18"> </a></td>
            <td><input type="checkbox" value="Esthetic" name="checkbox2[]" id="checkbox8" />
              <label for="checkbox5"></label></td>
            <td><strong>Esthetic</strong></td>
            
            <td colspan="2"><input type="text" name="esthetic1" id="esthetic1" style="width:100px"/><a  style="cursor:pointer" onClick="window.open('updateesthetic.php','popup','width=750,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="../apr18/images/1349441595_document_edit.png" height="18" width="18"> </a></td>
            </tr>
           <tr>
            <td>&nbsp;</td>
            <td><input type="checkbox" value="Consultation" name="checkbox2[]" id="checkbox9" />
              <label for="checkbox5"></label></td>
            <td><strong>Consultation</strong></td>
               <td><input type="checkbox" value="Impression" name="checkbox2[]" id="checkbox10" />
              <label for="checkbox5"></label></td>
            <td><strong>Impression</strong></td>
         			
	</tr> 
          
          
          <tr>
             <td></td>
            <td colspan="7"><input  type="text" name="text" placeholder="If, Any other notes to specify here..." autocomplete="off" style="width:263px"/></td>
            
            </tr>
        </table></td>
      </tr>
    </table></td>
  </table>
  
</div>
</td>
  </tr>
</table>
<table align="center">
<tr>
<td><strong>Treatment Date</strong>             
              <input type="text" name="date" value="" id="date" style="width:30px" placeholder="Date" /><input type="hidden" id="course_val1" class="course_val1" /><input type="text" name="month"  id="month" value="" style="width:80px" placeholder="Month" /><input type="hidden" id="course_val11" class="course_val11" /><input type="text" name="year" id="year"  value="" style="width:50px" placeholder="Year"  /><input type="hidden" id="course_val21" class="course_val21" />
<strong>Doctor Name</strong>&nbsp;&nbsp;<input type="text" name="doctorname" id="doctorname" value=""/>
		      </label><a  style="cursor:pointer" onClick="window.open('newdoctor.php','popup','width=750,height=350,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=350,screenY=280');" return false><img src="../apr18/images/1349441595_document_edit.png" height="18" width="18"> </a></td>
			  </tr>
<tr>
         <td align="center">Back<a href="../apr18/treatment_plan_old.php?patientid=<? echo $patientid;?>" style="text-decoration:none;color:#FFFFFF"><img src="../apr18/images/icon/back.png" title="Back" height="30" width="30"/></a>&nbsp;&nbsp;
             <input type="submit" name="submit" value="update" />
             &nbsp;&nbsp;Next<a href="../apr18/payments_old.php?patientid=<? echo $patientid;?>" style="text-decoration:none;color:#FFFFFF"><img src="../apr18/images/icon/next.png" title="Next" height="30" width="30" /></a></td>
       </tr>
	   </table>

</form>

 <div align="right"><a href="../apr18/treatmentdoneprint.php" style="text-decoration:none"><img src="../apr18/images/printer.png" height="18" width="18" /></a></div>
<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
  <tr class="headtr">
   <td width="7%" class="heading1">S.No</td>
   <td width="10%" class="heading1">Date</td>
   <td width="24%" class="heading1">Treatment Name </td>
   <td width="10%" class="heading1">Doctor Name </td>
    <td width="18%" class="heading1">Tooth No</td>
    <td width="15%" class="heading1">Notes</td>
   	<td width="6%" class="heading1" align="center">Manage</td>
    <td width="10%" class="heading1" align="center" >Print</td>
  </tr>
	
  <?
  include 'config.php';
   mysql_query("DROP TABLE totaltreatmentdone");
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
  $query1 ="create table totaltreatmentdone(select id,patname,patientid,treatment,teeth,note_other,auto_value,paymentdate,doctorname from treatmentdone where patientid='$id' order by id desc)";
   $result=mysql_query($query1)or die("Select error".mysql_error());
    $tbl_name="totaltreatmentdone";    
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
   $doctorname=$fet['doctorname'];
 $teeth=$fet['teeth'];
 $note_other=$fet['note_other']; 
$auto_value=$fet['auto_value'];

$paymentdate=$fet['paymentdate'];
  echo " <tr class='headinnertr'>
                                           <td class='headinnerpad'>$id</td>
										   <td class='headinnerpad' >$paymentdate</td>
										    <td class='headinnerpad' >$treatment</td>
											 <td class='headinnerpad' >$doctorname</td>
										    <td class='headinnerpad' ><div class='teet'><a href=\"javascript:alert('Tooth No: $teeth')\">$teeth</a></div></td>									<td class='headinnerpad' >$auto_value$note_other</td>
										 	  <td class='headinnerpad'><a href=\"treatment_done_old.php?action=submit&patientid=$patientid & id=$id\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>	
											  	  <td class='headinnerpad'><a href=\"treatdoneprint.php?id=$id\"><input type='submit' name='submit' value='Print'></a></td>	
										 						 	
										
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
 