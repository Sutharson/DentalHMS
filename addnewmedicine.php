<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
$username=$_SESSION['username'];
$clinicname=$_SESSION['clinicname'];
include('config.php');
include('header.php');
if(isset($_POST['action'])=="Register")
{
$medicinetype=$_POST['medicinetype']; 
$medicinename=$_POST['medicinename']; 
$clinicname=$_POST['clinicname'];
$createddate=$_POST['createddate'];
$createdperson=$_POST['createdperson'];
$status=$_POST['status'];

$sql=mysqli_query("select medicinename,medicinetype,clinicname from medicineinfo where medicinename='$medicinename' and medicinetype='medicinetype' and clinicname='$clinicname'") or die("select error".mysqli_error());
$result=mysqli_num_rows($sql);
if($result>0)
{
$emsg="<font color='#CC3300'>Medicinename Already Exists</font>";
}
else if(($medicinename=='') && ($medicinetype==''))
{ 
$emsg="<font color='#CC3300'>Please Enter Your medicinename and Medicinetype Details</font>";
}
else
{
$ins="insert into medicineinfo set
                 
				  medicinename='$medicinename',
				  medicinetype='$medicinetype',
				  clinicname='$clinicname',
				  createddate=date('Y-M-D'),
				  createdperson='$username',
				  status='Inactive'
				  
				  ";
$exqquery=mysqli_query($dbcnx, $ins) or die("Medicine Information insert error".mysqli_error());
}
if($exqquery)
{
$emsg="<font color='#009900'>Medicine Information Successfully Saved</font>";
echo"<script>window.location.href='managemedicine'</script>";
}
}				  
?>
<link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>
<script type="text/javascript" src="js/tcal.js"></script>
<script type="text/javascript" src="jquery.validate.min.js"></script>

<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="managemedicine" style="text-decoration:none;color:#000">Manage Medicine</a> >> New Medicine</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <form name="cms" id="cms" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> <fieldset><legend><b>New Medicine Details</b></legend>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
	  <tr>
            <td width="26%">Medicine Type</td>
            <td width="74%"><label><select id="medicinetype" name="medicinetype">
			<option value="">Medicine Type</option>
			<? $sql=mysqli_query($dbcnx, "select medicinetype from medicinetypeinfo") or die("select error".mysqli_error());
			while($row=mysql_fetch_array($sql))
			{
			echo"<option value='{$row[medicinetype]}'>{$row[medicinetype]}</option>";
			}?>
				
			</select>
			</label><a href="" onclick="window.open('addmedicinetype','addnewmedicinetype','width=240,height=170,scrollbars=no,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,left=680,top=350'); return false"  style="text-decoration:none"><img src="images/add.png" /></a> <div id="msg1" style="color:#FF0000"></div> </td>
			</tr>
			<tr>
            <td width="26%">Clinic Name</td>
            <td width="74%"> <label><input type="text" name="clinicname" value="<?php echo $clinicname;?>"  maxlength="50" readonly=""/>
			</label></td>
			</tr>
         <tr>
            <td width="26%">Medicine Name</td>
            <td width="74%"> <label><input type="text" name="medicinename" value="" placeholder="Medicine Name" maxlength="50"/>
			</label><div id="msg2" style="color:#FF0000"></div></td>
			</tr>
			<tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="Register" value="Register" />&nbsp;&nbsp;
             <a href="managemedicine" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
            </td>
          </tr>
        </table>
      </fieldset> </form><center><? if($emsg!='') echo $emsg; ?></center>
   </td>
   </tr>
    <tr>
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
</table>
</div>
<script language="javascript">
function validate()
{
var str=true;
document.getElementById("msg1").innerHTML="";
document.getElementById("msg2").innerHTML="";
if(document.cms.medicinetype.value=='')
{
document.getElementById("msg1").innerHTML="Pls Select Your Medicine Type";
str=false;
}
if(document.cms.medicinename.value=='')
{
document.getElementById("msg2").innerHTML="Pls Enter Medicine Name";
}
return  str;
}
</script>
 <script type="text/javascript">
$().ready(function() {
	   $('#Settings').addClass('active');
	});
</script>


<? include("footer.php");?>


















