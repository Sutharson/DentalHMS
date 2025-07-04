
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

error_reporting(0);
include("config.php");
$patientid=$_SESSION['patientid'];
$clinicname=$_SESSION['clinicname'];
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
  <div align="center"></div>	
  <table width="8%" border='0' align="center">
    <tr>   <?php 
	  
	  $im = mysql_query("select id,photo,treatmentname,date  from image where patientid = '$patientid'");
	  while($all = mysql_fetch_array($im))
	  {   
	      $id=$all['id'];
		  $imgname = $all['photo'];
		  $date=$all['date'];
		  $treatmentname=$all['treatmentname'];?>
	  
    <td align="center"><b><font color='#993399' style="margin:0px 0px 0px 25px;"><strong>X-ray Images</strong><br />&nbsp;<center><? echo $date;?></center><br /><center><? echo $treatmentname; ?></center></font></b><br/>
	
      
               <a class="example2" href="../images/uploaded/xray/<? echo $imgname; ?>"><img height='250' width="250" id='one' src='../images/uploaded/xray/<? echo $imgname; ?>'/></a>
			  
        <br />
			
      
      
    </td>
			
            <? } ?></tr>
      </table><br /><br /><br />
       
   
     <table width="9%" border='0' align="center">
      <tr>
      <?
	  $qu = mysql_query("select date,id,patientid,pretreatmentname,pre_photo,clinicname from prepost_upload where patientid = '$patientid' and clinicname='$clinicname' ");
	  
	  
	  while($fet = mysql_fetch_array($qu))
	  {
	      $id=$fet['id'];
		  $img = $fet['pre_photo'];
		   $date_1 = $fet['date'];
		  $pretreatmentname=$fet['pretreatmentname'];
		  if(!empty($fet['pre_photo']))
	  {
	  ?>
     
      <td align="center" width="89"> <strong>Pre Treatment Details</strong> <br /><b><font color='#993399'><? echo $pretreatmentname."</br>". $date_1; ?></font><a class="example2" href="../images/uploaded/prepost/<? echo $img; ?>"></b><img height='250' width="250" src='../images/uploaded/prepost/<? echo $img; ?>' /></a>
			 
            </td>
     <? } }?> </tr>
      
      </table>
      <br /><br /><br />
  
    <table width="9%" border='0' align="center">
      <tr>
      <?
	  $que = mysql_query("select date,id,patientid,posttreatmentname,post_photo,clinicname from prepost_upload where patientid = '$patientid' and clinicname='$clinicname' ");
	  
	 
	  while($fetc = mysql_fetch_array($que))
	  {   
	  $id=$fetc['id'];
	  $date_2 = $fetc['date'];
		  $img1 = $fetc['post_photo'];
		  
		  $posttreatmentname=$fetc['posttreatmentname'];
		   if(!empty($fetc['post_photo']))
	  {
	  ?>
      
      <td align="center" width="72"> <strong>Post Treatment Details</strong><br /><b><font color='#993399'><? echo $posttreatmentname."</br>". $date_2; ?></font><a class="example2" href="images/uploaded/prepost/<? echo $img1; ?>"></b><img height='250' width="250" src='images/uploaded/prepost/<? echo $img1; ?>' /></a>
			
     
      
            
			</td>
        <? } }?>
      
</tr>   
      </table>
   
											
											
											
											
   </table>
  <br /><br /><br />   
  </table>
  
        
<center>
</form>
  
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>

</div>












