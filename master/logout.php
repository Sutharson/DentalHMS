<?php
session_start();
include('config.php');
session_destroy();
$sql=mysqli_query($dbcnx,"select max(logid) as logid from masterlogreport") or die("select error".mysqli_error());
$res=mysqli_fetch_array($sql,MYSQLI_ASSOC);
$res1=$res['logid'];
echo $res1;
$update="update masterlogreport set status='Inactive',
logoutdate=now() where logid='$res1'";
$exqquery1=mysqli_query($dbcnx,$update) or die("select error".mysqli_error());
if($exqquery1)
{
@header('location:index');
}

?>