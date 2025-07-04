<?php
session_start();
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
$attr = array('titleFontSize'=>18, 'titleText'=>'Laborders List');
$pdf->mysqli_report($dbcnx,"SELECT list,labname,order_date,created_date,amount FROM `patient_laborder` where clinicname='$clinicname'",false,$attr);
$pdf->Output();
?>
