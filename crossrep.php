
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


<?php
$clinicname=isset($_GET['clinicname']);
$doctorname=isset($_GET['docname']);
$sdate=isset($_GET['sdate']);
$edate=isset($_GET['edate']);



session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
$clinicname=$_SESSION['clinicname'];

error_reporting(0);
include("config.php");
$clinicname=isset($_GET['clinicname']);
$docname=isset($_GET['doctorname']);
$sdate=isset($_GET['sdate']);
$edate=isset($_GET['edate']);

?>


<body onLoad="window.print();">

<table width='100%' border='0'  align='center' cellpadding='0' cellspacing='0' style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
  <tr class="headtr">
   
     
    <td width="10%">&nbsp;Date</td>
    <td width="15%">&nbsp;Patient ID</td>
    <td width="20%">&nbsp;Patient Name</td>
	<td width="20%">&nbsp;AGE</td>
    <td width="21%">&nbsp;Doctor Name</td>
    <td width="15%">Treatment Done </td>
	<td width="20%">&nbsp;Payments</td>
    

  </tr>
  
<?php
include 'config.php';

if($docname == '' && $sdate != '' &&$edate != '')
{

$query1 = "SELECT * FROM patient_registeration where  createddate  BETWEEN '$sdate' AND '$edate'   order by createddate desc ";
//echo "SELECT * FROM patient_registeration where  createddate  BETWEEN '$sdate' AND '$edate'   order by createddate desc ";

}

if($docname != '' && $sdate != '' &&$edate != '')
{

$query1 = "SELECT * FROM patient_registeration where  createddate  BETWEEN '$sdate' AND '$edate'     order by createddate desc ";
//echo "SELECT * FROM patient_registeration where  createddate  BETWEEN '$sdate' AND '$edate'      order by createddate desc ";

}

//if(isset($_POST['name']))
    //$names = explode(" ", $_POST['name']);
	//$clinicname=$_SESSION['clinicname'];
	//echo $clinicname;
		 $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());
	/*	if(!isset($_REQUEST['search']))
	{
	 $tbl_name="patient_registeration";    
     $targetpage = "pat_search"; 
	$sql = "SELECT patientid,patientname,clinicname,address,mobileno FROM  $tbl_name where clinicname='$clinicname'  order by patientid desc LIMIT $start, $limit";
    $result = mysqli_query($dbcnx, $query1);
	
	 include("pagefunction.php");
	}*/
	 $check=mysqli_num_rows($result);
	       
  if($check==0)
						{
						$Msg="<font color='#CC3300'>No Records Found!</font>";
		              
		                 }else{	
  while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))
  {
   
  
	  $patientid=$fet['patientid'];
	  $cdate=$fet['createddate'];
	  $patientname=$fet['patientname'];
	  $date=$fet['date'];
	  $month=$fet['month'];
	  $year=$fet['year'];
	  $age=$fet['age'];
	  $gender=$fet['gender'];
	  $email=$fet['email'];
	  $createddate=$fet['createddate'];
	  $address=$fet['address'];
	  $mobileno=$fet['mobileno'];
	  $doctorname=$fet['doctorname'];
	  $_SESSION['patientid']=$patientid;
 
$docname=$_GET['docname'];
	$cons = mysqli_query($dbcnx, "select sum(paid) as addtion from payments where patientid = '$patientid'     ");
	$tret = mysqli_query($dbcnx, "select * from payments where patientid = '$patientid'     ");
	//echo "select sum(paid) as addtion from payments where patientid = '$patientid'     ";
	$pcons = mysql_fetch_assoc($cons); 
	$pay = $pcons ['addtion'];
	
	   ?>
	



	<tr class='headinnertr' onclick=window.location='patient_clinical_old?patientid=$patientid'  style='cursor:pointer';>
										 <td class='headinnerpad' width='10%'><?php echo $cdate; ?></td>
										 <td class='headinnerpad' width='10%'> <?php echo $patientid; ?></td>
										
										 <td class='headinnerpad' width='16%'><?php echo $patientname; ?></td>
										  <td class='headinnerpad' width='16%'><?php echo $age; ?></td>
										 <td class='headinnerpad' width='16%'> <?php echo $doctorname; ?></td>
										 <td class='headinnerpad' width='16%'><?php   while($fet = mysqli_fetch_array($tret, MYSQLI_ASSOC))
    {
     
	 
	 $tre=$fet['treatmentname'];
	
echo  $tre; ?></br><?php
	}   ?> </td>
										 <td class='headinnerpad' width='16%'><?php echo $pay; ?></td>
											
																														 
											 
								</tr>
								
						<?php }} //echo $fet = mysqli_num_rows($result); ?>
	
	
		
      
</table>











