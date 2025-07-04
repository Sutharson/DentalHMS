<?php
include("config.php");
$patientid=$_GET['patientid'];
$cno=$_GET['cno'];
$sql=mysqli_query($dbcnx,"select patientid,patientname,address,clinicname,age,gender,mobileno from patient_registeration where patientid='$patientid'") or die("select error".muysql_error());
$res=mysqli_fetch_array($sql,MYSQLI_ASSOC);
$clinicname=$res['clinicname'];
$sql1=mysqli_query($dbcnx,"select mobileno,email from admin_login where clinicname='$clinicname'") or die("select error".mysqli_error());
$res1=mysqli_fetch_array($sql1,MYSQLI_ASSOC);
?>
<body onLoad="window.print();return false;">
<table width="100%" border="1" cellspacing="0" cellpadding="0" align="center">
<tr>
<td>
<?php  $sql=mysqli_query($dbcnx,"select address,bannerimage from bannerinfo where clinicname='$res[clinicname]'") or die("select error".mysqli_error());
  $res2=mysqli_fetch_array($sql,MYSQLI_ASSOC);
  $res3=$res2['bannerimage'];
  //echo $res1;
  ?>
  <img style="border:double #FFFFFF; border-radius:10px;" src="images/uploaded/bannerimages/<?php if($res3!=''){ echo $res3;}  else { echo "1359055599_surgeon.png";}?>" /></td>
<td width="43%" align="center">
<h2 style="padding-top:15PX; font-weight:bold; text-shadow:2px 2px #000; color:#FFFFFF; font-size:50px;FLOAT:LEFT;height:70px; ">&nbsp;</h2>
<span style="padding-top:15PX; font-weight:bold; text-shadow:2px 2px #000; color:#FFFFFF; font-size:50px;FLOAT:LEFT;height:70px; "><?php echo $res['clinicname'];?></span><br />
<?php echo $res2['address'];?></td>
<td width="34%">
<b> Mobile : </b><?php echo $cno;?><br />
<b>Mail &nbsp;&nbsp;&nbsp;&nbsp;:</b><?php echo $res1['email'];?></td>
</tr>
</table>
<div align="center" class=""><h2>Lab Order Report</h2></div>
<table id="patientview" border="1" cellspacing="0px;" align="left" width="100%">
				<tbody><tr style=" background-color:#666666; color:#FFFFFF;">
					
                           <?php
						   $sel = mysqli_query($dbcnx,"select * from patient_laborder where patientid = '$patientid'");
						   while($fetch = mysql_fetch_array($sel,MYSQLI_ASSOC))
						   {
						   ?> <tr>
				<td width="50%">List Type</td><td width="50%"><?php echo $fetch['list']; ?></td></tr>
			
              
				<tr><td width="50%">Order Date</td><td width="50%"><?php echo date('d-m-y',strtotime($fetch['order_date'])); ?> </td>
				</tr>
                <tr><td width="50%">Delivery Date</td><td width="50%"><?php echo date('d-m-y',strtotime($fetch['delivery_date']));?></td>
				</tr>
				<tr><td width="50%">Amount</td><td width="50%"><?php echo $fetch['amount']; ?></td></tr>  
                <tr><td width="50%">Lab Name</td><td width="50%"><?php echo $fetch['labname']; ?></td></tr> 
               <tr> <td width="50%">Remarks</td><td width="50%"><?php echo $fetch['remarks']; ?></td>
				</tr>
				                <?php } ?>
			
						</tbody></table>
						</body>