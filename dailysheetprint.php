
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
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";

error_reporting(1);
include("config.php");

$clinicname=$_SESSION['clinicname'];

?>


<body onLoad="window.print();">
<div id="centercontent">
<table width="70%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
  <div align="center"><h1>Daily Sheet----<?php $id=$_GET['id'];
   $clinicname=$_SESSION['clinicname'];
   $sql=mysqli_query($dbcnx, "select * from dailysheet where id='$id'") or die("select error".mysqli_error());
    $check=mysqli_num_rows($sql); $row=mysqli_fetch_array($sql, MYSQLI_ASSOC); echo $row['clinicname'];?></h1></div>	
  <table width="70%" border="1" cellspacing="0" cellpadding="0" align="center">
  

   <?php
 

   $id=$_GET['id'];
   $clinicname=$_SESSION['clinicname'];
   $sql=mysqli_query($dbcnx, "select * from dailysheet where id='$id'") or die("select error".mysqli_error());
    $check=mysqli_num_rows($sql);
  if($check==0)
						{
						
		              
		                 }else{	
   while($row=mysqli_fetch_array($sql, MYSQLI_ASSOC))
   {
    $date=$row['date'];
	$clinicname=$row['clinicname'];
$new=$row['new'];
$old=$row['old'];
$opg=$row['opg'];
$fmop=$row['fmop'];
$rest=$row['rest'];
$rpd=$row['rpd'];
$fpd=$row['fpd'];
$cd=$row['cd'];
$tf=$row['tf'];
$rao=$row['rao'];
$robt=$row['robt'];
$ef=$row['ef'];
$tp=$row['tp'];
$lutg=$row['lutg'];
$extracn=$row['extracn'];
$impacn=$row['impacn'];
$pedo=$row['pedo'];
$perio=$row['perio'];
$ortho=$row['ortho'];
$others=$row['others'];
$cb=$row['cb'];
$eb=$row['eb'];
$cash=$row['cash'];
$card=$row['card'];
$total=$row['total'];
$expense=$row['expense'];
$expenditure=$row['expenditure'];?>

										 
<table  width="70%" cellpadding="0" cellspacing="0" border="1" align="center"  style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
<tr class='headinnertr'>
    <td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">Date</font></td>
	 	<td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $date;?></font></td>
		</tr>
		<tr class='headinnertr'>
	  <td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">New</font></td>
	  <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $new;?></font></td>
	  <tr class='headinnertr'>
    <td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">Old</font></td>
	<td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $old;?></font></td>
	<tr class='headinnertr'>
  <td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">OPG</font></td>
	  <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $opg;?></font></td>
	  <tr class='headinnertr'>
	<td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">FMOP</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $fmop;?></font></td>
</tr>	  
<tr class='headinnertr'>
	<td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">Rest</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $rest;?></font></td>
</tr>	  
<tr class='headinnertr'>
	<td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">T.F</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $tf;?></font></td>
</tr>	  
<tr class='headinnertr'>
	<td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">R AO</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $rao;?></font></td>
</tr>	  
<tr class='headinnertr'>
	<td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">R obt</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $robt;?></font></td>
</tr>	  
<tr class='headinnertr'>
	 <td class="heading1" bgcolor="#CCCCFF">&nbsp;<font size="+1">EF</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $ef;?></font></td>
</tr>	  
<tr class='headinnertr'>
	 <td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">TP</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $tp;?></font></td>
</tr>	  
<tr class='headinnertr'>
	 <td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">RPD</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $rpd;?></font></td>
</tr>	  
<tr class='headinnertr'>
	 <td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">FPD</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $fpd;?></font></td>
</tr>	  
<tr class='headinnertr'>
	<td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">CD</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $cd;?></font></td>
</tr>	  
<tr class='headinnertr'>
	<td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">LUT'G</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $lutg;?></font></td>
</tr>	  
<tr class='headinnertr'>
	 <td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">Extracn</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $extracn;?></font></td>
</tr>	  
<tr class='headinnertr'>
	<td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">Impacn</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $impacn;?></font></td>
</tr>	  
<tr class='headinnertr'>
	<td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">Pedo</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $pedo;?></font></td>
</tr>
<tr class='headinnertr'>
	<td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">Perio</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $perio;?></font></td>
</tr>	  
<tr class='headinnertr'>
	<td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">Ortho</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $ortho;?></font></td>
</tr>	  
<tr class='headinnertr'>
	<td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">Others</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $others;?></font></td>
</tr>	  
<tr class='headinnertr'>
	<td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">Cash Box</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $cb;?></font></td>
</tr>	  
<tr class='headinnertr'>
	 <td class="heading1" bgcolor="#CCCCFF">&nbsp;<font size="+1">Emergency Box</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $eb;?></font></td>
</tr>	  
<tr class='headinnertr'>
	 <td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">Cash</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $cash;?></font></td>
</tr>	  
<tr class='headinnertr'>
	<td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">Card</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $card;?></font></td>
</tr>	  
<tr class='headinnertr'>
	 <td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">Total</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $total;?></font></td>
</tr>	
<tr class='headinnertr'>
	 <td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">Expense</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $expense;?></font></td>
</tr>	
<tr class='headinnertr'>
	<td class="heading1" bgcolor="#CCCCFF" style="width:250px;">&nbsp;<font size="+1">Expenditure</font></td>
    <td class='headinnerpad' bgcolor="#FFFFCC" style="width:250px;"><font size="+2"><?php echo $expenditure;?></font></td>
</tr>	  

											    
											
											
											
											<?php 
											 }}?>
   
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












