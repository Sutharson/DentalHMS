<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>"; 
$patientid=$_SESSION['patientid'];
$clinicname=$_SESSION['clinicname'];
include("header.php");
include 'config.php';
error_reporting(1);
$sql=mysqli_query($dbcnx, "select patientname,age,gender,dob,address,mobileno,clinicname from patient_registeration where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysql_error());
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
if($name1!="")
{
if(move_uploaded_file($tmppath, 'images/uploaded/xray/'.$name1))//image is a folder in which you will save image
{
$query="insert into image set photo='$name1' , admin_name = '$username', pat_name = '$patient', date = '$date' ";
mysql_query ($query) or die ('could not updated:'.mysql_error());
$msg = "Your image upload successfully !!";
}
}
}
?>

  <?php
	 include 'menu_admin_patient_old.php';
?>
<div id="centercontent">
<div class="smallmenu"><a href="patient_main.php">Home >> </a>Patient Xray Images</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   <td align="left" valign="top" class="rightmidlarge">
   <fieldset><table width="100%" border="0" cellpadding="0" cellspacing="5">
   <legend>Patient Details</legend>
           <tr><td><strong>Patientname:</strong><?php echo $result['patientname'];?></td>
             <td><strong>Address:</strong><?php echo $result['address'];?></td>
            <td><strong>Dob:</strong><?php echo $result['dob'];?></td>
             <td><strong>Age:</strong><?php echo $result['age'];?>,&nbsp;&nbsp;&nbsp;<strong>Gender</strong>:<?php echo $result['gender'];?></td>
            </tr>
        </table></fieldset>
		<fieldset><table width="100%" border='0'>
		<legend>Patient Image Details</legend>
       <?php 
	  	  
	  $im = mysqli_query($dbcnx, "select * from image where pat_name = '$patient' and clinicname='$clinicname'");
	  while($all = mysqli_fetch_array($im, MYSQLI_ASSOC))
	  {
		  $imgname = $all['photo'];
	  ?>
      <tr>
      <td>
      Date Taken : <?php echo $all['date']; ?>
      </td>
      </tr>
      
      <tr>
      
      <td align="center" width="72"> 
     
     
       <img width="150" id="one" style="height:auto" src="images/uploaded/xray/<?php echo $imgname; ?>"/>
        
     
    </td>
			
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












