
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

error_reporting(1);
include("config.php");
$patientid=$_GET['patientid'];
$sdate=$_GET['sdate'];
$edate=$_GET['edate'];
?>


<body onLoad="window.print();">
<table   width="99%" cellpadding="0" cellspacing="0" border="0" align="left">
 <tr class="headtr">
<td width="9%">&nbsp;Date</td>
   <td width="10%">&nbsp;Patient ID</td>
    <td width="12%">&nbsp;Patient Name</td>
    <td width="6%">&nbsp;Age </td>
    <td width="12%">&nbsp;Mobile No</td>
     <td width="12%">&nbsp;DR name</td>
      
      <td width="14%">&nbsp;tret plan</td>
       <td width="13%">&nbsp;tret done</td>
        <td width="12%">&nbsp;paid</td>
	  

	  </tr>
      <?php
include 'config.php';
if( $edate == '') 
	{
	$query1 = "select * from patient_registeration order by createddate asc" ;
	//echo "select * from patient_registeration order by createddate asc";
	}
	else
	{
	$query1 = "select * from patient_registeration where createddate between '$sdate' and '$edate' order by createddate desc";
	//echo "select * from patient_registeration where createddate between '$sdate' and '$edate' order by createddate desc";
	}
		 $result=mysqli_query($dbcnx,$query1);
	/*	if(!isset($_REQUEST['search']))
	{
	 $tbl_name="patient_registeration";    
     $targetpage = "totalpatientreport"; 
	 $sql = "SELECT  * FROM  $tbl_name order by patientid desc LIMIT $start, $limit";
    $result = mysqli_query($dbcnx,$query1);
	
	 include("pagefunction.php");
	}*/
	 $check=mysqli_num_rows($result);
	       
  if($check==0)
						{
						$Msg="<font color='#CC3300'>No Records Found!</font>";
		              
		                 }else{	
	/*	if(!isset($_REQUEST['search']))
	{
	 $tbl_name="patient_registeration";    
     $targetpage = "totalpatientreport"; 
	 $sql = "SELECT  * FROM  $tbl_name order by patientid desc LIMIT $start, $limit";
    $result = mysqli_query($dbcnx,$query1);
	
	 include("pagefunction.php");
	}*/
	
  while($fet = mysqli_fetch_array($result,MYSQLI_ASSOC))
  {
   
  
	  $patientid=$fet['patientid'];
	  $patientname=$fet['patientname'];
	  $doctorname=$fet['doctorname'];
	  $date=$fet['date'];
	  $month=$fet['month'];
	  $year=$fet['year'];
	  $age=$fet['age'];
	  $gender=$fet['gender'];
	  $email=$fet['email'];
	  $createddate=$fet['createddate'];
	  $address=$fet['address'];
	  $mobileno=$fet['mobileno'];
	  $_SESSION['patientid']=$patientid;
  
  ?>
    <tr class='headinnertr'  onclick=window.location='patientreport?patientid=<?php echo $patientid; ?>' style='cursor:pointer';>
	                                 <td class='headinnerpad' width='9%'><?php echo $createddate; ?></td>
										<td class='headinnerpad' width='10%'><?php echo $patientid; ?></td>
										   <td class='headinnerpad' width='12%'><?php echo $patientname; ?></td>
										    <td class='headinnerpad' width='6%'> <?php echo $age; ?>/ <?php echo $gender; ?></td>
											 <td class='headinnerpad' width='12%'> <?php echo $mobileno; ?></td>
     <td width="12%">&nbsp;<?php echo $doctorname; ?></td>
    
     <td class='headinnerpad' width='14%'>
                                                 
                                              <?php 
											  
											 $sql=mysqli_query($dbcnx,"select * from treatmentplan where patientid = '$patientid'  ") or die("select error".mysqli_error());
											 //echo "select * from treatmentplan where patientid = '$patientid' ";
											  while($sg = mysqli_fetch_array($sql,MYSQLI_ASSOC))
											  {
												
												   $treatmentname=$sg ['treatmentname'];
	                                                
													echo $treatmentname; ?> </br><?php
											  }
											  
											  
											  ?>   
                                                 
                                                 
                                                 </td>
                                                 
                                                 
                                                 <td class='headinnerpad' width='13%'>
                                                  
                                                   <?php 
											  
											 $sql=mysqli_query($dbcnx,"select * from treatmentdone where patientid='$patientid'") or die("select error".mysqli_error());
											  while($sg = mysqli_fetch_array($sql,MYSQLI_ASSOC))
											  {
												
												   $treatmentname=$sg ['treatment'];
	                                                
													echo $treatmentname; 
											 ?> </br><?php
											  }
											  
											  
											  ?>   
                                                  
                                                  </td>
      
      <td class='headinnerpad' width='12%'><?php $cons = mysqli_query($dbcnx,"select sum(paid) as addtion from payments where  patientid='$patientid' ");
	                                            $pcons = mysqli_fetch_assoc($cons); 
	                                     echo $pcons ['addtion']; ?></td>
	  

	  </tr>
      
      
      
      <?php 	}} ?>
      
      
      
      
      
      
      
      
  </table>












