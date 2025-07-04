<?php
	session_start();


	if (empty($_SESSION['username'])) 
	echo "<script>window.location.href='index'</script>";

	if (empty($_SESSION['clinicname'])) 
	echo "<script>window.location.href='index'</script>";

	$clinicname = $_SESSION['clinicname'];

	include('config.php');
	include("header.php");

	// $others = $_SESSION['text'] = $_REQUEST['text'];
	// $others1 = $_SESSION['text1'] = $_REQUEST['text1'];
	// $rad = $_SESSION['radio'] = $_REQUEST['radio'];

	// $others =  $_REQUEST['text'];
	// $others1 =  $_REQUEST['text1'];
	// $rad  = $_REQUEST['radio'];

	if (isset($_REQUEST["text"], $_REQUEST["text1"],  $_REQUEST['radio'])) {
		$others= $_REQUEST["text"];	
		$others1 =  $_REQUEST['text1'];	
		$rad  = $_REQUEST['radio'];

	}

	$res1 = isset($_POST['jqdemo']) && is_array($_POST['jqdemo']) ? $_POST['jqdemo'] : [];
	$res1 =implode(',', $res1);

	$cfdate='';

	if (isset($_REQUEST["cfdate"])){
		$cfdate = $_REQUEST["cfdate"];
	};	
	$cfdate = str_replace('/', '-', $cfdate);
	$cfdate = date('Y-m-d', strtotime($cfdate));


	error_reporting(1);
	$id = $_GET['patientid'];
	$endo = $_POST['endo'];
	$perio = $_POST['perio'];
	$prostho = $_POST['prostho'];
	$surgery = $_POST['surgery'];
	$ortho = $_POST['ortho'];
	$pedo = $_POST['pedo'];

	$_SESSION['patientid'] = $_GET['patientid'];
	$sql = mysqli_query($dbcnx, "select patientname,patienttype,patientid,clinicname,age,gender,createddate from patient_registeration where patientid='$id' and clinicname='$clinicname'");
	$result = mysqli_fetch_array($sql, MYSQLI_ASSOC);

	$sql = "select patientname,patienttype,patientid,clinicname,age,gender,createddate from patient_registeration where patientid='$id' and clinicname='$clinicname'";
	$exqquery1 = mysqli_query($dbcnx, $sql) or die("delete error" . mysqli_error());

	$result = mysqli_fetch_array($exqquery1, MYSQLI_ASSOC);
	
	$patientname = $result['patientname'];
	$result1 = $result['clinicname'];
	//$result1 = $result['clinicname'];
	date_default_timezone_set('Asia/Calcutta');

	if ($exqquery)
	{
		echo "<script>window.location.href='treatment_plan_old?patientid='$id'</script>";
	}
	if (isset($_GET['action']) == "delete")
	{
		$did = $_GET['patientid'];
		$did1 = $_GET['id'];

		$sql1 = "delete from clinicalfinding where patientid='$did' and id='$did1'";
		$exqquery1 = mysqli_query($dbcnx, $sql1) or die("delete error" . mysqli_error());
	}
	if ($exqquery1)
	{
		echo "<script>window.location.href='patient_clinical_old?patientid='$did'</script>";
	}
?>

   
	 <?php
		include 'menu_admin_patient_old.php';    //$//
	?>

