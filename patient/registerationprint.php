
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


<? session_start();
if(empty($_SESSION['patientid']))
echo"<script>window.location.href='index'</script>";
$clinicname=$_SESSION['clinicname'];
error_reporting(0);
include("config.php");
$patientid=$_SESSION['patientid'];
$_GET['patientid']=$_SESSION['patientid'];
$patientid=$_GET['patientid'];
?>


<body onLoad="window.print();">
<div id="centercontent">
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
  
  
   <?
   $patientid=$_SESSION['patientid'];
$_GET['patientid']=$_SESSION['patientid'];
   $patientid=$_GET['patientid'];
   $clinicname=$_SESSION['clinicname'];
   $sql=mysql_query("select patientid,patientname,age,gender,address,mobileno,email,clinicname from patient_registeration where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysql_error());
   $check=mysql_num_rows($sql);
  if($check==0)
						{
						 
		              
		                 }else{	
   while($row=mysql_fetch_array($sql))
   {
    $patientid=$row['patientid'];
	  $patientname=$row['patientname'];
	  
	  $age=$row['age'];
	  $gender=$row['gender'];
	  $email=$row['email'];
	  $address=$row['address'];
	  $mobileno=$row['mobileno'];?>
	  <table width="70%" border="1" cellspacing="0" cellpadding="0" align="center">
  <tr>
    <td width="17%">
<?  $sql=mysql_query("select address,bannerimage from bannerinfo where clinicname='$clinicname'") or die("select error".mysql_error());
  $res2=mysql_fetch_array($sql);
  $res3=$res2['bannerimage'];
  //echo $res1;
  ?>
  <? $cl=mysql_query("select mobileno,email,clinicname from admin_login where clinicname='$clinicname'") or die("select error".mysql_error());
  $clres=mysql_fetch_array($cl);
  ?>
  <img src="images/uploaded/bannerimages/<? if($res3!=''){ echo $res3;}  else { echo "1359055599_surgeon.png";}?>" width="100" height="100" style="border:double #FFFFFF; border-radius:10px;" /></td>
	<td width="56%" align="center">
<font color="#FF3300" size="6"><? $clinicname=$_SESSION['clinicname'];  echo strtoupper($clres['clinicname']);?></font><br/>
<? echo $res2['address'];?>
	</td>
	<td width="27%">
<b>Mobile :</b><? echo $clres['mobileno'];?><br/>
<b>Mail &nbsp;&nbsp;&nbsp;&nbsp;:</b><? echo $clres['email'];?>
	</td>
</tr>

	  <div align="center"></div>
	  <table  width="70%" cellpadding="0" cellspacing="0" border="0" align="center"  style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
 <tr class='headinnertr'>
   <td width="20%">&nbsp;Patient ID</td>
   <td class='headinnerpad'><? echo $patientid;?></td>
   </tr>
   <tr class='headinnertr'>
    <td width="20%">&nbsp;Patient Name</td>
	<td class='headinnerpad'><? echo $patientname;?></td>
	 </tr>
	  <tr class='headinnertr'>
	  <td width="15%">&nbsp;Age/Gender</td>
	  <td class='headinnerpad'><? echo $age;?>/<? echo $gender;?></td>
	  </tr>
	  <tr class='headinnertr'> 
    <td width="20%">&nbsp;Address</td>
	  <td class='headinnerpad'><? echo $address;?></td>
	  </tr>
	  <tr class='headinnertr'> 
    <td width="10%">&nbsp;Mobile No</td>
	 <td class='headinnerpad'><? echo $mobileno;?></td>
	 </tr>
	<tr class='headinnertr'> 
	 <td width="15%">&nbsp;Email</td>
	  <td class='headinnerpad'><? echo $email;?></td>
    
</tr>
<tr class='headinnertr'><td width="15%" colspan="10">&nbsp;<strong>Note:Without Doctor Signature This Printout Is Not Valid</strong></td>

</tr>										
										
										
										 
											 
											   
											
										<?	 }}?>
	</table>
	</table>	
			 
<br /><br /><br />
<center>
</form>
  
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>

</div>












