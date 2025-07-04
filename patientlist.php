<?php
session_start();
$clinicname=$_SESSION['clinicname'];
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(1); 
$clinicname=$_SESSION['clinicname'];
require('mysql_report.php');

$pdf = new PDF('L','pt','A4');
$pdf->SetFont('Arial','',10);
$pdf->connect('localhost','root','','db');
$attr = array('titleFontSize'=>18, 'titleText'=>'Backup Information');
$pdf->mysqli_report("SELECT patientname,clinicname,mobileno,email,address,createddate from patient_registeration  where clinicname='$clinicname'",false,$attr);
$pdf->Output();
?>
