<? 
session_start();
$patientid=$_SESSION['patientid'];
include('config.php');
include("header.php");
error_reporting(0);
?>
<link rel="stylesheet" href="css/styles2.css">
<div id="modal2">
	
	<div id="content2">
	<p><? include 'welcomemessage.php' ?></p>
        

		<a href="#" class="msb close">Continue</a>
        <a href="logout.php" class="msb2 close">Cancel</a>
        <img style="position:absolute; margin:-150px 0px 0px -120px" src="images/Untitled-3.png" height="50" width="150" />
	</div>
</div>
	<script type="text/javascript">
	$(document).ready(function(){
  if (readCookie("hasVisitedBefore") == null){
    
		$(document).ready(function() {
			$('#button2').ready(function(e) { // Button which will activate our modal
			   	$('#modal2').reveal({ // The item which will be opened with reveal
				  	animation: 'fade',                   // fade, fadeAndPop, none
					animationspeed: 600,                       // how fast animtions are
					closeonbackgroundclick: false,              // if you click background will modal close?
					dismissmodalclass: 'close'    // the class of a button or element that will close an open modal
				});
				
			return true;
			});
		});
		
		}
  createCookie("hasVisitedBefore", "true");
});
	</script>
<div id="centercontent">

<div class="smallmenu" align="center"><h4>&nbsp;</h4>
</div>

		  <div align="right"><a href="patientreportprint?patientid=<? $patientid=$_SESSION['patientid']; $_GET['patientid']=$_SESSION['patientid']; echo $_GET['patientid'];?>" style="text-decoration:none"></a></div>
		
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
  <div align="right"><? $patientid=$_SESSION['patientid'];
   $_GET['patientid']=$_SESSION['patientid']; $patientid=$_GET['patientid']; $sql=mysql_query("select name,pat_name,patientid from patient_profile where patientid='$patientid'") or die("select error".mysql_error());
  $res=mysql_fetch_array($sql);?>

 <img src="../images/uploaded/profile/<?  echo $res['name'];?>" alt="" width="75" height="75"/><br /><strong><? echo $res['pat_name'];?></strong>
  <div class="inner_title" align="left" >Patient Registeration Details &nbsp;&nbsp;<a href="registerationprint" style="text-decoration:none" target="_blank"><img src="images/printer.png" height="18" width="18" /></a>		 
</div>
   <div class="inner_title" align="left" >Home Page &nbsp;&nbsp;<a href="patienthomeprint" style="text-decoration:none" target="_blank"><img src="images/printer.png" height="18" width="18" /></a>	</div>
     <div class="inner_title" align="left" >X-ray Photos &nbsp;&nbsp;<a href="patientxraydetails" style="text-decoration:none" target="_blank"><img src="images/printer.png" height="18" width="18" /></a>	</div>
      
    <div class="inner_title" align="left" >Clinical Findings &nbsp;&nbsp;<a href="patientclinicalprint" style="text-decoration:none" target="_blank"><img src="images/printer.png" height="18" width="18" /></a></div>
	 <div class="inner_title" align="left" >Treatment Plan &nbsp;&nbsp;<a href="treatmentplanprint" style="text-decoration:none" target="_blank"><img src="images/printer.png" height="18" width="18" /></a></div>
	  <div class="inner_title" align="left" >Treatment Done &nbsp;&nbsp;<a href="treatmentdoneprint" style="text-decoration:none" target="_blank"><img src="images/printer.png" height="18" width="18" /></a>	</div>
	   <div class="inner_title" align="left" >Payment Details &nbsp;&nbsp;<a href="paymentprint" style="text-decoration:none" target="_blank"><img src="images/printer.png" height="18" width="18" /></a>	</div>
	    <div class="inner_title" align="left" >Prescription Details &nbsp;&nbsp;<a href="prescriptionprint" style="text-decoration:none" target="_blank"><img src="images/printer.png" height="18" width="18" /></a></div>
		 <div class="inner_title" align="left" >Appointment Details &nbsp;&nbsp;<a href="patientappointmentprint" style="text-decoration:none" target="_blank"><img src="images/printer.png" height="18" width="18" /></a></div>
		  <div class="inner_title" align="left" >Lab Order Details &nbsp;&nbsp;<a href="laborderprint" style="text-decoration:none" target="_blank"><img src="images/printer.png" height="18" width="18" /></a></div>
		 
 
  
        
<center>
</form>
  
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>

</div>

<? include("footer.php");?>










