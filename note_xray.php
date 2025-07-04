<?php

include("config.php");

error_reporting(1);

$q = strtolower($_GET["q"]);

if (!$q) return;



$sql = "select DISTINCT notes  from image where notes  LIKE '%$q%'";

$rsd = mysqli_query($dbncx, $sql);

while($rs = mysqli_fetch_array($rsd, MYSQLI_ASSOC)) {

	$cid = $rs['notes'];

	echo "$cid\n";

	

} 

?>

