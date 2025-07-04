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
$attr = array('titleFontSize'=>18, 'titleText'=>'Patient Accounts Details');
$pdf->mysqli_report("SELECT patientid,patientname,mobileno,treatmentname,clinicname,doctorname,total,discount,need,paid,balance,paymentmode,paymentdate FROM `payments` where clinicname='$clinicname'",false,$attr);
$pdf->Output();
?>
