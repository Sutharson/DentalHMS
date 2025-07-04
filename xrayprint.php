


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



$id=$_GET['id'];



?>











<body onLoad="window.print();">











<table width="700px" style="border:1px solid #BFBFBF ; padding:10px;" align="center" cellpadding="0" cellspacing="0">



  <!--<tr>



    <td height="143" valign="top"><table width="100%" border="0" style="border-bottom:1px solid #CFCFCF" cellspacing="0" cellpadding="0" align="center">



      <tr>



        <td width="17%"><?php 



$sql1=mysqli_query($dbcnx, "select mobileno,email,clinicname from admin_login where clinicname='$clinicname'") or die("select error".mysqli_error());



$res1=mysqli_fetch_array($sql1, MYSQLI_ASSOC);



 $sql=mysqli_query($dbcnx, "select address,bannerimage from bannerinfo where clinicname='$clinicname'") or die("select error".mysqli_error());



  $res2=mysqli_fetch_array($sql, MYSQLI_ASSOC);



  $res3=$res2['bannerimage'];



  //echo $res1;



  ?>



            <img style="border:double #FFFFFF; border-radius:10px;" width="100" height="100" src="images/uploaded/bannerimages/<?php if($res3!=''){ echo $res3;}  else { echo "1359055599_surgeon.png";}?>" /> </td>



        <td width="50%" align="center" valign="top"><font color="#FF3300" size="5"> Chennai Dental Centre



		<?php 



		//echo $res1['clinicname'];



		?></font><br />



          <?php echo $res2['address'];?></br><b>Mobile : 9831070890</b> </td>



        <td width="33%" valign="top"><b>



		<?php 



		//echo $res1['mobileno'];



		?>



          <b></b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Estd 2001<?php



		   //echo $res1['email'];



		   ?> </td>



      </tr>



    </table></td>



  </tr>-->



  <tr>



    <td>



    



    <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">



      <tr class="headtr">



      <tr class="headtr">



      <td width="20%" class="heading1">&nbsp;Patient Name</td>



        <td width="20%" class="heading1">&nbsp;clinic Name</td>



        <td width="20%" class="heading1">&nbsp;Mobile No </td>



        <td width="40%" class="heading1">&nbsp;Address</td>



      



      </tr>



      <?php



    include 'config.php';



$id=$_GET['id'];



$query7 = mysqli_query($dbcnx, "select * from  image where id ='$id'") ;



$ret= mysqli_fetch_array($query7, MYSQLI_ASSOC);



$id = $ret['patientid'];



//echo "$id";



  $query1 ="select * from  patient_registeration where patientid='$id'" ;



  $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());



    $check=mysqli_num_rows($result);



  if($check==0)



						{



						$Msg="<font color='#CC3300'>No Records Found!</font>";



		              



		                 }else{	



while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))



{







 $patientname=$fet['patientname']; 



 $clinicname=$fet['clinicname'];



   $address=$fet['address'];



 



 



   $mobileno=$fet['mobileno'];







 



 



    echo " <tr class='headinnertr'>



           



		   <td class='headinnerpad' width='20%'>$patientname</td>



		   <td class='headinnerpad' width='20%'>$clinicname</td>



		   <td class='headinnerpad' width='20%'>$mobileno</td>



		    <td class='headinnerpad' width='40%'>$address</td>



          		   </tr>



	";



  



  



 



 }} ?>



    </table>



    



    



    



    



    <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">



      <tr class="headtr">



      <tr class="headtr">



        <td width="15%" class="heading1">&nbsp;Date</td>



        <td width="20%" class="heading1">&nbsp;Doctor Name </td>



        <td width="15%" class="heading1">&nbsp;Treatment Name</td>



        <td width="45%" class="heading1">&nbsp;Notes</td>



        



        



      



      </tr>



    </table><center> <?php if($Msg!='') echo $Msg; ?></center> </td>



  </tr>



  <tr>



    <td><table width='100%' border='0'   align='center' cellpadding='0' cellspacing='0'  style='border-left:1px solid #dddddd; border-bottom:1px solid #dddddd;border-right:1px solid #dddddd'>



  <?php



    include 'config.php';



$id=$_GET['id'];



//$id=$fet['id'];



$query7 = mysqli_query($dbcnx, "select * from  image where id ='$id'") ;



$ret= mysqli_fetch_array($query7, MYSQLI_ASSOC);



$id = $ret['id'];



$patientid = $ret['patientid'];



//echo "$id";



  $query1 ="select id,patientid,photo,pat_name,treatmentname,date,notes from image where id='$id' and patientid='$patientid' and clinicname='$clinicname' order by id desc" ;



  //echo "select id,patname,patientid,treatment,teeth,note_other,paymentdate,doctorname from treatmentdone where id='$id'" ;



  $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());



    $check=mysqli_num_rows($result);



  if($check==0)



						{



						$Msg="<font color='#CC3300'>No Records Found!</font>";



		              



		                 }else{	



while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))



{


$id=$fet['id'];

 $patname=$fet['patname']; 

 $patid=$fet['patientid'];
 
 $seldoc=mysqli_query($dbcnx, "select doctorname from patient_registeration where patientid='$patid'") or die("select error".mysqli_error());
 $seldocvalue=mysqli_fetch_array($seldoc, MYSQLI_ASSOC);
 $seldocdata=$seldocvalue['doctorname'];

   $treatmentname=$fet['treatmentname'];

 

$date=$fet['date'];

$notes=$fet['notes'];

  $xdate=str_replace('01-01-70','-',date('d-m-Y',strtotime($fet['date'])));
  
    echo " 



	<tr class='headinnertr'>



           



		   <td class='headinnerpad' width='15%'> $xdate</td>



		   <td class='headinnerpad' width='20%'>$seldocdata</td>



		   <td class='headinnerpad' width='15%'>$treatmentname</td>



		    <td class='headinnerpad' width='45%'>$notes</td>




          		   </tr>



	";



  



  



 



 }} ?>



</table></td>



  </tr>



  <tr><table><tr><td>&nbsp;&nbsp;&nbsp;&nbsp;(This Treatment Done details valid only with  Doctor Signature and Seal)</td></tr></table></tr>



				</table></td>



  </tr>



</table>















</body>



</html>







