<? 
session_start();

error_reporting(0);
include('config.php');?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Dms</title>




<!-- Auto Complete Styles and Scripts -->
<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<link rel="stylesheet" href="css/autosugession.css" />
<!-- End Auto Complete Styles and Scripts -->

<link href="css/style2.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="style.css" type="text/css" media="screen" />

<link rel="alternate stylesheet" type="text/css" href="style/dark/style.css" title="styles1" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/red/style.css" title="styles2" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/orange/style.css" title="styles3" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/lightblue/style.css" title="styles4" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/green/style.css" title="styles5" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/brown/style.css" title="styles6" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/demo7/style.css" title="styles7" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/demo8/style.css" title="styles8" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/demo9/style.css" title="styles9" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/demo10/style.css" title="styles10" media="screen" />

<script type='text/javascript' src='script/jquery-1.6.2.min.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/jquery-ui-1.8.12.custom.min.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/jquery.fancybox-1.3.4.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/pirobox_extended.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/common.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/styleswitch.js?ver=3.2.1'></script>
<script type="text/javascript" src="js/displayhide.js"></script>

<script src="js/jquery-ui.js"></script> 	
<link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" src="js/tcal.js"></script>




 
<script src="Scripts/AC_RunActiveContent.js" type="text/javascript"></script>

	<!--Stylesheets-->
	<link rel="stylesheet" href="css/styles.css">

	<!--HTML5 Shiv-->
	<!--[if lt IE 9]>
			<script src="//html5shiv.googlecode.com/svn/trunk/html5.js"></script>
	<![endif]-->
	


	
</head>

<body>

<form action="" method="post">
<div id="modal">
	<div id="heading">
		Are you sure you want to do that?
	</div>

	<div id="content">
		<p><b><font color="#009900">Sign Out</font> to close your application</b>.<br><b><font color="#009900">Backup</font> to download your current clinic information</b>.<br><b><font color="#FF0000">Cancel</font> to  exit from this window</b></p>

		<a href="logout" class="button green close"><img src="images/tick.png">Sign Out</a>
        <a href="#"  onclick="window.open(&quot;excel&quot;); window.open(&quot;excel2&quot;); window.open(&quot;excel3&quot;); window.open(&quot;excel4&quot;); window.open(&quot;excel5&quot;); window.open(&quot;excel6&quot;); window.open(&quot;excel7&quot;); window.open(&quot;excel8&quot;); window.open(&quot;excel9&quot;);  window.open(&quot;excel10&quot;);" class="button green close"><img src="images/tick.png">Backup</a>

		<a href="#" class="button red close"><img src="images/cross.png">Cancel</a>
	</div>
</div>


</form>

	<script src="js/jquery.reveal.js"></script>

	<script type="text/javascript">
		$(document).ready(function() {
			$('#buttonone').click(function(e) { // Button which will activate our modal
			   	$('#modal').reveal({ // The item which will be opened with reveal
				  	animation: 'fade',                   // fade, fadeAndPop, none
					animationspeed: 600,                       // how fast animtions are
					closeonbackgroundclick: true,              // if you click background will modal close?
					dismissmodalclass: 'close'    // the class of a button or element that will close an open modal
				});
			return false;
			});
		});
	</script>
<?
 @session_start();
  $clinicname=$_SESSION['clinicname'];
 //echo $_SESSION['clinicname'];
 
  include("config.php");
  $sql=mysql_query("select theme from bannerinfo where clinicname='$clinicname' and status='Active'") or die("select error".mysql_error());
  $res=mysql_fetch_array($sql);
  $res1=$res['theme'];
  //echo $res1;
  $res2="";
  ?>
<style>
  body
{
	font-family:Arial; background:url(images/uploaded/themes/<? if($res1!=''){ echo $res1;} else { echo $res2;}?>) top repeat !important; 
	font-size:12px;
	margin:0 auto;
}
</style>
<div class="hider"></div>
<div class="demo_wrap">
<p class="demo_text">SKINS</p>
	<ul class="demo_ul">
		<li class="demo_orange"><a href="" rel="styles1" class="styleswitch"></a></li>
		<li class="demo_green"><a href="" rel="styles2" class="styleswitch"></a></li>
		<li class="demo_per"><a href="" rel="styles3" class="styleswitch"></a></li>
		<li class="demo_blue"><a href="" rel="styles4" class="styleswitch"></a></li>
		<li class="demo_dark"><a href="" rel="styles5" class="styleswitch"></a></li>
		<li class="demo_lightgreen"><a href="" rel="styles6" class="styleswitch"></a></li>
        <li class="demo_7"><a href="" rel="styles7" class="styleswitch"></a></li>
		<li class="demo_8"><a href="" rel="styles8" class="styleswitch"></a></li>
		<li class="demo_9"><a href="" rel="styles9" class="styleswitch"></a></li>
		<li class="demo_10"><a href="" rel="styles10" class="styleswitch"></a></li>
		</ul>
