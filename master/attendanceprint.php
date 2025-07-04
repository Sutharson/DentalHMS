<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
 
?>
<body onLoad="window.print();">
	<div align="center"><font size="+2">Total Attendance Details---<strong><? date_default_timezone_set('Asia/Calcutta'); echo $x=date('F'); $z=date(t); ?></strong></strong></div>	
<table  width="100%" cellpadding="0" cellspacing="0" border="1" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
  <tr class="headtr">
  <td width="30" bgcolor="#CCCCFF" style="font-weight:bold"  align="center">&nbsp;&nbsp;<font size="+2">Employeename</font></td>
	  <td width="20" bgcolor="#CCCCFF" style="font-weight:bold"  align="center">&nbsp;&nbsp;<font size="+2">Branch</font></td>
	   <td width="15"  bgcolor="#CCCCFF" style="font-weight:bold" align="center" >&nbsp;&nbsp;<font size="+2">Present</font></td>
		 <td width="15"  bgcolor="#CCCCFF" style="font-weight:bold" align="center" >&nbsp;&nbsp;<font size="+2">Leave</font></td>
		 <td width="20"  bgcolor="#CCCCFF" style="font-weight:bold" align="center" >&nbsp;&nbsp;<font size="+2">Total Hours</font></td>
	      </tr>
	    <?php
 include 'config.php';

date_default_timezone_set('Asia/Calcutta');
$x=date('d-m-Y');
date_default_timezone_set('Asia/Calcutta');
	$x=date('d-m-Y',strtotime('first day of this month'));
	//echo $x;
	$y=date('d-m-Y',strtotime('last day of this month'));
	//echo $y;
  $query1 ="select * from attendance where date between '$x' and '$y' order by branchname Asc";
   $result=mysqli_query($dbcnx,$query1)or die("Select error".mysqli_error());
	
  $check=mysqli_num_rows($result);
  if($check==0)
						{
						$Msg="<font color='#CC3300'>No Records Found!</font>";
		              
		                 }else{	
while($fet = mysqli_fetch_array($result,MYSQLI_ASSOC))
{
$id=$fet['id'];
$empname=$fet['empname'];
$branchname=$fet['branchname'];
$date=date('d',strtotime($fet['date']));
$intime=$fet['intime'];
$outtime=$fet['outtime'];
$y=date('m',strtotime($fet['date']));
//echo $y;
$sql=mysqli_query($dbcnx,"select * from attendance where empname='$empname'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql);
//echo $res;

?>
  <tr class='headinnertr'>
                                         
										   
											 <td class='headinnerpad' align="center" bgcolor="#FFFFCC"><font size="+1"><?php echo $empname;?></font></td> 
											  
											  <td class='headinnerpad' align="center" bgcolor="#FFFFCC"><font size="+1"><?php echo $branchname;?></font></td> 
											
											  <td class='headinnerpad' align="center" bgcolor="#FFFFCC"><font size="+1"><?php echo $res;?></font></td>
											  
											  <td class='headinnerpad' align="center" bgcolor="#FFFFCC"><font size="+1"><?php date_default_timezone_set('Asia/Calcutta'); $x=date('F'); $z=date(t);echo $s=date('d')-$res; ?></font></td>
											 <td class='headinnerpad' align="center" bgcolor="#FFFFCC"></td> 
											
				</tr>
						
  
   
 <?php   }} ?>
</table>
