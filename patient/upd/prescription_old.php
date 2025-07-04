<?
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";

include("config.php");
include('header.php');
$clinicname=$_SESSION['clinicname'];
$id=$_GET['patientid'];
$sql=mysql_query("select patientname,clinicname,age,gender,address,mobileno,createddate from patient_registeration where patientid='$id'") or die("select error".mysql_error());
$result=mysql_fetch_array($sql);
$result1=$result['patientname'];
//echo $result1;
$result2=$result['clinicname'];
//echo $result2;
if(isset($_POST['action'])=="Add")
{
$patientid=$_POST['patientid'];
$patientname=$_POST['patientname'];
$clinicname=$_POST['clinicname'];
$medicine=$_POST['medicine'];
$total=$_POST['total'];
$morning=$_POST['morning'];
$noon=$_POST['noon'];
$night=$_POST['night'];
$days=$_POST['days'];
$food=$_POST['food'];

	$qry = "insert into prescription set patientid = '$id', patientname = '$result1',clinicname='$result2', medicine = '$medicine', total = '$total', morning = '$morning', noon = '$noon', night = '$night', days = '$days', food = '$food'";
	$exqquery=mysql_query($qry) or die("insert error".mysql_error());
	
}
if($exqquery)
{
echo "<script>window.location.href='prescription_old.php?patientid='$id'</script>";
}

if(isset($_GET['action'])=="submit")
{
$did=$_GET['patientid'];
$did1=$_GET['id'];

$sql="delete from prescription where patientid='$did' and id='$did1'";
$exqquery1=mysql_query($sql) or die("delete error".mysql_error());
}
if($exqquery1)
{
echo '<script type="text/javascript">';
echo 'alert("record successfully deleted")';
echo '</script>';
echo "<script>window.location.href='prescription_old.php?patientid='$did'</script>";
}

?>
<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />

