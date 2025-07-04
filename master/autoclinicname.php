<?php
include("config.php");
$q = strtolower($_GET["q"]);
if (!$q) return;

$sql = "select DISTINCT clinicname from admin_login where clinicname LIKE '%$q%'";
$rsd = mysqli_query($dbcnx,$sql);
while($rs = mysqli_fetch_array($rsd,MYSQLI_ASSOC)) {
	$cid = $rs['clinicname'];
	echo "$cid\n";
	
} 
?>
