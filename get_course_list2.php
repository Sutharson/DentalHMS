<?php
error_reporting(1); 
require_once "config.php";
$q = strtolower($_GET["q"]);
if (!$q) return;

$sql = "select DISTINCT medicinetype from medicineinfo where medicinetype LIKE '%$q%' and status = 'active'";
$rsd = mysqli_query($dbcnx, $sql);
while($rs = mysqli_fetch_array($rsd, MYSQLI_ASSOC)) {
		$cname = $rs['medicinetype'];
	echo "$cname\n";
	
} 
?>
