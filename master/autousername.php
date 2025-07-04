<?php
include("config.php");
$q = strtolower($_GET["q"]);
if (!$q) return;

$sql = "select DISTINCT username from admin_login where username LIKE '%$q%'";
$rsd = mysqli_query($dbcnx,$sql);
while($rs = mysqli_fetch_array($rsd,MYSQLI_ASSOC)) {
	$cid = $rs['username'];
	echo "$cid\n";
	
} 
?>
