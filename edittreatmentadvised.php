<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";

error_reporting(1);
$username=$_POST['username'];
include('config.php');
include('header.php');
$tadvisedid=$_GET['tadvisedid'];
$sql=mysqli_query($dbcnx, "select * from treatmentadvisedinfo where tadvisedid='$tadvisedid'") or die("select error".mysqli_error());
$res=mysqli_fetch_array($sql, MYSQLI_ASSOC);
$res1=$res['treatment'];
if(isset($_POST['action'])=="Register")
{
$treatment=$_POST['treatment']; 
$modifieddate=$_POST['modifieddate'];
if($treatment=='')
{
$emsg="<font color='#CC3300'>Please Enter  Your Treatment</font>";
}
else
{ 
$ins="Update treatmentadvisedinfo set
                 
				  treatment='$treatment',
				  modifieddate=now()
				  where tadvisedid='$tadvisedid' and treatment='$res1'
				  				  				  
				  ";
$exqquery=mysqli_query($dbcnx, $ins) or die("Treatment Update error".mysqli_error());
}
if($exqquery)
{
$emsg="<font color='#009900'>Treatment information Successfully Updated</font>";
}
}				  
?>
<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main.php">Home >> </a><a href="managetreatmentadvised.php">Treatments Advised  Details </a> >> Update Treatment Advised Details</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> <fieldset><legend><b>Update Treatment Advised Details</b></legend>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
         <tr>
            <td width="26%">Treatment Advised</td>
            <td width="74%"><label><input type="text" name="treatment" value="<?php echo $res['treatment'];?>"/>
			</label></td>
			</tr>
			<tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="Register" value="Update" />&nbsp;&nbsp;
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

