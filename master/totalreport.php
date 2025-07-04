<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
 include('config.php');
/*ini_set('display_errors',1);
error_reporting(E_ALL);*/
error_reporting(0);
?>
   <div align="center"><font size="+1">CDC-ECR</font> </div>
  <table  width="100%" cellpadding="0" cellspacing="0" border="1" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
  <tr class="headtr">
  <td width="15%" class="heading1" bgcolor="#CCCCFF">&nbsp;<font size="+1">Date</font></td>
	  <td width="40%"  class="heading1" bgcolor="#CCCCFF"><font size="+1">Clinicname</font></td>
	   <td width="15%"  class="heading1" bgcolor="#CCCCFF"><font size="+1">Total</font></td>
     <td width="15%" class="heading1" bgcolor="#CCCCFF"><font size="+1">Expense</font></td>
     <td width="15%" class="heading1" bgcolor="#CCCCFF"><font size="+1">Expenditure</font></td>

  
    </tr>
	

 
  
  <?php
 include 'config.php';

 mysqli_query($dbcnx, "DROP TABLE totaldailysheet");
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
	date_default_timezone_set('Asia/Calcutta');
	$x=date('d-m-Y',strtotime('first day of this month'));
	//echo $x;
	$y=date('d-m-Y',strtotime('last day of this month'));
	//echo $y;
  $query1 ="create table totaldailysheet(select * from dailysheet where clinicname='cdc-ecr' and date between '$x' and '$y'  order by date asc)";
   $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());
	 $tbl_name="totaldailysheet";    
     $targetpage = "dailysheet"; 
	 include("dailypage.php");
  
  $check=mysqli_num_rows($result);
  if($check==0)
						{
						//$Msg="<font color='#CC3300'>Today  No Records Updated!</font>";
		              
		                 }else{	
while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))
{
$id=$fet['id'];
$clinicname=$fet['clinicname'];
$date=$fet['date'];
$total=$fet['total'];
$expense=$fet['expense'];
$expenditure=$fet['expenditure'];

    echo " <tr class='headinnertr'>
                                         
										   <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$date</font></td>
										      <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$clinicname</font></td>
										    <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$total</font></td>
											 <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$expense</font></td>
											  <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$expenditure</font></td>
												
				</tr>";
						
  
   
   }} ?>
</table>
<br><br>
<div align="center"><font size="+1">CDC-OMR</font> </div>
<table  width="100%" cellpadding="0" cellspacing="0" border="1" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
 <tr class="headtr">
  <td width="15%" class="heading1" bgcolor="#CCCCFF">&nbsp;<font size="+1">Date</font></td>
	  <td width="40%"  class="heading1" bgcolor="#CCCCFF"><font size="+1">Clinicname</font></td>
	   <td width="15%"  class="heading1" bgcolor="#CCCCFF"><font size="+1">Total</font></td>
     <td width="15%" class="heading1" bgcolor="#CCCCFF"><font size="+1">Expense</font></td>
     <td width="15%" class="heading1" bgcolor="#CCCCFF"><font size="+1">Expenditure</font></td>

  
    </tr>
	

 
  
  <?php
 include 'config.php';

 mysqli_query($dbcnx, "DROP TABLE totaldailysheet");
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
	date_default_timezone_set('Asia/Calcutta');
	$x=date('d-m-Y',strtotime('first day of this month'));
	//echo $x;
	$y=date('d-m-Y',strtotime('last day of this month'));
	//echo $y;
  $query1 ="create table totaldailysheet(select * from dailysheet where clinicname='cdc-omr' and date between '$x' and '$y'  order by date asc)";
   $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());
	 $tbl_name="totaldailysheet";    
     $targetpage = "dailysheet"; 
	 include("dailypage.php");
  
  $check=mysqli_num_rows($result);
  if($check==0)
						{
						//$Msg="<font color='#CC3300'>Today  No Records Updated!</font>";
		              
		                 }else{	
while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))
{
$id=$fet['id'];
$clinicname=$fet['clinicname'];
$date=$fet['date'];
$total=$fet['total'];
$expense=$fet['expense'];
$expenditure=$fet['expenditure'];

    echo " <tr class='headinnertr'>
                                         
										   <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$date</font></td>
										      <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$clinicname</font></td>
										    <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$total</font></td>
											 <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$expense</font></td>
											  <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$expenditure</font></td>
												
				</tr>";
						
  
   
   }} ?>
