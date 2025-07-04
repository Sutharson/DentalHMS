<?php
session_start();
error_reporting(1);
$username=$_SESSION['username'];
include('config.php');
include('header.php');
$clinicid=$_GET['clinicid'];
$sql=mysqli_query($dbcnx, "select * from clinicinfo where clinicid='$clinicid'") or die("select error".mysqli_error());
$res=mysqli_fetch_array($sql, MYSQLI_ASSOC);
$res1=$res['clinicname'];
if(isset($_POST['action'])=="Register")
{
$clinicdoctor=$_POST['clinicdoctor']; 
$clinicname=$_POST['clinicname'];
$address1=$_POST['address1'];
$address2=$_POST['address2'];
$city=$_POST['city'];
$pincode=$_POST['pincode'];
$clinicno=$_POST['clinicno'];
$mobileno=$_POST['mobileno'];
$email=$_POST['email'];
$modifieddate=$_POST['modifieddate'];
$createdperson=$_POST['createdperson'];
$status=$_POST['status'];
if($clinicname=='')
{
$emsg="<font color='#CC3300'>Please Enter Your Clinic Name</font>";
}
else
{ 
$ins="update clinicinfo set                 
				  clinicdoctor='$clinicdoctor',
				  clinicname='$clinicname',
				  address1='$address1',
				  address2='$address2',
				  city='$city',
				  pincode='$pincode',
				  clinicno='$clinicno',
				  mobileno='$mobileno',
				  email='$email',
				  modifieddate=now(),
				  createdperson='$username'
				 where clinicid='$clinicid' and clinicname='$res1'
				    ";
$exqquery=mysqli_query($dbcnx, $ins) or die("Clinical Information Update error".mysqli_error());
}
if($exqquery)
{
$emsg="<font color='#009900'>Clinic information Successfully Updated</font>";
}
}				  
?>
<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main">Home >> </a><a href="manageclinicalinfo">Manage Clinical Settings</a> >> Update Clinic Settings</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> <fieldset><legend><b>Update Clinic Details</b></legend>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
         <tr>
            <td width="26%">Clinic Doctor</td>
            <td width="74%"><label><input type="text" name="clinicdoctor" value="<?php echo $res['clinicdoctor'];?>"/>
			</label></td>
			</tr>
			 <tr>
            <td width="26%">Clinic Name</td>
            <td width="74%"><label><input type="text" name="clinicname" value="<?php echo $res['clinicname'];?>"/>
			</label></td>
			</tr>
			 <tr>
            <td width="26%">Address1</td>
            <td width="74%"><label><textarea name="address1" cols="15" rows="3"><?php echo $res['address1'];?></textarea>
			</label></td>
			</tr> 
			 <tr>
            <td width="26%">Address2</td>
            <td width="74%"><label><textarea name="address2" cols="15" rows="3"><?php echo $res['address2'];?></textarea>
			</label></td>
			</tr> 
			 <tr>
            <td width="26%">City</td>
            <td width="74%"><label><input type="text" name="city" value="<?php echo $res['city'];?>"/>
			</label></td>
			</tr> 
			 <tr>
            <td width="26%">Pincode</td>
            <td width="74%"><label><input type="text" name="pincode" value="<?php echo $res['pincode'];?>"/>
			</label></td>
			</tr> 
			<tr>
            <td width="26%">Clinic No</td>
            <td width="74%"><label><input type="text" name="clinicno" value="<?php echo $res['clinicno'];?>"/>
			</td></label>
			</tr> 
			<tr>
            <td width="26%">Mobile</td>
            <td width="74%"><label><input type="text" name="mobileno" value="<?php echo $res['mobileno'];?>"/>
			</label></td>
			</tr> 
			<tr>
            <td width="26%">Email</td>
            <td width="74%"><label><input type="text" name="email" value="<?php echo $res['email'];?>"/>
			</label></td>
			</tr>
		   <tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="Register" value="Update" />&nbsp;&nbsp;
             <a href="manageclinicalinfo" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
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





















