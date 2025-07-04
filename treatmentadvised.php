<?php
session_start();
error_reporting(1);
$username=$_POST['username'];
include('config.php');
include('header.php');
if(isset($_POST['action'])=="Register")
{
 
$treatment=$_POST['treatment']; 
$createddate=$_POST['createddate'];
$createdperson=$_POST['createdperson'];
$status=$_POST['status'];

$sql=mysqli_query($dbcnx,"select treatment from treatmentadvisedinfo where treatment='$treatment'") or die("select error".mysqli_error());
$result=mysqli_num_rows($sql);
if($result>0)
{
$emsg="<font color='#CC3300'>Treatment Already Exists</font>";
}
else
{ 
$ins="insert into treatmentadvisedinfo set
                 
				  treatment='$treatment',
				  createddate=date('Y-M-D'),
				  createdperson='$username',
				  status='Inactive'
				  
				  ";
$exqquery=mysqli_query($dbcnx,$ins) or die("Treatment insert error".mysqli_error());
}
if($exqquery)
{
$emsg="<font color='#009900'>Treatment information Successfully Saved</font>";
}
}				  
?>
<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main.php">Home >> </a><a href="managetreatmentadvised.php">Manage Treatments Information</a> >> Treatment Advised</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> <fieldset><legend><b>Treatment Advised</b></legend>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
         <tr>
            <td width="26%">Treatment Advised</td>
            <td width="74%"><label><input type="text" name="treatment" value=""/>
			</label></td>
			</tr>
			<tr>
             <td>&nbsp;</td>
              <td><input type="submit"  name="Register" value="Register" />&nbsp;&nbsp;
             <a href="managetreatmentadvised.php" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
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

