<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
error_reporting(E_ALL & ~E_NOTICE);
ini_set("display_errors",1);
$clinicname=$_SESSION['clinicname'];
$role=$_SESSION['role'];
include('config.php');
include('header.php');
if(isset($_POST['action'])=="submit")
{
$clinicname=$_POST['clinicname'];
$title=$_POST['title'];
$time=$_POST['time'];
$reminderdate=$_POST['reminderdate'];
$message=$_POST['message'];
$createddate=$_POST['createddate'];
$result=$date.$month.$year;
$result1=date('d-m-y',strtotime($result));
$sql=mysqli_query($dbcnx,"select * from remainder where clinicname='$clinicname' and title='$title' and reminderdate='$result1' and time='$time' and message='$message'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql);
if($res>0)
{
}
else
{
$ins="insert into remainder set 
clinicname='$clinicname',
title='$title',
reminderdate='$reminderdate',
time='$time',
message='$message',
createddate=date('Y-M-D')

";
$exqquery=mysqli_query($dbcnx,$ins) or die("Insert error".mysqli_error());
}
}

if($exqquery)
{
$emsg="<font color='#009900'>Reminder information Successfully Saved </font>";
}
?>

<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<script type="text/javascript">
$().ready(function() {
	
	$("#time").autocomplete("autotime", {
		width: 60,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#time").result(function(event, data, formatted) {
		$("#course_val4").val(data[1]);
	});
});



</script>


<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home</a> >> <a href="mainreminder" style="text-decoration:none;color:#000">Reminder</a> >> Add Reminder</div><div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   <td align="left" valign="top" class="rightmidlarge">
   
<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>

<script type="text/javascript" src="jquery.validate.min.js"></script>
<style>
.error {
    color: #FB3A3A;
    display: inline-block;
    
	padding: 0;
    text-align: left;
   
}
</style>
<script type="text/javascript" src="js/validation.js"></script>


<div class="inner_title" ><div style="float:left; width:50%">Add Reminder</div></div>

	<form name="cms" id="cms" action="#" method="post">
<input type="hidden" name="action" value="Register"/>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
        		
          
		 
          <input type="hidden" name="clinicname"  value="<?php echo $clinicname;?>"  maxlength="50" placeholder="Clinic Name" readonly=""/>
        
		   <tr>
            <td><strong>Title</strong></td>
            <td><input type="text" name="title" value=""  maxlength="50" placeholder="Remainder Title"/></td>
          </tr>
		   <tr>
            <td><strong>Reminder Date</strong></td>
           <td><input type="text" name="reminderdate" value="<?php date_default_timezone_set('Asia/calcutta'); echo $x=date('d-m-Y');?>"  style="width:90px"  onclick="this.value=''" />
            </label><strong>Time</strong><input type="text" name="time" id="time" value=""   placeholder="Time" style="width:60px"/> 
			
            </label><input type="hidden" id="course_val4" class="course_val4"/></td>
          </tr>
		   <tr>
            <td><strong>Message</strong></td>
            <td><textarea name="message" rows="5" cols="10" placeholder="Type Your Message Here"></textarea></td>
          </tr>
		  
            <tr>
            <td>&nbsp;</td>
            <td><label>
              <input type="submit"  name="Register" value="Add" />
              <a href="main" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
            </label></td>
          </tr>
        </table>
       </form> <center><?php if($emsg!='') echo $emsg; ?></center></td>
  </td>
   </tr>
  
  <tr>
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
<?php include("footer.php");?>