<script type="text/javascript">
$().ready(function() {
	
	$("#course").autocomplete("get_course_list2.php", {
		width: 190,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#course").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
</script>
 <link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>
<script type="text/javascript" src="js/tcal.js"></script>
<script type="text/javascript" src="jquery.valid ate.min.js"></script>
<style>
.error {
    color: #FB3A3A;
    display: inline-block;
    
	padding: 0;
    text-align: left;
   
}
</style>
<script type="text/javascript" src="js/validation.js"></script>

<?php include('menu_admin_patient_old.php');?>
<div id="centercontent">
<div class="smallmenu"><a href="main.php" style="text-decoration:none;color:#000">Home >> </a>Prescription</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>

   <td align="left" valign="top" class="rightmidlarge">
   <fieldset>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5" bgcolor="#D2D2D2">
	    <tr>
          <td style="width:25%" align="center"><b><? echo $result['patientname'];?></b></td>
              <td style="width:50%" align="center"><b><? echo $result['age'];?>&nbsp;&nbsp;<strong>\ </strong> <? echo $result['gender'];?></b></td>
			 <td style="width:25%" align="center"><b><? echo date('d-F-y',strtotime($result['createddate']));?></b></td>
          </tr>
        </table></fieldset>
   <form name="cms" id="cms" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Add"/> <fieldset><legend><b>Prescription</b></legend>

 <table width="100%" border="0" cellpadding="0" cellspacing="5">
        
			
			 <tr>
            <td><strong>Rx</strong></td>
            <td><label>
             <input type="text" name="medicine" id="course" />
			
			<input type="hidden" name="course_val" id="course_val" />
            </label>&nbsp;&nbsp;&nbsp;<a href="" onclick="window.open('pop.php','popup','width=725,height=370,scrollbars=no,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280'); return false"><img src="images/add.png" /></a></td>
            
          </tr>
			<tr>
            <td><strong>Total</strong></td>
            <td><label>
              <input type="text" name="total" value="" maxlength="2"/>
            </label></td>
          </tr>
		  <tr> <td>&nbsp;&nbsp;</td></tr>
		  <tr>
		  <td>&nbsp;&nbsp;</td>
		   <td>
			Morning<input type="checkbox" name="morning" value="Morning">
			
			Noon<input type="checkbox" name="noon" value="Noon">
			
			Night<input type="checkbox" name="night" value="Night">
		
			Days:&nbsp;&nbsp;&nbsp;<input type="text" name="days"  maxlength="2" />&nbsp;&nbsp;&nbsp; <select name="food" style="width:150px;">
			  <option selected="selected" value="">--Select--</option>
			  <option value="After Food">After food</option>
			  <option value="Before Food">Before food</option>
			  <option value="SOS">SOS</option>
			  </select>
</td>
           
          </tr>

			
		
           <tr>
  <td>&nbsp;&nbsp;</td>
    <td colspan="6">Back<a href="treatment_done_old.php?patientid=<? echo $patientid;?>" style="text-decoration:none;color:#FFFFFF"><img src="images/icon/back.png" title="Back" height="30" width="30"/></a>&nbsp;&nbsp;<input type="submit" name="submit" value="Add" />&nbsp;&nbsp;Next<a href="fixappointments_old.php?patientid=<? echo $patientid;?>" style="text-decoration:none;color:#FFFFFF"><img src="images/icon/next.png" title="Next" height="30" width="30" /></a></td>
  </tr>
        </table>
      </fieldset> </form><center><? if($emsg!='') echo $emsg; ?></center><br />
	  <div align="right"><a href="prescriptionprint.php" style="text-decoration:none;color:#FFFFFF"><img src="images/printer.png"  height="18" width="18"/></a>
	  <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
  <tr class="headtr">
    <td width="10%" class="heading1">S.No</td>
    <td width="16%" class="heading1">Medicine</td>
    <td width="12%" class="heading1">Total</td>
    <td width="12%" class="heading1">Morning</td>
    <td width="10%" class="heading1">Noon</td>
    <td width="10%" class="heading1">Night</td>
    <td width="10%" class="heading1">Days</td>
    <td width="10%" class="heading1">Timing</td>
	<td width="5%" class="heading1">Manage</td>
    <td width="5%" class="heading1">Print</td>
  </tr>
  </table>
  <table width='100%' border='0'   align='center' cellpadding='0' cellspacing='0'  style='border-left:1px solid #dddddd;border-right:1px solid #dddddd'>
  <?php 
 include 'config.php';
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
  $query1 ="select * from prescription where patientid ='$id'";
   $result=mysql_query($query1)or die("Select error".mysql_error());
     $tbl_name="prescription"; 
	$targetpage = "prescription_old.php"; 
	 include("pagefunction.php");   
  $check=mysql_num_rows($result);
  if($check==0)
						{
						$Msg="<font color='#CC3300'>No Records Found!</font>";
		              
		                 }else{	
  
  while($fet = mysql_fetch_array($result))
  {
$id=$fet['id']; 
$patientid=$fet['patientid'];
 $medicine=$fet['medicine']; 
 $total=$fet['total']; 
 $morning=$fet['morning'];
  $noon=$fet['noon']; 
   $night=$fet['night'];
  $days=$fet['days'];
 $food=$fet['food'];
  echo "<tr class='headinnertr'>
                                            <td class='headinnerpad' width='10%'>$id</td>
										   <td class='headinnerpad' width='16%'>$medicine</td>
										    <td class='headinnerpad' width='12%'>$total</td>
											  <td class='headinnerpad' width='12%'>$morning</td>
											    <td class='headinnerpad' width='10%'>$noon</td>
												  <td class='headinnerpad' width='10%'>$night</td>
												    <td class='headinnerpad' width='10%'>$days</td>
													  <td class='headinnerpad' width='10%'>$food</td>
													    
										 	
											  <td class='headinnerpad' width='5%'><a href=\"prescription_old.php?action=submit&patientid=$patientid & id=$id\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>
											  	  <td class='headinnerpad' width='5%'><input type='checkbox' name='' value=''></td>		
										 						 	
										
								</tr>";
  
  
 
 }} ?>
  
</table><center> <? if($Msg!='') echo $Msg; ?></center>
<?=$pagination ?>  
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>



<? include("footer.php");?>
