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
$treatmentid=$_GET['treatmentid'];
$sql=mysqli_query($dbcnx, "select * from treatmentinfo where treatmentid='$treatmentid'") or die("select error".mysqli_error());
$res=mysqli_fetch_array($sql, MYSQLI_ASSOC);
$res1=$res['treatmentname'];
if(isset($_POST['action'])=="Register")
{
$treatmentname=$_POST['treatmentname']; 
$clinicname=$_POST['clinicname'];
$modifieddate=$_POST['modifieddate'];
if($treatmentname=='')
{
$emsg="<font color='#CC3300'>Please Enter  Your Treatmentname</font>";
}
else
{ 
$ins="Update treatmentinfo set
                 
				  treatmentname='$treatmentname',
				  clinicname='$clinicname',
				  modifieddate=now()
				  where treatmentid='$treatmentid' and treatmentname='$res1'
				  				  				  
				  ";
$exqquery=mysqli_query($dbcnx, $ins) or die("Treatmentname Update error".mysqli_error());
}
if($exqquery)
{
$emsg="<font color='#009900'>Treatmentname information Successfully Updated</font>";
echo"<script>window.location.href='treatmentdisplay.php'</script>";
}
}				  
?>
<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main.php" style="text-decoration:none;color:#000">Home >></a><a href="managetreatments.php" style="text-decoration:none;color:#000">Manage Treatments</a> >> Update Treatment</div><div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
     <div class="inner_title" ><div style="float:left; width:50%">Update Treatment Details</div></div>
	 
   <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> 
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
         <tr>
            <td width="26%">Treatment Name</td>
            <td width="74%"><label><input type="text" name="treatmentname" value="<?php echo $res['treatmentname'];?>"/>
			</label><div id="msg1" style="color:#FF0000"></div></td>
			</tr>
			<tr>
            <td width="26%">Clinic Name</td>
            <td width="74%"><label><input type="text" name="clinicname" value="<?php echo $res['clinicname'];?>" readonly=""/>
			</label></td>
			</tr>
			<tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="Register" value="Update" />&nbsp;&nbsp;
             <a href="managetreatments.php" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
            </td>
          </tr>
        </table>
      </form><center><? if($emsg!='') echo $emsg; ?></center>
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
str=true;
document.getElementById("msg1").innerHTML="";
if(document.newpatient.treatmentname.value=='')
{
document.getElementById("msg1").innerHTML="Pls Enter Your Treatment Name";
str=false;
}
return str;
}
</script>
<script type="text/javascript">
$().ready(function() {
	   $('#Settings').addClass('active');
	});
</script>


<? include("footer.php");?>
