<?php 
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
$clinicname=$_SESSION['clinicname'];
include 'header.php'; 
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

$id=$_SESSION['patientid'];
$sql=mysqli_query($dbcnx, "select patientname,clinicname,age,gender,createddate  from patient_registeration where patientid='$id' and clinicname='$clinicname'") or die("select error".mysqli_error());
$result=mysqli_fetch_array($sql, MYSQLI_ASSOC);
$patientname=$result['patientname'];
$result1=$result['clinicname'];
date_default_timezone_set('Asia/Calcutta');

if($exqquery)
{
echo"<script>window.location.href='patient_clinical?patientid='$id'</script>";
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
echo "<script>window.location.href='patient_clinical?patientid='$did'</script>";
}
?>



<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />

<script type="text/javascript">
$().ready(function() {
	
	$("#ortho").autocomplete("note_ortho", {
		width: 190,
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
<table width="715px" border="0" align="center" cellpadding="0" cellspacing="0">

  <tr>
    <td width="73%" class="righttop">&nbsp;</td>
  </tr>
  
  <tr>
    <td height="140"  align="center" valign="top" class="rightmid">
    
    <table width="100%" border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td>
		
	 <form name="patient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Update"/> 
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
      
			<tr><a href="" onclick="<?   $sql1=mysqli_query($dbcnx, "select clinicname,patientname,patientid,pat_type,teeth,note,cfdate,note_other from clinicalfinding where clinicname='$result1' and patientname='$patientname'and patientid='$id' and pat_type ='$rad' and teeth ='$res1' and note='Mobile Tooth' and cfdate='$cfdate' and note_other='$others $others1'") or die("select error".mysqli_error());
$res7=mysqli_num_rows($sql1);
if($res7>0)
{
$emsg='Patient Clinical Finding Information Already Exists';
}
if($_POST['Grade1'] && $res7==0)
{
	$query ="insert into clinicalfinding set clinicname='$result1',patientname='$patientname',patientid='$id',pat_type ='$rad',teeth ='$res1',note='Mobile Tooth',cfdate='$cfdate',note_other='$others $others1',auto_value='Grade1' ";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
}
 else if($_POST['Grade1'] && $res7!=0)
 {
 
	$query ="update clinicalfinding set clinicname='$result1',patientname='$patientname',pat_type ='$rad',teeth ='$res1',note='Mobile Tooth',cfdate='$cfdate',note_other='$others $others1',auto_value='Grade1' where patientid='$id'";
	$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
	}
 ?> "><td><input type="submit" name="Grade1" id="Grade1" value="Grade1" style="width:130px;height:50px;font-weight:bold;text-align:center;cursor:pointer"></a></td><td><input type="submit" name="" id="" value="Grade2" style="width:130px;height:50px;font-weight:bold;text-align:center;cursor:pointer"></td><td><input type="submit" name="" id="" value="Grade3" style="width:130px;height:50px;font-weight:bold;text-align:center;cursor:pointer"></td>
			
        </table>
     </form><center><?  global $emsg; if($emsg!=''){ echo $emsg;} ?></center>
		
</td>
      </tr>
      
    </table></td>
  </tr>
  
  <tr>
    <td class="rightbot">&nbsp;</td>
  </tr>
</table>