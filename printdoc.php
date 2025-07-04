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
$id=$_GET['id'];
?>


<body onload="javascript:window.print()">

<table width="700px" style="border:1px solid #BFBFBF ; padding:10px;" align="center" cellpadding="0" cellspacing="0">
  <tr>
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
  <img src="images/uploaded/bannerimages/<?php if($res3!=''){ echo $res3;}  else { echo "1359055599_surgeon.png";}?>" width="100" height="100" style="border:double #FFFFFF; border-radius:10px;" /></td>
        
        
        <td width="50%" align="center" valign="top"><font color="#FF3300" size="6"><?php echo $res1['clinicname'];?></font><br />
<?php echo $res2['address'];?>
 </td>
        <td width="33%" valign="top"><b>Mobile : </b><?php echo $res1['mobileno'];?><br />
<b>Mail &nbsp;&nbsp;&nbsp;&nbsp;:</b><?php echo $res1['email'];?>

</td>
      </tr>
    </table></td>
  </tr>
  <tr>
    <td>
<table width="100%" border="0" cellpadding="0" cellspacing="5">
	
<tr>
<td>
<label><textarea name="message" style="width:700px; height:300px;" disabled="disabled" readonly="readonly"><?php $message=$_SESSION['message']; echo $message;?></textarea><label></td>
</tr> 
  
         
        </table>

     
    
    
   </td>
  </tr>
</table>



</body>
</html>
 <script type="text/javascript"> 
print() 
</script> 



