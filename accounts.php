<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
$clinicname=$_SESSION['clinicname']; 
include 'config.php';
include("header.php");
$starting=$_REQUEST['startingdate'];
$startingdate = date('d-m-y',strtotime($starting));
$payment=$_REQUEST['paymentdate'];
$paymentdate = date('d-m-y',strtotime($payment));
$patname = $_REQUEST['patname'];

if(($starting!='') && ($payment!='') && ($patname!=''))
{
$query1 ="select * from payments where clinicname='$clinicname' and patientname like '%$paname%' and appointmentdate between '$startingdate' and '$paymentdate' ";
}
elseif(($starting!='') && ($payment!=''))
{
	$query1 ="select * from payments where  clinicname='$clinicname' and  appointmentdate between '$startingdate' and '$paymentdate'";
}
elseif(($patname!='') && ($payment!=''))
{
	$query1 ="select * from payments where clinicname='$clinicname' and patientname like '%$patname%' and appointmentdate='$paymentdate'";
}
elseif(($patname!=''))
{
	$query1 ="select * from payments where clinicname='$clinicname' and  patientname like '%$patname%'";
}
elseif(($payment!=''))
{
	$query1 ="select * from payments where clinicname='$clinicname' and appointmentdate  between '$paymentdate' and '$paymentdate' ";
}
else
{
	$query1 ="select * from payments where clinicname='$clinicname'";
}

?>

