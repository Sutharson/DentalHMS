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

if(empty($_SESSION['username']))

echo"<script>window.location.href='index.php'</script>";

if(empty($_SESSION['clinicname']))

echo"<script>window.location.href='index.php'</script>";

$clinicname=$_SESSION['clinicname'];



error_reporting(0);

include("config.php");

$patientid=$_GET['patientid'];

date_default_timezone_set("Asia/Calcutta");

?>





<body onLoad="window.print();">

<div id="centercontent">

<table width="100%" border="0" cellpadding="0" cellspacing="0">

 <!-- <tr>

   

    <td width="73%" class="righttoplarge">&nbsp;</td>

  </tr>-->

  <tr>

   

   <td align="left" valign="top" class="rightmidlarge">

  <!--<div align="center" ><? $patientid=$_GET['patientid']; $sql=mysqli_query($dbcnx,"select * from patient_profile where patientid='$patientid'") or die("select error".mysqli_error());

  $res=mysqli_fetch_array($sql,MYSQLI_ASSOC);?>

  <font color="#FF3300" size="5" >&nbsp;&nbsp; Chennai Dental Centre</font><br /><br /><? echo $res['pat_name'];?></div>-->

<table width="800" border="0" cellspacing="0" cellpadding="0" align="center">

  <tr>

    <td width="16%">


  <img src="images/uploaded/bannerimages/chennai-dental-logo.jpg" width="150" height="100" style="border:double #FFFFFF; border-radius:10px;" /></td>

	<td width="55%" align="center">

<font color="#FF9933" size="+1"><h2>CHENNAI DENTAL CENTRE</h2><br /></font>

(An ISO 9001:2008 certified Centre)

	</td>
	
	<td width="55%" align="right">

<font color="#FF9933" size="+1">Estd.2001</font>



	</td>

	<td width="29%">



<table><tr><td align="">

</td></tr></table>



	</td>

</tr>

</table>

<hr color="#FF9933">
<div align="right"><table align="left" style="margin-top:30px;">
<tr><td>
<p><font color="#FF9933"><b>CDC - BROADWAY</b>  </font></p>
<p><font color="#FF9933">PHONE NO  </font><b> - 044 - 42082626</b></p>&nbsp;&nbsp;&nbsp;
<p><font color="#FF9933">MOBILE NO </font><b> - 9543170890</b></p></tr></table>
<table width="8%" border='0' style="margin-right:-120px;">
    <tr>   <?php 
	  $patientid=$_GET['patientid'];
	  $im = mysqli_query($dbcnx,"select id,photo,treatmentname,date,clinicname from image where patientid = '$patientid' and clinicname='$clinicname'");
	  while($all = mysqli_fetch_array($im,MYSQLI_ASSOC))
	  {   
	      $id=$all['id'];
		  $imgname = $all['photo'];
		  $date=$all['date'];
		  $treatmentname=$all['treatmentname'];?>
	  
    <td><b><font color='#993399' style="margin:0px 0px 0px 25px;">&nbsp;<? echo $treatmentname; ?></font></b><br/>
	
                     <a class="example2" href="images/uploaded/xray/<? echo $imgname; ?>"><img height='100' width="150" id='one' src='images/uploaded/xray/<? echo $imgname; ?>'/></a>
        <br />
			
      </td>
			
            <?php } ?></tr>
      </table></div>
  <div align="left">
  

<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;border-bottom:1px solid #dddddd;'>
  <tr class="headtr">

   <td width="20%">&nbsp;Patient ID</td>

    <td width="20%">&nbsp;Patient Name</td>

	 <td width="10%">&nbsp;Age</td>
	 
	  <td width="10%">&nbsp;Gender</td>

    <td width="30%">&nbsp;Address</td>

    <td width="10%">&nbsp;Mobile No</td>

   	  </tr>

	  <?php

   $patientid=$_GET['patientid'];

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
	  
	  $age=$row['age'];
	  
	  $gender=$row['gender'];

	  

	  

	echo "<tr  class='headinnertr'>

										<td class='headinnerpad' >$patientid</td>

										<td class='headinnerpad'>$patientname</td>

										<td class='headinnerpad'>$age</td>
										
										<td class='headinnerpad'>$gender</td>

										   <td class='headinnerpad'>$address</td>

											    <td class='headinnerpad'>$mobileno</td>

											</tr>";

											 }}?>

   

  </table>	

  <br />

<strong>History</strong>											 

