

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
session_start();

if(empty($_SESSION['username']))

echo"<script>window.location.href='index.php'</script>";

if(empty($_SESSION['clinicname']))

echo"<script>window.location.href='index.php'</script>";

$clinicname=$_SESSION['clinicname'];



error_reporting(0);

include("config.php");

$id=$_GET['id'];

date_default_timezone_set("Asia/Calcutta");

?>

<body onLoad="window.print();">





<table width="700px" style="border:1px solid #BFBFBF ; padding:10px;" align="center" cellpadding="0" cellspacing="0">

  <tr>

    <td valign="top">

    

    <!--<table width="100%" border="0" style="border-bottom:1px solid #CFCFCF" cellspacing="0" cellpadding="0" align="center">

      <tr>

        <td width="17%"><?php  

$sql1=mysqli_query($dbcnx,"select mobileno,email,clinicname from admin_login where clinicname='$clinicname'") or die("select error".mysqli_error());

$res1=mysqli_fetch_array($sql1, MYSQLI_ASSOC);

 $sql=mysqli_query($dbcnx,"select address,bannerimage from bannerinfo where clinicname='$clinicname'") or die("select error".mysqli_error());

  $res2=mysqli_fetch_array($sql, MYSQLI_ASSOC);

  $res3=$res2['bannerimage'];

  //echo $res1;

  ?>

  <img src="images/uploaded/bannerimages/<?php if($res3!=''){ echo $res3;}  else { echo "1359055599_surgeon.png";}?>" width="100" height="100" style="border:double #FFFFFF; border-radius:10px;" /></td>

        

        

        <td width="57%" align="center" valign="top"><font color="#FF3300" size="5"><b> Chennai Dental Centre</b>

		<?php 

		//echo $res1['clinicname'];

		?>

        

        </font><br />

<?php echo $res2['address'];?></br>



 </td>

        <td width="26%" valign="top">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Estd 2001</b>

        <table><tr><td align="">

<br/><b><img src="images/24h.jpg" width="40" align="top" height="40" style="padding-bottom:13px;" ></td><td >&nbsp;&nbsp;<font size="+1"><b>9381070890</b></font></td></tr>



</table><br />

<?php 

//echo $res1['email'];

?>



</td>

      </tr>

    </table>--></td>

  </tr>

  <tr>

    <td><table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">

  <tr class="headtr">

  

	 <td width="15%" class="heading1">&nbsp;Date</td>

	 <td width="20%" class="heading1">&nbsp;Doctor Name</td>

      <td width="25%" class="heading1">&nbsp;Treatment Name</td>

	  <td width="19%" class="heading1">&nbsp;Tooth No </td>

       <td width="21%" class="heading1">&nbsp;Notes</td>

	  

  </tr>

  </table> </td>

  </tr>

  <tr>

    <td><table width='100%' border='0'   align='center' cellpadding='0' cellspacing='0'  style='border-left:1px solid #dddddd;border-bottom:1px solid #dddddd;border-right:1px solid #dddddd'>

  <?php

    include 'config.php';

$patientid=$_GET['patientid'];

$id=$_GET['id'];

  $query1 ="select id,patientid,patientname,treatmentname,teeth,doctorname,treatmentdate,auto_value,note_other from treatmentplan where id ='$id'" ;

  //echo "select id,patientid,patientname,treatmentname,teeth,doctorname,treatmentdate,auto_value,note_other from treatmentplan where id ='$id'" ;

  $result=mysqli_query($dbcnx,$query1)or die("Select error".mysqli_error());

    $check=mysqli_num_rows($result);

  if($check==0)

						{

						$Msg="<font color='#CC3300'>No Records Found!</font>";

		              

		                 }else{	

while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))

{

$id=$fet['id'];

$patientid=$fet['patientid'];

$patientname=$fet['patientname'];

$treatmentname=$fet['treatmentname'];

$teeth=$fet['teeth'];

$doctorname=$fet['doctorname'];

$treatmentdate=date('d-m-Y',strtotime($fet['treatmentdate']));

$auto_value=$fet['auto_value'];

$note_other=$fet['note_other'];

 

   echo " <tr class='headinnertr'>

                                           

											  <td class='headinnerpad' width='15%'>$treatmentdate</td>

											   <td class='headinnerpad' width='20%'>$doctorname</td>

										   <td class='headinnerpad' width='25%'>$treatmentname</td>

										    <td class='headinnerpad' width='19%'>$teeth</td>

											  <td class='headinnerpad' width='21%'>$auto_value $note_other</td>

										 

											 

										 						 	

														 	

										

								</tr>";

  

  

 

 }} ?>

</table></td>

  </tr>

</table>







</body>

</html>





















  









