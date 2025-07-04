<? 
include("config.php");
session_start();
$patientid=$_SESSION['patientid'];
$clinicname=$_SESSION['clinicname'];
$sql=mysql_query("select * from patient_registeration where patientid='$patientid'") or die("select error".mysql_error());
$result=mysql_fetch_array($sql);
?>
<table width="100%" border="0" cellpadding="0" cellspacing="5">
	    <tr>
          <td style="width:25%"><b><? echo $result['patientname'];?></b></td>
            <td style="width:25%"><b><? echo $result['age'];?></b></td>
			<td style="width:25%"> <b> <? echo $result['gender'];?></b> </td>
			  <td style="width:25%"><b><? echo date('d-F-y',strtotime($result['createddate']));?></b></td>
            </tr>
        </table>