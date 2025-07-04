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

date_default_timezone_set("Asia/Calcutta");

$others = $_SESSION['text'] = $_REQUEST['text'];
$others1 = $_SESSION['text1'] = $_REQUEST['text1'];
$rad = $_SESSION['radio'] = $_REQUEST['radio'];

//$res1=implode(',', $_POST['jqdemo']);


$res1 = isset($_POST['jqdemo']) && is_array($_POST['jqdemo']) ? $_POST['jqdemo'] : [];
$res1 =implode(',', $res1);

$res2=implode("<br />", $_POST['checkbox2']);

$cfdate=$_REQUEST['cfdate'];
$cfdate = str_replace('/', '-', $cfdate);
$cfdate = date('Y-m-d', strtotime($cfdate));


error_reporting(0);

$id=$_SESSION['patientid'];

$endo=$_POST['endo'];

$perio=$_POST['perio'];

$prostho=$_POST['prostho'];

$surgery=$_POST['surgery'];

$ortho=$_POST['ortho'];

$pedo=$_POST['pedo'];

$sql=mysqli_query($dbcnx, "select patientname,patienttype,patientid,clinicname,age,gender,createddate  from patient_registeration where patientid='$id' and clinicname='$clinicname'") or die("select error".mysql_error());
$result=mysqli_fetch_array($sql, MYSQLI_ASSOC);
$patientname=$result['patientname'];
$result1=$result['clinicname'];
date_default_timezone_set('Asia/Calcutta');

if($exqquery)
{
echo"<script>window.location.href='treatment_plan?patientid='$id'</script>";
}
if(isset($_GET['action'])=="delete")
{
$did=$_GET['patientid'];
$did1=$_GET['id'];

$sql1="delete from clinicalfinding where patientid='$did' and id='$did1'";
$exqquery1=mysqli_query($dbcnx, $sql1) or die("delete error".mysql_error());
}
if($exqquery1)
{
echo "<script>window.location.href='view_patient_clinical?patientid='$did'</script>";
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
		width:600,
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
		width:400,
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

 
      <div class="inner_title" ><div style="float:left; width:35%">Clinical Finding</div><div  style="float:left; width:65%">
  
  <table width="100%" border="0" cellpadding="0" cellspacing="5">
           <tr>
         <td style="width:50%" align="center"><b><?php echo $result['patientid'];?></b>&nbsp;&nbsp;<b><?php echo $result['patientname'];?></b></td>
           <td style="width:25%" align="center"><b><?php echo $result['age'];?>  <strong> / </strong> <?php echo $result['gender'];?></b></td>
                        <td style="width:25%" align="center"><b><?php echo date('d-m-Y',strtotime($result['createddate']));?></b></td>
           </tr>
       </table>
       </div></div>
	   <div id="collapse1">
				<p>
<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
  <tr class="headtr">

     <td width="85" class="heading1">&nbsp;Date</td>
	   <td width="155"  class="heading1">Finding</td>
       <td width="126" class="heading1">Tooth No</td>
     <td width="208" class="heading1">Notes</td>
	<td width="144" class="heading1">Manage</td>
	<td width="85" class="heading1">Print</td>
  
  
    </tr>
	

 
  
  <?php
 include 'config.php';
 $patientid=$_GET['patientid'];
 date_default_timezone_set("Asia/Calcutta");
 mysqli_query($dbcnx, "DROP TABLE totalpatientclinical");
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
  $query1 ="create table totalpatientclinical(select id,patientid,cfdate,teeth,note,note_other,auto_value,clinicname from clinicalfinding where patientid='$id' and clinicname='$clinicname' order by id desc)";

   $result=mysqli_query($dbcnx, $query1)or die("Select error".mysql_error());
	 $tbl_name="totalpatientclinical";    
     $targetpage = "view_patient_clinical"; 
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
$date=date('d-m-Y',strtotime($fet['cfdate']));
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
											 										 	
											 										 	
											  <td class='headinnerpad'><a href=\"view_patient_clinical?action=delete&patientid=$patientid&id=$id\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>	  <td class='headinnerpad' width='5%'><a href=\"clinicalprint?id=$id&patientid=$patientid\" target='_blank'><img src='images/printer.png' height='18' width='18' /></a></td>	
				</tr>";
						
  
   
   }} ?>
</table>
<center> <?php if($Msg!='') echo $Msg; ?></center> 
</form>
<?=$pagination ?></p></div>

</form>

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
alert("Findings Details Are Successfully Saved-Thank You");
return true;
}
</script>
