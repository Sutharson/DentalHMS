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

$sql = "select DISTINCT notes from tbl_preventivemeasure_notes where notes LIKE '%$q%' ";
$rsd = mysqli_query($dbcnx, $sql);
while($rs = mysqli_fetch_array($rsd, MYSQLI_ASSOC)) {
	$cid = $rs['notes'];
	
	echo "$cid\n";
	
} 
?>