<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;border-bottom:1px solid #dddddd;'>
  <tr class="headtr">

     <td width="10%" class="heading1">&nbsp;Date</td>
	 
     <td width="20%" class="heading1">&nbsp;Complaint</td>

	  <td width="20%" class="heading1">&nbsp;History</td>

    <td width="20%" class="heading1">&nbsp;Allergic</td>

    <td width="20%" class="heading1">&nbsp;Medication</td>

	 <td width="10%" class="heading1">&nbsp;Notes</td>

    

</tr>

   <?php

   $patientid=$_GET['patientid'];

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
	  
	 $historydate=date('d-m-Y',strtotime($row['historydate']));

	  $allergic=$row['allergic'];

	  $medication=$row['medication'];

	  $notes=$row['notes'];

	  

	?>
	
	<tr  class='headinnertr'>
      <td class='headinnerpad' ><?php if($historydate=='30-11--0001'){echo"---";}else{echo $historydate;}?></td>
										<td class='headinnerpad' ><?php echo $complaint;?></td>

										<td class='headinnerpad'><?php echo $history;?></td>

										<td class='headinnerpad'><?php echo $allergic;?></td>

										   <td class='headinnerpad'><?php echo $medication;?></td>

											    <td class='headinnerpad'><?php echo $notes;?></td>

											</tr>

											<?php }}?>

   

   </table>

  <br />

  

  <strong>Clinical Findings</strong>											 

