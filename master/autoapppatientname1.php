<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(1);
$clinicname=$_SESSION['clinicname'];
include("config.php");

$q = strtolower($_GET["q"]);
if (!$q) return;

$sql = "select patname,clinicname from treatmentdone where clinicname='$clinicname' and  patname LIKE '%$q%'";
$rsd = mysqli_query($dbcnx,$sql);
while($rs = mysqli_fetch_array($rsd, MYSQLI_ASSOC)) {
	$cid = $rs['patname'];
	echo "$cid\n";
	
} 
?>
