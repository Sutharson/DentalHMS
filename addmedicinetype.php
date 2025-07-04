<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(1);
$username=$_SESSION['username'];
$clinicname=$_SESSION['clinicname'];
include('config.php');
include('header.php');
if(isset($_POST['action'])=="Register")
{
 
$medicinetype=ucfirst($_POST['medicinetype']); 
$clinicname=$_POST['clinicname'];
$createddate=$_POST['createddate'];
$status=$_POST['status'];

$sql=mysqli_query($dbcnx, "select medicinetype from medicinetypeinfo where medicinetype='$medicinetype'") or die("select error".mysqli_error());
$result=mysqli_num_rows($sql);
if($result>0)
{
$emsg="<font color='#CC3300'>Medicinetype Already Exists</font>";
}
else
{ 
$ins="insert into medicinetypeinfo set
                 
				  medicinetype='$medicinetype',
				  clinicname='$clinicname',
				  createddate=date('Y-M-D'),
				  status='Active'
				  
				  ";
$exqquery=mysqli_query($dbcnx, $ins) or die("Medicinetype Information insert error".mysqli_error());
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
<table width="715px" border="0" align="center" cellpadding="0" cellspacing="0">

  <tr>
    <td width="73%" class="righttop">&nbsp;</td>
  </tr>
  
  <tr>
    <td height="140"  align="center" valign="top" class="rightmid">
    
    <table width="100%" border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td>
		<form name="newpatient" action="#" method="post" onsubmit="return validate()">
		<input type="hidden" name="action" value="Add"/>

      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
	  
			<tr>
            <td width="26%">Medicine Type</td>
            <td width="74%"><label><input type="text" name="medicinetype" value=""  maxlength="50" />
			</label></td>
		
			<tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="Register" value="Register" />&nbsp;&nbsp;
             <input type="button"  name="Close" value="Close" onclick="window.close()"/></a>
            </td>
          </tr>
        </table>
     </form><center><?php  global $emsg; if($emsg!=''){ echo $emsg;} ?></center>
			
</td>
      </tr>
      
    </table></td>
  </tr>
  
  <tr>
    <td class="rightbot">&nbsp;</td>
  </tr>
</table>
















