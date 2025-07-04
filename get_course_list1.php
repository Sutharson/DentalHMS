<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
$clinicname=$_SESSION['clinicname'];
include("config.php");
error_reporting(1);
$q = strtolower($_GET["q"]);
if (!$q) return;

$sql = "select DISTINCT treatmentname from treatmentinfo where treatmentname LIKE '%$q%' and status = 'active' and clinicname='$clinicname' and clinicname='Trial' ";
$rsd = mysqli_query($dbcnx, $sql);
while($rs = mysqli_fetch_array($rsd, MYSQLI_ASSOC)) {
	$cid = $rs['tappid'];
	$cname = $rs['treatmentname'];
	echo "$cname\n";
	
} 
?>
