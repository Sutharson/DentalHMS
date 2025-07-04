<?php 
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
include('config.php');
include("header.php");
 $patientid=$_POST['patientid'];
 echo $patientid;
 $sql=mysqli_query($dbcnx,"select * from patient_profile where patientid='$patientid'") or die("select error".mysqli_error());
 //$clinicname = $sql['clinicname'];
?>

<div id="centercontent">

<div class="smallmenu"><a href="main">Home >> </a><a href="totalpatientreport">Patient Reports</a> >> Patient Profile Details</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
		  <div align="right"><a href="patientreportprint?patientid=<?php  echo $_POST['patientid'];?>" style="text-decoration:none" target="_blank"><img src="images/printer.png" height="18" width="18" /></a></div>

<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
  <div align="right"><?php  $patientid=$_POST['patientid']; $sql=mysqli_query($dbcnx,"select * from patient_profile where patientid='$patientid'") or die("select error".mysqli_error());
  $res=mysqli_fetch_array($sql,MYSQLI_ASSOC);?>
  <img src="images/uploaded/profile/<?php  echo $res['name']; ?>" alt="" width="75" height="75"/><br /><?php  echo $res['pat_name'];?></div>
  <br /><br />
  
  <div align="left">
  <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
 <tr class="headtr">
   <td width="20%">&nbsp;Patient ID</td>
    <td width="20%">&nbsp;Patient Name</td>
	 <td width="20%">&nbsp;Clinicname</td>
    <td width="30%">&nbsp;Address</td>
    <td width="10%">&nbsp;Mobile No</td>
   	  </tr>
	  <?php 
   $patientid=$_POST['patientid'];
   $clinicname=$_SESSION['clinicname'];
   $sql=mysqli_query($dbcnx,"select * from patient_registeration where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysqli_error());
    $check=mysqli_num_rows($sql);
  if($check==0)
						{
						
		              
		                 }else{	
   while($row=mysqli_fetch_array($sql,MYSQLI_ASSOC))
   {
    $patientid=$row['patientid'];
	  $patientname=$row['patientname'];
	  $clinicname=$row['clinicname'];
	  $address=$row['address'];
	  $mobileno=$row['mobileno'];
	  
	  
	echo "<tr class='headinnertr' onclick=window.location.href='profile_old?patientid=$patientid'  style='cursor:pointer';>
										<td class='headinnerpad' >$patientid</td>
										<td class='headinnerpad'>$patientname</td>
										<td class='headinnerpad'>$clinicname</td>
										   <td class='headinnerpad'>$address</td>
											    <td class='headinnerpad'>$mobileno</td>
											</tr>";
											 }}?>
   
  </table>	
  <br /></br>
	
<strong>History</strong>											 
<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
 <tr class="headtr">
     <td width="20%" class="heading1">&nbsp;Complaint</td>
	  <td width="20%" class="heading1">&nbsp;History</td>
    <td width="20%" class="heading1">&nbsp;Allergic</td>
    <td width="20%" class="heading1">&nbsp;Medication</td>
	 <td width="20%" class="heading1">&nbsp;Notes</td>
    
</tr>
   <?php 
   $patientid=$_POST['patientid'];
   $clinicname=$_SESSION['clinicname'];
    $sql=mysqli_query($dbcnx,"select * from patient_home where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysqli_error());
    $check=mysqli_num_rows($sql);
  if($check==0)
						{
						
		              
		                 }else{	
   while($row=mysqli_fetch_array($sql,MYSQLI_ASSOC))
   {
    $patientid=$row['patientid'];
	 $complaint=$row['complaint'];
	  $history=$row['history'];
	   $allergic=$row['allergic'];
	   $medication=$row['medication'];
	   $notes=$row['notes'];
	  
	  
	echo "<tr class='headinnertr' onclick=window.location.href='patient_home_old?patientid=$patientid'  style='cursor:pointer';>
										<td class='headinnerpad' >$complaint</td>
										<td class='headinnerpad'>$history</td>
										<td class='headinnerpad'>$allergic</td>
										   <td class='headinnerpad'>$medication</td>
											    <td class='headinnerpad'>$notes</td>
											</tr>";
											 }}?>
   
   </table>
  <br /><br /><br />   
  
  <strong> Clinical Findings</strong>											 
<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
  <tr class="headtr">

     <td width="20%" class="heading1">&nbsp;Date</td>
	   <td width="30%"  class="heading1">Finding</td>
       <td width="30%" class="heading1">Tooth No</td>
     <td width="20%" class="heading1">Notes</td>
	
	
  
    </tr>
	
   <?php 
   $patientid=$_POST['patientid'];
   $clinicname=$_SESSION['clinicname'];
   $sql=mysqli_query($dbcnx,"select * from clinicalfinding where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysqli_error());
    $check=mysqli_num_rows($sql);
  if($check==0)
						{
				
		              
		                 }else{	
   while($row=mysqli_fetch_array($sql,MYSQLI_ASSOC))
   {
   $id=$row['id'];
    $patientid=$row['patientid'];
	$date=$row['cfdate'];
	  $pattype=$row['pattype'];
	  $teeth=$row['teeth'];
	  $note=$row['note'];
	  $note_other=$row['note_other'];
	  $auto_value=$row['auto_value'];
$res=substr_count($teeth, ',');
	  $notes=$row['notes'];
	  
	echo "<tr class='headinnertr'>
										
										   <td class='headinnerpad' onclick=window.location.href='patient_clinical_old?patientid=$patientid'  style='cursor:pointer';>$date</td>
										    <td class='headinnerpad' onclick=window.location.href='patient_clinical_old?patientid=$patientid'  style='cursor:pointer';>$note</td>
											 <td class='headinnerpad'><div class='teet'><a href=\"javascript:alert('Tooth No: $teeth')\">$teeth</a></div></td>
											  <td class='headinnerpad' onclick=window.location.href='patient_clinical_old?patientid=$patientid'  style='cursor:pointer';>$auto_value  $noteother<br></td>
											</tr>";
											 }}?> 
											 </table>
											 <br /><br /><br />  
											
										  
 <strong>Treatment Plan</strong>											 
<table   width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
  <tr class="headtr">
 
	 <td width="20%" class="heading1">&nbsp;Date</td>
	 <td width="20%" class="heading1">&nbsp;Doctor Name</td>
      <td width="30%" class="heading1">&nbsp;Treatment Name</td>
	  <td width="20%" class="heading1">&nbsp;Tooth No </td>
       <td width="10%" class="heading1">&nbsp;Notes</td>
	
	
  
    </tr>
	
   <?php 
   $patientid=$_POST['patientid'];
   $clinicname=$_SESSION['clinicname'];
   $sql=mysqli_query($dbcnx,"select * from treatmentplan where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysqli_error());
    $check=mysqli_num_rows($sql);
  if($check==0)
						{
						
		              
		                 }else{	
   while($row=mysqli_fetch_array($sql,MYSQLI_ASSOC))
   {
   $id=$row['id'];
$patientid=$row['patientid'];
$patientname=$row['patientname'];
$treatmentname=$row['treatmentname'];
$auto_value=$row['auto_value'];
$teeth=$row['teeth'];
$doctorname=$row['doctorname'];
$treatmentdate=$row['treatmentdate'];
$amount=$row['amount'];
$note_other=$row['note_other'];
	  
	echo "<tr class='headinnertr'>
                                          
											  <td class='headinnerpad' onclick=window.location.href='treatment_plan_old?patientid=$patientid'  style='cursor:pointer';>$treatmentdate</td>
											    <td class='headinnerpad'  onclick=window.location.href='treatment_plan_old?patientid=$patientid'  style='cursor:pointer';>$doctorname</td>
										   <td class='headinnerpad'  onclick=window.location.href='treatment_plan_old?patientid=$patientid'  style='cursor:pointer';>$treatmentname</td>
										    <td class='headinnerpad' ><div class='teet'><a href=\"javascript:alert('Tooth No: $teeth')\">$teeth</a></div></td>
											  										 	<td class='headinnerpad'  onclick=window.location.href='treatment_plan_old?patientid=$patientid'  style='cursor:pointer';>$auto_value $note_other</td>
											</tr>";
											 }}?> 
											 </table>
											 <br /><br /><br />  
  
   <strong>Treatment Done</strong>											 
<table   width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
  <tr class="headtr">
   <td width="20%" class="heading1">&nbsp;Date</td>
   <td width="20%" class="heading1">Doctor Name </td>
    <td width="20%" class="heading1">Treatment Name </td>
    <td width="20%" class="heading1">Tooth No</td>
    <td width="20%" class="heading1">Notes</td>
     
    </tr>
	
   <?php 
   $patientid=$_POST['patientid'];
   $clinicname=$_SESSION['clinicname'];
   $sql=mysqli_query($dbcnx,"select * from treatmentdone where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysqli_error());
    $check=mysqli_num_rows($sql);
  if($check==0)
						{
					
		              
		                 }else{	
   while($row=mysqli_fetch_array($sql,MYSQLI_ASSOC))
   {
  $id=$row['id'];
 $patname=$row['patname']; 
 $doctorname=$row['doctorname']; 
 $patientid=$row['patientid'];
   $treatment=$row['treatment'];
 $teeth=$row['teeth'];
    $note=$row['note'];
$note_other=$row['note_other']; 
$auto_value=$row['auto_value'];
  $totalamount=$row['totalamount']; 
$totalpaid=$row['totalpaid']; 
$balance=$row['balance'];
$paymentdate=$row['paymentdate'];
	  
	echo "<tr class='headinnertr'>
                                          
										   <td class='headinnerpad' onclick=window.location.href='treatment_done_old?patientid=$patientid'  style='cursor:pointer'; >$paymentdate</td>
										   <td class='headinnerpad' onclick=window.location.href='treatment_done_old?patientid=$patientid'  style='cursor:pointer'; >$doctorname</td>
										    <td class='headinnerpad' onclick=window.location.href='treatment_done_old?patientid=$patientid'  style='cursor:pointer'; >$treatment</td>
										    <td class='headinnerpad' ><div class='teet'><a href=\"javascript:alert('Tooth No: $teeth')\">$teeth</a></div></td>									
											<td class='headinnerpad' onclick=window.location.href='treatment_done_old?patientid=$patientid'  style='cursor:pointer';>$auto_value$note_other</td>
											 
											</tr>";
											 }}?> 
											  </table>
											 <br /><br /><br />
											 
											 
						 <strong>Payments</strong>						 
											 
											 <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
  <tr class="headtr">
    
	      <td width="30%" class="heading1">&nbsp;Treatment Name</td>
		   <td width="20%" class="heading1">&nbsp;Date</td>
		   <td width="25%" class="heading1">&nbsp;Doctor Name</td>
		   <td width="10%" class="heading1">&nbsp;Paid</td>
		    <td width="10%" class="heading1">&nbsp;Balance</td>
			
  </tr>
 
  <?php 
   	 $patientid=$_POST['patientid'];
	    $clinicname=$_SESSION['clinicname'];
		 $sql=mysqli_query($dbcnx,"select paymentid,patientid,treatmentname,appointmentdate,doctorname,paid,balance,paymentdate,clinicname from payments where patientid = '$patientid' and clinicname='$clinicname' order by paymentid desc") or die("select error".mysqli_error());
		 
		  
    $check=mysqli_num_rows($sql);
  if($check==0)
						{
					
		              
		                 }else{	
while($fet2 = mysqli_fetch_array($sql,MYSQLI_ASSOC))
{
$paymentid=$fet2['paymentid'];
$patientid=$fet2['patientid'];
$doctorname=$fet2['doctorname'];
$treatmentname=$fet2['treatmentname'];
$appointmentdate=str_replace('01-01-70','-',$fet2['appointmentdate']);
$paid=$fet2['paid'];
$balance=$fet2['balance'];
$paymentmode=$fet2['paymentmode'];
$paymentdate=date('d-m-y',strtotime($fet2['paymentdate']));
echo "<tr class='headinnertr'>
                                            
																					   
										   <td class='headinnerpad'>$treatmentname</td>
										     <td class='headinnerpad'>$paymentdate</td>
										    <td class='headinnerpad'>$doctorname</td>
										     <td class='headinnerpad'>$paid</td>
											 <td class='headinnerpad'>$balance</td>
											
														 	
										
								</tr>";
 
 }}  ?>
  
			
        </table><br /><br /><br />
											 
 
        
<center>
</form>
  
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>

</div>