<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<script type="text/javascript">
$().ready(function() {
	  $('#Settings').addClass('active');
	$("#mobileno").autocomplete("automobileno", {
		width:230,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#mobileno").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
$().ready(function() {
	
	$("#patname").autocomplete("autopatientname", {
		width:238,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#patname").result(function(event, data, formatted) {
		$("#course_val1").val(data[1]);
	});
});

</script>
<?php include('menu.php');?>

<div id="centercontent">

<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="reports" style="text-decoration:none;color:#000">Reports</a> >> Accounts</div><div class="gobackbutton"></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
	
   <td align="left" valign="top" class="rightmidlarge">
      
<form name="niw" action="#" method="POST" onmouseover="numinwrd() ">

<div class="searchbg"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="10%" align="left" valign="top"><div class="searchbgsmall">
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td class="bord-txt">Search By  </td>
          <td><img src="images/search.png" width="18" height="18" /></td>
          </tr>
      </table>
      </div></td>
    <td width="72%">&nbsp;</td>
    <td width="9%">&nbsp;</td>
    <td width="9%">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="4">
	
	<table width="100%" border="0" align="center">
 
  <tr>
    <td width="32%" height="40" align="right"><input type="text_box" class="tcal" value="" name="startingdate" placeholder="From Date" /></td>
    <td width="2%">&nbsp;</td>
	<td width="11%"><input type="text_box" class="tcal" name="enddate" value="" placeholder="End Date" /></td>
	<td width="4%"> <input type="hidden" name="course_val1" id="course_val1" /></td>
   <!-- <td width="25%"><input type="text" name="patname"  id="patname" value="" placeholder="Paient Name"/></td>-->
    <td width="26%"><input type="submit" value="Search" name="search" /></td>
  </tr>
</table></td>
    </tr>
  
</table>
</div>
<?php
$sdate = $_REQUEST['startingdate'];
	$sdate = str_replace('/', '-', $sdate);
    $sdate = date('Y-m-d', strtotime($sdate));
	$edate = $_REQUEST['enddate'];
	$edate = str_replace('/', '-', $edate);
    $edate = date('Y-m-d', strtotime($edate));
?>

  <br />
  <table><tr  class="">
  <td width="1232" height="53"  class="">&nbsp;<div align="right"><a href="accountsprint?startingdate=<?php echo $sdate; ?>&enddate=<?php echo $edate ; ?>" style="text-decoration:none"><img src="images/printButton.gif"/></a>
 </div></td>
  <td width="65"  class="">&nbsp; <div align="left"><a  href="csms"><input type="button" value="mess"  /></a>
  </div></td></tr></table>
 

 <table border="1"><tr  class="headtr">
  <td width="229"  class="heading1">&nbsp;<b>Date</b></td>
  <td width="34"  class="heading1">&nbsp;<b>New</b></td>
   <td width="38" class="heading1">&nbsp;<b>Old</b></td>
    <td width="38" class="heading1">&nbsp;<b>C</b></td>
    <td width="39" class="heading1">&nbsp;<b>O</b></td>
    <td width="79" class="heading1">&nbsp;<b>I</b></td>
	<td width="62"  class="heading1">&nbsp;<b>S</b></td>
    <td width="96"  class="heading1">&nbsp;<b>F</b></td>
    <td width="37"  class="heading1">&nbsp;<b>R</b></td>
    <td width="123"  class="heading1">&nbsp;
     <b>P</b>
    </td>
    <td width="73"  class="heading1">&nbsp;<b>Imp</b></td>
    <td width="53"  class="heading1">&nbsp;<b>Or</b></td>
    <td width="58"  class="heading1">&nbsp;<b>Es</b></td>
    <td width="88"  class="heading1">&nbsp;<b>FS</b></td>
     <td width="61"  class="heading1">&nbsp;<b>Card </b></td>
      <td width="65"  class="heading1">&nbsp;<b>Cash </b></td>
	   <td width="65"  class="heading1">&nbsp;<b>Cheque</b></td>
	   <td width="65"  class="heading1">&nbsp;<b>Religare </b></td>
    <td width="74"  class="heading1">&nbsp;<b>Total </b></td>
    
    </tr>
    <?php
    include 'config.php'; 
	$sdate = $_REQUEST['startingdate'];
	$sdate = str_replace('/', '-', $sdate);
    $sdate = date('Y-m-d', strtotime($sdate));
	$edate = $_REQUEST['enddate'];
	$edate = str_replace('/', '-', $edate);
    $edate = date('Y-m-d', strtotime($edate));
	//echo $edate;
	//echo $sdate;
	if( $edate == '') 
	{
	$rpt = mysqli_query($dbcnx, "SELECT DISTINCT paymentdate FROM payments order by paymentdate asc");
	//echo "SELECT DISTINCT createddate FROM patient_registeration where createddate between $sdate and $edate order by createddate desc";
	}
	else
	{
	$rpt = mysqli_query($dbcnx, "SELECT DISTINCT paymentdate FROM payments where paymentdate between '$sdate' and '$edate' order by paymentdate desc");
	//echo "SELECT DISTINCT createddate FROM patient_registeration where createddate between $sdate and $edate order by createddate desc";
	}
	 while($report = mysqli_fetch_array($rpt,MYSQLI_ASSOC))
	 
  {
	  $rep = $report['paymentdate'];
	  //echo $report['createddate'];
	
	?>
    
    <tr  class="">
  <td width="229" >&nbsp; <?php 
if($rep=='1970-01-01'){}else{echo date('d-m-Y',strtotime($rep));}
  ?></td>
  <td width="34"  class="">&nbsp;<?php $new = mysqli_query($dbcnx, "SELECT distinct patientid FROM patient_registeration where createddate = '$rep' order by createddate desc"); $pnew = mysqli_num_rows($new);  if($pnew==''){ echo "0";}else{echo $pnew;} ?></td>
   <td width="38" class="">&nbsp;
   
   <?php $new = mysqli_query($dbcnx, "SELECT distinct patientid FROM patient_registeration where createddate = '$rep'  order by createddate desc");
    $new = mysqli_num_rows($new);  
	//echo $pnew;
	$new = mysqli_query($dbcnx, "SELECT distinct patientid FROM payments where paymentdate = '$rep'"); 
	$tot = mysqli_num_rows($new); 
	$old = $tot -  $pnew;
	echo abs($old);
	?>
   
   
   
   </td>
    <td width="38" class="">&nbsp;<?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE  `treatmentname` =  'Consultation' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' "); $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;} ?></td>
    <td width="39" class="">&nbsp;<?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE  `treatmentname` =  'OPG' AND  `paymentdate` =  '$rep' "); $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;} ?></td>
    <td width="79" class="">&nbsp;<?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE  `treatmentname` =  'OPG' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd'"); $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;}?></td>
	<td width="62"  class="">&nbsp;<?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE  `treatmentname` =  'Scaling' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd'"); $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;} ?></td>
    <td width="96"  class="">&nbsp;<?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE  `treatmentname` =  'Filling' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd'"); $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;} ?></td>
    <td width="37"  class="">&nbsp;<?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE  `treatmentname` =  'RCT' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd'"); $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;} ?></td>
    <td width="123"  class="">&nbsp;<?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE  `treatmentname` =  'Prosthesis' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd'"); $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;} ?></td>
    
    <td width="73"  class="">&nbsp;<?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE  `treatmentname` =  'Esthetic' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd'"); $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;}?></td>
    <td width="53"  class="">&nbsp;<?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE  `treatmentname` =  'Ortho' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd'"); $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;} ?></td>
    <td width="58"  class="">&nbsp;<?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE  `treatmentname` =  'Esthetic' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd'"); $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;} ?></td>
    <td width="88"  class="">&nbsp;<?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE  `treatmentname` =  'Flap Surgery' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd'"); $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;} ?></td>
    
    <td width="61"  class="">&nbsp;<?php 
	
	$ccons = mysqli_query($dbcnx, "select * from payments where  paymentmode='Card' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");    
	
	$check=mysqli_num_rows($ccons);
	 if($check==0)
	{
	echo "<font color='#CC3300'>-Nil-</font>";
	}else
	{	
    $cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentmode='Card' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");
	$pcons = mysqli_fetch_assoc($cons); 
	echo $pcons ['addtion'];
	
	}?></td>
    <td width="65"  class="">&nbsp;<?php
	$ccons = mysqli_query($dbcnx, "select * from payments where  paymentmode='Cash' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");    
	
	$check=mysqli_num_rows($ccons);
	 if($check==0)
	{
	echo "<font color='#CC3300'>-Nil-</font>";
	}else
	{	
	
	  $cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentmode='Cash' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");
	$pcons = mysqli_fetch_assoc($cons); 
	echo $pcons ['addtion']; }
	
	?></td>
	
	<td width="65"  class="">&nbsp;<?php
	$ccons = mysqli_query($dbcnx, "select * from payments where  paymentmode='Cheque' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");    
	
	$check=mysqli_num_rows($ccons);
	 if($check==0)
	{
	echo "<font color='#CC3300'>-Nil-</font>";
	}else
	{	
	
	  $cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentmode='Cheque' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");
	$pcons = mysqli_fetch_assoc($cons); 
	echo $pcons ['addtion']; }
	
	?></td>
	
	 <td width="65"  class="">&nbsp;<?
	$ccons = mysqli_query($dbcnx, "select * from payments where  paymentmode='Religare' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");    
	
	$check=mysqli_num_rows($ccons);
	 if($check==0)
	{
	echo "<font color='#CC3300'>-Nil-</font>";
	}else
	{	
	
	  $cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentmode='Religare' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");
	$pcons = mysqli_fetch_assoc($cons); 
	echo $pcons ['addtion']; }
	
	?></td>
    <td width="74" align="right"  class="">&nbsp;<?php  
	
	$ccons = mysqli_query($dbcnx, "select * from payments where clinicname='$clinicname' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");    
	
	$check=mysqli_num_rows($ccons);

  if($check==0)
	{
	echo "<font color='#CC3300'>-Nil-</font>";
	}else
	{	
	$cons = mysqli_query($dbcnx,"select sum(paid) as addtion from payments where clinicname='$clinicname' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");
	$pcons = mysqli_fetch_assoc($cons); 
	echo $pcons ['addtion'];
	}}
	 ?></td>
    
    </tr> 
    <tr  >
  <td width="229"  class="heading1">&nbsp;</td>
  <td width="34"  class="heading1">&nbsp;<b><?php $new = mysqli_query($dbcnx, " SELECT distinct patientid FROM patient_registeration where `createddate` between '$sdate' and '$edate' ");  $pnew = mysqli_num_rows($new);  if($pnew==''){echo "0";}else{echo "<div style='margin-left:-50px;'><b>Total"."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$pnew."</b></div>"; }?></b></td>
   <td width="38" class="heading1">&nbsp;<b><?php $new = mysqli_query($dbcnx, " SELECT distinct patientid FROM patient_registeration where `createddate` between '$sdate' and '$edate' ");  $new = mysqli_num_rows($new);  
	//echo $pnew;
	$new = mysqli_query($dbcnx,"SELECT distinct patientid FROM payments where paymentdate = '$rep'"); 
	$tot = mysqli_num_rows($new); 
	$old = $tot -  $pnew;
	echo abs($old); ?></b></td>
    <td width="38" class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Consultation' AND  clinicname = 'cdc-brd' ");  $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;} ?></b></td>
    <td width="39" class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'OPG' AND  clinicname = 'cdc-brd' ");  $pcons = mysqli_num_rows($cons);   if($pcons==''){echo "0";}else{echo $pcons;}  ?></b></td>
    <td width="79" class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'OPG' AND  clinicname = 'cdc-brd' ");  $pcons = mysqli_num_rows($cons);   if($pcons==''){echo "0";}else{echo $pcons;}  ?></b></td>
	  <td width="62"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Scaling' AND  clinicname = 'cdc-brd' ");  $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;} ?></b></td>
    <td width="96"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Filling' AND  clinicname = 'cdc-brd' ");  $pcons = mysqli_num_rows($cons);   if($pcons==''){echo "0";}else{echo $pcons;}  ?></b></td>
    <td width="37"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'RCT' AND  clinicname = 'cdc-brd' ");  $pcons = mysqli_num_rows($cons);   if($pcons==''){echo "0";}else{echo $pcons;}  ?></b></td>
    <td width="123"  class="heading1">&nbsp;
     <b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Prosthesis' AND  clinicname = 'cdc-brd' ");  $pcons = mysqli_num_rows($cons);   if($pcons==''){echo "0";}else{echo $pcons;}  ?></b>
      </td>
    <td width="73"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Esthetic' AND  clinicname = 'cdc-brd' ");  $pcons = mysqli_num_rows($cons);   if($pcons==''){echo "0";}else{echo $pcons;}  ?></b></td>
    <td width="53"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Ortho' AND  clinicname = 'cdc-brd' ");  $pcons = mysqli_num_rows($cons);   if($pcons==''){echo "0";}else{echo $pcons;}  ?></b></td>
    <td width="58"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Esthetic' AND  clinicname = 'cdc-brd' ");  $pcons = mysqli_num_rows($cons);   if($pcons==''){echo "0";}else{echo $pcons;}  ?></b></td>
    <td width="88"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Flap Surgery' AND  clinicname = 'cdc-brd' ");  $pcons = mysqli_num_rows($cons);   if($pcons==''){echo "0";}else{echo $pcons;}  ?></b></td>
     <td width="61" align="left"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate between '$sdate' and '$edate' and paymentmode='Card' AND  clinicname = 'cdc-brd' ");
	$pcons = mysqli_fetch_assoc($cons); 
	if($pcons['addtion']==''){echo "0";}else{echo $pcons ['addtion'];} ?>  </b></td>
      <td width="65" align="left"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate between '$sdate' and '$edate' and paymentmode='Cash' AND  clinicname = 'cdc-brd' ");
	$pcons = mysqli_fetch_assoc($cons); 
	if($pcons['addtion']==''){echo"0";}else{echo $pcons ['addtion'];}  ?>  </b></td>
	
	 <td width="65" align="left"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate between '$sdate' and '$edate' and paymentmode='Cheque' AND  clinicname = 'cdc-brd' ");
	$pcons = mysqli_fetch_assoc($cons); 
	if($pcons['addtion']==''){echo"0";}else{echo $pcons ['addtion'];}  ?>  </b></td>
	
	
	<td width="65" align="left"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate between '$sdate' and '$edate' and paymentmode='Religare' AND  clinicname = 'cdc-brd' ");
	$pcons = mysqli_fetch_assoc($cons); 
	if($pcons['addtion']==''){echo"0";}else{echo $pcons ['addtion'];}  ?>  </b></td>
	
    <td width="74" align="right"  class="heading1">&nbsp;<b><?php $cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate between '$sdate' and '$edate'  AND  clinicname = 'cdc-brd' ");
	$pcons = mysqli_fetch_assoc($cons); 
	if($pcons['addtion']==''){echo "0";}else{echo $pcons ['addtion'];}  ?> </b></td>
    
    </tr>
    </table>
 <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
 
  <tr class="headtr">
  
 
    </tr>
 
 <?php  ?>
 <tr height="30" align="right">
   			 <td colspan="10">
             Total Collection Amount:<input type="text" name="num" id="num" maxlength=9 readonly="readonly"  align="right"  onmouseover="isNumeric()" value= "<?php
			 $cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where paymentdate between '$sdate' and '$edate' AND clinicname = 'cdc-brd' ");
	$pcons = mysqli_fetch_assoc($cons); 
	if($pcons['addtion']==''){echo "0";}else{echo $pcons ['addtion'];} 
			 
			  ?>">
		 <div id="number"></div></td></tr>
	</table>
    
		<table width='100%' border='0'   align='center' cellpadding='0' cellspacing='0'  style='border-left:1px solid #dddddd;border-right:1px solid #dddddd'> 
	
</table>
<center> </center> 
</form>

   </td>
   </tr>

  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
</form>
<script type="text/javascript">

var nume=document.getElementById('num').value;

   function isNumeric()
  {
	
      var elem=document.niw.num.value;
     if(elem!="") 
      {
        var numericExpression = /^[0-9]+$/;
	       if(elem.match(numericExpression))
          {
		      return true;
        	}
         else
         {
		    alert("Please Enter Only Number ");
		  document.niw.num.value="";
	 	   return false;
	     }
    }
}
function numinwrd()
  {
     var numbr=document.getElementById('num').value;
     var str=new String(numbr)   
     var splt=str.split("");
     var rev=splt.reverse();
     var once=['Zero', ' One', 'Two', 'Three', 'Four',  'Five', 'Six', 'Seven', 'Eight', 'Nine'];
     var twos=['Ten', ' Eleven', ' Twelve', ' Thirteen', ' Fourteen', ' Fifteen', ' Sixteen', ' Seventeen', ' Eighteen', ' Nineteen'];
     var tens=[ '', 'Ten', ' Twenty', ' Thirty', ' Forty', ' Fifty', ' Sixty', ' Seventy', ' Eighty', ' Ninety' ];
     numlen=rev.length;
     var word=new Array();
     
      var j=0;   
     for(i=0;i<numlen;i++)
       {
          switch(i)
           {
            case 0:
                  if((rev[i]==0) || (rev[i+1]==1))
                   {
                      word[j]='';                    
                   }
                   else
                   {
                     word[j]=once[rev[i]];
                    }
                   word[j]=word[j] ;
                   
                   break;
            case 1:
                abovetens();  
                   break;
              case 2:
                if(rev[i]==0)
                {
                  word[j]='';
                } 
               else if((rev[i-1]==0) || (rev[i-2]==0) )
                {
                   word[j]=once[rev[i]]+"Hundred ";                
                }
                else 
                {
                    word[j]=once[rev[i]]+"Hundred and";
                } 
               break;
             case 3:
                    if(rev[i]==0 || rev[i+1]==1)
                   {
                      word[j]='';                    
                   } 
                   else
                   {
                     word[j]=once[rev[i]];
                   }
                if((rev[i+1]!=0) || (rev[i] > 0))
                {
	                 word[j]= word[j]+" Thousand";
	              }
                  break;  
             case 4:
                  abovetens(); 
                    break;  
           
              case 5:
                   if((rev[i]==0) || (rev[i+1]==1))
                   {
                      word[j]='';                    
                   } 
                   else
                   {
                     word[j]=once[rev[i]];
                   }
                word[j]=word[j]+"Lakhs";
                  break;  
          
           case 6:
                  abovetens(); 
                    break;
         
          case 7:
                   if((rev[i]==0) || (rev[i+1]==1))
                   {
                      word[j]='';                    
                   } 
                   else
                   {
                     word[j]=once[rev[i]];
                   }
              word[j]= word[j]+"Crore";
                    break;  
          
           case 8:
                  abovetens(); 
                    break;    
                 default:
	               break;
              }
       
          j++;  
       
       }   
  
 function abovetens()
{
     if(rev[i]==0)
        {
            word[j]='';
        } 
    else if(rev[i]==1)
        {
           word[j]=twos[rev[i-1]];
        }
       else
         {
             word[j]=tens[rev[i]];
         }
}

word.reverse();
var finalw='';
for(i=0;i<numlen;i++)
{

  finalw= finalw+word[i];

}
document.getElementById('number').innerHTML=finalw;
}
function ctck()
{
     var sds = document.getElementById("dum");
     if(sds == null){
        alert("You are using a free package.\n You are not allowed to remove the tag.\n");
     }
     var sdss = document.getElementById("dumdiv");
     if(sdss == null){
         alert("You are using a free package.\n You are not allowed to remove the tag.\n");
     }
}
document.onload ="ctck()";

</script>  


<?php include('footer.php');?>
 