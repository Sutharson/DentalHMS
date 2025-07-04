<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
$clinicname=$_SESSION['clinicname'];
include("config.php");
error_reporting(0);
$q = strtolower($_GET["q"]);
if (!$q) return;

$sql = "select DISTINCT MobileTooth from clinicfind where MobileTooth LIKE '%$q%' ";
$rsd = mysqlii_query($dbcnx, $sql);
while($rs = mysqli_fetch_array($rsd, MYSQLI_ASSOC)) {
	$cid = $rs['MobileTooth'];
	
	echo "$cid\n";
	
} 
?>
