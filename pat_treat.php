<?php
session_start();
error_reporting(1);
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
 include("header.php");
 include('config.php');
$patientid=$_SESSION['patientid'];
$sql=mysqli_query($dbcnx, "select patientname,age,gender,dob,address,mobileno from patient_registeration where patientid='$patientid'") or die("select error".mysql_error());
$result=mysqli_fetch_array($sql,MYSQLI_ASSOC);
$patient = $result['patientname'];

$username=$_SESSION['username'];
?>

 <?php include('menu2.php');?>
<div id="centercontent">
<div class="smallmenu"><a href="patient_main.php">Home >> </a>Treatment Done</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
  <td align="left" valign="top" class="rightmidlarge">
   <fieldset><legend><b>Patient Treatment Done</b></legend><table width="100%" border="0" cellpadding="0" cellspacing="5">
           <tr><td><strong>Patientname:</strong><?php echo $result['patientname'];?></td>
             <td><strong>Address:</strong><?php echo $result['address'];?></td>
            <td><strong>Dob:</strong><?php echo $result['dob'];?></td>
             <td><strong>Age:</strong><?php echo $result['age'];?>,&nbsp;&nbsp;&nbsp;<strong>Gender</strong>:<?php echo $result['gender'];?></td>
            </tr>
        </table></fieldset> <br /><br />
		<fieldset><legend>Patient Treatment History</legend><table  width="100%" border="1">
  <tr  bgcolor="#CCCCCC">
    <td>Patient Name</td>
    <td>Treatment Name</td>
    <td>Doctor Name</td>
    <td>Date</td>
    <td>Total Amount</td>
    <td>Paid Amount</td>
    <td>Balance Amount</td>
    <td>Discount %</td>
  </tr>
  <?php
  $qu = mysqli_query($dbcnx, "select * from treatmentdone where patname='$patient'" );
while($fe = mysqli_fetch_array($qu, MYSQLI_ASSOC))
{
  ?>
  <tr>
    <td><?php echo $fe['patname']; ?></td>
    <td><?php echo $fe['treatment']; ?></td>
    <td><?php echo $fe['doctor']; ?></td>
    <td><?php echo $fe['date']; ?></td>
    <td><?php echo $fe['totalamount']; ?></td>
    <td><?php echo $fe['totalpaid']; ?></td>
    <td><?php echo $fe['balance']; ?></td>
    <td><?php echo $fe['discount']; ?></td>
  </tr>
  <?php } ?>
</table></fieldset>
   
   
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>

<?php include("footer.php");?>