</table>
<br><br>
<div align="center"><font size="+1">CDC-ADYAR</font> </div>
<table  width="100%" cellpadding="0" cellspacing="0" border="1" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
 <tr class="headtr">
  <td width="15%" class="heading1" bgcolor="#CCCCFF">&nbsp;<font size="+1">Date</font></td>
	  <td width="40%"  class="heading1" bgcolor="#CCCCFF"><font size="+1">Clinicname</font></td>
	   <td width="15%"  class="heading1" bgcolor="#CCCCFF"><font size="+1">Total</font></td>
     <td width="15%" class="heading1" bgcolor="#CCCCFF"><font size="+1">Expense</font></td>
     <td width="15%" class="heading1" bgcolor="#CCCCFF"><font size="+1">Expenditure</font></td>

  
    </tr>

 
  
  <?php
 include 'config.php';

 mysqli_query($dbcnx, "DROP TABLE totaldailysheet");
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
	date_default_timezone_set('Asia/Calcutta');
	$x=date('d-m-Y',strtotime('first day of this month'));
	//echo $x;
	$y=date('d-m-Y',strtotime('last day of this month'));
	//echo $y;
  $query1 ="create table totaldailysheet(select * from dailysheet where clinicname='cdc-ady' and date between '$x' and '$y'  order by date asc)";
   $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());
	 $tbl_name="totaldailysheet";    
     $targetpage = "dailysheet"; 
	 include("dailypage.php");
  
  $check=mysqli_num_rows($result);
  if($check==0)
						{
						//$Msg="<font color='#CC3300'>Today  No Records Updated!</font>";
		              
		                 }else{	
while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))
{
$id=$fet['id'];
$clinicname=$fet['clinicname'];
$date=$fet['date'];
$total=$fet['total'];
$expense=$fet['expense'];
$expenditure=$fet['expenditure'];

    echo " <tr class='headinnertr'>
                                         
										   
										   <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$date</font></td>
										      <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$clinicname</font></td>
										    <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$total</font></td>
											 <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$expense</font></td>
											  <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$expenditure</font></td>
				</tr>";
						
  
   
   }} ?>
</table>
<br><br>
<div align="center"><font size="+1">CDC-CHROMEPET</font> </div>
<table  width="100%" cellpadding="0" cellspacing="0" border="1" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
  <tr class="headtr">
  <td width="15%" class="heading1" bgcolor="#CCCCFF">&nbsp;<font size="+1">Date</font></td>
	  <td width="40%"  class="heading1" bgcolor="#CCCCFF"><font size="+1">Clinicname</font></td>
	   <td width="15%"  class="heading1" bgcolor="#CCCCFF"><font size="+1">Total</font></td>
     <td width="15%" class="heading1" bgcolor="#CCCCFF"><font size="+1">Expense</font></td>
     <td width="15%" class="heading1" bgcolor="#CCCCFF"><font size="+1">Expenditure</font></td>

  
    </tr>

 
  
  <?php
 include 'config.php';

 mysqli_query($dbcnx, "DROP TABLE totaldailysheet");
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
	date_default_timezone_set('Asia/Calcutta');
	$x=date('d-m-Y',strtotime('first day of this month'));
	//echo $x;
	$y=date('d-m-Y',strtotime('last day of this month'));
	//echo $y;
  $query1 ="create table totaldailysheet(select * from dailysheet where clinicname='cdc-chr' and date between '$x' and '$y'  order by date asc)";
   $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());
	 $tbl_name="totaldailysheet";    
     $targetpage = "dailysheet"; 
	 include("dailypage.php");
  
  $check=mysqli_num_rows($result);
  if($check==0)
						{
						//$Msg="<font color='#CC3300'>Today  No Records Updated!</font>";
		              
		                 }else{	
while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))
{
$id=$fet['id'];
$clinicname=$fet['clinicname'];
$date=$fet['date'];
$total=$fet['total'];
$expense=$fet['expense'];
$expenditure=$fet['expenditure'];

    echo " <tr class='headinnertr'>
                                         
										
										   <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$date</font></td>
										      <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$clinicname</font></td>
										    <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$total</font></td>
											 <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$expense</font></td>
											  <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$expenditure</font></td>
												
				</tr>";
						
  
   
   }} ?>
</table>
<br><br>
<div align="center"><font size="+1">CDC-TRIPLICANE</font> </div>
<table  width="100%" cellpadding="0" cellspacing="0" border="1" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
  <tr class="headtr">
  <td width="15%" class="heading1" bgcolor="#CCCCFF">&nbsp;<font size="+1">Date</font></td>
	  <td width="40%"  class="heading1" bgcolor="#CCCCFF"><font size="+1">Clinicname</font></td>
	   <td width="15%"  class="heading1" bgcolor="#CCCCFF"><font size="+1">Total</font></td>
     <td width="15%" class="heading1" bgcolor="#CCCCFF"><font size="+1">Expense</font></td>
     <td width="15%" class="heading1" bgcolor="#CCCCFF"><font size="+1">Expenditure</font></td>

  
    </tr>
	

 
  
  <?php
 include 'config.php';

 mysqli_query($dbcnx, "DROP TABLE totaldailysheet");
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
	date_default_timezone_set('Asia/Calcutta');
	$x=date('d-m-Y',strtotime('first day of this month'));
	//echo $x;
	$y=date('d-m-Y',strtotime('last day of this month'));
	//echo $y;
  $query1 ="create table totaldailysheet(select * from dailysheet where clinicname='cdc-tri' and date between '$x' and '$y'  order by date asc)";
   $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());
	 $tbl_name="totaldailysheet";    
     $targetpage = "dailysheet"; 
	 include("dailypage.php");
  
  $check=mysqli_num_rows($result);
  if($check==0)
						{
						//$Msg="<font color='#CC3300'>Today  No Records Updated!</font>";
		              
		                 }else{	
while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))
{
$id=$fet['id'];
$clinicname=$fet['clinicname'];
$date=$fet['date'];
$total=$fet['total'];
$expense=$fet['expense'];
$expenditure=$fet['expenditure'];

    echo " <tr class='headinnertr'>
                                         
										  
										   <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$date</font></td>
										      <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$clinicname</font></td>
										    <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$total</font></td>
											 <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$expense</font></td>
											  <td class='headinnerpad' bgcolor='#FFFFCC'><font size='+2'>$expenditure</font></td>
												
				</tr>";
						
  
   
   }} ?>
</table>
<br><br>

