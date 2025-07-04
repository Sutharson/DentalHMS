<?php
session_start(); 
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(E_ALL & ~E_NOTICE);
ini_set("display_errors",1);
include 'config.php';
include('header.php');
if(isset($_GET['action'])=="submit")
{
$did=$_GET['patientid'];
$sql="delete from patientappointment where patientid='$did'";
$exqquery=mysqli_query($dbcnx, $sql) or die("delete error".mysqli_error());
}
if(isset($exqquery))
{
echo"<script>window.location.href='cancelappt.php'</script>";
}
?>
<?php 
include 'config.php';
$doctorname = isset($_REQUEST['doctorname']);
$patientname = isset($_REQUEST['patientname']);
$appointmentdate = isset($_REQUEST['appointmentdate']);

if(empty($doctorname) && empty($patientname))
{
$query = mysqli_query($dbcnx, "select * from patientappointment where appointmentdate like '%$appointmentdate%' ");
}
elseif(empty($appointmentdate) && empty($patientname))
{
	$query = mysqli_query($dbcnx, "select * from patientappointment where doctorname like '%$doctorname%'");
}
elseif(empty($doctorname) && empty($appointmentdate))
{
	$query = mysqli_query($dbcnx, "select * from patientappointment where patientname like '%$patientname%' ");
}

?>
<link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" src="js/tcal.js"></script>
<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<script type="text/javascript">
$().ready(function() {
	
	$("#doctorname").autocomplete("autodoctor.php", {
		width:190,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#doctorname").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
$().ready(function() {
	
	$("#patientname").autocomplete("autopatientname.php", {
		width:190,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#patientname").result(function(event, data, formatted) {
		$("#course_val1").val(data[1]);
	});
});

</script>

<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main.php" style="text-decoration:none">Dashboard</a>>>Search Your Appointments</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
  <form name="" action="" onClick="delete()">
<table width="100%" border="0" align="center">
  
  <tr>
    <td height="40"><input type="text" name="doctorname"  id="doctorname" placeholder="Dr name"/></td>
	<input type="hidden" name="course_val" id="course_val" />
    <td><input type="text" name="patientname"  id="patientname" placeholder="patient name"/></td>
	<input type="hidden" name="course_val1" id="course_val1" />
    <td width="26%"><input type="text_box" name="appointmentdate" placeholder="Appointmentdate" class="tcal"  readonly=""/></td>
  </tr>
  <tr>
    <td colspan="3" align="center"> <input type="submit" value="Search" name="search" /></td>
   
  </tr>
</table>
</form>
<br /><br /><br />
<table width="100%" align="center">
  <tr align="center" bgcolor="#CCCCCC">
     <td width="">Patient Name</td>
   	<td width="">Doctor Name</td>
	<td width="">Appointment Date</td>
	<td width="">Time</td>
    <td width="">Delete</td>
      </tr>
  <?php
  include 'config.php';
  $res=mysqli_num_rows($query);
  if($res==0)
  {
  $emsg="<font color='#CC3300'>No Record Found</font>";
  }
  else
  {
  while($fet = mysqli_fetch_array($query, MYSQLI_ASSOC))
  {
	   
  ?>
  <tr>
    <td align="center"><?php echo $fet['patientname']; ?></td>
	 <td align="center"><?php echo $fet['doctorname']; ?></td>
	 <td align="center"><?php echo date("d-m-y",strtotime($fet['appointmentdate'])); ?></td>
	 <td align="center"><?php echo $fet['time']; ?></td>
      	  
    <td align="center"><a href="cancelappt.php?action=submit&patientid=<?php echo $fet['patientid'];?>">
<img src="images/icon/1355122016_delete.png" width="39" height="34" border="0" title="delete" /></a></td>
  
    
  </tr><?php }} ?>
</table><center><? if($emsg!=''){ echo $emsg;}?></center>

   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>


<?php include('footer.php');?>
