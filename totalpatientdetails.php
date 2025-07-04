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
$attr = array('titleFontSize'=>18, 'titleText'=>'Total Patient Information');
$pdf->mysqli_report("SELECT p.patientname,p.clinicname,p.age,p.mobileno,p.address,p.email,h.pat_name,h.complaint,h.history,h.allergic,h.medication,h.notes FROM patient_registeration p,patient_home h where p.patientname=h.pat_name and p.clinicname='$clinicname'",false,$attr);
$pdf->Output();
?>