<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;border-bottom:1px solid #dddddd;'>
  <tr class="headtr">



     <td width="20%" class="heading1">&nbsp;Date</td>

	   <td width="30%"  class="heading1">Finding</td>

       <td width="30%" class="heading1">Tooth No</td>

     <td width="20%" class="heading1">Notes</td>

	

	

  

    </tr>

	

   <?php

   $patientid=$_GET['patientid'];

   $clinicname=$_SESSION['clinicname'];
   date_default_timezone_set("Asia/Calcutta");

   $sql=mysqli_query($dbcnx,"select * from clinicalfinding where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysqli_error());

    $check=mysqli_num_rows($sql);

  if($check==0)

						{

				

		              

		                 }else{	

   while($row=mysqli_fetch_array($sql,MYSQLI_ASSOC))

   {

   $id=$row['id'];

    $patientid=$row['patientid'];

	$date=date('d-m-Y',strtotime($row['cfdate']));

	  $pattype=$row['pattype'];

	  $teeth=$row['teeth'];

	  $note=$row['note'];

	  $note_other=$row['note_other'];

	  $auto_value=$row['auto_value'];

$res=substr_count($teeth, ',');

	  $notes=$row['notes'];

	  

	echo "<tr  class='headinnertr'>

										

										   <td class='headinnerpad'>$date</td>

										    <td class='headinnerpad'>$note </td>

											 <td class='headinnerpad'><div class='teet'><a href=\"javascript:alert('Tooth No: $teeth')\">$teeth</a></div></td>

											  <td class='headinnerpad'> $auto_value  $note_other <br></td>

											</tr>";

											 }}?> 

											 </table>

											 <br />

											


  <strong>X-ray Details</strong>	
 
 <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;border-bottom:1px solid #dddddd;'>
  <tr class="headtr">


     <td width="20%" class="heading1">&nbsp;Date</td>

	   <td width="30%"  class="heading1">Doctorname</td>

       <td width="30%" class="heading1">Treamentname</td>

     <td width="20%" class="heading1">Notes</td>

	

    </tr>

	

   <?php

   $patientid=$_GET['patientid'];

   $clinicname=$_SESSION['clinicname'];

   $sql=mysqli_query($dbcnx,"select id,patientid,photo,pat_name,treatmentname,date,notes from image where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysqli_error());

    $check=mysqli_num_rows($sql);

  if($check==0)

						{

				

		              

		                 }else{	

   while($row=mysqli_fetch_array($sql,MYSQLI_ASSOC))

   {

   $id=$row['id'];

 $patname=$row['pat_name']; 

 $patid=$row['patientid'];
 
 $seldoc=mysqli_query($dbcnx,"select doctorname from patient_registeration where patientid='$patid'") or die("select error".mysqli_error());
 $seldocvalue=mysqli_fetch_array($seldoc,MYSQLI_ASSOC);
 $seldocdata=$seldocvalue['doctorname'];

   $treatmentname=$row['treatmentname'];

 
$date=date('d-m-Y',strtotime($row['date']));

$notes=$row['notes'];

  $xdate=str_replace('01-01-1970','-',$date);

	  

	echo "<tr  class='headinnertr'>

										

										   <td class='headinnerpad'>$xdate</td>

										    <td class='headinnerpad'>$seldocdata</td>

											 <td class='headinnerpad'>$treatmentname</a></div></td>

											  <td class='headinnerpad'>$notes<br></td>

											</tr>";

											 }}?> 

											 </table>

											

			<br />
 <strong>Treatment Plan</strong>											 

<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;border-bottom:1px solid #dddddd;'>
  <tr class="headtr">

	 <td width="20%" class="heading1">&nbsp;Date</td>

	 <td width="20%" class="heading1">&nbsp;Doctor Name</td>

      <td width="20%" class="heading1">&nbsp;Treatment Name</td>

	  <td width="20%" class="heading1">&nbsp;Tooth No </td>

       <td width="20%" class="heading1">&nbsp;Notes</td>

	

	

  

    </tr>

	

   <?php

   $patientid=$_GET['patientid'];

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

$treatmentdate=date('d-m-Y',strtotime($row['treatmentdate']));

$amount=$row['amount'];

$note_other=$row['note_other'];

	  

	echo "<tr  class='headinnertr'>


											  <td class='headinnerpad' '>$treatmentdate</td>

											    <td class='headinnerpad' '>$doctorname</td>

										   <td class='headinnerpad' >$treatmentname</td>

										    <td class='headinnerpad' >$teeth</td>

											  										 	<td class='headinnerpad' >$auto_value $note_other</td>

											</tr>";

											 }}?> 

											 </table>

											 <br />

   											 
 <strong>Estimate</strong>	
 <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;border-bottom:1px solid #dddddd;'>
  <tr class="headtr">
            <td width="20%" class="heading1">&nbsp;Date</td>
	      <td width="30%" class="heading1">&nbsp;Treatment Name</td>
		   <td width="30%" class="heading1">&nbsp;Doctor Name</td>
		     <td width="10%" class="heading1">&nbsp;Amount</td>
		   
	  
  </tr>
 
  <?php
    include 'config.php';
	$patientid=$_GET['patientid'];
		
		  date_default_timezone_set("Asia/Calcutta");
				 
	  $query1 ="select * from treatmentplan  where  patientid = '$patientid' and fpayment!='0' order by id desc";
  $result=mysqli_query($dbcnx,$query1)or die("Select error".mysqli_error());
   
   $check=mysqli_num_rows($result);
  if($check==0)
						{
					
		              
		                 }else{	
while($fet = mysqli_fetch_array($result,MYSQLI_ASSOC))
{
$id=$fet['id'];
$patientid=$fet['patientid'];
$doctorname=$fet['doctorname'];
$_SESSION['doctorname']=$doctorname;
$treatmentname=$fet['treatmentname'];

$_SESSION['treatmentname']=$treatmentname;
$treatmentdate=date('d-m-Y',strtotime($fet['treatmentdate']));
$fpayment=$fet['fpayment']
   ?> <tr  class='headinnertr'>
                                            
											<td class='headinnerpad'><?php echo $treatmentdate;?></td>										   
										   <td class='headinnerpad'><?php echo $treatmentname; $cnt =substr_count($treatmentname, '<br />'); $count=$cnt+1; ?></td>
										    <td class='headinnerpad'><?php  echo $doctorname ?></td>
											 <td class='headinnerpad'><?php  echo $fpayment; ?></td>
									
								</tr><?php
  
  
 
 }}  ?>
  <tr><td colspan="3"></td>
 <td></td></tr>
			
        </table>
 
 <br />	


   <strong>Treatment Done</strong>											 
<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;border-bottom:1px solid #dddddd;'>
  <tr class="headtr">
 
   <td width="20%" class="heading1">Date</td>

   <td width="30%" class="heading1">Treatment Name </td>

    <td width="30%" class="heading1">Tooth No</td>

    <td width="20%" class="heading1">Notes</td>

     

    </tr>

	

   <?php

   $patientid=$_GET['patientid'];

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

 $patientid=$row['patientid'];

   $treatment=$row['treatment'];

 $teeth=$row['teeth'];

    $note=$row['note'];

$note_other=$row['note_other']; 

$auto_value=$row['auto_value'];

  $totalamount=$row['totalamount']; 

$totalpaid=$row['totalpaid']; 

$balance=$row['balance'];

