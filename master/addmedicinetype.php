<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(1);
$username=$_SESSION['username'];
include('config.php');
include('header.php');
if(isset($_POST['action'])=="Register")
{
$medicinetype=ucfirst($_POST['medicinetype']); 
$clinicname=$_POST['clinicname'];
$createddate=$_POST['createddate'];
$status=$_POST['status'];

$sql=mysqli_query($dbcnx,"select medicinetype from medicinetypeinfo where medicinetype='$medicinetype'") or die("select error".mysqli_error());
$result=mysqli_num_rows($sql);
if($result>0)
{
$emsg="<font color='#CC3300'>Medicinetype Already Exists</font>";
}
else
{ 
$ins="insert into medicinetypeinfo set
                 
				  medicinetype='$medicinetype',
				  clinicname='Trial',
				  createddate=date('Y-M-D'),
				  status='Active'
				  
				  ";
$exqquery=mysqli_query($dbcnx,$ins) or die("Medicinetype Information insert error".mysqli_error());
}
if($exqquery)
{
$emsg="<font color='#009900'>Medicinetype information Successfully Saved</font>";
}
}				  
?>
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
<div id="centercontent">
<div class="smallmenu"><a href="medicinetypelist" style="text-decoration:none;color:#000">Manage Medicinetype</a> >> New Medicinetype</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <form name="cms"  id="cms" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> <fieldset>
<legend><b>New Medicinetype Details</b></legend>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
         	<tr>
            <td width="26%">Medicine Type</td>
            <td width="74%"><label><input type="text" name="medicinetype" value=""  maxlength="50" />
			</label></td>
			</tr>
			 
			<tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="Register" value="Register" />&nbsp;&nbsp;
              <a href="medicinetypelist" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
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















