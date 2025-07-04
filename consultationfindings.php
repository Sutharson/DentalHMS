<?php 
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
$clinicname=$_SESSION['clinicname'];
include 'header1.php'; 
include 'config.php';
error_reporting(1);

$others = $_SESSION['text'] = $_REQUEST['text'];
$others1 = $_SESSION['text1'] = $_REQUEST['text1'];
$rad = $_SESSION['radio'] = $_REQUEST['radio'];

$res1=implode(',', $_POST['jqdemo']);
//echo $res1;
$res2=implode("<br />", $_POST['checkbox2']);
//echo $res2;

$cfdate=$_REQUEST['cfdate'];
error_reporting(0);
$id=$_SESSION['patientid'];
$sql=mysqli_query($dbcnx, "select patientname,patientid,clinicname,age,gender,createddate  from patient_registeration where patientid='$id' and clinicname='$clinicname'") or die("select error".mysqli_error());
$result=mysqli_fetch_array($sql, MYSQLI_ASSOC);
$patientname=$result['patientname'];
$result1=$result['clinicname'];
date_default_timezone_set('Asia/Calcutta');

if($exqquery)
{

}
if(isset($_GET['action'])=="delete")
{
$did=$_GET['patientid'];
$did1=$_GET['id'];

$sql1="delete from clinicalfinding where patientid='$did' and id='$did1'";
$exqquery1=mysqli_query($dbcnx, $sql1) or die("delete error".mysqli_error());
}
if($exqquery1)
{

}
?>









   

  <div id="centercontent">

<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
<td align="left" valign="top" class="rightmidlarge">
<link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>
<script type="text/javascript" src="js/tcal.js"></script>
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
   <form method="post" id="cms" action="" onSubmit="return sayHello()">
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

<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />


<script type="text/javascript">
$().ready(function() {
	 $('#findings').addClass('active');
	$("#note_other").autocomplete("autoclinicalnotes", {
		width:910,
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
		width:910,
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

 
        
         

       <table width="100%" border="0" cellpadding="0" cellspacing="0" >
  <tr>
    <td height="38">
   

      <input type="radio" name="radio"  checked="checked" id="radio" value="Adult" onClick="hide1(); show();" />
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
					<input name="jqdemo[]" value="18" type="checkbox" id="choice_a"/><input type="hidden" name="adul" value="adul"  />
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
     <td colspan="4" align="left"  style="padding:3px; border-left:1px solid #2A3F00 ;border-top:1px solid #2A3F00 ;border-right:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00">
	
	<table width="100%" border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td><strong>Notes</strong>
		 <input type="text" name="text" placeholder="If, Any other notes to specify here..." id="note_other" style="width:800px;height:20px;font-weight:bold;color:#9999FF"/> &nbsp;<a href="" onclick="<? $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='$others $others1' and cfdate='$cfdate'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['add'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='$others $others1',cfdate='$cfdate'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="add" id="add" value="Save"   style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
        
        </tr>
      <tr>
        <td><table width="100%" border="0" cellpadding="0" cellspacing="5">
           <tr>
            <td width="3%">&nbsp;</td>
            <td width="4%"><label for="checkbox3"></label></td>
            <td width="20%"><a href="" onclick="<? $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Decay' and cfdate='$cfdate' and note_other='$others $others1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['Decay'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Decay',cfdate='$cfdate',note_other='$others $others1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="Decay" value="Decay"  id="Decay" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
			
			
			
			
            <td width="3%">&nbsp;</td>
            <td width="20%"><a href="" onclick="<? $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Gingival Recession' and cfdate='$cfdate' and note_other='$others $others1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['GingivalRecession'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Gingival Recession',cfdate='$cfdate',note_other='$others $others1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="GingivalRecession" value="Gingival Recession" id="Gingival Recession" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>

			
            <td width="3%">&nbsp;</td>
            <td width="20%"><a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='RPD' and cfdate='$cfdate' and note_other='$others $others1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['RPD'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='RPD',cfdate='$cfdate',note_other='$others $others1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="RPD" value="RPD" id="RPD" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
			
			
			
             <td width="3%">&nbsp;  </td>
             <td width="20%"><a href="" onclick= "<? $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Impacted' and cfdate='$cfdate' and note_other='$others $others1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['Impacted'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Impacted',cfdate='$cfdate',note_other='$others $others1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="Impacted" id="Impacted"  value="Impacted" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
            </tr>
			
			
			
			  <tr>
            <td width="3%">&nbsp;</td>
            <td width="4%"><label for="checkbox3"></label></td>
            <td width="20%"><a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Missing' and cfdate='$cfdate' and note_other='$others $others1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['Missing'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Missing',cfdate='$cfdate',note_other='$others $others1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> ">
              <input type="submit" name="Missing"  id="Missing" value="Missing" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>
            </a></td>
			
			
			
            <td width="3%">&nbsp;</td>
            <td width="20%"><a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Pocket' and cfdate='$cfdate' and note_other='$others $others1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['Pocket'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Pocket',cfdate='$cfdate',note_other='$others $others1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="Pocket"  id="Pocket" value="Pocket" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>



			
            <td width="3%">&nbsp;</td>
            <td width="20%"><a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='FPD' and cfdate='$cfdate' and note_other='$others $others1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['FPD'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='FPD',cfdate='$cfdate',note_other='$others $others1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="FPD"  id="FPD" value="FPD" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>



			
			 <td width="3%">&nbsp;</td>
			 <td width="20%"><a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='RS' and cfdate='$cfdate' and note_other='$others $others1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['RS'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='RS',cfdate='$cfdate',note_other='$others $others1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="RS"  id="RS" value="RS" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
            </tr>
			
			
			<tr>
            <td width="3%">&nbsp;</td>
			<td width="3%">&nbsp;</td>
			<td width="20%"><a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Filled' and cfdate='$cfdate' and note_other='$others $others1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['Filled'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Filled',cfdate='$cfdate',note_other='$others $others1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> ">
			  <input type="submit" name="Filled" id="Filled" value="Filled" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>
			</a></td>


			
            <td width="3%">&nbsp;</td>
            <td width="20%"></td>
			
			
			
			 
			<td width="3%">&nbsp;</td>
			<td width="20%"><a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='RCT' and cfdate='$cfdate' and note_other='$others $others1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['RCT'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='RCT',cfdate='$cfdate',note_other='$others $others1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> ">
			  <input type="submit" name="RCT" id="RCT"  value="RCT" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>
			</a></td>

			
			<td width="3%">&nbsp;</td>
			<td width="20%"><a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='CD' and cfdate='$cfdate' and note_other='$others $others1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['CD'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='CD',cfdate='$cfdate',note_other='$others $others1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="CD" id="CD"  value="CD" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
			</tr>
			
						
			<tr>
			  <td width="3%">&nbsp;</td>
			  <td width="4%">&nbsp;</td>
			  <td width="23%"><a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='MobileTooth' and cfdate='$cfdate' and note_other='$others $others1' and auto_value='Grade1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['g1'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='MobileTooth',cfdate='$cfdate',note_other='$others $others1',auto_value='Grade1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?>"><input type="submit" name="g1" id="g1"  value="MT-G1" style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a><a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='MobileTooth' and cfdate='$cfdate' and note_other='$others $others1' and auto_value='Grade2'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['g2'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='MobileTooth',cfdate='$cfdate',note_other='$others $others1',auto_value='Grade2'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?>"><input type="submit" name="g2" id="g2"  value="MT-G2" style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a><a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='MobileTooth' and cfdate='$cfdate' and note_other='$others $others1' and auto_value='Grade3'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['g3'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='MobileTooth',cfdate='$cfdate',note_other='$others $others1',auto_value='Grade3'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?>"><input type="submit" name="g3" id="g3"  value="MT-G3" style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a> </td>


			<td colspan="2"><strong>&nbsp;&nbsp;&nbsp;</strong>&nbsp;&nbsp;			  </td>
			         
			<td width="3%">&nbsp;</td>
			<td width="26%"><a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Calculus' and cfdate='$cfdate' and note_other='$others $others1' and auto_value='+'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['C+'] && $res7==0)



{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Calculus',cfdate='$cfdate',note_other='$others $others1',auto_value='+'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="C+" id="C+"  value="C+" style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a><a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Calculus' and cfdate='$cfdate' and note_other='$others $others1' and auto_value='++'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['C++'] && $res7==0)



{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Calculus',cfdate='$cfdate',note_other='$others $others1',auto_value='++'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="C++" id="C++"  value="C++" style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a><a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Calculus' and cfdate='$cfdate' and note_other='$others $others1' and auto_value='+++'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['C+++'] && $res7==0)

{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Calculus',cfdate='$cfdate',note_other='$others $others1',auto_value='+++'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="C+++" id="C+++"  value="C+++" style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>

           <td width="3%">&nbsp;</td>
			<td width="26%"><a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Stains' and cfdate='$cfdate' and note_other='$others $others1' and auto_value='+'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['S+'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Stains',cfdate='$cfdate',note_other='$others $others1',auto_value='+'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="S+" id="S+"  value="S+" style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a><a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Stains' and cfdate='$cfdate' and note_other='$others $others1' and auto_value='++'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['S++'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Stains',cfdate='$cfdate',note_other='$others $others1',auto_value='++'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="S++" id="S++"  value="S++" style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a><a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Stains' and cfdate='$cfdate' and note_other='$others $others1' and auto_value='+++'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['S+++'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Stains',cfdate='$cfdate',note_other='$others $others1',auto_value='+++'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="S+++" id="S+++"  value="S+++" style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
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
				<li>

					<input name="jqdemo[]" value="55" type="checkbox" id="choice_a"/><input type="hidden" name="baby" value="baby" />
					<label for="choice_a">55<br/> <img src="images/childteeth1.png"title="12" /></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			<li>
					<input name="jqdemo[]" value="54" type="checkbox" id="choice_b"/>
					<label for="choice_b">54<br/><img src="images/childteeth2.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			<li>
					<input name="jqdemo[]" value="53" type="checkbox" id="choice_c" />
					<label for="choice_c">53<br/><img src="images/childteeth3.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
			<li>
					<input name="jqdemo[]" value="52" type="checkbox" id="choice_d"/>
					<label for="choice_d">52<br/><img src="images/childteeth4.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
            <li>
					<input name="jqdemo[]" value="51" type="checkbox" id="choice_d"/>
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
			<li>
					<input name="jqdemo[]" value="61" type="checkbox" id="choice_a"/>
					<label for="choice_a">61 <br/><img src="images/childteeth6.png"  title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="62" type="checkbox" id="choice_b"/>
					<label for="choice_b">62<br/><img src="images/childteeth7.png"  title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="63" type="checkbox" id="choice_c" />
					<label for="choice_c">63<br/><img src="images/childteeth8.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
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
		
			<ul class="checklist1">
				<li>
					<input name="jqdemo[]" value="85" type="checkbox" id="choice_a"/>
					<label for="choice_a">85<br/><img src="images/childteeth11.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="84" type="checkbox" id="choice_b"/>
					<label for="choice_b">84<br/><img src="images/childteeth12.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="83" type="checkbox" id="choice_c" />
					<label for="choice_c">83<br/><img src="images/childteeth13.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
				<li>
					<input name="jqdemo[]" value="82" type="checkbox" id="choice_d"/>
					<label for="choice_d">82<br/><img src="images/childteeth14.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a></li>
                 <li>
					<input name="jqdemo[]" value="81" type="checkbox" id="choice_d"/>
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
					<input name="jqdemo[]" value="71" type="checkbox" id="choice_a"/>
					<label for="choice_a">71<br/><img src="images/childteeth16.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
				<li>
					<input name="jqdemo[]" value="72" type="checkbox" id="choice_b"/>
					<label for="choice_b">72<br/><img src="images/childteeth17.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
				<li>
					<input name="jqdemo[]" value="73" type="checkbox" id="choice_c"/>
					<label for="choice_c">73<br/><img src="images/childteeth18.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
				<li>
					<input name="jqdemo[]" value="74" type="checkbox" id="choice_d"/>
					<label for="choice_d">74<br/><img src="images/childteeth19.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
                   <li>
					<input name="jqdemo[]" value="75" type="checkbox" id="choice_d"/>
					<label for="choice_d">75<br/><img src="images/childteeth20.png" title="12"/></label>
					<a class="checkbox-select" href="#">Select</a>
					<a class="checkbox-deselect" href="#">Cancel</a>				</li>
			</ul>
		</fieldset></td>
  </tr>
  <td colspan="4" align="left"  style="padding:3px; border-left:1px solid #2A3F00 ;border-top:1px solid #2A3F00 ;border-right:1px solid #2A3F00 ;border-bottom:1px solid #2A3F00"><table width="100%" border="0" cellpadding="0" cellspacing="0">
      <tr>
             <td><strong>Notes</strong>
            <input type="text" name="text1" placeholder="If, Any other notes to specify here..." id="note_other1" style="width:800px;height:20px;font-weight:bold;color:#9999FF"/><a href="" onclick="<? $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='$others $others1' and cfdate='$cfdate'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['addc'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='$others $others1',cfdate='$cfdate'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> ">&nbsp;<input type="submit" name="addc" id="addc" value="Add"   style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
           
            </tr>
      <tr>
        <td><table width="100%" border="0" cellpadding="0" cellspacing="5">
           <tr>
            <td width="3%">&nbsp;</td>
            <td width="4%"><label for="checkbox3"></label></td>
            <td width="20%"><a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Decay' and cfdate='$cfdate' and note_other='$others $others1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['Decayc'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Decay',cfdate='$cfdate',note_other='$others $others1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="Decayc" value="Decay"  id="Decayc" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>


			
            <td width="3%">&nbsp;</td>
            <td width="20%"><a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Gingival Recession' and cfdate='$cfdate' and note_other='$others $others1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['GingivalRecessionc'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Gingival Recession',cfdate='$cfdate',note_other='$others $others1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="GingivalRecessionc" value="Gingival Recession" id="Gingival Recessionc" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
			
			
			
            <td width="3%">&nbsp;</td>
            <td width="20%"><a href="" onclick="<?   $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='RPD' and cfdate='$cfdate' and note_other='$others $others1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['RPDc'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='RPD',cfdate='$cfdate',note_other='$others $others1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="RPDc" value="RPD" id="RPDc" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
			
			
			
             <td width="3%">&nbsp;</td>
             <td width="20%"><a href="" onclick="<?   $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Impacted' and cfdate='$cfdate' and note_other='$others $others1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['Impactedc'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Impacted',cfdate='$cfdate',note_other='$others $others1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?>"><input type="submit" name="Impactedc" id="Impactedc"  value="Impacted" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
            </tr>
			
			
			  <tr>
            <td width="3%">&nbsp;</td>
            <td width="4%"><label for="checkbox3"></label></td>
            <td width="20%"><a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Missing' and cfdate='$cfdate' and note_other='$others $others1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['Missingc'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Missing',cfdate='$cfdate',note_other='$others $others1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> ">
              <input type="submit" name="Missingc"  id="Missingc" value="Missing" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>
            </a></td>
			
			
			
			
            <td width="3%">&nbsp;</td>
            <td width="20%"><a href="" onclick="<?   $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Pocket' and cfdate='$cfdate' and note_other='$others $others1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['Pocketc'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Pocket',cfdate='$cfdate',note_other='$others $others1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="Pocketc"  id="Pocketc" value="Pocket" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
			
			
			
			
            <td width="3%">&nbsp;</td>
            <td width="20%"><a href="" onclick="<?   $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='FPD' and cfdate='$cfdate' and note_other='$others $others1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['FPDc'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='FPD',cfdate='$cfdate',note_other='$others $others1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="FPDc"  id="FPDc" value="FPD" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
			
			
			
			
			 <td width="3%">&nbsp;</td>
			 <td width="20%"><a href="" onclick="<?    $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='RS' and cfdate='$cfdate' and note_other='$others $others1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['RSc'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='RS',cfdate='$cfdate',note_other='$others $others1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="RSc"  id="RSc" value="RS" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
            </tr>
			
			
			
			<tr>
            <td width="3%">&nbsp;</td>
			<td width="3%">&nbsp;</td>
			<td width="20%"><a href="" onclick="<?    $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Filled' and cfdate='$cfdate' and note_other='$others $others1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['Filledc'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Filled',cfdate='$cfdate',note_other='$others $others1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> ">
			  <input type="submit" name="Filledc" id="Filledc" value="Filled" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>
			</a></td>
			
			
			
			
			
            <td width="3%">&nbsp;</td>
            <td width="20%"></td>
			
			 
			 
			 
			<td width="3%">&nbsp;</td>
			<td width="20%"><a href="" onclick="<?   $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='RCT' and cfdate='$cfdate' and note_other='$others $others1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else  if($_POST['RCTc'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='RCT',cfdate='$cfdate',note_other='$others $others1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> ">
			  <input type="submit" name="RCTc" id="RCTc"  value="RCT" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/>
			</a></td>
			
			
			
			
			<td width="3%">&nbsp;</td>
			<td width="20%"><a href="" onclick="<?   $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='CD' and cfdate='$cfdate' and note_other='$others $others1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['CDc'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='CD',cfdate='$cfdate',note_other='$others $others1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="CDc" id="CDc"  value="CD" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
			</tr>
			
			
			
			
			<tr>
			  <td width="3%">&nbsp;</td>
			  <td width="4%">&nbsp;</td>
			  <td width="23%"><a href="" onclick="<?   $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Mobile Tooth' and cfdate='$cfdate' and note_other='$others $others1' and auto_value='Grade1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['g1c'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Mobile Tooth',cfdate='$cfdate',note_other='$others $others1',auto_value='Grade1'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="g1c" id="g1c"  value="MT-G1" style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a><a href="" onclick="<?   $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Mobile Tooth' and cfdate='$cfdate' and note_other='$others $others1' and auto_value='Grade2'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['g2c'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Mobile Tooth',cfdate='$cfdate',note_other='$others $others1',auto_value='Grade2'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="g2c" id="g2c"  value="MT-G2" style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a><a href="" onclick="<?   $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Mobile Tooth' and cfdate='$cfdate' and note_other='$others $others1' and  auto_value='Grade3'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['g3c'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Mobile Tooth',cfdate='$cfdate',note_other='$others $others1',auto_value='Grade3'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="g3c" id="g3c"  value="MT-G3" style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>


			<td colspan="2"><strong>&nbsp;&nbsp;&nbsp;</strong>&nbsp;&nbsp;</td>
			         
			<td width="3%">&nbsp;</td>
			<td width="26%"><a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Calculus' and cfdate='$cfdate' and note_other='$others $others1' and auto_value='+'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['Cc+'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Calculus',cfdate='$cfdate',note_other='$others $others1',auto_value='+'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="Cc+" id="Cc+"  value="C+" style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a><a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Calculus' and cfdate='$cfdate' and note_other='$others $others1' and auto_value='++'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['Cc++'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Calculus',cfdate='$cfdate',note_other='$others $others1',auto_value='++'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="Cc++" id="Cc++"  value="C++" style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a><a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Calculus' and cfdate='$cfdate' and note_other='$others $others1' and auto_value='+++'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['Cc+++'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Calculus',cfdate='$cfdate',note_other='$others $others1',auto_value='+++'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="Cc+++" id="Cc+++"  value="C+++" style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
             <td width="3%">&nbsp;</td>
            <td width="20%"><a href="" onclick="<?   $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Stains' and cfdate='$cfdate' and note_other='$others $others1' and auto_value='+'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['Sc+'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Stains',cfdate='$cfdate',note_other='$others $others1',auto_value='+'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="Sc+" id="Sc+"  value="S+" style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a><a href="" onclick="<?   $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Stains' and cfdate='$cfdate' and note_other='$others $others1' and auto_value='++'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['Sc++'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Stains',cfdate='$cfdate',note_other='$others $others1',auto_value='++'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="Sc++" id="Sc++"  value="S++" style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a><a href="" onclick="<?   $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Stains' and cfdate='$cfdate' and note_other='$others $others1' and auto_value='+++'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['Sc+++'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Stains',cfdate='$cfdate',note_other='$others $others1',auto_value='+++'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}?> "><input type="submit" name="Sc+++" id="Sc+++"  value="S+++" style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></td>
            </tr>
         </table></td>
      </tr>
    </table></td>
  </table>
  
</div>
</td>
  </tr>
</table>

<table  align="center">

  <tr>
    <td>&nbsp;</td>
    <td><input type="text" name="cfdate" value="<?  $resd=date('d-m-Y');
	$sqldi=mysqli_query($dbcnx, "select max(id) as cid from clinicalfinding where clinicname='$clinicname'")or die("select error".mysqli_error());
	$resdi=mysqli_fetch_array($sqldi, MYSQLI_ASSOC);
	$resdis=$resdi['cid'];
	 $sqld=mysqli_query($dbcnx, "select id,cfdate,clinicname from clinicalfinding where clinicname='$clinicname' and id='$resdis'")or die("select error".mysqli_error());
	$resdata=mysqli_fetch_array($sqld, MYSQLI_ASSOC);  if($resdata['cfdate']==''){ echo $resd;} else{echo $resdata['cfdate']; }?>"  style="width:145px;font-weight:bold;height:30px;color:#9999FF"/>
	&nbsp;<a href="" onclick="<?  $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='$others $others1' and cfdate='$cfdate'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
else if($_POST['adds'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='$others $others1',cfdate='$cfdate'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
} 
?>"> <input type="submit" name="adds" id="adds" value="Save"   style="width:55px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a>&nbsp;<input type="button" name="" value="Close" onclick="window.close()" style="width:50px;height:30px;font-weight:bold;align:center" /></td> 
  </tr>
</table>
</br>
</form>

 <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
  <tr class="headtr">

     <td width="85" class="heading1">&nbsp;Date</td>
	   <td width="155"  class="heading1">Finding</td>
       <td width="126" class="heading1">Tooth No</td>
     <td width="208" class="heading1">Notes</td>
	<td width="144" class="heading1">Manage</td>
	<td width="85" class="heading1">Print</td>
  
  
    </tr>
	

 
  
  <?
 include 'config.php';
 $patientid=$_GET['patientid'];
 mysqli_query($dbcnx, "DROP TABLE totalpatientclinical");
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
  $query1 ="create table totalpatientclinical(select id,patientid,cfdate,teeth,note,note_other,auto_value,clinicname from clinicalfinding where patientid='$id' and clinicname='$clinicname' order by id desc)";
   $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());
	 $tbl_name="totalpatientclinical";    
     $targetpage = "consultationfindings"; 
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
 //echo $res;
    echo " <tr class='headinnertr'>
                                         
										   <td class='headinnerpad' >$date</td>
										    <td class='headinnerpad' >$note</td>
											 <td class='headinnerpad'><div class='teet'><a href=\"javascript:alert('Tooth No: $teeth')\">$teeth</a></div></td>
											  <td class='headinnerpad' >$auto_value  $noteother<br></td>
											 										 	
											 										 	
											  <td class='headinnerpad'><a href=\"consultationfindings?action=delete&patientid=$patientid & id=$id\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>	  <td class='headinnerpad' width='5%'><a href=\"clinicalprint?id=$id\" target='_blank'><img src='images/printer.png' height='18' width='18' /></a></td>	
				</tr>";
						
  
   
   }} ?>
</table>
<center> <? if($Msg!='') echo $Msg; ?></center>
<br /><br /><br />
<?=$pagination ?>
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
<script language="javascript">
function sayHello()
{
alert("Findings Details Are Successfully Saved-Thank You");
return true;
}
//setTimeout("sayHello()",1000);
</script>
