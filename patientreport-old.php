<?php

  session_start();

  if(empty($_SESSION['username']))
  echo"<script>window.location.href='index'</script>";

  if(empty($_SESSION['clinicname']))
  echo"<script>window.location.href='index'</script>";

  error_reporting(1);

  include('config.php');
  include("header.php");

  date_default_timezone_set("Asia/Calcutta");

?>



<div id="centercontent">
    <div class="smallmenu"><a href="main">Home >> </a><a href="totalpatientreport">Patient Reports</a> >> Patient
        Profile Details</div>
        <div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
            <img src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back" /></a></div>

          <div align="right"><a href="patientreportprint?patientid=<?php echo $_GET['patientid'];?>" style="text-decoration:none"
            target="_blank"><img src="images/printer.png" height="18" width="18" /></a></div>

              <table width="100%" border="0" cellpadding="0" cellspacing="0">
                   <tr>
                      <td width="73%" class="righttoplarge">&nbsp;</td>
                  </tr>
                  <tr>
                      <td align="left" valign="top" class="rightmidlarge">

                <!--<div align="right"><?php $patientid=$_GET['patientid']; $sql=mysqli_query($dbcnx, "select * from patient_profile where patientid='$patientid'") or die("select error".mysqli_error());

                      $res=mysqli_fetch_array($sql, MYSQLI_ASSOC);?>

                      <img src="images/uploaded/profile/<?php echo $res['name']; ?>" alt="" width="75" height="75"/><br /><?php echo $res['pat_name'];?></div>-->

                <br /><br />

                <div align="right">
                    <table width="8%" border='0'>
                        <tr> <?php 
                            $patientid=$_GET['patientid'];
                            $im = mysqli_query($dbcnx,  "select id,photo,treatmentname,date,clinicname from image where patientid = '$patientid' and clinicname='$clinicname'");
                            while($all = mysqli_fetch_array($im, MYSQLI_ASSOC))
                            {   
                                $id=$all['id'];
                              $imgname = $all['photo'];
                              $date=$all['date'];
                              $treatmentname=$all['treatmentname'];?>

                            <td><b>
                                    <font color='#993399' style="margin:0px 0px 0px 25px;">
                                        &nbsp;<?php echo $treatmentname; ?></font>
                                </b><br />

                                <a class="example2" href="images/uploaded/xray/<?php echo $imgname; ?>"><img
                                        height='100' width="150" id='one'
                                        src='images/uploaded/xray/<?php echo $imgname; ?>' /></a>
                                <br />

                            </td>

                            <?php } ?>
                        </tr>
                    </table>
                </div>

                <div align="left">



                    <table width="100%" cellpadding="0" cellspacing="0" border="0" align="center"
                        style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
                        <tr class="headtr">


                            <td width="20%" class='heading1'>&nbsp;Patient ID</td>

                            <td width="20%" class='heading1'>&nbsp;Patient Name</td>

                            <td width="10%" class='heading1'>&nbsp;Age</td>

                            <td width="10%" class='heading1'>&nbsp;Gender</td>

                            <td width="10%" class='heading1'>&nbsp;Occupation</td>



                            <td width="20%" class='heading1'>&nbsp;Address</td>

                            <td width="10%" class='heading1'>&nbsp;Mobile No</td>

                        </tr>

                        <?php

                        $patientid=$_GET['patientid'];

                        $clinicname=$_SESSION['clinicname'];

                        $sql=mysqli_query($dbcnx,  "select * from patient_registeration where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysqli_error());

                          $check=mysqli_num_rows($sql);

                    if($check==0)

                     {		              

		                 }else{	

   while($row=mysqli_fetch_array($sql, MYSQLI_ASSOC))

   {

    $patientid=$row['patientid'];

	  $patientname=$row['patientname'];

	  $clinicname=$row['clinicname'];
	  
	  $age=$row['age'];
	  
	  $gender=$row['gender'];

	  $address=$row['address'];

	  $mobileno=$row['mobileno'];
	  
	  $occupation=$row['occupation'];
	  

	  

	  

	echo "<tr  onclick=window.location.href='profile_old?patientid=$patientid'  class='headinnertr' style='cursor:pointer';>

										<td class='headinnerpad' >$patientid</td>

										<td class='headinnerpad'>$patientname</td>
										
										<td class='headinnerpad'>$age</td>
										
										<td class='headinnerpad'>$gender</td>
										
										<td class='headinnerpad'>$occupation</td>

										

										   <td class='headinnerpad'>$address</td>

											    <td class='headinnerpad'>$mobileno</td>

											</tr>";

											 }}?>



                    </table>

                    <br />



                    <strong>History</strong>

                    <table width="100%" cellpadding="0" cellspacing="0" border="0" align="center"
                        style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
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

    $sql=mysqli_query($dbcnx,  "select * from patient_home where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysqli_error());

    $check=mysqli_num_rows($sql);

  if($check==0)

						{

						

		              

		                 }else{	

   while($row=mysqli_fetch_array($sql, MYSQLI_ASSOC))

   {

    $patientid=$row['patientid'];

	 $complaint=$row['complaint'];

      $historydate=date('d-m-Y',strtotime($row['historydate']));

	  $history=$row['history'];

	   $allergic=$row['allergic'];

	   $medication=$row['medication'];

	   $notes=$row['notes'];

	  
?>


                        <tr onclick=window.location.href='patient_home_old?patientid=<?php echo $patientid;?>'
                            class='headinnertr' style='cursor:pointer' ;>

                            <td class='headinnerpad'>
                                <?php if($historydate=='30-11--0001'){echo"---";}else{echo $historydate;}?></td>

                            <td class='headinnerpad'><?php echo $complaint;?></td>

                            <td class='headinnerpad'><?php echo $history;?></td>

                            <td class='headinnerpad'><?php echo $allergic;?></td>

                            <td class='headinnerpad'><?php echo $medication;?></td>

                            <td class='headinnerpad'><?php echo $notes;?></td>

                        </tr>

                        <?php }}?>



                    </table>

                    <br />



                    <strong> Clinical Findings</strong>

                    <table width="100%" cellpadding="0" cellspacing="0" border="0" align="center"
                        style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
                        <tr class="headtr">


                            <td width="20%" class="heading1">&nbsp;Date</td>

                            <td width="30%" class="heading1">Finding</td>

                            <td width="30%" class="heading1">Tooth No</td>

                            <td width="20%" class="heading1">Notes</td>







                        </tr>



                        <?php

   $patientid=$_GET['patientid'];

   $clinicname=$_SESSION['clinicname'];
   date_default_timezone_set("Asia/Calcutta");

   $sql=mysqli_query($dbcnx,  "select * from clinicalfinding where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysqli_error());

    $check=mysqli_num_rows($sql);

  if($check==0)

						{

				

		              

		                 }else{	

   while($row=mysqli_fetch_array($sql, MYSQLI_ASSOC))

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

	  

	echo "<tr class='headinnertr'>

										

										   <td class='headinnerpad' onclick=window.location.href='patient_clinical_old?patientid=$patientid'  style='cursor:pointer';>$date</td>

										    <td class='headinnerpad' onclick=window.location.href='patient_clinical_old?patientid=$patientid'  style='cursor:pointer';>$note </td>

											 <td class='headinnerpad'><div class='teet'><a href=\"javascript:alert('Tooth No: $teeth')\">$teeth</a></div></td>

											  <td class='headinnerpad' onclick=window.location.href='patient_clinical_old?patientid=$patientid'  style='cursor:pointer';> $auto_value  $note_other <br></td>

											</tr>";

											 }}?>

                    </table>

                    <br />

                    <strong>X-ray Details</strong>
                    <table width="100%" cellpadding="0" cellspacing="0" border="0" align="center"
                        style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
                        <tr class="headtr">



                            <td width="20%" class="heading1">&nbsp;Date</td>

                            <td width="30%" class="heading1">Doctorname</td>

                            <td width="30%" class="heading1">Treamentname</td>

                            <td width="20%" class="heading1">Notes</td>



                        </tr>



                        <?php

   $patientid=$_GET['patientid'];
   
   date_default_timezone_set("Asia/Calcutta");

   $clinicname=$_SESSION['clinicname'];

   $sql=mysqli_query($dbcnx,  "select id,patientid,photo,pat_name,treatmentname,date,notes from image where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysqli_error());

    $check=mysqli_num_rows($sql);

  if($check==0)

						{

				

		              

		                 }else{	

   while($row=mysqli_fetch_array($sql, MYSQLI_ASSOC))

   {

   $id=$row['id'];

 $patname=$row['pat_name']; 

 $patid=$row['patientid'];
 
 $seldoc=mysqli_query($dbcnx, "select doctorname from patient_registeration where patientid='$patid'") or die("select error".mysqli_error());
 $seldocvalue=mysqli_fetch_array($seldoc, MYSQLI_ASSOC);
 $seldocdata=$seldocvalue['doctorname'];

   $treatmentname=$row['treatmentname'];

 

$date=$row['date'];

$notes=$row['notes'];

  $xdate=str_replace('01-01-1970','-',date('d-m-Y',strtotime($date)));

	  

	echo "<tr class='headinnertr'>

										

										   <td class='headinnerpad' onclick=window.location.href='patient_xray_old?patientid=$patientid'  style='cursor:pointer';>$xdate</td>

										    <td class='headinnerpad' onclick=window.location.href='patient_xray_old?patientid=$patientid'  style='cursor:pointer';>$seldocdata</td>

											 <td class='headinnerpad' onclick=window.location.href='patient_xray_old?patientid=$patientid'  style='cursor:pointer';>$treatmentname</a></div></td>

											  <td class='headinnerpad' onclick=window.location.href='patient_clinical_old?patientid=$patientid'  style='cursor:pointer';>$notes<br></td>

											</tr>";

											 }}?>

                    </table>



                    <br />

                    <strong>Treatment Plan</strong>

                    <table width="100%" cellpadding="0" cellspacing="0" border="0" align="center"
                        style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
                        <tr class="headtr">




                            <td width="20%" class="heading1">&nbsp;Date</td>

                            <td width="20%" class="heading1">&nbsp;Doctor Name</td>

                            <td width="30%" class="heading1">&nbsp;Treatment Name</td>

                            <td width="20%" class="heading1">&nbsp;Tooth No </td>

                            <td width="10%" class="heading1">&nbsp;Notes</td>







                        </tr>



                        <?php

   $patientid=$_GET['patientid'];

   $clinicname=$_SESSION['clinicname'];
   
   date_default_timezone_set("Asia/Calcutta");

   $sql=mysqli_query($dbcnx,  "select * from treatmentplan where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysqli_error());

    $check=mysqli_num_rows($sql);

  if($check==0)

						{

						

		              

		                 }else{	

   while($row=mysqli_fetch_array($sql, MYSQLI_ASSOC))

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

	  

	echo "<tr class='headinnertr'>

                                          

											  <td class='headinnerpad' onclick=window.location.href='treatment_plan_old?patientid=$patientid'  style='cursor:pointer';>$treatmentdate</td>

											    <td class='headinnerpad'  onclick=window.location.href='treatment_plan_old?patientid=$patientid'  style='cursor:pointer';>$doctorname</td>

										   <td class='headinnerpad'  onclick=window.location.href='treatment_plan_old?patientid=$patientid'  style='cursor:pointer';>$treatmentname</td>

										    <td class='headinnerpad' ><div class='teet'><a href=\"javascript:alert('Tooth No: $teeth')\">$teeth</a></div></td>

											  										 	<td class='headinnerpad'  onclick=window.location.href='treatment_plan_old?patientid=$patientid'  style='cursor:pointer';>$auto_value $note_other</td>

											</tr>";

											 }}?>

                    </table>

                    <br />


                    <strong>Estimate</strong>
                    <table width="100%" cellpadding="0" cellspacing="0" border="0" align="center"
                        style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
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
				 
	  $query1 ="select * from treatmentplan  where  patientid = '$patientid'  and fpayment!='0' order by id desc";
  $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());
   
   $check=mysqli_num_rows($result);
  if($check==0)
						{
					
		              
		                 }else{	
while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))
{
$id=$fet['id'];
$patientid=$fet['patientid'];
$doctorname=$fet['doctorname'];
$_SESSION['doctorname']=$doctorname;
$treatmentname=$fet['treatmentname'];

$_SESSION['treatmentname']=$treatmentname;
$treatmentdate=date('d-m-Y',strtotime($fet['treatmentdate']));
$fpayment=$fet['fpayment']
   ?> <tr class='headinnertr'>

                            <td class='headinnerpad'
                                onclick=window.location.href='estimate_old?patientid=<?php echo $patientid;?>'
                                style='cursor:pointer' ;>
                                <?php echo $treatmentdate;?>
                            </td>
                            <td class='headinnerpad'
                                onclick=window.location.href='estimate_old?patientid=<?php echo $patientid;?>'
                                style='cursor:pointer' ;>
                                <?php echo $treatmentname; $cnt =substr_count($treatmentname, '<br />'); $count=$cnt+1; ?>
                            </td>
                            <td class='headinnerpad'
                                onclick=window.location.href='estimate_old?patientid=<?php echo $patientid;?>'
                                style='cursor:pointer' ;>
                                <?php  echo $doctorname ?>
                            </td>
                            <td class='headinnerpad'
                                onclick=window.location.href='estimate_old?patientid=<?php echo $patientid;?>'
                                style='cursor:pointer' ;>
                                <?php  echo $fpayment; ?>
                            </td>

                        </tr>
                        <?php
  
  
 
 }}  ?>
                        <tr>
                            <td colspan="3"></td>
                            <td></td>
                        </tr>

                    </table>

                    <br />

                    <strong>Treatment Done</strong>

                    <table width="100%" cellpadding="0" cellspacing="0" border="0" align="center"
                        style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
                        <tr class="headtr">


                            <td width="20%" class="heading1">&nbsp;Date</td>

                            <td width="20%" class="heading1">Doctor Name </td>

                            <td width="20%" class="heading1">Treatment Name </td>

                            <td width="20%" class="heading1">Tooth No</td>

                            <td width="20%" class="heading1">Notes</td>



                        </tr>



                        <?php

   $patientid=$_GET['patientid'];

   $clinicname=$_SESSION['clinicname'];
   
   date_default_timezone_set("Asia/Calcutta");

   $sql=mysqli_query($dbcnx, "select * from treatmentdone where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysqli_error());

    $check=mysqli_num_rows($sql);

  if($check==0)

						{

					

		              

		                 }else{	

   while($row=mysqli_fetch_array($sql, MYSQLI_ASSOC))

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

$paymentdate=date('d-m-Y',strtotime($row['paymentdate']));

	  

	echo "<tr class='headinnertr'>

                                          

										   <td class='headinnerpad' onclick=window.location.href='treatment_done_old?patientid=$patientid'  style='cursor:pointer'; >$paymentdate</td>

										   <td class='headinnerpad' onclick=window.location.href='treatment_done_old?patientid=$patientid'  style='cursor:pointer'; >$doctorname</td>

										    <td class='headinnerpad' onclick=window.location.href='treatment_done_old?patientid=$patientid'  style='cursor:pointer'; >$treatment</td>

										    <td class='headinnerpad' ><div class='teet'><a href=\"javascript:alert('Tooth No: $teeth')\">$teeth</a></div></td>									

											<td class='headinnerpad' onclick=window.location.href='treatment_done_old?patientid=$patientid'  style='cursor:pointer';>$auto_value $note_other</td>

											 

											</tr>";

											 }}?>

                    </table>

                    <br />

                    <strong>Prescription Details</strong>
                    <table width="100%" cellpadding="0" cellspacing="0" border="0" align="center"
                        style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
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

   $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());

    
  $check=mysqli_num_rows($result);

  if($check==0)

						{

						$Msg="<font color='#CC3300'>No Records Found!</font>";

		              

		                 }else{	
                         }
                             
                       

  

        while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))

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



   ?> 
   <tr class='headinnertr'>



                            <td class='headinnerpad'
                                onclick=window.location.href='prescription_old?patientid=<?php $_GET['patientid'];?>'
                                style='cursor:pointer' ;>
                                <?php echo $medicinename;?>
                            </td>

                            <td class='headinnerpad'
                                onclick=window.location.href='prescription_old?patientid=<?php $_GET['patientid'];?>'
                                style='cursor:pointer' ;>
                                <?php echo $no;?>
                            </td>

                            <td class='headinnerpad'
                                onclick=window.location.href='prescription_old?patientid=<?php $_GET['patientid'];?>'
                                style='cursor:pointer' ;>



                                <?php if($morning =='1'){?><input type="checkbox" name="" checked="checked"
                                    disabled="disabled" />
                                <? }?>
                            </td>



                            <td class='headinnerpad'
                                onclick=window.location.href='prescription_old?patientid=<?php $_GET['patientid'];?>'
                                style='cursor:pointer' ;>
                                <?php if($afternoon =='1'){?><input type="checkbox" name="" checked="checked"
                                    disabled="disabled" />
                                    <?php }?>
                            </td>





                            <td class='headinnerpad'
                                onclick=window.location.href='prescription_old?patientid=<?php $_GET['patientid'];?>'
                                style='cursor:pointer' ;>
                                <?php if($evening =='1'){?><input type="checkbox" name="" checked="checked"
                                    disabled="disabled" />
                                <?php }?>
                            </td>

                            <td class='headinnerpad'
                                onclick=window.location.href='prescription_old?patientid=<?php $_GET['patientid'];?>'
                                style='cursor:pointer' ;>
                                <?php echo $days;?>
                            </td>










                        </tr>




                        <?php

								

  

  

 

 }} ?>



                    </table>
                    <br />



                    <strong>Payments</strong>


                    <table width="100%" cellpadding="0" cellspacing="0" border="0" align="center"
                        style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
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

		 $sql=mysqli_query($dbcnx, "select paymentid,patientid,treatmentname,appointmentdate,doctorname,paid,balance,paymentdate,clinicname from payments where patientid = '$patientid' and clinicname='$clinicname' order by paymentid desc") or die("select error".mysqli_error());

		 

		  

    $check=mysqli_num_rows($sql);

  if($check==0)

						{

					

		              

		                 }else{	

while($fet2 = mysqli_fetch_array($sql, MYSQLI_ASSOC))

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

echo "<tr class='headinnertr'>

                                            

																					   

										   <td class='headinnerpad' onclick=window.location.href='prescription_old?patientid=$patientid' style='cursor:pointer';>$treatmentname</td>

										     <td class='headinnerpad' onclick=window.location.href='prescription_old?patientid=$patientid' style='cursor:pointer';>$paymentdate</td>

										    <td class='headinnerpad' onclick=window.location.href='prescription_old?patientid=$patientid' style='cursor:pointer';>$doctorname</td>

										     <td class='headinnerpad' onclick=window.location.href='prescription_old?patientid=$patientid' style='cursor:pointer';>$paid</td>

											 <td class='headinnerpad' onclick=window.location.href='prescription_old?patientid=$patientid' style='cursor:pointer';>$balance</td>

											

														 	

										

								</tr>";

 

 }} ?>





                    </table><br />






                    <center>

                        </form>



            </td>

        </tr>



        <tr>



            <td class="rightbotlarge">&nbsp;</td>

        </tr>



    </table>



</div>