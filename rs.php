<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<?php
include 'config.php';
$sq=mysqli_query($dbcnx,"select * from patient_registeration1");
while($row = mysqli_fetch_array($sq,MYSQLI_ASSOC))
{
	$patientid = $row['patientid'];
	$svar = $row['createddate'];
    $sdate = str_replace('/', '-', $svar);
	$sdate = date('Y-m-d', strtotime($sdate));
	echo $sdate;
	$re=mysqli_query($dbcnx,"update patient_registeration set createddate = '$sdate' where patientid = $patientid");
echo $sdate;
}?>
</body>
</html>