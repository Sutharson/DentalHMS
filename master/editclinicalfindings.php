<?php
session_start();
$username=$_SESSION['username'];
include('config.php');
include('header.php');
$cfindid=$_GET['cfindid'];
$sql=mysqli_query($dbcnx,"select * from clinicfinddetails where cfindid='$cfindid'") or die("select error".mysqli_error());
$res=mysqli_fetch_array($sql,MYSQLI_ASSOC);
$res1=$res['clinicfind'];
if(isset($_POST['action'])=="Register")
{
$clinicfind=$_POST['clinicfind'];
$modifieddate=$_POST['modifieddate'];
if($clinicfind=='')
{
$emsg="<font color='#CC3300'>Clinical Finding Information Already Exists</font>";
}
else
{ 
$ins="update clinicfinddetails set
                 
				  clinicfind='$clinicfind',
				  modifieddate=now() 
				  where clinicfind='$res1'
				   ";
$exqquery=mysqli_query($dbcnx,$ins) or die("Clinical Finding Information Update error".mysqli_error());
}
if($exqquery)
{
$emsg="<font color='#009900'>Clinical Finding information Successfully Updated</font>";
echo"<script>window.location.href='manageclinicalfindings.php'</script>";
}
}				  
?>


<div id="centercontent">
<div class="smallmenu"><a href="main.php">Home >> </a><a href="manageclinicalfindings.php">Manage Clinical Findings</a> >> Update Clinical Findings</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> <fieldset><legend><b>Update Clinical Findings</b></legend>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
        	 <tr>
            <td width="26%">Clinic Find Name</td>
            <td width="74%"><label><input type="text" name="clinicfind" value="<?php echo $res['clinicfind'];?>"/>
			</td></label>
			</tr>
			<tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="Register" value="Register" />&nbsp;&nbsp;
             <a href="manageclinicalfindings.php" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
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

