</div>

<div id="header">
<div class="shader">
<div class="headerinner"> 
<div>

<div style="float:right; width:50%; padding-right:13px;">

<!--<table width="100%" border="0" cellpadding="0"  cellspacing="0">
            <tr>
              <td width="6%"  class="signoutleft"  align="right" valign="top"><img src="images/menucurve1.png" width="36" height="27" /></td>
              <td width="60%" class="signout" align="center" valign="top"  style=" font-size:12px; padding-top:2px;"><span>Hi</span>&nbsp;<? $username=$_SESSION['username']; if($username!=''){ echo $username;} ?><span style="font-size:11px;" >&nbsp;</span>&nbsp; <? include("config.php");  $sql=mysql_query("select max(logid) as logid from logreport where username='$username' and logoutdate!='' order by logid desc") or die("select error".mysql_error());
 $res=mysql_fetch_array($sql); $res1=$res['logid']; $sql1=mysql_query("select logoutdate from logreport where logid='$res1'") or die("select error".mysql_error()); $res2=mysql_fetch_array($sql1); $res4=mysql_num_rows($sql1);   if($res4!=''){echo  "|"."Last Login"."&nbsp;&nbsp;".$res3= date("d-m-Y h:i:s a", strtotime($res2['logoutdate']));} else
 {}?></td>
  
<? $ww=mysql_query("select * from logreport order by `logid`");

echo $ww['logindate'];
?>
              <td width="3%" align="right" valign="top"><img src="images/menucurve2.png" width="30" height="27" /><? echo $ww['logindate'];?></td>
              <td width="28%"  align="left" valign="top"><a href="index" > <img src="images/authen.png" name="buttonone" width="130" height="27" id="buttonone" /></a></td>
          </tr>
        </table>--></div>
        
		<div style="padding-top:0px;
    float:left;height:50px; width:58%;">
    <h2 class="logohead">
	<? 
    $clinicname=$_SESSION['clinicname'];  echo $clinicname;?></h2></div>
    
     <? $rcalc=mysql_query("select calc,word,mail1,sms,username,clinicname from pagesettings where username='$username' and clinicname='$clinicname'") or die("select error".mysql_error());
   $rescalc=mysql_fetch_array($rcalc);
   $resultcalc=$rescalc['calc'];
   $resultword=$rescalc['word'];
   $resultmail=$rescalc['mail1'];
   $resultsms=$rescalc['sms'];?>
   
    <div style="float:right; padding-top:24px; width:240px; border:0px solid  #141414">
     <? if($resultcalc=='active'){?>  <div style="float:left;width:25px;">
    <a href="calc" style="text-decoration:none">
    <img src="images/icon/1361623047_CALCULATOR.png" width="22" height="22" title="Calculator"/></a>
    </div>
  <div style="float:left;padding-top:3px;width:35px">
<a href="calc" style="color:#000;font-size:11px;">Calc</a>
</div><? }?>
	     
	
  <? if($resultword=='active'){?> <div style="float:left;width:23px;">
    <a href="word" style="text-decoration:none">
    <img src="images/icon/Office-Word-icon.png" width="20" height="20" title="Microsoft Word"/></a></div>
    <div style="float:left;padding-top:3px;width:37px">
	<a href="word" style="color:#000;font-size:11px;">Word</a>
	</div><? }?>

    
	
  <? if($resultmail=='active'){?>
  <div style="float:left;width:24px;">
	<a style="text-decoration:none;font-size:11px;" href="mail">
	<img width="22" height="22" title="email" src="images/mail.png">
	</a>
	</div>
	<div style="float:left;padding-top:3px;width:30px">
	<a href="mail" style="color:#000;font-size:11px;">Mail</a>
	</div><? }?>
	
	
  <? if($resultsms=='active'){?><div style="float:left;width:22px;">
	<a style="text-decoration:none;font-size:11px;" href="sms">
	<img width="22" height="22" title="message" src="images/msg.png">
	</a>
	</div>
	<div style="float:left;padding-top:3px;width:40px">
	<a href="sms" style="color:#000; font-size:10px;">SMS</a>
	</div><? }?>
	
	</div>

