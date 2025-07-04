<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(1);
include 'config.php';
include 'header.php'; 
$message=$_SESSION['message'];
$message=str_replace('<br>','',$message);
?>
<div align="center">
<body onload="javascript:window.print()">
<textarea name="message" style="width:600px; height:300px;"><?php echo  html_entity_decode($message);?></textarea>
</body>

  </div>    