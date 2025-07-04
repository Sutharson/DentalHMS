<?php
session_start(); 
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
error_reporting(0);
$clinicname=$_SESSION['clinicname'];
include 'config.php';
include('header.php');
if(isset($_GET['action'])=="submit")
{
$did=$_GET['patientid'];
$sql="delete from patient_registeration where patientid='$did'";
$exqquery=mysql_query($sql) or die("delete error".mysql_error());
}
if($exqquery)
{
echo '<script type="text/javascript">';
echo 'alert("record successfully deleted")';
echo '</script>';
echo "<script>window.location.href='pat_search'</script>";
}
?>
<? 

$ids=$_REQUEST['id'];
$id = date('d-m-y',strtotime($ids));
$name =$_REQUEST['name'];
$mobiles=$_REQUEST['mobile'];
$mobile = date('d-m-y',strtotime($mobiles));
if(empty($ids) && empty($mobiles))
{
	$query1 ="select * from patient_registeration where patientname like '%$name%' and clinicname='$clinicname' order by patientid desc ";
}
elseif(!empty($ids) && !empty($mobiles))
{
$query1 ="select * from patient_registeration where clinicname='$clinicname' and createddate between '$id' and '$mobile'  order by patientid desc";
}
elseif(empty($mobiles) && empty($name))
{
	$query1 ="select * from patient_registeration where createddate = '$id' and clinicname='$clinicname' order by patientid desc ";
}
elseif(empty($ids) && empty($name))
{
	$query1 ="select * from patient_registeration where createddate = '$mobile' and clinicname='$clinicname' order by patientid desc ";
}
else
{
	$query1 ="select * from patient_registeration order by patientid desc";
}
?>
<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
	<link rel="stylesheet" href="css/reveal.css">	
	  	
				
		
<script type="text/javascript">

$().ready(function() {
	 $('#Patient').addClass('active');
	$("#patientname").autocomplete("autopatientname", {
		width:190,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#patientname").result(function(event, data, formatted) {
		$("#course_val1").val(data[1]);
	});
});

</script>


<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home</a> >> <a href="pat_index" style="text-decoration:none;color:#000">Patient Index>></a>Old Patient Reports</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
  <form name="cms" action="" onClick="delete()" onsubmit="return validate()">
<div class="searchbg"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="10%" align="left" valign="top"><div class="searchbgsmall">
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td class="bord-txt">Search By  </td>
          <td><img src="images/search.png" width="18" height="18" /></td>
          </tr>
      </table>
      </div></td>
    <td width="72%">&nbsp;</td>
    <td width="9%">&nbsp;</td>
    <td width="9%">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="4">
	
          <table width="100%" border="0" align="center">
 
  <tr>
    <td width="32%" height="40" align="right"><input type="text_box" class="tcal" name="id"  placeholder="From Date"/></td>
    <td width="2%">&nbsp;</td>
	<td width="11%"><input type="text_box" class="tcal" name="mobile" placeholder="To Date" /></td>
	<td width="4%"><input type="hidden" name="courseval1"   value="courseval1" /></td>
    <td width="25%"><input type="text" name="name"  id="patientname" placeholder="Patient Name"/></td>
    <td width="26%"><input type="submit" value="Search" name="search" /></td>
  </tr>
</table>
	</td>
    </tr>
  
</table>
</div>


<br />

<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
 <tr class="headtr">
   <td width="25%">&nbsp;Patient ID</td>
    <td width="25%">&nbsp;Patient Name</td>
    <td width="35%">&nbsp;Address</td>
    <td width="15%">&nbsp;Mobile No</td>
	  

	  </tr>
  </table>
 
  <table width='100%' border='0'  align='center' cellpadding='0' cellspacing='0' style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
  
  
<?
include 'config.php';
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
		 $result=mysql_query($query1)or die("Select error".mysql_error());
		if(!isset($_REQUEST['search']))
	{
	 $tbl_name="patient_registeration";    
     $targetpage = "totalpatientreport"; 
	 $sql = "SELECT  * FROM  $tbl_name order by patientid desc LIMIT $start, $limit";
    $result = mysql_query($query1);
	
	 include("pagefunction.php");
	}
	 $check=mysql_num_rows($result);
	       
  if($check==0)
						{
						$Msg="<font color='#CC3300'>No Records Found!</font>";
		              
		                 }else{	
  while($fet = mysql_fetch_array($result))
  {
   
  
	  $patientid=$fet['patientid'];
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
	  $_SESSION['patientid']=$patientid;
  
  ?>
	



	<?  echo "<tr class='headinnertr'  onclick=window.location='patientreport?patientid=$patientid' style='cursor:pointer';>
										<td class='headinnerpad' width='25%'>$patientid</td>
										   <td class='headinnerpad' width='25%'>$patientname</td>
										    <td class='headinnerpad' width='35%'>$address</td>
											 <td class='headinnerpad' width='15%'>$mobileno</td>
																																							 
											 
								</tr>";
								
						}} ?>
	
	
		
      
</table><center> <? if($Msg!='') echo $Msg; ?></center> 
</form>

<?=$pagination ?> 


  
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>

</div>

<script type="text/javascript">
function validate()
{
var a=document.cms.id.value;
var b=document.cms.name.value;
var c=document.cms.mobile.value;

if(a=="" && b=="" && c=="")
{
alert("Please Enter Any One Field For Your Search");
return false;
}
return true;
}
</script>	

<? include('footer.php');?>
