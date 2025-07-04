<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
$username=$_SESSION['username'];
include('config.php');
include('header.php');
$labid=$_GET['labid'];
$sql=mysqli_query($dbcnx,  "select * from labdetails where labid='$labid'") or die("select error".mysqli_error());
$res=mysqli_fetch_array($sql, MYSQLI_ASSOC);
$res1=$res['labname'];
if(isset($_POST['action'])=="Register")
{
 
$labname=$_POST['labname'];
$address=$_POST['address'];
$mobileno=$_POST['mobileno'];
$email=$_POST['email'];
$modifieddate=$_POST['modifieddate'];

if($labname=='')
{
$emsg="<font color='#CC3300'>Please Enter Your Labname</font>";
}
else
{ 
$ins="update labdetails set
                 
				  labname='$labname',
				  address='$address',
				  mobileno='$mobileno',
				  email='$email',
				  modifieddate=now() where labid='$labid' and labname='$res1'
				  
				   ";
$exqquery=mysqli_query($dbcnx,  $ins) or die("Lab Information Update error".mysqli_error());
}
if($exqquery)
{
$emsg="<font color='#009900'>Lab information Successfully Updated</font>";
echo"<script>window.location.href='managelabdetails'</script>";
}
}				  
?>
<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="managelabdetails" style="text-decoration:none;color:#000">Manage Lab Details</a> >> Update Lab Details</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> <fieldset><legend><b>Update Lab Details</b></legend>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
        	 <tr>
            <td width="26%"><strong>Lab Name</strong></td>
            <td width="74%"><label><input type="text" name="labname" value="<?php echo $res['labname'];?>"/>
			</label></td>
			</tr>
			 <tr>
            <td width="26%"><strong>Mobileno</strong></td>
            <td width="74%"><label><input type="text" name="mobileno" value="<?php echo $res['mobileno'];?>"/>
			</label></td>
			</tr> 
			<td width="26%"><strong>Email</strong></td>
            <td width="74%"><label><input type="text" name="email" value="<?php echo $res['email'];?>"/>
			</label></td>
			</tr> 
			 <tr>
            <td width="26%"><strong>Address</strong></td>
            <td width="74%"><label><textarea name="address" cols="15" rows="5"><?php echo $res['address'];?></textarea>
			</label></td>
			</tr> 
			 
			 <tr>
            <tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="Register" value="Register" />&nbsp;&nbsp;
             <a href="managelabdetails" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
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























