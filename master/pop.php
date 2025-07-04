<?php 
include 'config.php';
session_start();
$patientid=$_SESSION['patientid'];
$username=$_SESSION['username'];
$sql=mysqli_query($dbcnx, "select patientname from patient_registeration where patientid='$patientid'") or die("select error".mysqli_error());
$result=mysqli_fetch_array($sql, MYSQLI_ASSOC);
$name = $result['patientname'];

$type = $_REQUEST['select'];
$med = $_REQUEST['medicine'];
if(isset($_REQUEST['submit']))
{
$check = mysqli_query($dbcnx, "select * from medicineinfo where medicinename like '$med';");
$sk = mysqli_num_rows($check);

if($sk != 0)
{
	echo "<strong style='color:#F00'>Medicine Name Already Exist</strong>";
}
else
{
	if(!empty($med))
	{
$qu = mysqli_query($dbcnx, "insert into medicineinfo set medicinename = '$med', medicinetype = '$type', createdperson = '$username(popup)', status='Active'");
	}
}
if(isset($_REQUEST['submit']) && empty($med))
{
	echo "<strong style='color:#F00'>Enter Treatment Name</strong>";
}
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Select Medicine</title>
</head>

<body><br />
<form action="" method="post">
<table>

<tr>
<td>Select</td>
<td><select name="select">
<option value="Tablet">Tablet</option>
<option value="Cream">Cream</option>
<option value="Tonic">Tonic</option>
</select>
</td>
</tr>
<tr>
<td>Name</td>
<td><input type="text" name="medicine" /></td>
</tr>
<tr>
<td><input type="submit" name="submit" value="Add" /></td>
<td><input type="reset" name="reset" value="Reset" /></td>
</tr>

</table>
</form>
<a href="javascript: self.close();" >Close the window</a>
</body>
</html>