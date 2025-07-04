<?php
include("config.php");
session_start();
$patientid=$_SESSION['patientid'];
$clinicname=$_SESSION['clinicname'];
$sql=mysqli_query($dbcnx, "select * from patient_registeration where patientid='$patientid'") or die("select error".mysqli_error());
$result=mysqli_fetch_array($sql, MYSQLI_ASSOC);
?>
<table width="100%" border="0" cellpadding="0" cellspacing="5">
	    <tr>
          <td style="width:25%"><b><?php echo $result['patientname'];?></b></td>
            <td style="width:25%"><b><?php echo $result['age'];?></b></td>
			<td style="width:25%"> <b> <?php echo $result['gender'];?></b> </td>
			  <td style="width:25%"><b><?php echo date('d-F-y',strtotime($result['createddate']));?></b></td>
            </tr>
        </table>