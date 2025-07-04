<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
$clinicname=$_SESSION['clinicname'];
 include 'header.php'; 
/*ini_set('display_errors',1);
error_reporting(E_ALL);*/
error_reporting(1);
global $exqquery,$exqquery1;
if(isset($_POST['action'])=="Submit")
{
$date=$_POST['date'];
$branchname=$_POST['branchname'];
$empname=$_POST['empname'];
$emptype=$_POST['emptype'];
$intime=$_POST['intime'];
$outtime=$_POST['outtime'];
$total=$_POST['total'];
$hours=$_POST['hours'];
$minutes=$_POST['minutes'];
$totalhours=$_POST['totalhours'];
$status=$_POST['status'];
date_default_timezone_set('Asia/Calcutta');
$x=date('d-m-Y');
$diff=$intime-$outtime;
//echo $diff;
$sqle=mysqli_query($dbcnx, "select empname,branchname,date from attendance where empname='$empname' and branchname='$branchname' and date='$x'") or die("select error".mysqli_error($dbcnx));
$rese=mysqli_num_rows($sqle);
if($rese>0)
{
}
else
{
$ins="insert into attendance set
date='$x',
branchname='$clinicname',
empname='$empname',
emptype='$emptype',
intime='$intime',
outtime='$outtime',
totalhours='$totalhours',
status='Active'
";
$exqquery=mysqli_query($dbcnx, $ins) or die("insert error".mysqli_error());
}
if($exqquery)
{
$emsg="<font color='#009966'>Record Successfully Saved</font>";
}
}
?>


 <?php include("menu.php");?> 
 
 <script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
	 <script type="text/javascript">
$().ready(function() {
	
	$("#empname").autocomplete("autoemployee", {
		width:240,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#empname").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
$().ready(function() {
	
	$("#time").autocomplete("autotime", {
		width: 60,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#time").result(function(event, data, formatted) {
		$("#course_val4").val(data[1]);
	});
});
$().ready(function() {
	
	$("#time1").autocomplete("autotime", {
		width: 60,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#time1").result(function(event, data, formatted) {
		$("#course_val4").val(data[1]);
	});
});
</script>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >><a href="clinicmanagement" style="text-decoration:none">Clinic Management</a>>>Attendance Sheet </div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>  

<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>

   <td align="left" valign="top" class="rightmidlarge">
   
       <div class="inner_title" ><div style="float:left; width:35%">Attendance Sheet</div><div  style="float:left; width:65%">
  
  
       </div></div>
   
   
   
   
  <form  name="" action="" method="post">
<input type="hidden" name="action" value="Submit">

		

   
  
  <table width="100%" border="0" cellpadding="0" cellspacing="5" >
 
 <!-- <tr>&nbsp;&nbsp;<strong>ECR</strong><?php $clinicname=$_SESSION['clinicname']; if($clinicname=='cdc-ecr'){?><input type="radio" name="branchname" id="branchname" value="ECR" checked="checked" disabled="disabled"><?php }?>&nbsp;&nbsp;<strong>OMR</strong><?php  $clinicname=$_SESSION['clinicname']; if($clinicname=='cdc-omr'){?><input type="radio" name="branchname" value="OMR" disabled="disabled"><?php }?>&nbsp;&nbsp;<strong>ADYAR</strong><?php  $clinicname=$_SESSION['clinicname']; if($clinicname=='cdc-ady'){?><input type="radio" name="branchname" value="ADYAR" disabled="disabled"><?php }?>&nbsp;&nbsp;<strong>CHROMEPET</strong><?php $clinicname=$_SESSION['clinicname']; if($clinicname=='cdc-chr'){?><input type="radio" name="branchname" value="CHROMEPET" disabled="disabled"><?php }?>&nbsp;&nbsp;<strong>TRIPLICANE</strong><?php $clinicname=$_SESSION['clinicname']; if($clinicname=='cdc-tri'){?><input type="radio" name="branchname" value="TRIPLICANE" disabled="disabled"><?php }?><td></td>
  </tr>-->
 <tr><td>&nbsp;&nbsp;</td><td></td></tr>
  
  <tr>
  
    <td><strong>Employee Name </strong>
     <input type="text" name="empname" id="empname"  value="" style="font-weight:bold;" />      &nbsp;&nbsp;<strong>Employee Type
      
      
  </strong>
      <select name="emptype" value="" style="width:120px;font-weight:bold;"><option value="Doctor">Doctor</option><option value="Attender">Attender</option><option value="Sweeper">Sweeper</option><option value="Receptionist">Receptionist</option></select>
  &nbsp;&nbsp;<strong>In time
    
    
  </strong><input type="text" name="intime" style="width:50px;"  id="time" />&nbsp;
  <strong>Out Time</strong>
  <input type="text" name="outtime" id="time1" style="width:50px;"  /></td></tr>
  <tr><td></td></tr>
  
    
  
  <tr><td height="40"></td>
  <td></td></tr><br><br>
  <tr><td align="center"><input type="Submit" name="Submit"  value="Submit"  style="width:150px;height:50px;"/></td>
</table>
<br /><br />
</form>


<center> <?  global $emsg; if($emsg!='') echo $emsg; ?></center> 
</form>

   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
<? include("footer.php");?>

