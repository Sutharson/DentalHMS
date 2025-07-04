<?php
session_start();
error_reporting(0);
include('config.php');
session_destroy();
$sql=mysql_query("select max(logid) as logid from patientlogreport") or die("select error".mysql_error());
$res=mysql_fetch_array($sql);
$res1=$res['logid'];
echo $res1;
$update="update patientlogreport set status='Inactive',
logoutdate=now() where logid='$res1'";
$exqquery1=mysql_query($update) or die("select error".mysql_error());
if($exqquery1)
{
@header('location:index');
}

?>