<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
$clinicname=$_SESSION['clinicname'];
error_reporting(1);
include("config.php");

$q = strtolower($_GET["q"]);
if (!$q) return;

$sql = "select history,clinicname from medicalhistory where clinicname='$clinicname' history LIKE '%$q%'";
$rsd = mysqli_query($dbcnx, $sql);
while($rs = mysqli_fetch_array($rsd, MYSQLI_ASSOC)) {
	$cid = $rs['history'];
	echo "$cid\n";
	
} 
?>
