<?php
error_reporting(1);
include("config.php");
error_reporting(1);
$q = strtolower($_GET["q"]);
if (!$q) return;

$sql = "select DISTINCT type_name from list_type where type_name LIKE '%$q%'";
$rsd = mysqli_query($sql);
while($rs = mysqli_fetch_array($dbcnx, $rsd)) {
	$cid = $rs['type_name'];
	echo "$cid\n";
	
} 
?>
