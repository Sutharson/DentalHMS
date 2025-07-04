<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(E_ALL & ~E_NOTICE);
ini_set("display_errors",1);
$clinicname=$_SESSION['clinicname'];
include('config.php');
include('header.php');
$id=isset($_GET['id']);
$sql=mysqli_query($dbcnx,"select * from remainder where id='$id'") or die("select error".mysqli_error());
$res=mysqli_fetch_array($sql,MYSQLI_ASSOC);

if(isset($_POST['action'])=="submit")
{
$clinicname=$_POST['clinicname'];
$title=$_POST['title'];
$time=$_POST['time'];
$message=$_POST['message'];
$reminderdate=$_POST['reminderdate'];
$modifieddate=$_POST['modifieddate'];
$result=$date.$month.$year;
$result1=date('d-m-y',strtotime($result));

$ins="update remainder set
clinicname='$clinicname',
title='$title',
date='$date',
month='$month',
year='$year',
reminderdate='$reminderdate',
message='$message',
time='$time',
modifieddate=now()
where id='$id'
 ";
$exqquery=mysqli_query($dbcnx,$ins) or die("Insert error".mysqli_error());
}
if(isset($exqquery))
{
$emsg="<font color='#009900'>Remainder information Successfully Saved </font>";
}
?>

<link rel="stylesheet" type="text/css" href="style/tcal.css" />

<script type="text/javascript" src="js/tcal.js"></script>

<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main.php" style="text-decoration:none;color:#000">Home</a> >> <a href="mainreminder.php" style="text-decoration:none;color:#000">Reminder</a> >> Reschedule Reminder</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
            <div class="inner_title" ><div style="float:left; width:50%">Rescheduled Remainder</div></div>

      <link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>
<script type="text/javascript" src="js/tcal.js"></script>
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

<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<script type="text/javascript">
$().ready(function() {
	
	$("#time").autocomplete("autotime.php", {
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
	<form name="cms" id="cms" action="#" method="post">
<input type="hidden" name="action" value="Register"/>       
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
        		
          
		 
      <input type="hidden" name="clinicname"  value="<?php echo $clinicname;?>"  maxlength="50" placeholder="Clinic Name" readonly=""/>
       
		 
		   <tr>
            <td>Title</td>
            <td><input type="text" name="title" id="title"  maxlength="50" placeholder="Remainder Title" value="<?php echo $res['title'];?>"/></td>
			          </tr>
		   <tr>
            <td>Reminder Date</td>
           <td><input type="text" name="reminderdate" value="<?php echo $res['reminderdate'];?>"  style="width:90px" placeholder="Date"  onclick="this.value=''"/>
            </label>Time<input type="text" name="time" id="time" value="<?php echo $res['time'];?>"   placeholder="Time" style="width:60px"/> 
			
            </label><input type="hidden" id="course_val4" class="course_val4"/></td>
          </tr>
		   <tr>
            <td>Message</td>
            <td><textarea name="message" rows="5" cols="10" placeholder="Type Your Message Here"><?php echo $res['message'];?></textarea></td>
          </tr>
		  
            <tr>
            <td>&nbsp;</td>
            <td><label>
              <input type="submit"  name="Register" value="Update" />
              <a href="main.php" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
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