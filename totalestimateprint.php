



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











<?php session_start();



if(empty($_SESSION['username']))



echo"<script>window.location.href='index.php'</script>";



if(empty($_SESSION['clinicname']))



echo"<script>window.location.href='index.php'</script>";



$clinicname=$_SESSION['clinicname'];







error_reporting(0);



include("config.php");



$patientid=$_GET['patientid'];



?>



<body onLoad="window.print();">











<table width="100%" style="border:1px solid #BFBFBF ; padding:10px;" align="center" cellpadding="0" cellspacing="0">



  <tr>



    <td height="143" valign="top"></td>



  </tr>



 <?php   $sqlt1=mysqli_query($dbcnx,"select patientname,treatmentdate,doctorname,patientid from treatmentplan where patientid='$patientid'") or die("select error".mysqli_error());



 $rest1=mysqli_fetch_array($sqlt1,MYSQLI_ASSOC);



 ?>



  <tr>



    <td align="left">Comprehensive treatment needed and advised for</td></tr>



	<tr><td>&nbsp;&nbsp;</td></tr>



	<tr><td>Mr./Mrs./Ms <strong><?php  echo $rest1['patientname'];?></strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;   by &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  &nbsp;&nbsp;&nbsp;<?php   $patientid=$_GET['patientid']; $sqlt=mysqli_query($dbcnx,"select patientname,treatmentdate,doctorname,patientid from treatmentplan where patientid='$patientid'") or die("select error".mysqli_error());



  $rest=mysqli_fetch_array($sqlt,MYSQLI_ASSOC);



     ?><strong><?php echo $rest['doctorname']; ?></strong> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;on &nbsp;&nbsp;&nbsp;&nbsp;<strong><?php echo date('d-m-Y',strtotime($rest1['treatmentdate']));?></strong></tr>



	<tr><td>&nbsp;&nbsp;</td></tr>



	<tr><td align="center"><strong>TREATMENT PLANNING AND ESTIMATE FORM</strong></td></tr>



	<tr>



	<td><table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>



  <tr class="headtr">



  



	 



      <td width="30%" class="heading1">&nbsp;Treatment</td>



	   <td width="40%" class="heading1">&nbsp;Details Of Treatment</td>



	    <td width="10%" class="heading1">&nbsp;Teeth Count</td>



	   <td width="10%" class="heading1">Estimates</td>



	    <td width="10%" class="heading1">&nbsp;Total</td>



		



	  







  <?php



    include 'config.php';



$patientid=$_GET['patientid'];







  $query1 ="select id,patientid,treatmentname,treatmentdate,fpayment,teeth from treatmentplan where patientid='$patientid' and payment!=''" ;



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



$treatmentname=$fet['treatmentname'];



$teeth=substr_count($fet['teeth'],',');



$treatmentdate=$fet['treatmentdate'];



$fpayment=$fet['fpayment'];



 



  ?>



 <tr class='headinnertr'>



                                           



											  <td class='headinnerpad' align='center' width='30' font style='font-weight:bold'>TREATMENT ADVISED</font></td>



											   <td class='headinnerpad' align='center'  width='40'><?php echo $fet['treatmentname'];?></td>



											  <td class='headinnerpad' align='center'  width='10'><?php if($teeth!=''){echo $teeth1=$teeth+1;} else{echo"";}?></td>



											   <td class='headinnerpad' align='center'  width='10'><?php echo $fpayment; ?></td>



											     <td class='headinnerpad' align='center'  width='10'><?php echo $amount1=$fpayment; ?></td>



										



											 



										 						 	



														 	



										



								</tr>



								



								<?php }} ?>



								



								



								









</table></td>



  </tr>

  



  <tr>



    <td>&nbsp;&nbsp;&nbsp;                                                       <?php  $patientid=$_GET['patientid']; $resr=mysqli_query($dbcnx,"select sum(fpayment) as ter from treatmentplan where patientid='$patientid'") or die("select error".mysqli_error());



	 $resre=mysqli_fetch_array($resr,MYSQLI_ASSOC); $restr=$resre['ter']; ?>&nbsp;&nbsp;&nbsp;<hr noshade size=1 width=300 align="right"> 



</hr></td>



  </tr>



  <tr><td>&nbsp;&nbsp;</td></tr>



  <tr><td>&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>







<tr>
  <td>Total Estimated Costs of Accepted Treatment in Rupees <font size="+1">
  <div style="margin-left:925px;"><?php echo $restr;?></div></font><hr noshade size=1 width=300 align="right"></hr></td></tr>



<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>



<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>



<tr><td>Signature of Patient or Guardian<hr noshade size=1 width=300 align="center"></hr></td><td width="30">Date<hr noshade size=1 width=100 align="right"></hr></td><td></td><td></td></tr>



<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>



<tr><td>&nbsp;&nbsp;&nbsp;&nbsp;</td></tr>



<tr><td>Signature of the Chief Doctor / Attending Doctor<hr noshade size=1 width=300 align="center"></hr></td><td width="30">Date<hr noshade size=1 width=100 align="right"></hr></td><td></td><td></td></tr>



</table>



</body>



</html>

