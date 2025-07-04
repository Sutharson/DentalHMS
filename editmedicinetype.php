<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
include('config.php');
include('header.php');
$typeid=$_GET['typeid'];
$sql=mysqli_query($dbcnx, "select * from medicinetypeinfo where typeid='$typeid'") or die("select error".mysql_error());
$res=mysqli_fetch_array($sql, MYSQLI_ASSOC);
$res1=$res['medicinetype'];
if(isset($_POST['action'])=="Register")
{
 
$medicinetype=$_POST['medicinetype']; 
$modifieddate=$_POST['modifieddate'];
if($medicinetype=='')
{
$emsg="<font color='#CC3300'>Please Enter Your Medicinetype</font>";
}
else
{ 
$ins="update medicinetypeinfo set
                 
				  medicinetype='$medicinetype',
				  modifieddate=now()
				  where typeid='$typeid' and medicinetype='$res1'
				  
				  ";
$exqquery=mysqli_query($dbcnx, $ins) or die("Medicinetype Information Update error".mysql_error());
}
if($exqquery)
{
$emsg="<font color='#009900'>Medicinetype information Successfully Updated</font>";
}
}				  
?>
<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main">Home >> </a><a href="managemedicinetype">Manage Medicine Type</a> >> Update Medicine Type</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> <fieldset><legend><b>Update Medicinetype Details</b></legend>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
         <tr>
            <td width="26%">Medicinetype</td>
            <td width="74%"><label><input type="text" name="medicinetype" value="<?php echo $res['medicinetype'];?>"/>
			</label></td>
			</tr>
			<tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="Register" value="Update" />&nbsp;&nbsp;
             <a href="managemedicinetype" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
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






















\