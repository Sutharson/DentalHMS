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

$sql = "select DISTINCT doctorname from doctorinfo where clinicname='$clinicname' and status='Active' and doctorname LIKE '%$q%'";
$rsd = mysqli_query($dbcnx, $sql);
while($rs = mysqli_fetch_array($rsd, MYSQLI_ASSOC)) {
	$cid = $rs['doctorname'];
	echo "$cid\n";
	
} 
?>
