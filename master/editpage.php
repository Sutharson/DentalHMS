<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
include('config.php');
include('header.php');
$id=$_GET['id'];
$sql=mysqli_query($dbcnx,"select id,username,clinicname,calc,word,mail1,sms,facebook,in1,twitter,dailyreport,pendingcases,reports,backup,managebanners,news,apptsms,apptmail,remindersms,remindermail,calender,importdata,treatment,prsms,patientlogin,loginsms from pagesettings  where id='$id'") or die("select error".mysqli_error());
$res=mysqli_fetch_array($sql,MYSQLI_ASSOC);
$res1=$res['clinicname'];
if(isset($_POST['action'])=="Register")
{
 
$username=$_POST['username'];
$clinicname=$_POST['clinicname']; 
$calc=$_POST['calc'];
$word=$_POST['word'];
$mail1=$_POST['mail1'];
$sms=$_POST['sms'];
$facebook=$_POST['facebook'];
$in1=$_POST['in1'];
$twitter=$_POST['twitter'];
$dailyreport=$_POST['dailyreport'];
$pendingcases=$_POST['pendingcases'];
$reports=$_POST['reports'];
$lab=$_POST['lab'];
$backup=$_POST['backup'];
$managebanners=$_POST['managebanners'];
$news=$_POST['news'];
$apptsms=$_POST['apptsms'];
$apptmail=$_POST['apptmail'];
$remindersms=$_POST['remindersms'];
$remindermail=$_POST['remindermail'];
$calender=$_POST['calender'];
$importdata=$_POST['importdata'];
$treatment=$_POST['treatment'];
$prsms=$_POST['prsms'];
$patientlogin=$_POST['patientlogin'];
$loginsms=$_POST['loginsms'];
if($username=='')
{
$emsg="<font color='#CC3300'>Please Enter Your Username</font>";
}
else
{ 
$ins="update pagesettings set
                  username='$username',
               	 calc='$calc',
				 word='$word',
				 mail1='$mail1',
				 sms='$sms',
                 facebook='$facebook',
                  in1='$in1',
				  twitter='$twitter',
dailyreport='$dailyreport',
pendingcases='$pendingcases',
reports='$reports',
lab='$lab',
backup='$backup',
managebanners='$managebanners',news='$news',
apptsms='$apptsms',
apptmail='$apptmail',
remindermail='$remindermail',
remindersms='$remindersms',calender='$calender',
importdata='$importdata',
treatment='$treatment',
prsms='$prsms',
patientlogin='$patientlogin',
loginsms='$loginsms'

				  where id='$id' and clinicname='$res1'
				  
				  ";
$exqquery=mysqli_query($dbcnx,$ins) or die("Page Settings Update error".mysqli_error());
}
if($exqquery)
{
$emsg="<font color='#009900'>Page Settings  Successfully Updated</font>";
}
}				  
?>


