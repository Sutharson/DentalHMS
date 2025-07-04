<?php 
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
$clinicname=$_SESSION['clinicname'];
include 'header.php'; 
include 'config.php';

// $others = $_SESSION['text'] = $_REQUEST['text'];      //#@$wrk//
// $others1 = $_SESSION['text1'] = $_REQUEST['text1'];
// $rad = $_SESSION['radio'] = $_REQUEST['radio'];

//  $res1=implode(',', $_POST['jqdemo']);
////echo $res1;
//$res2=implode("<br />", $_POST['checkbox2']);
////echo $res2;
// $MobileTooth=$_REQUEST['MobileTooth'];
// $MobileTooth1=$_REQUEST['MobileTooth1'];
// $Stains=$_REQUEST['Stains'];
// $Stains1=$_REQUEST['Stains1'];
// $Calculus=$_REQUEST['Calculus'];
// $Calculus1=$_REQUEST['Calculus1'];
// $cfdate=$_REQUEST['cfdate'];

error_reporting(1);
$id=$_SESSION['patientid'];
echo $sql=mysqli_query($dbcnx,"select patientname,clinicname,age,gender,createddate  from patient_registeration where patientid='$id' and clinicname='$clinicname'") or die("select error".mysqli_error());
$result=mysqli_fetch_array($sql,MYSQLI_ASSOC);
$patientname=$result['patientname'];
$result1=$result['clinicname'];
date_default_timezone_set('Asia/Calcutta');
$res6=date('d-m-Y');

$sql1=mysqli_query($dbcnx,"select clinicname,patientname,patientid,pat_type,teeth,note,cfdate from clinicalfinding where clinicname='$result1' and patientname='$patientname' and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='$res2' and cfdate='$cfdate'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
}
else

if($_REQUEST['update'] && $res7==0 && ((!empty($Stains) || !empty($Stains1)) && (!empty($MobileTooth) || !empty($MobileTooth1)) && (!empty($Calculus) || !empty($Calculus1)) ) )
{
$result6=$date.$month.$year;
$cfdate=date('d-m-y',strtotime($result6));
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='$res2',cfdate='$cfdate',note_other='$others $others1',auto_value = 'MobileTooth($MobileTooth $MobileTooth1)<br />Stains($Stains $Stains1)<br />Calculus($Calculus $Calculus1)<br />'";
	$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());
}
elseif($_REQUEST['update'] &&  $res7==0 && (!empty($Calculus) || !empty($Calculus1)) && (!empty($Stains) || !empty($Stains1))  &&   (empty($MobileTooth) || empty($MobileTooth1))  )
{
$result6=$date.$month.$year;
$cfdate=date('d-m-y',strtotime($result6));
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='$res2',cfdate='$cfdate',note_other='$others $others1',auto_value = 'Stains($Stains $Stains1)<br />Calculus($Calculus $Calculus1)<br />'";
	$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());
}
elseif($_REQUEST['update'] &&  $res7==0 && ((!empty($Calculus) || !empty($Calculus1)) && (!empty($MobileTooth) || !empty($MobileTooth1)) ) )
{
$result6=$date.$month.$year;
$cfdate=date('d-m-y',strtotime($result6));
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='$res2',cfdate='$cfdate',note_other='$others $others1',auto_value = 'MobileTooth($MobileTooth $MobileTooth1)<br />Calculus($Calculus $Calculus1)<br />'";
	$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());
}
elseif($_REQUEST['update'] &&  $res7==0 && ((!empty($Stains) || !empty($Stains1)) && (!empty($MobileTooth) || !empty($MobileTooth1)) ) )
{
$result6=$date.$month.$year;
$cfdate=date('d-m-y',strtotime($result6));
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='$res2',cfdate='$cfdate',note_other='$others $others1',auto_value = 'MobileTooth($MobileTooth $MobileTooth1)<br />Stains($Stains $Stains1)<br />'";
	$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());
}