<div id="centercontent">
	<div class="smallmenu"><a href="pat_index" style="text-decoration:none;color:#000">Home >> </a>Clinical Finding<a href="pat_search" style="text-decoration:none"><img src="images/icon/1355738418_search.png" width="25" height="25" title="Old patient"/></a>&nbsp;&nbsp;&nbsp;<a href="totalpatientreport" style="text-decoration:none"><img src="images/icon/1366210170_User Info.png" width="25" height="25"  title="Patient Total Profile"/></a>&nbsp;&nbsp;&nbsp;<a href="pendingcases" style="text-decoration:none"><img src="images/icon/pending.jpg" width="25" height="25"  title="Pending Cases"/></a>&nbsp;<a href="main" style="text-decoration:none"><img src="images/homeicon.png" height="25" width="25"  title="Main Page"  /></a>&nbsp;<a  style="cursor:pointer" onClick="window.open('profile_old?patientid=<?php echo $_GET['patientid']; ?>','popup','width=1200,height=650,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/useredit.jpg" height="25" width="25"  title="update patient profile information"/></a></div>
		<div class="gobackbutton"><a href="newpatient" style="text-decoration:none"><img src="images/icon/1355738137_contact-new.png" height="25" width="25"  title="New Patient"/></a><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a>
		</div> 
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
			width:800,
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
			width:650,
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
    <td height="18">
   

      <input type="radio" name="radio"  checked="checked" id="radio" value="Adult" onClick="hide1(); show();" />
   <strong>Adult</strong>
    
      <input type="radio" name="radio" id="radio" value="Child" onClick="hide(); show1();"/>
   <strong>Child</strong></td>
  </tr>
  <tr><td><h4><marquee><font color="#009933"><b><?php echo $result['patienttype']; ?></b></font></marquee></h4></td></tr>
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
		 <input type="text" name="text" placeholder="If, Any other notes to specify here..." id="note_other" style="width:800px;height:20px;font-weight:bold;color:#9999FF"/>&nbsp;&nbsp;<a href="#" onClick="window.open('view_patient_clinical_old?patientid=<?php echo $_GET['patientid']; ?>','popup','width=1000,height=400,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');"><img src="images/viewdetails.png" height="18" width="18" /></a>&nbsp;&nbsp;<a href="patientclinicalprint?patientid=<?php echo $_GET['patientid']; ?>" style="text-decoration:none" target="_blank"><img src="images/printer.png" height="18" width="18" /></a></td>
			
        </tr>
      <tr>
        <td><table width="100%" border="0" cellpadding="0" cellspacing="5">
           <tr>
           <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td> <td><select  name="endo" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"><option value="">Endo</option><?php $selendo = mysqli_query($dbcnx, "select note from tbl_endo order by note asc") or die("select error" . mysqli_error());
				while ($endovalue = mysqli_fetch_array($selendo, MYSQLI_ASSOC))
				{
					echo "<option value='{$endovalue['note']}'>{$endovalue['note']}</option>";
				} ?></select>&nbsp;&nbsp;<select name="perio"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"><option value="">Perio</option><?php $selperio = mysqli_query($dbcnx, "select note from tbl_perio order by note asc") or die("select error" . mysqli_error());
				while ($periovalue = mysqli_fetch_array($selperio, MYSQLI_ASSOC))
				{
					echo "<option value='{$periovalue['note']}'>{$periovalue['note']}</option>";
				} ?></select>&nbsp;&nbsp;<select name="prostho" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"><option value="">Prostho</option><?php $selprostho = mysqli_query($dbcnx, "select note from tbl_prostho order by note asc") or die("select error" . mysqli_error());
				while ($prosthovalue = mysqli_fetch_array($selprostho, MYSQLI_ASSOC))
				{
					echo "<option value='{$prosthovalue['note']}'>{$prosthovalue['note']}</option>";
				} ?></select>&nbsp;&nbsp;<select name="surgery" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"><option value="">Surgery</option><?php $selsurgery = mysqli_query($dbcnx, "select note from tbl_surgery order by note asc") or die("select error" . mysqli_error());
				while ($surgeryvalue = mysqli_fetch_array($selsurgery, MYSQLI_ASSOC))
				{
					echo "<option value='{$surgeryvalue['note']}'>{$surgeryvalue['note']}</option>";
				} ?></select>&nbsp;&nbsp;
				<select name="ortho"  style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"><option value="">Ortho</option><?php $selortho = mysqli_query($dbcnx, "select note from tbl_ortho order by note asc") or die("select error" . mysqli_error());
				while ($orthovalue = mysqli_fetch_array($selortho, MYSQLI_ASSOC))
				{
					echo "<option value='{$orthovalue['note']}'>{$orthovalue['note']}</option>";
				} ?></select>&nbsp;&nbsp;</td>
          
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
					<input name="jqdemo[]" value="55" type="checkbox" id="choice_a"/><input type="hidden" name="baby" value="baby" />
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
        


    <td width="2%" align="left" valign="top" style="border-top:2px solid #2A3F00 ;border-bottom:1px solid #2A3F00 ;border-right:2px solid #2A3F00">5</td>
    <td width="2%" align="right" valign="top"   style="border-top:2px solid #2A3F00 ;border-bottom:1px solid #2A3F00;" >6</td>
    <td width="49%" align="left"  style="padding:3px;border-top:2px solid #2A3F00;border-bottom:1px solid #2A3F00;border-right:2px solid #2A3F00">
    
    <fieldset>
		
			<ul class="checklist1">
			<li >
					<input name="jqdemo[]" value="61" type="checkbox" id="choice_a"/>
					<label for="choice_a">61 <br/><img src="images/childteeth6.png"  title="12"/></label>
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
		
			<ul class="checklist1">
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
            <input type="text" name="text1" placeholder="If, Any other notes to specify here..." id="note_other1" style="width:650px;height:20px;font-weight:bold;color:#9999FF"/>&nbsp;&nbsp;<select  name="pedo" style="width:165px;height:30px;font-weight:bold;text-align:center;cursor:pointer"><option value="">Pedo</option><?php $selpedo = mysqli_query($dbcnx, "select note from tbl_pedo order by note asc") or die("select error" . mysqli_error());
