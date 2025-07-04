<?php

session_start();

error_reporting(1);

include('config.php');

session_destroy();
date_default_timezone_set("Asia/Calcutta");

$sql=mysqli_query($dbcnx,"select max(logid) as logid from logreport") or die("select error".mysqli_error());

$res=mysqli_fetch_array($sql,MYSQLI_ASSOC);

$res1=$res['logid'];

//echo $res1;
$ldate=date('Y-m-d H:i:s');

$update="update logreport set status='Inactive',

logoutdate='$ldate' where logid='$res1'";

$exqquery1=mysqli_query($dbcnx,$update) or die("select error".mysqli_error());

if($exqquery1)

{

@header('location:index');

}



?>