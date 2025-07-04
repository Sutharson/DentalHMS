<?php
include("config.php");
error_reporting(1);
$q = strtolower($_GET["q"]);
if (!$q) return;

$sql = "select DISTINCT medicinename from medicineinfo where medicinename LIKE '%$q%'";
$rsd = mysqli_query($dbcnx, $sql);
while($rs = mysqli_fetch_array($rsd, MYSQLI_ASSOC)) {
	$cid = $rs['medicinename']."";
	echo "$cid\n";
	
} 
?>