while ($pedovalue = mysqli_fetch_array($selpedo, MYSQLI_ASSOC))
{
    echo "<option value='{$pedovalue['note']}'>{$pedovalue['note']}</option>";
} ?></select>&nbsp;&nbsp;&nbsp;&nbsp;<a href="#" onClick="window.open('view_patient_clinical_old?patientid=<?php echo $_GET['patientid']; ?>','popup','width=1200,height=550,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');"><img src="images/viewdetails.png" height="18" width="18" /></a>&nbsp;&nbsp;<a href="patientclinicalprint?patientid=<?php echo $_GET['patientid']; ?>" style="text-decoration:none" target="_blank"><img src="images/printer.png" height="18" width="18" /></a></td>
           
            </tr>
      <tr>
        <td></form>
</td></tr>
    </table></td>
  </table>
  
</div>
</td>
  </tr>
</table>
<center><input type="text" class="tcal" name="cfdate" value="<?php $resd = date('d-m-Y');
	$id = $_GET['patientid'];
	$sqldi = mysqli_query($dbcnx, "select max(id) as cid from clinicalfinding where  patientid='$id'") or die("select error" . mysqli_error());
	$resdi = mysqli_fetch_array($sqldi, MYSQLI_ASSOC);
	$resdis = $resdi['cid'];
	$sqld = mysqli_query($dbcnx, "select id,cfdate from clinicalfinding where id='$resdis'") or die("select error" . mysqli_error());
	$resdata = mysqli_fetch_array($sqld, MYSQLI_ASSOC);
	if ($resdata['cfdate'] == '')
	{
		echo $resd;
	}
	else
	{
		echo date('d-m-Y', strtotime($resdata['cfdate']));
	} ?>"  style="width:125px;font-weight:bold;height:20px;color:#9999FF" />&nbsp;&nbsp;<a href="" onClick="<?php if ($_POST['save'] && $endo != '')
	{
		$query = "insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='$endo',cfdate='$cfdate',note_other='$others $others1'";
		$exqquery = mysqli_query($dbcnx, $query) or die("insert error" . mysqli_error());
	}
	else if ($_POST['save'] && $perio != '')
	{
		$query = "insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='$perio',cfdate='$cfdate',note_other='$others $others1'";
		$exqquery = mysqli_query($dbcnx, $query) or die("insert error" . mysqli_error());
	}
	else if ($_POST['save'] && $res7 == 0 && $prostho != '')
	{
		$query = "insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='$prostho',cfdate='$cfdate',note_other='$others $others1'";
		$exqquery = mysqli_query($dbcnx, $query) or die("insert error" . mysqli_error());
	}
	else if ($_POST['save'] && $surgery != '')
	{
		$query = "insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='$surgery',cfdate='$cfdate',note_other='$others $others1'";
		$exqquery = mysqli_query($dbcnx, $query) or die("insert error" . mysqli_error());
	}
	else if ($_POST['save'] && $pedo != '')
	{
		$query = "insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='$pedo',cfdate='$cfdate',note_other='$others $others1'";
		$exqquery = mysqli_query($dbcnx, $query) or die("insert error" . mysqli_error());
	}
	else if ($_POST['save'] && $ortho != '')
	{
		$query = "insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='$ortho',cfdate='$cfdate',note_other='$others $others1'";
		$exqquery = mysqli_query($dbcnx, $query) or die("insert error" . mysqli_error());
	}
?> "><input type="submit" name="save" id="save" value="Save"  style="width:70px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a></center>

   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
<?php include ("footer.php"); ?>
<script language="javascript">
function sayHello()
{
alert("Findings Details Are Successfully Saved-Thank You");
return true;
}
</script>
