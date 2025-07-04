
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Print</title>
<style type="text/css">
body{ font-family:Arial, Helvetica, sans-serif; font-size:12px; color: #000000; background:
#FFFFFF;}

.headtr{ 
	background:#666666; 
	font-family:Arial, Helvetica, sans-serif ; 
	text-align:left; 
	font-size:12px; 
	font-weight:bold; 
	height:30px; 
	color:#FFFFFF; 
	border-top:1px solid #000000;
	 }	
	 
.headinnertr{ 
	background: #ffffff; 
	font-family:verdana,arial,sans-serif ;
	text-align:left; 
	font-size:11px; 
	font-weight:normal; 
	height:30px; 
	color: #333333;
	padding-left:10px; 
	border-bottom:1px solid  #CCCCCC; 
	background: url(../images/trreapet.jpg) bottom repeat-x }

.headinnertr:hover{ 
	background: #dbe6e8; 
	font-family:verdana,arial,sans-serif; 
	font-size:11px; 
	font-weight:normal; 
	height:30px; 
	color: #333333; 
	padding-left:10px;}


.headinnertrinactive{  
	font-family:verdana,arial,sans-serif ; 
	font-size:11px; 
	font-weight:normal; 
	height:60px; color: #333333;
	padding-left:10px; 
	border-bottom:1px solid  #CCCCCC; 
	background:#fdd8c1 url(../images/headinactive.png) bottom repeat-x ; 
	text-align:left;
}
.headinnertrinactive:hover{ 
	background: #dbe6e8; 
	font-family:verdana,arial,sans-serif; 
	font-size:11px; 
	font-weight:normal; 
	height:60px; 
	color: #333333; 
	padding-left:10px;
	}
.headinnerpadinactive{  
	height:60px; 
	padding-left:5px;
	text-align:left; }

.headinnerpad{   
	padding-top:5px; 
	padding-bottom:5px; 
	padding-left:5px;
	text-align:left; }
	
.headinnerpadimage	{padding-left:5px;text-align: center; }
	

</style>
</head>


<? session_start();
if(empty($_SESSION['patientid']))
echo"<script>window.location.href='index'</script>";

error_reporting(0);
include("config.php");
$patientid=$_SESSION['patientid'];
$_GET['patientid']=$_SESSION['patientid'];
$patientid=$_GET['patientid'];
?>


<body onLoad="window.print();">
<div id="centercontent">
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
  <div align="right"><? $patientid=$_GET['patientid']; $sql=mysql_query("select * from patient_profile where patientid='$patientid'") or die("select error".mysql_error());
  $res=mysql_fetch_array($sql);?>
  <img src="images/uploaded/profile/<? echo $res['name']; ?>" alt="" width="75" height="75"/><br /><? echo $res['pat_name'];?></div>
  <div align="left"><strong>Patient Registeration Details</strong></div>
   <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
 <tr class="headtr">
   <td width="20%">&nbsp;Patient ID</td>
    <td width="20%">&nbsp;Patient Name</td>
	  <td width="15%">&nbsp;Age/Gender</td>
    <td width="20%">&nbsp;Address</td>
    <td width="10%">&nbsp;Mobile No</td>
	 <td width="15%">&nbsp;Email</td>
    
</tr>

   <?
   $patientid=$_SESSION['patientid'];
$_GET['patientid']=$_SESSION['patientid'];
   $patientid=$_GET['patientid'];
   $clinicname=$_SESSION['clinicname'];
   $sql=mysql_query("select patientid,patientname,age,gender,address,mobileno,email,clinicname from patient_registeration where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysql_error());
   $check=mysql_num_rows($sql);
  if($check==0)
						{
						 
		              
		                 }else{	
   while($row=mysql_fetch_array($sql))
   {
    $patientid=$row['patientid'];
	  $patientname=$row['patientname'];
	  
	  $age=$row['age'];
	  $gender=$row['gender'];
	  $email=$row['email'];
	  $address=$row['address'];
	  $mobileno=$row['mobileno'];
	  
	echo "<tr class='headinnertr'>
										<td class='headinnerpad'>$patientid</td>
										<td class='headinnerpad'>$patientname</td>
										<td class='headinnerpad'>$age/$gender</td>
										   <td class='headinnerpad'>$address</td>
											  <td class='headinnerpad'>$mobileno</td>
											    <td class='headinnerpad'>$email</td>
											</tr>";
											 }}?>
	</table>										 
<br /><br /><br />
	
<strong>Patient Home Page</strong>											 
<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
 <tr class="headtr">
     <td width="20%" class="heading1">&nbsp;Complaint</td>
	  <td width="20%" class="heading1">&nbsp;History</td>
    <td width="20%" class="heading1">&nbsp;Allergic</td>
    <td width="20%" class="heading1">&nbsp;Medication</td>
	 <td width="20%" class="heading1">&nbsp;Notes</td>
    
</tr>
   <?
   $patientid=$_SESSION['patientid'];
$_GET['patientid']=$_SESSION['patientid'];
   $patientid=$_GET['patientid'];
   $clinicname=$_SESSION['clinicname'];
   $sql=mysql_query("select patientid,complaint,history,allergic,medication,notes,clinicname from patient_home where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysql_error());
    $check=mysql_num_rows($sql);
  if($check==0)
						{
						
		              
		                 }else{	
   while($row=mysql_fetch_array($sql))
   {
    $patientid=$row['patientid'];
	  $complaint=$row['complaint'];
	  $history=$row['history'];
	  $allergic=$row['allergic'];
	  $medication=$row['medication'];
	  $notes=$row['notes'];
	  
	echo "<tr class='headinnertr'>
										<td class='headinnerpad' >$complaint</td>
										<td class='headinnerpad'>$history</td>
										<td class='headinnerpad'>$allergic</td>
										   <td class='headinnerpad'>$medication</td>
											    <td class='headinnerpad'>$notes</td>
											</tr>";
											 }}?>
   
   </table>
  <br /><br /><br />   
  
  <strong>Patient  Clinical Findings</strong>											 
<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
  <tr class="headtr">
 <td width="10%" class="heading1">S.No</td>
     <td width="20%" class="heading1">Date</td>
	   <td width="30%"  class="heading1">Treatmentname</td>
     <td width="20%" class="heading1">Tooth No</td>
     <td width="20%" class="heading1">Notes</td>
	
	
  
    </tr>
	
   <?
   $patientid=$_SESSION['patientid'];
$_GET['patientid']=$_SESSION['patientid'];
   $patientid=$_GET['patientid'];
   $clinicname=$_SESSION['clinicname'];
   $sql=mysql_query("select id,patientid,cfdate,teeth,note,auto_value,note_other,clinicname from clinicalfinding where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysql_error());
    $check=mysql_num_rows($sql);
  if($check==0)
						{
				
		              
		                 }else{	
   while($row=mysql_fetch_array($sql))
   {
   $id=$row['id'];
    $patientid=$row['patientid'];
	$date=$row['cfdate'];
	   $teeth=$row['teeth'];
	  $note=$row['note'];
	  $note_other=$row['note_other'];
	  $auto_value=$row['auto_value'];
$res=substr_count($teeth, ',');
	
	  
	echo "<tr class='headinnertr'>
										<td class='headinnerpad' >$id</td>
										   <td class='headinnerpad' >$date</td>
										    <td class='headinnerpad' >$note</td>
											 <td class='headinnerpad'>$teeth</td>
											  <td class='headinnerpad' >$auto_value  $noteo_ther<br></td>
											</tr>";
											 }}?> 
											 </table>
											 <br /><br /><br />  
											
										  
 <strong>Patient  Treatment Plan</strong>											 
<table   width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
  <tr class="headtr">
 <td width="10%" class="heading1">&nbsp;S.No</td>
	 <td width="20%" class="heading1">&nbsp;Date</td>
	 <td width="20%" class="heading1">&nbsp;Doctor Name</td>
      <td width="30%" class="heading1">&nbsp;Treatment Name</td>
	  <td width="10%" class="heading1">&nbsp;Tooth No </td>
       <td width="10%" class="heading1">&nbsp;Notes</td>
	
	
  
    </tr>
	
   <?
   $patientid=$_SESSION['patientid'];
$_GET['patientid']=$_SESSION['patientid'];
   $patientid=$_GET['patientid'];
   $clinicname=$_SESSION['clinicname'];
   $sql=mysql_query("select id,patientid,treatmentname,auto_value,teeth,doctorname,treatmentdate,note_other,clinicname from treatmentplan where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysql_error());
    $check=mysql_num_rows($sql);
  if($check==0)
						{
						
		              
		                 }else{	
   while($row=mysql_fetch_array($sql))
   {
   $id=$row['id'];
$patientid=$row['patientid'];

$treatmentname=$row['treatmentname'];
$auto_value=$row['auto_value'];
$teeth=$row['teeth'];
$doctorname=$row['doctorname'];
$treatmentdate=$row['treatmentdate'];

$note_other=$row['note_other'];
	  
	echo "<tr class='headinnertr'>
                                            <td class='headinnerpad'>$id</td>
											  <td class='headinnerpad' '>$treatmentdate</td>
											    <td class='headinnerpad' '>$doctorname</td>
										   <td class='headinnerpad' >$treatmentname</td>
										    <td class='headinnerpad' >$teeth</td>
											 	<td class='headinnerpad' >$auto_value $note_other</td>
											</tr>";
											 }}?> 
											 </table>
											 <br /><br /><br />  
  
   <strong>Patient  Treatment Done</strong>											 
<table   width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
  <tr class="headtr">
 <td width="10%" class="heading1">S.No</td>
   <td width="20%" class="heading1">Date</td>
   <td width="30%" class="heading1">Treatment Name </td>
    <td width="20%" class="heading1">Tooth No</td>
    <td width="20%" class="heading1">Notes</td>
     
    </tr>
	
   <?
   $patientid=$_SESSION['patientid'];
$_GET['patientid']=$_SESSION['patientid'];
   $patientid=$_GET['patientid'];
   $clinicname=$_SESSION['clinicname'];
   $sql=mysql_query("select id,patientid,treatment,teeth,note_other,auto_value,paymentdate,clinicname from treatmentdone where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysql_error());
    $check=mysql_num_rows($sql);
  if($check==0)
						{
					
		              
		                 }else{	
   while($row=mysql_fetch_array($sql))
   {
  $id=$row['id'];

 $patientid=$row['patientid'];
   $treatment=$row['treatment'];
 $teeth=$row['teeth'];
   
$note_other=$row['note_other']; 
$auto_value=$row['auto_value'];
 
$paymentdate=$row['paymentdate'];
	  
	echo "<tr class='headinnertr'>
                                             <td class='headinnerpad'>$id</td>
										   <td class='headinnerpad' >$paymentdate</td>
										    <td class='headinnerpad' >$treatment</td>
										    <td class='headinnerpad' >$teeth</td>
											
											<td class='headinnerpad' >$auto_value$note_other</td>
											 
											</tr>";
											 }}?> 
											  </table>
											 <br /><br /><br />
											 
 <strong>Payment Details</strong>	
 <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
  <tr class="headtr">
    
	      <td width="30%" class="heading1">&nbsp;Treatment Name</td>
		   <td width="20%" class="heading1">&nbsp;Date</td>
		   <td width="25%" class="heading1">&nbsp;Doctor Name</td>
		   <td width="20%" class="heading1">&nbsp;Paid</td>
		    <td width="10%" class="heading1">&nbsp;Balance</td>
	  
  </tr>	
 <? 
 $patientid=$_SESSION['patientid'];
$_GET['patientid']=$_SESSION['patientid'];
$patientid=$_GET['patientid'];
   $clinicname=$_SESSION['clinicname'];
   $sql=mysql_query("select patientid,treatmentname,appointmentdate,doctorname,paid,balance,clinicname from payments where patientid = '$patientid' and clinicname='$clinicname' order by paymentid desc") or die("select error".mysql_error());
    $check=mysql_num_rows($sql);
  if($check==0)
						{
					
		              
		                 }else{	
   while($row=mysql_fetch_array($sql))
   {		
 $patientid=$row['patientid'];
$doctorname=$row['doctorname'];
$treatmentname=$row['treatmentname'];
$appointmentdate=$row['appointmentdate'];
$paid=$row['paid'];
$balance=$row['balance'];
 echo" <tr class='headinnertr'>
                                            
																					   
										   <td class='headinnerpad'>$treatmentname</td>
										     <td class='headinnerpad'>$appointmentdate</td>
										    <td class='headinnerpad'>$doctorname</td>
										     <td class='headinnerpad'>$paid</td>
											 <td class='headinnerpad'>$balance</td>
										    
											 
										 						 	
														 	
										
								</tr>";
  
  
 
 }}  ?>
  
			
        </table>
 													 
											 <br /><br /><br />
   <strong>Patient Prescription Details</strong>											 
<table   width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
  <tr class="headtr">
 <td width="10%" class="heading1">S.No</td>
    <td width="24%" class="heading1">Medicine</td>
    <td width="17%" class="heading1">Total</td>
    <td width="12%" class="heading1">Morning</td>
    <td width="10%" class="heading1">Noon</td>
    <td width="10%" class="heading1">Night</td>
    <td width="10%" class="heading1">Days</td>
    <td width="10%" class="heading1">Timing</td>
	
  
    </tr>
	
   <?
   $patientid=$_SESSION['patientid'];
$_GET['patientid']=$_SESSION['patientid'];
   $patientid=$_GET['patientid'];
   $clinicname=$_SESSION['clinicname'];
   $sql=mysql_query("select id,patientid,medicine,total,morning,noon,night,days,food,clinicname from prescription where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysql_error());
    $check=mysql_num_rows($sql);
  if($check==0)
						{
					
		              
		                 }else{	
   while($row=mysql_fetch_array($sql))
   {
   $id=$row['id']; 
$patientid=$row['patientid'];
 $medicine=$row['medicine']; 
 $total=$row['total']; 
 $morning=$row['morning'];
  $noon=$row['noon']; 
   $night=$row['night'];
  $days=$row['days'];
 $food=$row['food'];
	  
	echo "<tr class='headinnertr'>
                                        <td class='headinnerpad'>$id</td>
										   <td class='headinnerpad'>$medicine</td>
										    <td class='headinnerpad'>$total</td>
											  <td class='headinnerpad'>$morning</td>
											    <td class='headinnerpad'>$noon</td>
												  <td class='headinnerpad'>$night</td>
												    <td class='headinnerpad'>$days</td>
													  <td class='headinnerpad'>$food</td>
													    
											</tr>";
											 }}?> 
											  </table>
											 <br /><br /><br />  
											 
<strong>Patient Appointment Details</strong>											 
<table   width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
  <tr class="headtr">
  <td width="10%" class="heading1">&nbsp;S.No</td>
    <td width="30%" class="heading1">&nbsp;Treatment Name</td>
    <td width="25%" class="heading1">&nbsp;Doctorname</td>
    <td width="20%" class="heading1">&nbsp;Appt Date</td>
    <td width="15%" class="heading1">&nbsp;Appt Time</td>
	
  
    </tr>
	
   <?
   $patientid=$_SESSION['patientid'];
$_GET['patientid']=$_SESSION['patientid'];
   $patientid=$_GET['patientid'];
   $clinicname=$_SESSION['clinicname'];
   $sql=mysql_query("select appid,patientid,treatmentname,doctorname,appointmentdate,time,patientid,clinicname from patientappointment where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysql_error());
    $check=mysql_num_rows($sql);
  if($check==0)
						{
					
		              
		                 }else{	
   while($row=mysql_fetch_array($sql))
   {
   $appid=$row['appid'];
$patientid=$row['patientid'];
$treatmentname=$row['treatmentname'];
$doctorname=$row['doctorname']; 
$appointmentdate=str_replace('01-01-70','-',$row['appointmentdate']); 
 $time=$row['time']; 
	  
	echo "<tr class='headinnertr'>
                                       
                                            <td class='headinnerpad'>$appid</td>
										   <td class='headinnerpad'>$treatmentname</td>
										     <td class='headinnerpad'>$doctorname</td>
										    <td class='headinnerpad'>$appointmentdate</td>
											  <td class='headinnerpad'>$time</td>
													    
											</tr>";
											 }}?> 
											 </table>
											 <br /><br /><br />  
											 
  
 <strong>Patient Lab Order Details</strong>											 
<table   width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
  <tr class="headtr">
   <td width="5%" class="heading1">&nbsp;S.no</td>
				  <td width="10%" class="heading1">&nbsp;Visit</td>
		         <td width="10%" class="heading1">&nbsp;Order</td>
                <td width="10%" class="heading1">&nbsp;Delivery</td>
				<td width="10%" class="heading1">&nbsp;Amount</td>  
                <td width="25%" classs="heading1">&nbsp;Lab</td> 
                <td width="30%" class="heading1">&nbsp;Remarks(List)</td>
	
  
    </tr>
	
   <?
   $patientid=$_SESSION['patientid'];
$_GET['patientid']=$_SESSION['patientid'];
   $patientid=$_GET['patientid'];
   $clinicname=$_SESSION['clinicname'];
   $sql=mysql_query("select order_id,patientid,created_date,order_date,delivery_date,amount,labname,remarks,listothers,clinicname from patient_laborder  where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysql_error());
    $check=mysql_num_rows($sql);
  if($check==0)
						{
					
		              
		                 }else{	
   while($row=mysql_fetch_array($sql))
   {
  $order_id=$row['order_id'];
	$created_date=str_replace('01-01-70','-',$row['created_date']);
	 $order_date=str_replace('01-01-70','-',$row['order_date']);
	$patientid=$row['patientid'];					   
	$list=$row['list']; 
     $delivery_date=str_replace('01-01-70','-',$row['delivery_date']);
       $amount=$row['amount']; 
       $labname=$row['labname'];
       $remarks=$row['remarks'];
	   $listothers=$row['listothers'];
	     
	echo "<tr class='headinnertr'>  
	                                  <td class='headinnerpad'>$order_id</td>
											<td class='headinnerpad'>$created_date</td>
										   <td class='headinnerpad'>$order_date</td>
										    <td class='headinnerpad'>$delivery_date</td>
											   <td class='headinnerpad'>$amount</td>
												  <td class='headinnerpad'>$labname</td>
												  <td class='headinnerpad'>$remarks ($list),($listothers)</td>
													    
											</tr>";
											 }}?> 
											 </table>
											 <br /><br /><br />  
   
   
   
        
<center>
</form>
  
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>

</div>












