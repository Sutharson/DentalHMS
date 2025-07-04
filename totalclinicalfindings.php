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
$pdf->connect('localhost','root','','chennaid_broadway');
$attr = array('titleFontSize'=>10, 'titleText'=>'Total Clinical Findings');
$pdf->mysql_report("SELECT clinicfind,clinicname,status FROM `clinicfinddetails` where clinicname='$clinicname'",false,$attr);
$pdf->Output();
?>
