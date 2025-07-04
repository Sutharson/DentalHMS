<?php
include("config.php");
error_reporting(0);
$q = strtolower($_GET["year"]);
if (!$q) return;

$sql = "SELECT *, YEAR(CURDATE()) - year AS age FROM patient_registeration";
$rsd = mysqli_query($dbcnx, $sql);
while($rs = mysqli_fetch_array($rsd, MYSQLI_ASSOC)) {
	$cid = $rs['year'];
	echo "$cid\n";
	
} 
?>
