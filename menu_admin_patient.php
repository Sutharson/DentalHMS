<div id="htwoone"  style="width:100%; border-bottom:1px solid #BCBCBC; height:32px;">
<div class="hetwo1 " style="width:1003px; margin:0 auto; border:0px solid #2C2C2C;">
<div class="submenu" style="padding-left:20px;">
<ul class="submenu" style="float:left">

	<?php
		@session_start();
		error_reporting(1);
		$id = $_SESSION['patientid'];
	?>	

	<li id="findings"><a class="submenufont" href="patient_clinical?id=<?php echo $_SESSION['patientid']; ?>">Clinical Findings</a></li>
	<li id="xray"><a class="submenufont" href="patient_xray_photos?id=<?php echo $_SESSION['patientid']; ?>">X-ray/Photos</a></li>
    <li id="treatmentplan"><a class="submenufont" href="treatment_plan?id=<?php echo $_SESSION['patientid']; ?>">Rx Plan</a></li>
	<li id="estimate"><a class="submenufont" href="estimate?id=<?php echo $_SESSION['patientid']; ?>">Estimate</a></li>
    <li id="treatmentdone"><a class="submenufont" href="treatmentdone?id=<?php echo $_SESSION['patientid']; ?>">Rx Done</a></li>
	
	
		
	<li id="prescription"><a class="submenufont" href="prescription?id=<?php echo $_SESSION['patientid']; ?>">Prescription</a></li>
	<li id="appointments"><a class="submenufont" href="fixappointments?id=<?php echo $_SESSION['patientid']; ?>">Appointments</a></li>
	
    <li id="lab"><a class="submenufont" href="patient_laborders?id=<?php echo $_SESSION['patientid']; ?>">Lab</a></li>
	<li id="payment"><a class="submenufont" href="payments?id=<?php echo $_SESSION['patientid']; ?>">Payment</a></li>
    <li id="bill"><a class="submenufont" href="patient_bill?id=<?php echo $_SESSION['patientid']; ?>">Bill</a></li>
	<!--<li id="bill"><a class="submenufont" href="feed?id=<?php echo $_SESSION['patientid']; ?>">Feedback</a></li>-->
	
	<!--<li id="flwup"><a class="submenufont" href="followup?id=<?php echo $_SESSION['patientid']; ?>">Follow Up</a></li>-->
	
	
	<li id="review"><a class="submenufont" href="https://www.google.co.in/search?q=chennai+dental+centre+-+medavakkam&oq=chennai+dental+centre+-+broadway&gs_l=serp.3..0i71k1l8.0.0.0.42398.0.0.0.0.0.0.0.0..0.0....0...1c..64.serp..0.0.0.TKP6CcK0faE#lrd=0x3a526f506a9a0e9d:0x6d230d678bf1071,3," target="_blank">Review</a></li>
  
    </ul>
	
</div>

</div>

</div>
