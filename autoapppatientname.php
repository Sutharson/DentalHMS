<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(0);
$clinicname=$_SESSION['clinicname'];
include("config.php");

$q = strtolower($_GET["q"]);
if (!$q) return;

$sql = "select patientname,clinicname from patientappointment where clinicname='$clinicname' and  patientname LIKE '%$q%'";
$rsd = mysql_query($sql);
while($rs = mysql_fetch_array($rsd)) {
	$cid = $rs['patientname'];
	echo "$cid\n";
	
} 
?>