<div id="centercontent">
<div class="smallmenu"><a href="main">Home >> </a><a href="pagesettings">Page Settings Details</a> >> Update Page Setting</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> <fieldset><legend><b>Update Medicinetype Details</b></legend>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
         <tr>
            <td width="26%">User Name</td>
            <td width="74%"><label><input type="text" name="username" value="<?php echo $res['username'];?>" maxlength="50"/>
			</label><div id="msg1" style="color:#FF0000"></div></td>
			</tr>
			 <tr>
            <td width="26%">Clinic Name</td>
            <td width="74%"><label><input type="text" name="clinicname" value="<?php echo $res['clinicname'];?>" />
			</label></td>
			</tr>
			 <tr>
            <td width="26%">Page1-Calc</td>
            <td width="74%"><label>
      Active<input type="radio"  name="calc" id="calc" value="active" checked="checked" /> Inactive<input type="radio"  id="calc" name="calc"  value="inactive"/>
    		</label></td>
			</tr>
			 <tr>
            <td width="26%">Page2-Word</td>
            <td width="74%"><label>
       Active <input type="radio"  name="word" id="word" value="active" checked="checked" /> Inactive<input type="radio" id="word"  name="word"  value="inactive" />
    		</label></td>
			</tr>
			 <tr>
            <td width="26%">Page3-Mail</td>
            <td width="74%"><label>
       Active <input type="radio"  name="mail1"  id="mail1"  value="active"  checked="checked" /> Inactive<input type="radio" id="mail1" name="mail1"  value="inactive" />
    		</label></td>
			</tr>
			 <tr>
            <td width="26%">Page4-Sms</td>
            <td width="74%"><label>
       Active <input type="radio"  name="sms" id="sms"  value="active" checked="checked" /> Inactive<input type="radio"  name="sms" id="sms"  value="inactive" />
    		</label></td>
			</tr>
			 <tr>
            <td width="26%">Page5-Facebook.com</td>
            <td width="74%"><label>
       Active <input type="radio"  name="facebook"  id="facebook" value="active" checked="checked" /> Inactive<input type="radio"  id="facebook"  name="facebook"  value="inactive" />
    		</label></td>
			</tr>
			 <tr>
            <td width="26%">Page6-In.com</td>
            <td width="74%"><label>
       Active <input type="radio"  name="in1" id="in1"  value="active" checked="checked" /> Inactive<input type="radio"  name="in1" id="in1"  value="inactive" />
    		</label></td>
			</tr>
			 <tr>
            <td width="26%">Page7-Twitter.com</td>
            <td width="74%"><label>
       Active <input type="radio"  name="twitter" id="twitter" value="active" checked="checked"  /> Inactive<input type="radio"  name="twitter" id="twitter"  value="inactive" />
    		</label></td>
			</tr>
			 <tr>
            <td width="26%">Page8-Daily Report</td>
            <td width="74%"><label>
       Active <input type="radio"  name="dailyreport"  id="dailyreport" value="active"  checked="checked" /> Inactive<input type="radio"  name="dailyreport" id="dailyreport"  value="inactive" />
    		</label></td>
			</tr>
			 <tr>
            <td width="26%">Page9-Pending Cases</td>
            <td width="74%"><label>
       Active <input type="radio"  name="pendingcases" id="pendingcases"  value="active" checked="checked" /> Inactive<input type="radio"  name="pendingcases" id="pendingcases" value="inactive" />
    		</label></td>
			</tr>
			 <tr>
            <td width="26%">Page10-Reports</td>
            <td width="74%"><label>
       Active <input type="radio"  name="reports"  id="reports" value="active" checked="checked" /> Inactive<input type="radio"  name="reports" id="reports"  value="inactive" />
    		</label></td>
			</tr>
			 <tr>
            <td width="26%">Page11-Lab</td>
            <td width="74%"><label>
       Active <input type="radio"  name="lab" id="lab"  value="active" checked="checked" /> Inactive<input type="radio"  name="lab" id="lab"  value="inactive" />
    		</label></td>
			</tr>
			 <tr>
            <td width="26%">Page12-Backup</td>
            <td width="74%"><label>
       Active <input type="radio"  name="backup"  id="backup" value="active" checked="checked" /> Inactive<input type="radio"  name="backup" id="backup"  value="inactive" />
    		</label></td>
			</tr>
			 <tr>
            <td width="26%">Page13-Managebanners</td>
            <td width="74%"><label>
       Active <input type="radio"  name="managebanners"  id="managebanners" value="active" checked="checked" /> Inactive<input type="radio"  name="managebanners" id="managebanners"  value="inactive" />
    		</label></td>
			</tr>
			<tr>
            <td width="26%">Page14-News</td>
            <td width="74%"><label>
       Active <input type="radio"  name="news"  id="news" value="active" checked="checked" /> Inactive<input type="radio"  name="news" id="news"  value="inactive" />
    		</label></td>
			</tr>
			<tr>
            <td width="26%">Page15-Appointment Sms</td>
            <td width="74%"><label>
       Active <input type="radio"  name="apptsms"  id="apptsms" value="active" checked="checked" /> Inactive<input type="radio"  name="apptsms" id="apptsms"  value="inactive" />
    		</label></td>
			</tr>
			<tr>
            <td width="26%">Page16-Appointments Mail</td>
            <td width="74%"><label>
       Active <input type="radio"  name="apptmail"  id="apptmail" value="active" checked="checked" /> Inactive<input type="radio"  name="apptmail" id="apptmail"  value="inactive" />
    		</label></td>
			</tr>
			<tr>
            <td width="26%">Page17-Reminder Sms</td>
            <td width="74%"><label>
       Active <input type="radio"  name="remindersms"  id="remindersms" value="active" checked="checked" /> Inactive<input type="radio"  name="remindersms" id="remindersms"  value="inactive" />
    		</label></td>
			</tr>
			<tr>
            <td width="26%">Page18-Reminder Mail</td>
            <td width="74%"><label>
       Active <input type="radio"  name="remindermail"  id="remindermail" value="active" checked="checked" /> Inactive<input type="radio"  name="remindermail" id="remindermail"  value="inactive" />
    		</label></td>
			</tr>
			<tr>
            <td width="26%">Page19-Calender</td>
            <td width="74%"><label>
       Active <input type="radio"  name="calender"  id="calender" value="active" checked="checked" /> Inactive<input type="radio"  name="calender" id="calender"  value="inactive" />
    		</label></td>
			</tr>
			<tr>
            <td width="26%">Page20-Import Data</td>
            <td width="74%"><label>
       Active <input type="radio"  name="importdata"  id="importdata" value="active" checked="checked" /> Inactive<input type="radio"  name="importdata" id="importdata"  value="inactive" />
    		</label></td>
			</tr>
			<tr>
            <td width="26%">Page21-Treatment Settings</td>
            <td width="74%"><label>
       Active <input type="radio"  name="treatment"  id="treatment" value="active" checked="checked" /> Inactive<input type="radio"  name="treatment" id="treatment"  value="inactive" />
    		</label></td>
			</tr>
			<tr>
            <td width="26%">Page22-Patient Registeration Sms</td>
            <td width="74%"><label>
       Active <input type="radio"  name="prsms"  id="prsms" value="active" checked="checked" /> Inactive<input type="radio"  name="prsms" id="prsms"  value="inactive" />
    		</label></td>
			</tr>
			<tr>
            <td width="26%">Page23-Patient Login</td>
            <td width="74%"><label>
       Active <input type="radio"  name="patientlogin"  id="patientlogin" value="active" checked="checked" /> Inactive<input type="radio"  name="patientlogin" id="patientlogin"  value="inactive" />
    		</label></td>
			</tr>
			<tr>
            <td width="26%">Page24-Login Sms</td>
            <td width="74%"><label>
       Active <input type="radio"  name="loginsms"  id="loginsms" value="active" checked="checked" /> Inactive<input type="radio"  name="loginsms" id="loginsms"  value="inactive" />
    		</label></td>
			</tr>
			<tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="Register" value="Update" />&nbsp;&nbsp;
             <a href="pagesettings" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
            </td>
          </tr>
        </table>
      </fieldset> </form><center><?php if($emsg!='') echo $emsg; ?></center>
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
<?php include("footer.php");?>






















\