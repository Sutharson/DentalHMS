<?php
include("config.php");
error_reporting(1);
$q = strtolower($_GET["q"]);
if (!$q) return;

$sql = "select DISTINCT type_name from list_type where type_name LIKE '%$q%' and type = 'Appliances'";
$rsd = mysqli_query($dbcnx, $sql);
while($rs = mysqli_fetch_array($rsd, MYSQLI_ASSOC)) {
	$cid = $rs['type_name'];
	echo "$cid\n";
	
} 
?>
