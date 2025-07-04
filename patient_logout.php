<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(1);
include('config.php');
session_destroy();

$update="update patient_logreport set status='Inactive',
logoutdate=now()";
$exqquery1=mysqli_query($dbcnx,$update) or die("select error".mysqli_error());
if($exqquery1)
{
header('location:patient_index.php');
}

?>