<?php 
session_start();
include 'header.php'; 
include 'config.php';
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
$username=$_SESSION['username'];
$date = date("d-m-Y");
if(isset($_POST ['submit']))
{
$file = $_FILES ['file'];
$name1 = $file ['name'];
$type = $file ['type'];
$size = $file ['size'];
$tmppath = $file ['tmp_name']; 
if($name1!="")
{
if(move_uploaded_file($tmppath, 'images/uploaded/import/'.$name1))//image is a folder in which you will save image
{
$query="insert into import_data set file='$name1' , admin_name = '$username', date = '$date', clinicname = '$clinicname',status='Inactive'";
mysqli_query ($dbcnx,$query) or die ('could not updated:'.mysqli_error());
$msg = "<font color='#009900'>Your data uploaded successfully !!</font>";
}
}
}
?>
<script type="text/javascript" src="fancybox/jquery.fancybox-1.3.4.pack.js"></script>
	<link rel="stylesheet" type="text/css" href="fancybox/jquery.fancybox-1.3.4.css" media="screen" />
    <script type="text/javascript">
		$(document).ready(function() {
			/*
			*   Examples - images
			*/

			   $('#Settings').addClass('active');

			$("a.example2").fancybox({
				'overlayShow'	: false,
				'transitionIn'	: 'elastic',
				'transitionOut'	: 'elastic'
			});

			
		});
	</script>
<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="clinicmanagement" style="text-decoration:none;color:#000">Clinicmanagement</a> >> Import Data</div><div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
       <div class="inner_title" ><div style="float:left; width:50%">Upload Your File</div></div>

    <form name="cms" id="cms" action="#" method="post" onsubmit="return validate()" enctype="multipart/form-data">
<input type="hidden" name="action" value="Register"/> 
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
	  <tr>
	  <td align="center"><strong>Format for upload the Excel files in to Database</strong></td>
	  <td></td>
	  </tr>
	  <tr>
	  <td align="center"><strong>Clinical Finding Information</strong></br>
            <a class="example2" href="images/sample/clinicalfinding.PNG"><img src="images/sample/clinicalfinding.PNG" width="500" height="20" /></a></td>
			
            
          </tr>
		  <tr>
		  <td align="center"><strong>Patient Home</strong></br>
		  <a class="example2" href="images/sample/patient_home.PNG"><img src="images/sample/patient_home.PNG" width="500" height="20" /></a></td>
		  </tr>
		  <tr>
		  <td align="center"><strong>Patient Lab order</strong><br />
		  <a class="example2" href="images/sample/patient_laborder.PNG"><img width="500" height="20" src="images/sample/patient_laborder.PNG" /></a></td>
	  </tr>
	  <tr>
	  <td align="center"><strong>Patient registeration</strong><br />
	  <a class="example2" href="images/sample/patient_registeration.PNG"><img width="500"  height="20" src="images/sample/patient_registeration.PNG" /></a></td>
	  </tr>
	  <tr>
	  <td align="center"><strong>Patient appointment Information</strong><br />
	  <a class="example2" href="images/sample/patientappointment.PNG"><img src="images/sample/patientappointment.PNG" width="500" height="20"/></a></td>
	  </tr>
	  <tr>
	  <td align="center"><strong>Prescription</strong><br />
	  <a class="example2" href="images/sample/prescription.PNG"><img width="500" height="20" src="images/sample/prescription.PNG" /></a></td>
	  </tr>
	  <tr>
	  <td align="center"><strong>Treatment Done</strong><br />
	  <a class="example2" href="images/sample/treatmentdone.PNG"><img width="500"  height="20" src="images/sample/treatmentdone.PNG" /></a></td>
	  </tr>
	  <tr>
	  <td align="center"><strong>Treatment Plan</strong><br />
	  <a class="example2" href="images/sample/treatmentplan.PNG"><img width="500"  height="20" src="images/sample/treatmentplan.PNG" /></a></td>
	  </tr>
	   <tr>
	  <td align="center"><strong>Upload File</strong><br />
	 <input type="file" name="file" /><input type="submit" name="submit" value="Upload" /></td>
	  </tr>
           
        </table>
   </form><center><?php if($msg!='') echo $msg; ?></center>
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>



<? include("footer.php");?>