</div></div>
</div>
<!--jQuery-->

<?
//include("header.php");
 $patientid=$_POST['patientid'];

 $sql=mysql_query("select * from patient_profile where patientid='$patientid'") or die("select error".mysql_error());
 $clinicname = $sql['clinicname'];
  $patientid=$_POST['patientid'];
   //echo $patientid;
?>

<div id="centercontent">

<div class="smallmenu"><a href="main"></a><a href="totalpatientreport"></div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
		  <div align="right"><a href="patientreportprint?patientid=<? echo $_POST['patientid'];?>" style="text-decoration:none" target="_blank"><img src="images/printer.png" height="18" width="18" /></a></div>

<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
  <div align="right"><? $patientid=$_POST['patientid']; $sql=mysql_query("select * from patient_profile where patientid='$patientid'") or die("select error".mysql_error());
  $res=mysql_fetch_array($sql);?>
  <img src="images/uploaded/profile/<? echo $res['name']; ?>" alt="" width="75" height="75"/><br /><? echo $res['pat_name'];?></div>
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
	  <?
   $patientid=$_POST['patientid'];
  $clinicname=$_SESSION['clinicname'];
   $sql=mysql_query("select * from patient_registeration where patientid='$patientid'") or die("select error".mysql_error());
    $check=mysql_num_rows($sql);
  if($check==0)
						{
						
		              
		                 }else{	
   while($row=mysql_fetch_array($sql))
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
   <?
   $patientid=$_POST['patientid'];
   $clinicname=$_SESSION['clinicname'];
    $sql=mysql_query("select * from patient_home where patientid='$patientid' ") or die("select error".mysql_error());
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
	
   <?
   $patientid=$_POST['patientid'];
   $clinicname=$_SESSION['clinicname'];
   $sql=mysql_query("select * from clinicalfinding where patientid='$patientid'") or die("select error".mysql_error());
    $check=mysql_num_rows($sql);
  if($check==0)
						{
				
		              
		                 }else{	
   while($row=mysql_fetch_array($sql))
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
	
   <?
   $patientid=$_POST['patientid'];
   $clinicname=$_SESSION['clinicname'];
   $sql=mysql_query("select * from treatmentplan where patientid='$patientid'") or die("select error".mysql_error());
    $check=mysql_num_rows($sql);
  if($check==0)
						{
						
		              
		                 }else{	
   while($row=mysql_fetch_array($sql))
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
	
   <?
   $patientid=$_POST['patientid'];
   $clinicname=$_SESSION['clinicname'];
   $sql=mysql_query("select * from treatmentdone where patientid='$patientid'") or die("select error".mysql_error());
    $check=mysql_num_rows($sql);
  if($check==0)
						{
					
		              
		                 }else{	
   while($row=mysql_fetch_array($sql))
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
 
  <?
   	 $patientid=$_POST['patientid'];
	    $clinicname=$_SESSION['clinicname'];
		 $sql=mysql_query("select paymentid,patientid,treatmentname,appointmentdate,doctorname,paid,balance,paymentdate,clinicname from payments where patientid = '$patientid' order by paymentid desc") or die("select error".mysql_error());
		 
		  
    $check=mysql_num_rows($sql);
  if($check==0)
						{
					
		              
		                 }else{	
while($fet2 = mysql_fetch_array($sql))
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
											
														 	
										
								</tr>	";
 
 }}  ?>
  <tr>
    
	      <td></td>
		   
			
  </tr>
		
        </table><br /><br /><br /><br /><br /><br /><table  width="953"><tr>
    
	      <td  ><strong>&nbsp;&nbsp;(Notes : Details Of the Above Patient is Vaild only With Doctor Signature with Chennai Dental Centre Seal )</strong></td></tr></table>
											 
 
        
<center>
</form>
  
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge"></td>
  </tr>
  
</table>

</div>












