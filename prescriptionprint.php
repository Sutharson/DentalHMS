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
$pdf->connect('localhost','chennaid','``0909ECR+123cdc~~~','chennaid_dms');
$attr = array('titleFontSize'=>18, 'titleText'=>'Prescription Details');
$pdf->mysqli_report("select id,patientname,medicinename,no,BID,TID,OD,SOS,days,notes  FROM `prescription` where clinicname='$clinicname'",false,$attr);
$pdf->Output();
?>
