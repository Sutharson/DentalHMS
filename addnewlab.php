<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(1);
$username=$_SESSION['username'];
include('config.php');
include('header.php');
if(isset($_POST['action'])=="Register")
{
 
$labname=$_POST['labname'];
$address=$_POST['address'];
$mobileno=$_POST['mobileno'];
$email=$_POST['email'];
$createddate=$_POST['createddate'];
$createdperson=$_POST['createdperson'];
$status=$_POST['status'];

$sql=mysqli_query($dbcnx, "select labname from labdetails where labname='$labname'") or die("select error".mysqli_error());
$result=mysqli_num_rows($sql);
if($result>0)
{
$emsg="<font color='#CC3300'>Lab Information Already Exists</font>";
echo"<script>window.location.href='managelabdetails.php'</script>";
}
else
{ 
$ins="insert into labdetails set
                 
				  labname='$labname',
				  address='$address',
				  mobileno='$mobileno',
				  email='$email',
				  createddate=date('Y-M-D'),
				  createdperson='$username',
				  status='Inactive'
				   ";
$exqquery=mysqli_query($dbcnx, $ins) or die("Lab Information insert error".mysqli_error());
}
if($exqquery)
{
echo"<script>window.location.href='managelabdetails.php'</script>";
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
<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main.php" style="text-decoration:none;color:#000">Home >> </a><a href="managelabdetails.php" style="text-decoration:none;color:#000">Manage Lab Details</a> >> New Lab Details</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <form name="cms" action="#" id="cms" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> <fieldset><legend><b>New Lab Details</b></legend>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
        	 <tr>
            <td width="26%"><strong>Lab Name</strong></td>
            <td width="74%"><label><input type="text" name="labname1" value="" placeholder="labname"/>
			</label></td>
			</tr>
			 <tr>
            <td width="26%"><strong>Mobileno</strong></td>
            <td width="74%"><label><input type="text" name="mobileno" value="" placeholder="mobileno" maxlength="12"/>
			</label></td>
			</tr> 
			<td width="26%"><strong>Email</strong></td>
            <td width="74%"><label><input type="text" name="email" value="" placeholder="email"/>
			</label></td>
			</tr> 
			 <tr>
            <td width="26%"><strong>Address</strong></td>
            <td width="74%"><label><textarea name="address" cols="15" rows="3" placeholder="address"></textarea>
			</label></td>
			</tr> 
			 
			 <tr>
            <tr>
             <td>&nbsp;</td>
              <td><input type="submit"  name="Register" value="Register" />&nbsp;&nbsp;
             <a href="managelabdetails.php" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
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
















