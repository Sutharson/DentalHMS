
<?php

session_start();

include("config.php");
error_reporting(1);
$q = strtolower($_GET["q"]);
if (!$q) return;
$sql = "select DISTINCT time from time where time LIKE '%$q%' ";
$rsd = mysqli_query($dbcnx, $sql );
while($rs = mysqli_fetch_array($rsd, MYSQLI_ASSOC)) {
	$cid = $rs['time'];
	echo "$cid\n";
	
} 
?>