$paymentdate=date('d-m-Y',strtotime($row['paymentdate']));

	  

	echo "<tr  class='headinnertr'>

										   <td class='headinnerpad' >$paymentdate</td>

										    <td class='headinnerpad' >$treatment</td>

										    <td class='headinnerpad' >$teeth</td>

											

											<td class='headinnerpad' >$auto_value$note_other</td>

											 

											</tr>";

											 }}?> 

											  </table>

<br />



								<strong>Prescription Details</strong>
								<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;border-bottom:1px solid #dddddd;'>
  <tr class="headtr">
    

    <td width="34%" class="heading1">&nbsp;Medicine</td>

    <td width="14%" class="heading1">&nbsp;Total</td>

   <td width="12%" class="heading1">&nbsp;Morning</td>

    <td width="10%" class="heading1">&nbsp;Afternoon</td>

    <td width="10%" class="heading1">&nbsp;Night</td>

    <td width="10%" class="heading1">&nbsp;Days</td>

  
  </tr>

  <?php 

 include 'config.php';

 

	$id=$_GET['patientid'];

  $query1 ="select id,patientid,medicinename,no,morning,afternoon,evening,SOS,days,notes,clinicname from prescription where patientid ='$id' order by id desc";

   $result=mysqli_query($dbcnx,$query1)or die("Select error".mysqli_error());

    
  $check=mysqli_num_rows($result);

  if($check==0)

						{

						$Msg="<font color='#CC3300'>No Records Found!</font>";

		              

		                 }else{	

  

  while($fet = mysqli_fetch_array($result,MYSQLI_ASSOC))

  {

$id=$fet['id']; 

$patientid=$fet['patientid'];

  $medicinename=$fet['medicinename']; 

 $no=$fet['no']; 

 $morning=$fet['morning'];

  $afternoon=$fet['afternoon']; 

   $evening=$fet['evening'];

    $SOS=$fet['SOS'];

  $days=$fet['days'];

 $notes=$fet['notes'];



   ?>                               <tr  class='headinnertr'>



							   <td class='headinnerpad'><?php echo $medicinename;?></td>

										    <td class='headinnerpad'><?php echo $no;?></td>

											  <td class='headinnerpad'>

											  

											  <?php if($morning =='1'){?><input type="checkbox" name="" checked="checked" disabled="disabled" /><?php }?></td>

											  

											    <td class='headinnerpad'><?php if($afternoon =='1'){?><input type="checkbox" name="" checked="checked" disabled="disabled" /><?php }?></td>	

                                                <td class='headinnerpad'><?php if($evening =='1'){?><input type="checkbox" name="" checked="checked" disabled="disabled" /><?php }?></td>

												<td class='headinnerpad'><?php echo $days;?></td>
								</tr>
							<?php
 }} ?>
</table>
<br />		 

											 

						 <strong>Payments</strong>						 

											 
<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;border-bottom:1px solid #dddddd;'>
  <tr class="headtr">
    

	      <td width="30%" class="heading1">&nbsp;Treatment Name</td>

		   <td width="20%" class="heading1">&nbsp;Date</td>

		   <td width="25%" class="heading1">&nbsp;Doctor Name</td>

		   <td width="10%" class="heading1">&nbsp;Paid</td>

		    <td width="10%" class="heading1">&nbsp;Balance</td>

			

  </tr>

 

  <?php

   	 $patientid=$_GET['patientid'];

	    $clinicname=$_SESSION['clinicname'];
		
		date_default_timezone_set("Asia/Calcutta");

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

$appointmentdate=str_replace('01-01-1970','-',date('d-m-Y',strtotime($fet2['appointmentdate'])));

$paid=$fet2['paid'];

$balance=$fet2['balance'];

$paymentmode=$fet2['paymentmode'];

$paymentdate=date('d-m-Y',strtotime($fet2['paymentdate']));

echo "<tr  class='headinnertr'>

                                            

																					   

										   <td class='headinnerpad'>$treatmentname</td>

										     <td class='headinnerpad'>$paymentdate</td>

										    <td class='headinnerpad'>$doctorname</td>

										     <td class='headinnerpad'>$paid</td>

											 <td class='headinnerpad'>$balance</td>

											

														 	

										

								</tr>";

 

 }}  ?>

  

			

        </table><br />
											 
   

        

<center>

</form>

  

   </td>

   </tr>

  

  <tr>

  

    <td class="rightbotlarge">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(This Patient Report details valid only with Doctor Signature and Seal)</td>

  </tr>

</table>

</div>

