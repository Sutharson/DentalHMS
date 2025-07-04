<?php
session_start();
$username=$_SESSION['username'];
include('config.php');
include('header.php');
if(isset($_POST['action'])=="Register")
{
$clinicfind=$_POST['clinicfind'];
$createddate=$_POST['createddate'];
$createdperson=$_POST['createdperson'];
$status=$_POST['status'];

$sql=mysqli_query($dbcnx,"select clinicfind from clinicfinddetails where clinicfind='$clinicfind'") or die("select error".mysqli_error());
$result=mysqli_num_rows($sql);
if($result>0)
{
$emsg="<font color='#CC3300'>Clinical Finding Information Already Exists</font>";
}
else
{ 
$ins="insert into clinicfinddetails set
                 
				  clinicfind='$clinicfind',
				  createddate=date('Y-M-D'),
				  createdperson='$username',
				  status='Inactive'
				   ";
$exqquery=mysqli_query($dbcnx,$ins) or die("Clinical Finding Information insert error".mysqli_error());
}
if($exqquery)
{
$emsg="<font color='#009900'>Clinical Finding information Successfully Saved</font>";
echo"<script>window.location.href='manageclinicalfindings.php'</script>";
}
}				  
?>


<div id="centercontent">
<div class="smallmenu"><a href="main.php">Home >> </a><a href="manageclinicalfindings.php">Manage Clinical Findings</a> >> New Clinical Findings</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
 
   <td align="left" valign="top" class="rightmidlarge">
   <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> <fieldset><legend><b>New Clinical Findings</b></legend>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
        	 <tr>
            <td width="26%">Clinic Find Name</td>
            <td width="74%"><label><input type="text" name="clinicfind" value=""/>
			</td></label>
			</tr>
			<tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="Register" value="Register" />&nbsp;&nbsp;
             <a href="manageclinicalfindings.php" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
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
<?php include("footer.php");?>

