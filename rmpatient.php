<?php 

include 'config.php';

if(isset($_GET['action'])=="delete")

{

$did=$_GET['patientid'];

$sql="delete from patient_registeration where patientid='$did'";

$exqquery=mysqli_query($dbcnx,$sql) or die("delete error".mysqli_error());

$sql="delete from patient_profile where patientid='$did'";

$exqquery=mysqli_query($dbcnx,$sql) or die("delete error".mysqli_error());

$sql="delete from patient_home where patientid='$did'";

$exqquery=mysqli_query($dbcnx,$sql) or die("delete error".mysqli_error());

$sql="delete from clinicalfinding where patientid='$did'";

$exqquery=mysqli_query($dbcnx,$sql) or die("delete error".mysqli_error());

$sql="delete from treatmentplan where patientid='$did'";

$exqquery=mysqli_query($dbcnx,$sql) or die("delete error".mysqli_error());

$sql="delete from treatmentdone where patientid='$did'";

$exqquery=mysqli_query($dbcnx,$sql) or die("delete error".mysqli_error());

$sql="delete from prescription where patientid='$did'";

$exqquery=mysqli_query($dbcnx,$sql) or die("delete error".mysqli_error());

$sql="delete from payments where patientid='$did'";

$exqquery=mysqli_query($dbcnx,$sql) or die("delete error".mysqli_error());

$sql="delete from patient_laborder where patientid='$did'";

$exqquery=mysqli_query($dbcnx,$sql) or die("delete error".mysqli_error());

$sql="delete from image where patientid='$did'";

$exqquery=mysqli_query($dbcnx,$sql) or die("delete error".mysqli_error());

$sql="delete from prepost_upload where patientid='$did'";

$exqquery=mysqli_query($dbcnx,$sql) or die("delete error".mysqli_error());

$sql="delete from patientappointment where patientid='$did'";

$exqquery=mysqli_query($dbcnx,$sql) or die("delete error".mysqli_error());

}

if(isset($exqquery))

{

echo '<script type="text/javascript">';

echo 'alert("record successfully deleted")';

echo '</script>';

echo "<script>window.location.href='pat_search'</script>";

}
?>
