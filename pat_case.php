<?php
session_start();
error_reporting(1);
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
include("header.php");
include 'config.php';
$patientid=$_SESSION['patientid'];
$sql=mysqli_query($dbcnx, "select patientname,age,gender,dob,address,mobileno from patient_registeration where patientid='$patientid'") or die("select error".mysqli_error());
$result=mysqli_fetch_array($sql, MYSQLI_ASSOC);
$patient = $result['patientname'];

$username=$_SESSION['username'];
?>
<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="patient_main.php">Home >> </a>Patient Case Sheet</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
 
   <td align="left" valign="top" class="rightmidlarge">
   <table width="100%" border="0" cellpadding="0" cellspacing="5">
           <tr><td><strong>Patientname:</strong><?php echo $result['patientname'];?></td>
             <td><strong>Address:</strong><?php echo $result['address'];?></td>
            <td><strong>Dob:</strong><?php echo $result['dob'];?></td>
             <td><strong>Age:</strong><?php echo $result['age'];?>,&nbsp;&nbsp;&nbsp;<strong>Gender</strong>:<?php echo $result['gender'];?></td>
            </tr>
        </table>
		<table width="100%"  border="1">
  <tr  bgcolor="#CCCCCC">
    <td>Chief Complaint</td>
    <td>Medical History</td>
    <td>Allerigic to</td>
    <td>Under Medication</td>
    <td>Notes</td>
    
  </tr>
  <?php
  $qu = mysqli_query($dbcnx, "select * from patient_home where pat_name='$patient'" );
while($fe = mysqli_fetch_array($qu, MYSQLI_ASSOC))
{
  ?>
  <tr>
    <td><?php echo $fe['complaint']; ?></td>
    <td><?php echo $fe['history']; ?></td>
    <td><?php echo $fe['allerigic']; ?></td>
    <td><?php echo $fe['medication']; ?></td>
    <td><?php echo $fe['notes']; ?></td>
    
  </tr>
  <?php } ?>
</table>
   
   
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>

<?php include("footer.php");?>












