<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>"; 
include("header.php");
include 'config.php';
$patientid=$_SESSION['patientid'];
$sql=mysqli_query($dbcnx, "select * from patient_registeration where patientid='$patientid'") or die("select error".mysql_error());
$result=mysqli_fetch_array($sql, MYSQLI_ASSOC);
$patient = $result['patientname'];

$username=$_SESSION['username'];
$date = $_REQUEST['date'];
if(@$_POST ['submit'])
{
$file = $_FILES ['file'];
$name1 = $file ['name'];
$type = $file ['type'];
$size = $file ['size'];
$tmppath = $file ['tmp_name']; 

$file2 = $_FILES ['file1'];
$name2 = $file2 ['name'];
$type2 = $file2 ['type'];
$size2 = $file2 ['size'];
$tmppath2 = $file2 ['tmp_name'];

if(($name1!="" && $name2!=""))
{
if( (move_uploaded_file($tmppath, 'images/uploaded/prepost/'.$name1) && move_uploaded_file($tmppath2, 'images/uploaded/prepost/'.$name2)))//image is a folder in which you will save image
{
$query="insert into prepost_upload set pre_photo='$name1', post_photo ='$name2' , admin_name = '$username', pat_name = '$patient', date = '$date' ";
mysql_query ($query) or die ('could not updated:'.mysql_error());
$msg = "Your image upload successfully !!";
}
}
}

?>
<link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" src="js/tcal.js"></script>
<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="patient_main.php">Home >> </a>Patient Pre Post Treatment</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
 
   <td align="left" valign="top" class="rightmidlarge">
  <fieldset>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
	    <tr>
          <td><b><?php echo $result['patientname'];?></b></td>
            <td><b><?php echo $result['age'];?></b></td>
			<td> <b> <?php echo $result['gender'];?></b> </td>
			  <td><b><?php echo date('d-F-y',strtotime($result['createddate']));?></b></td>
            </tr>
        </table></fieldset>
		 <?php
	  $qu = mysqli_query($dbcnx, "select * from prepost_upload where pat_name = '$patient' ");
	  while($fet = mysqli_fetch_array($qu, MYSQLI_ASSOC))
	  {
		  $img = $fet['pre_photo'];
	  ?>
	   <fieldset><table width="100%" border='0'>
	   <legend><b>Pre Treatment Details</b></legend>
      <tr>
      <td>
      Date Taken : <?php echo $fet['date']; ?>
      </td>
      </tr>
      <tr>
      <td align="center" width="72"><img  width="50" style="height:auto"src='images/uploaded/prepost/<?php echo $img; ?>' /></td>
			
      </tr>
     
      </table></fieldset><?php } ?>
	  <?php
	  $que = mysqli_query($dbcnx, "select * from prepost_upload where pat_name = '$patient' ");
	  while($fetc = mysqli_fetch_array($que, MYSQLI_ASSOC))
	  {
		  $img1 = $fetc['post_photo'];
	  ?>
	  <fieldset><table width="100%" border='0'>
	  <legend>Post Treatment Details</legend>
      <tr>
      <td>
      Date Taken : <?php echo $fetc['date']; ?>
      </td>
      </tr>
      <tr>
      <td align="center" width="72"><img width="50" style="height:auto;" src='images/uploaded/prepost/<?php echo $img1; ?>' /></td>
			
      </tr>
      
      </table></fieldset><?php } ?>
     
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>

<?php include("footer.php");?>












