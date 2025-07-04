<?php
session_start(); 
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
include 'config.php';
include('header.php');

$username=$_REQUEST['username'];
$clinicname =$_REQUEST['clinicname'];
if(empty($clinicname))
{
	$query1 ="select id,username,clinicname,calc,word,mail1,sms,facebook,in1,twitter,dailyreport,pendingcases,reports,backup,managebanners,news,apptsms,apptmail,remindersms,remindermail,calender,importdata,treatment,prsms,patientlogin,loginsms from pagesettings where username='$username'";
}
elseif(empty($username))
{
	$query1 ="select id,username,clinicname,calc,word,mail1,sms,facebook,in1,twitter,dailyreport,pendingcases,reports,backup,managebanners,news,apptsms,apptmail,remindersms,remindermail,calender,importdata,treatment,prsms,patientlogin,loginsms from pagesettings where clinicname='$clinicname' ";
}
elseif(!empty($username) && !empty($clinicname))
{
	$query1 ="select id,username,clinicname,calc,word,mail1,sms,facebook,in1,twitter,dailyreport,pendingcases,reports,backup,managebanners,news,apptsms,apptmail,remindersms,remindermail,calender,importdata,treatment,prsms,patientlogin,loginsms from pagesettings where username='$username' and clinicname='$clinicname'";
}
else
{
	$query1 = "select id,username,clinicname,calc,word,mail1,sms,facebook,in1,twitter,dailyreport,pendingcases,reports,backup,managebanners,news,apptsms,apptmail,remindersms,remindermail,calender,importdata,treatment,prsms,patientlogin,loginsms from pagesettings";
}
?>
<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<script type="text/javascript">
$().ready(function() {
	
	$("#username").autocomplete("autousername", {
		width:240,
		matchContains: true,
		mustMatch:false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#username").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
$().ready(function() {
	
	$("#clinicname").autocomplete("autoclinicname", {
		width:240,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#clinicname").result(function(event, data, formatted) {
		$("#course_val1").val(data[1]);
	});
});

</script>


<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000000">Dashboard</a> >> <a href="settings" style="text-decoration:none">Settings</a>>>Page Settings</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
 <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div> 
  <div align="right"><a href="addnewpage" style="text-decoration:none;"><img src="images/icon/configuration_settings.png" height="30" width="50">Add New Page</a></div>      
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
  <form name="cms" action="" method="post"  onsubmit="return validate()">
  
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
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td width="34%" align="right" class="searchtxt"><input type="text" name="username"  id="username" placeholder="User Name"/></td>
        <td width="7%" align="left"><input type="hidden" name="course_val" id="course_val" /></td>
        <td width="25%" align="left"><input type="text" name="clinicname"  id="clinicname" placeholder="Clinic Name"/>
          <input type="hidden" name="course_val1" id="course_val1" /></td>
        <td width="18%" align="left"><input type="submit" value="Search" name="search" /></td>
        <td width="16%" align="left">&nbsp;</td>
      </tr>
      <tr>
        <td align="right">&nbsp;</td>
        <td align="right">&nbsp;</td>
        <td align="right">&nbsp;</td>
        <td align="center">&nbsp;</td>
        <td align="center">&nbsp;</td>
      </tr>
    </table></td>
    </tr>
  
</table>
</div>

</form>
<script type="text/javascript">
function validate()
{
var a=document.cms.username.value;
var b=document.cms.clinicname.value;
if(a=="" && b=="")
{
alert("Please Enter Any One Field For Your Search");
return false;
}
return true;
}
</script>	
<br/>

<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
  <tr class="headtr">
  
    <td width="20%" class="heading1">Clinicname</td>
    <td width="50%" class="heading1">Activation List</td>
    <td width="10%" class="heading1"></td>
	<td width="10%" class="heading1"></td>
	<td width="10%" class="heading1"></td>
    </tr>
	</table>
	<table width='100%' border='0'   align='center' cellpadding='0' cellspacing='0'  style='border-left:1px solid #dddddd;border-right:1px solid #dddddd'>
	
 <?php
include 'config.php';
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
	 $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());
	 $tbl_name="pagesettings";    
     $targetpage = "pagesettings"; 
	 if(!isset($_REQUEST['search']))
	 {
	 include("adminpagefunction.php");
	 }
 $check=mysqli_num_rows($result);
  if($check==0)
						{
						$Msg="<font color='#CC3300'>No Records Found!</font>";
		              
		                 }else{	
while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))
{
$id=$fet['id'];
$username=$fet['username'];
$clinicname=$fet['clinicname'];
$calc=$fet['calc'];
$word=$fet['word'];
$mail1=$fet['mail1'];
$sms=$fet['sms'];
$facebook=$fet['facebook'];
$in1=$fet['in1'];
$twitter=$fet['twitter'];
$dailyreport=$fet['dailyreport'];
$pendingcases=$fet['pendingcases'];
$reports=$fet['reports'];
$lab=$fet['lab'];
$backup=$fet['backup'];
$managebanners=$fet['managebanners'];
$news=$fet['news'];
$apptmail=$fet['apptmail'];
$apptsms=$fet['apptsms'];
$remindersms=$fet['remindersms'];
$remindermail=$fet['remindermail'];
$calender=$fet['calender'];
$importdata=$fet['importdata'];
$treatment=$fet['treatment'];
$prsms=$fet['prsms'];
$patientlogin=$fet['patientlogin'];
$loginsms=$fet['loginsms'];
   ?> <tr class='headinnertr'>
	                                         
										   
					 
											  <td class='headinnerpad' width='20%'><?php echo  $fet['clinicname'];?></td>
											  <td class='headinnerpad' width='50%'>
											   <?php  if($sms=='active'){echo "Sms"; ?><input type="radio" name="sms" id="sms" checked="checked"  disabled="disabled"><?php }?>
											   <?php if($apptsms=='active'){ echo"Appointment Sms:";?><input type="radio" name="apptsms" id="apptsms" checked="checked"  disabled="disabled"><?php }?>
<?php if($apptmail=='active'){ echo"Appointment Mail:";?><input type="radio" name="apptmail" id="apptmail" checked="checked"  disabled="disabled"><?php }?>
<?php if($remindersms=='active'){ echo"Reminder Sms:";?><input type="radio" name="remindersms" id="remindersms" checked="checked"  disabled="disabled"><?php }?>
<?php if($remindermail=='active'){ echo "Reminder Mail:";?><input type="radio" name="remindermail" id="remindermail" checked="checked"  disabled="disabled"><?php }?>
<?php if($prsms=='active'){ echo "Patient Registeration Sms:";?><input type="radio" name="prsms" id="prsms" checked="checked"  disabled="disabled"><?php }?>
<?php if($loginsms=='active'){ echo "Login Sms:";?><input type="radio" name="loginsms" id="loginsms" checked="checked"  disabled="disabled"><?php }?><br /><br />

 <?php  if($calc=='active'){echo"Calc:";?><input type="radio" name="calc" id="calc" checked="checked"  disabled="disabled"><?php }?>
 <?php  if($word=='active'){echo "Word:";?><input type="radio" name="word" id="word" checked="checked"  disabled="disabled"><?php }?>
 <?php if($mail1=='active'){ echo "Mail:"; ?><input type="radio" name="mail1" id="mail1" checked="checked"  disabled="disabled"><?php }?>
<?php  if($facebook=='active'){echo "Facebook:";?><input type="radio" name="facebook" id="facebook" checked="checked"  disabled="disabled"><?php }?>
<?php  if($in1=='active'){ echo "In";?><input type="radio" name="in1" id="in1" checked="checked"  disabled="disabled"><?php }?>
<?php if($twitter=='active'){ echo "Twitter:";?><input type="radio" name="twitter" id="twitter" checked="checked"  disabled="disabled"><?php }?>
<?php if($news=='active'){ echo "News:";?><input type="radio" name="news" id="news" checked="checked"  disabled="disabled"><?php }?>
  <?php if($calender=='active'){ echo"Calender:";?><input type="radio" name="calender" id="calender" checked="checked"  disabled="disabled"><?php }?>
  <br /><br />
  
<?php  if($dailyreport=='active'){echo "Daily Report:";?><input type="radio" name="dailyreport" id="dailyreport" checked="checked"  disabled="disabled"><?php }?>
<?php if($pendingcases=='active'){ echo"Pending Cases:";?><input type="radio" name="pendingcases" id="pendingcases" checked="checked"  disabled="disabled"><?php }?>
<?php if($reports=='active'){ echo "Reports:";?><input type="radio" name="reports" id="reports" checked="checked"  disabled="disabled"><?php }?>
<?php if($lab=='active'){echo "Lab:";?><input type="radio" name="lab" id="lab" checked="checked"  disabled="disabled"><?php }?>
<?php if($backup=='active'){ echo "Backup:";?><input type="radio" name="backup" id="backup" checked="checked"  disabled="disabled"><?php }?>
<?php if($managebanners=='active'){ echo "Manage Banners:";?><input type="radio" name="managebanners" id="managebanners" checked="checked"  disabled="disabled"><?php }?>
<?php if($importdata=='active'){ echo"Import Data:";?><input type="radio" name="importdata" id="importdata" checked="checked"  disabled="disabled"><?php }?> 
<?php if($patientlogin=='active'){ echo "Patient Login:";?><input type="radio" name="patientlogin" id="patientlogin" checked="checked"  disabled="disabled" ><?php }?></td>



								<?php echo"<td class='headinnerpad' width='10%'><a href=\"addnewpage\" style='text-decoration:none'><img src='images/add.png' height='18' width='18'></a></td>
								  <td class='headinnerpad' width='10%'> <a href=\"editpage?id=$id\" style='text-decoration:none'><img src='images/1349441595_document_edit.png' height='18' width='18'></a></td>
								 <td class='headinnerpad' width='10%'><a href=\"pagesettings?action=delete&id=$id\" onclick=\"if(confirm ('Do you want to delete this record?')){return true;} else{return false;}\" style='text-decoration:none'><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td></tr>";?>
										 		 
								<?php 
  
  
 
 }} ?>
</table><center> <?php if($Msg!='') echo $Msg; ?></center>
  <?=$pagination ?> 

       
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>

 
<?php include('footer.php');?>