elseif($_REQUEST['update'] && (!empty($MobileTooth) || !empty($MobileTooth1)) && (empty($Calculus) || empty($Calculus1)) && (empty($Stains) || empty($Stains1)) )
{
$result6=$date.$month.$year;
$cfdate=date('d-m-y',strtotime($result6));
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='$res2',cfdate='$cfdate',note_other='$others $others1',auto_value = 'MobileTooth($MobileTooth $MobileTooth1)'";
	$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());
}
elseif($_REQUEST['update'] && $res7==0 && (!empty($Stains) || !empty($Stains1)) && (empty($MobileTooth) || empty($MobileTooth1)) && (empty($Calculus) || empty($Calculus1)))
{
$result6=$date.$month.$year;
$cfdate=date('d-m-y',strtotime($result6));
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='$res2',cfdate='$cfdate',note_other='$others $others1',auto_value = 'Stains($Stains $Stains1)'";
	$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());
}
elseif($_REQUEST['update'] &&  $res7==0 && (!empty($Calculus) || !empty($Calculus1)) && (empty($MobileTooth) || empty($MobileTooth1)) && (empty($Stains) || empty($Stains1)) )
{
$result6=$date.$month.$year;
$cfdate=date('d-m-y',strtotime($result6));
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='$res2',cfdate='$cfdate',note_other='$others $others1',auto_value = 'Calculus($Calculus $Calculus1)<br />'";
	$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());
}
elseif($_REQUEST['update'] && $res7==0 &&((empty($Stains) || empty($Stains1)) && (empty($MobileTooth) || empty($MobileTooth1)) && (empty($Calculus) || empty($Calculus1)) ) )
{
$result6=$date.$month.$year;
$cfdate=date('d-m-y',strtotime($result6));
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='$res2',cfdate='$cfdate',note_other='$others $others1'";
	$exqquery=mysqli_query($dbcnx,$query) or die("insert error".mysqli_error());
}

