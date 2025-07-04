<?php
error_reporting(1);
include("config.php");
error_reporting(1);
$q = strtolower($_GET["q"]);
if (!$q) return;

$sql = "select DISTINCT labname from labdetails where labname LIKE '%$q%'";
$rsd = mysqli_query($dbcnx, $sql);
while($rs = mysqli_fetch_array($rsd, MYSQLI_ASSOC)) {
	$cid = $rs['labname'];
	echo "$cid\n";
	
} 
?>