$sql2=mysqli_query($dbcnx,"select clinicname,Stains,MobileTooth,Calculus,menu from clinicfind where clinicname='$result1' and Stains='$Stains $Stains1' and MobileTooth='$MobileTooth $MobileTooth1' and Calculus='$Calculus $Calculus1' and menu='$menu'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql2);
//echo $res;
if($exqquery && $res>0)
{
}
else if($exqquery && $res==0)
{
$ins="insert into clinicfind set
menu='$res2',
        clinicname='$result1',
		Stains='$Stains $Stains1',
		MobileTooth='$MobileTooth $MobileTooth1',
         Calculus='$Calculus $Calculus1',
		 createddate=date('d-m-y'),
		 status='Active'
		 ";
 $exqquery2=mysqli_query($dbcnx,$ins) or die("insert error".mysqli_error());
}
else
{
}
if($exqquery || $exqquery2)
{
echo"<script>window.location.href='patient_clinical?patientid='$id'</script>";
}
if(isset($_GET['action'])=="delete")
{
$did=$_GET['patientid'];
$did1=$_GET['id'];

$sql1="delete from clinicalfinding where patientid='$did' and id='$did1'";
$exqquery1=mysqli_query($dbcnx,$sql1) or die("delete error".mysqli_error());
}
if($exqquery1)
{
echo "<script>window.location.href='patient_clinical?patientid='$did'</script>";
}
?>
<script type="text/javascript" src="fancybox/jquery.fancybox-1.3.4.pack_mouse.js"></script>
	<link rel="stylesheet" type="text/css" href="fancybox/jquery.fancybox-1.3.4.css" media="screen" />
    <script type="text/javascript">
		$(document).ready(function() {
			/*
			*   Examples - images
			*/

			

			$("a.example2").fancybox({
				'overlayShow'	: false,
				'transitionIn'	: 'elastic',
				'transitionOut'	: 'elastic'
			});

			
		});
	</script>

<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />

<script type="text/javascript">
$().ready(function() {
	 $('#findings').addClass('active');
	$("#Stains").autocomplete("autostains", {
		width: 110,
		matchContains: true,
		mustMatch:false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#Stains").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
</script>
<script type="text/javascript">
$().ready(function() {
	
	$("#note_other").autocomplete("autoclinicalnotes", {
		width: 276,
		matchContains: true,
		mustMatch:false,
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
	
	$("#note_other1").autocomplete("autoclinicalnotes", {
		width: 276,
		matchContains: true,
		mustMatch:false,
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
	
	$("#MobileTooth").autocomplete("automobilletooth", {
		width: 110,
		matchContains: true,
		mustMatch:false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#MobileTooth").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
</script>
<script type="text/javascript">
$().ready(function() {
	
	$("#Calculus").autocomplete("autocalculas", {
		width: 110,
		matchContains: true,
		mustMatch:false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#Calculus").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
$().ready(function() {
	
	$("#date").autocomplete("autodate", {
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
	
	$("#month").autocomplete("automonth", {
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
	
	$("#year").autocomplete("autoyear", {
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
$().ready(function() {
	
	$("#Stains1").autocomplete("autostains", {
		width: 110,
		matchContains: true,
		mustMatch:false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#Stains1").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
</script>
<script type="text/javascript">
$().ready(function() {
	
	$("#MobileTooth1").autocomplete("automobilletooth", {
		width: 110,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#MobileTooth1").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
</script>
<script type="text/javascript">
$().ready(function() {
	
	$("#Calculus1").autocomplete("autocalculas", {
		width: 110,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#Calculus1").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
</script>
  
    
<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a>Clinical Finding</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>  
 
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   <td align="left" valign="top" class="rightmidlarge">
          
<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>

<style>
.error {
    color: #FB3A3A;
    display: inline-block;
    
	padding: 0;
    text-align: left;
   
}
.teet
{ 
	width:105px;
	overflow:auto;
	   
}
</style>


   <form method="post" id="cms" action="">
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


<style>
    .edit-button {
    background-image: url(edit.png);
    background-size: 100%;
    background-repeat:no-repeat;
    width: 24px;
    height: 24px;
}
</style>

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

<div class="inner_title" ><div style="float:left; width:35%">Clinical Finding</div><div  style="float:left; width:65%">
  
  <table width="100%" border="0" cellpadding="0" cellspacing="5">
           <tr>
         <td style="width:50%" align="center"><b><?php echo $result['patientname'];?></b></td>
           <td style="width:25%" align="center"><b><?php echo $result['age'];?>  <strong> / </strong> <?php echo $result['gender'];?></b></td>
                        <td style="width:25%" align="center"><b><?php echo $result['createddate'];?></b></td>
           </tr>
       </table>
       </div></div>
 <div align="right"><strong>Date</strong>&nbsp;&nbsp;<input type="text" name="cfdate" value="<?php echo date('d-m-Y');?>"  style="width:60px;" /></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0" >
  <tr>
    <td height="38">
   

      <input type="radio" name="radio"  id="radio" value="Adult" onClick="hide1(); show();" />
   <strong>Adult</strong>
    
      <input type="radio" name="radio" id="radio" value="Child" onClick="hide(); show1();"/>
   <strong>Child</strong></td>
    
  
  </tr>
  
  <tr>
    <td>
  <div class="searchbg" id="adult" align=" center"  style="background:none; border:none; margin:5px; padding:5px 2px 5px 2px; "> <table width="100%" border="0" cellspacing="0" cellpadding="0" >
  <tr>
       <td width="49%" align="left"  style="padding:3px; border-left:2px solid #2A3F00 ;border-top:2px solid #2A3F00 ;border-bottom:1px solid  #2A3F00">

	
	<fieldset>
		
			<ul class="checklist">
			
            <li>
					<input name="jqdemo[]" value="18" type="checkbox" id="choice_a" checked="checked"/><input type="hidden" name="adul" value="adul"  />
					<label for="choice_a">18 <br/><img src="images/teeth1.png" title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="17" type="checkbox" id="choice_b" checked="checked"/>
					<label for="choice_b">17<br/><img src="images/teeth2.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="16" type="checkbox" id="choice_c" checked="checked"/>
					<label for="choice_c">16<br/><img src="images/teeth3.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				
                
                <li>
					<input name="jqdemo[]" value="15" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">15<br/><img src="images/teeth4.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    	<li>
					<input name="jqdemo[]" value="14" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">14<br/><img src="images/teeth5.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    	<li>
					<input name="jqdemo[]" value="13" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">13<br/><img src="images/teeth6.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    	<li>
					<input name="jqdemo[]" value="12" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">12<br/><img src="images/teeth7.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    	<li>
					<input name="jqdemo[]" value="11" type="checkbox" id="choice_d" checked="checked"/>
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
					<input name="jqdemo[]" value="21" type="checkbox" id="choice_a" checked="checked"/>
					<label for="choice_a"> 21<br/><img src="images/teeth9.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="22" type="checkbox" id="choice_b" checked="checked"/>
					<label for="choice_b">22<br/><img src="images/teeth10.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="23" type="checkbox" id="choice_c" checked="checked"/>
					<label for="choice_c">23<br/><img src="images/teeth11.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="24" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">24<br/><img src="images/teeth12.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    	<li>
					<input name="jqdemo[]" value="25" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">25<br/><img src="images/teeth13.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="26" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">26<br/><img src="images/teeth14.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="27" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">27<br/><img src="images/teeth15.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="28" type="checkbox" id="choice_d" checked="checked"/>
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
					<input name="jqdemo[]" value="48" type="checkbox" id="choice_a" checked="checked"/>
					<label for="choice_a">48 <br/><img src="images/teeth17.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="47" type="checkbox" id="choice_b" checked="checked"/>
					<label for="choice_b">47<br/><img src="images/teeth18.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="46" type="checkbox" id="choice_c" checked="checked"/>
					<label for="choice_c">46<br/><img src="images/teeth19.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="45" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">45<br/><img src="images/teeth20.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="44" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">44<br/><img src="images/teeth21.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="43" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">43<br/><img src="images/teeth22.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="42" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">42<br/><img src="images/teeth23.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="41" type="checkbox" id="choice_d" checked="checked"/>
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
					<input name="jqdemo[]" value="31" type="checkbox" id="choice_a" checked="checked"/>
					<label for="choice_a">31 <br/><img src="images/teeth25.png" title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="32" type="checkbox" id="choice_b" checked="checked"/>
					<label for="choice_b">32<br/><img src="images/teeth26.png"  title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="33" type="checkbox" id="choice_c" checked="checked" />
					<label for="choice_c">33<br/><img src="images/teeth27.png" title="12"  /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
				<li>
					<input name="jqdemo[]" value="34" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">34<br/><img src="images/teeth28.png" title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="35" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">35<br/><img src="images/teeth29.png"  title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="36" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">36<br/><img src="images/teeth30.png"  title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="37" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">37<br/><img src="images/teeth31.png"  title="12"  /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
                    	<li>
					<input name="jqdemo[]" value="38" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d" >38<br/><img src="images/teeth32.png"  title="12"  alt="" width="25" height="46" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a> </li>
			</ul>
		
      
			
		</fieldset>
		
		</td>	
  <tr>
     <td colspan="4" align="left"  style="padding:3px; border-left:1px solid #2A3F00 ;border-top:1px solid #2A3F00 ;border-right:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00">
	
	<table width="100%" border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td><strong>Notes</strong>
		 <input type="text" name="text" placeholder="If, Any other notes to specify here..." id="note_other" style="width:900px;height:20px;"/></td>
        
        </tr>
      <tr>
	  
	    <td><table width="100%" border="0" cellpadding="0" cellspacing="5">
           <tr>
            <td width="3%">&nbsp;</td>
            <td width="4%">
              <label for="checkbox3"><input type="checkbox" value="Decay" name="checkbox2[]" id="checkbox1" /></label></td>
            <td width="23%"><input type="submit" name="update" value="Decay" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
			
            <td width="1%"><input type="checkbox" value="Gingival Recession" name="checkbox2[]" id="checkbox10" /></td>
            <td width="21%"><input type="submit" name="update" value="Gingival Recession" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
			
            <td width="2%"><input type="checkbox" value="RPD" name="checkbox2[]" id="checkbox12" /></td>
            <td width="26%"><input type="submit" name="update" value="RPD" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
			
             <td width="0%"><input type="checkbox" value="Impacted" name="checkbox2[]" id="checkbox9" /></td>
            <td width="20%"><input type="submit" name="update" value="Impacted" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
            </tr>
			  <tr>
            <td width="3%">&nbsp;</td>
            <td width="4%">
              <label for="checkbox3"><input type="checkbox" value="Filled" name="checkbox2[]" id="checkbox3" /></label></td>
            <td width="23%"><input type="submit" name="update" value="Filled" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
			
            <td width="1%"><input type="checkbox" value="Periodontal Pocket" name="checkbox2[]" id="checkbox11" /></td>
            <td width="21%"><input type="submit" name="update" value="Pocket" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
			
            <td width="2%"><input type="checkbox" value="FPD" name="checkbox2[]" id="checkbox13" /></td>
            <td width="26%"><input type="submit" name="update" value="FPD" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
			
			 <td width="0%"><input type="checkbox" value="RS" name="checkbox2[]" id="checkbox17" /></td>
            <td width="20%"><input type="submit" name="update" value="RS" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
            
            </tr>
			<tr>
            <td width="3%">&nbsp;</td>
			<td width="4%"><input type="checkbox" value="RCT" name="checkbox2[]" id="checkbox4" /></td>
            <td width="23%"><input type="submit" name="update" value="RCT" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
			
            <td width="1%"><input type="checkbox" value="Stains" name="checkbox2[]" id="checkbox15" /></td>
            <td width="21%"><input type="submit" name="update" value="Stains" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
			
			<td width="2%"><input type="checkbox" value="Missing" name="checkbox2[]" id="checkbox2" /></td>
			 <td><input type="submit" name="update" value="Missing" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
			 
			 	<td width="0%"><input type="checkbox" value="Missing" name="checkbox2[]" id="checkbox2" /></td>
			 	<td width="20%"><input type="submit" name="update" value="CD" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
			          
			</tr>
			<tr>
			  <td width="3%">&nbsp;</td>
			 <td width="4%"><input type="checkbox" value="Mobile Tooth" name="checkbox2[]" id="checkbox14" /></td>
            <td width="23%"><input type="submit" name="update" value="Mobile Tooth" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
			 <td colspan="2"></td>
          
			<td width="2%"><input type="checkbox" value="Calculus" name="checkbox2[]" id="checkbox16" /></td>
            <td width="26%"><input type="submit" name="update" value="Calculus" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
            <td colspan="2"></td>
            </tr>
                   
        </table></td>
      </tr>
    </table></td>
      </table> 
   
</div>
<div class="searchbg" id="child" align=" center"  style="background:none;  border:none; margin:5px; padding:5px 2px 5px 2px; display:none;"> <table width="100%" border="0" cellspacing="0" cellpadding="0" >
  <tr>
    <td width="47%" align="left" style="padding:3px; border-left:2px solid #2A3F00 ;border-top:2px solid #2A3F00 ;border-bottom:1px solid  #2A3F00">
    <fieldset>
		
			<ul class="checklist1">
				<li >
					<input name="jqdemo[]" value="55" type="checkbox" id="choice_a" checked="checked"/><input type="hidden" name="baby" value="baby" />
					<label for="choice_a">55<br/> <img src="images/childteeth1.png"title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			<li >
					<input name="jqdemo[]" value="54" type="checkbox" id="choice_b" checked="checked"/>
					<label for="choice_b">54<br/><img src="images/childteeth2.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			<li >
					<input name="jqdemo[]" value="53" type="checkbox" id="choice_c" checked="checked" />
					<label for="choice_c">53<br/><img src="images/childteeth3.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			<li >
					<input name="jqdemo[]" value="52" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">52<br/><img src="images/childteeth4.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
            <li >
					<input name="jqdemo[]" value="51" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">51<br/><img src="images/childteeth5.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			</ul>
		
      
			
		</fieldset></td>
        

    <td width="2%" align="left" valign="top" style="border-top:2px solid #2A3F00 ;border-bottom:1px solid #2A3F00 ;border-right:2px solid #2A3F00">5</td>
    <td width="2%" align="right" valign="top"   style="border-top:2px solid #2A3F00 ;border-bottom:1px solid #2A3F00;" >6</td>
    <td width="49%" align="left"  style="padding:3px;border-top:2px solid #2A3F00;border-bottom:1px solid #2A3F00;border-right:2px solid #2A3F00">
    
    <fieldset>
		
			<ul class="checklist1">
			<li >
					<input name="jqdemo[]" value="61" type="checkbox" id="choice_a" checked="checked"/>
					<label for="choice_a">61 <br/><img src="images/childteeth6.png"  title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li >
					<input name="jqdemo[]" value="62" type="checkbox" id="choice_b" checked="checked"/>
					<label for="choice_b">62<br/><img src="images/childteeth7.png"  title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li >
					<input name="jqdemo[]" value="63" type="checkbox" id="choice_c" checked="checked"/>
					<label for="choice_c">63<br/><img src="images/childteeth8.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="64" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">64<br/><img src="images/childteeth9.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                    <li>
					<input name="jqdemo[]" value="65" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">65<br/><img src="images/childteeth10.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			</ul>
		
      
			
		</fieldset></td>
  </tr>
  <tr>
    <td align="left"  style="padding:3px; border-left:2px solid #2A3F00 ;border-top:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00">
    
    <fieldset>
		
			<ul class="checklist1">
				<li>
					<input name="jqdemo[]" value="85" type="checkbox" id="choice_a" checked="checked"/>
					<label for="choice_a">85<br/><img src="images/childteeth11.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="84" type="checkbox" id="choice_b" checked="checked"/>
					<label for="choice_b">84<br/><img src="images/childteeth12.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="83" type="checkbox" id="choice_c" checked="checked"/>
					<label for="choice_c">83<br/><img src="images/childteeth13.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="82" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">82<br/><img src="images/childteeth14.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                 <li>
					<input name="jqdemo[]" value="81" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">81<br/><img src="images/childteeth15.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			</ul>
		</fieldset></td>
        

        
        
    <td width="2%" align="left" valign="top" style="border-top:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00 ;border-right:2px solid #2A3F00"   >8</td>
    <td width="2%" align="right" valign="top" style="border-top:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00 ;" >7</td>
    <td align="left" valign="top" style="padding:3px;border-top:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00 ;border-right:2px solid #2A3F00">
    <fieldset>
			<ul class="checklist1">
				<li>
					<input name="jqdemo[]" value="71" type="checkbox" id="choice_a" checked="checked"/>
					<label for="choice_a">71<br/><img src="images/childteeth16.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
				<li>
					<input name="jqdemo[]" value="72" type="checkbox" id="choice_b" checked="checked"/>
					<label for="choice_b">72<br/><img src="images/childteeth17.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
				<li>
					<input name="jqdemo[]" value="73" type="checkbox" id="choice_c" checked="checked"/>
					<label for="choice_c">73<br/><img src="images/childteeth18.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
				<li>
					<input name="jqdemo[]" value="74" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">74<br/><img src="images/childteeth19.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
                   <li>
					<input name="jqdemo[]" value="75" type="checkbox" id="choice_d" checked="checked"/>
					<label for="choice_d">75<br/><img src="images/childteeth20.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
			</ul>
		</fieldset></td>
  </tr>
  <td colspan="4" align="left"  style="padding:3px; border-left:1px solid #2A3F00 ;border-top:1px solid #2A3F00 ;border-right:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00">
	<table width="100%" border="0" cellpadding="0" cellspacing="0">
	 <tr>
             <td><strong>Notes</strong></td>
            <td colspan="7"><input type="text" name="text" placeholder="If, Any other notes to specify here..." id="note_other" style="width:900px;height:20px;"/></td>
            <td></td>
            </tr>
      
      <tr><table width="100%" border="0" cellpadding="0" cellspacing="5">
           <tr>
            <td width="3%">&nbsp;</td>
            <td width="4%">
              <label for="checkbox3"><input type="checkbox" value="Decay" name="checkbox2[]" id="checkbox1" /></label></td>
            <td width="23%"><input type="submit" name="update" value="Decay" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
			
            <td width="1%"><input type="checkbox" value="Gingival Recession" name="checkbox2[]" id="checkbox10" /></td>
            <td width="21%"><input type="submit" name="update" value="Gingival Recession" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
			
            <td width="2%"><input type="checkbox" value="RPD" name="checkbox2[]" id="checkbox12" /></td>
            <td width="26%"><input type="submit" name="update" value="RPD" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
			
             <td width="0%"><input type="checkbox" value="Impacted" name="checkbox2[]" id="checkbox9" /></td>
            <td width="20%"><input type="submit" name="update" value="Impacted" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
            </tr>
			  <tr>
            <td width="3%">&nbsp;</td>
            <td width="4%">
              <label for="checkbox3"><input type="checkbox" value="Filled" name="checkbox2[]" id="checkbox3" /></label></td>
            <td width="23%"><input type="submit" name="update" value="Filled" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
			
            <td width="1%"><input type="checkbox" value="Periodontal Pocket" name="checkbox2[]" id="checkbox11" /></td>
            <td width="21%"><input type="submit" name="update" value="Pocket" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
			
            <td width="2%"><input type="checkbox" value="FPD" name="checkbox2[]" id="checkbox13" /></td>
            <td width="26%"><input type="submit" name="update" value="FPD" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
			
			 <td width="0%"><input type="checkbox" value="RS" name="checkbox2[]" id="checkbox17" /></td>
            <td width="20%"><input type="submit" name="update" value="RS" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
            
            </tr>
			<tr>
            <td width="3%">&nbsp;</td>
			<td width="4%"><input type="checkbox" value="RCT" name="checkbox2[]" id="checkbox4" /></td>
            <td width="23%"><input type="submit" name="update" value="RCT" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
			
            <td width="1%"><input type="checkbox" value="Stains" name="checkbox2[]" id="checkbox15" /></td>
            <td width="21%"><input type="submit" name="update" value="Stains" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
			
			<td width="2%"><input type="checkbox" value="Missing" name="checkbox2[]" id="checkbox2" /></td>
			 <td><input type="submit" name="update" value="Missing" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
			 
			 	<td width="0%"><input type="checkbox" value="Missing" name="checkbox2[]" id="checkbox2" /></td>
			 	<td width="20%"><input type="submit" name="update" value="CD" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
			            
			</tr>
			<tr>
			  <td width="3%">&nbsp;</td>
			 <td width="4%"><input type="checkbox" value="Mobile Tooth" name="checkbox2[]" id="checkbox14" /></td>
            <td width="23%"><input type="submit" name="update" value="Mobile Tooth" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
			 <td colspan="2"></td>
          
			<td width="2%"><input type="checkbox" value="Calculus" name="checkbox2[]" id="checkbox16" /></td>
            <td width="26%"><input type="submit" name="update" value="Calculus" style="width:130px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></td>
            <td colspan="2"></td>
            </tr>
                  
        </table></td>
  </table>
  
</div>
</td>

  </tr>
</table>


</form>





<br /><br /><br />
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
<?php include("footer.php");?>
