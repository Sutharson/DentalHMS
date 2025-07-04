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
$medicineid=$_GET['medicineid'];
$sql=mysqli_query($dbcnx, "select * from medicineinfo where medicineid='$medicineid'") or die("select error".mysqli_error());
$res=mysqli_fetch_array($sql, MYSQLI_ASSOC);
if(isset($_POST['action'])=="submit")
{
$medicinetype=$_POST['medicinetype']; 
$medicinename=$_POST['medicinename'];
$clinicname=$_POST['clinicname']; 
$modifieddate=$_POST['modifieddate'];
if($medicinename=='')
{
$emsg="<font color='#CC3300'>Please Enter Your Medicine Name</font>";
}
else
{ 
$ins="update medicineinfo set
                 
				  medicinename='$medicinename',
				  medicinetype='$medicinetype',
				  clinicname='$clinicname',
				  modifieddate=now()
				   where medicineid='$medicineid'
				  				  
				  ";
$exqquery=mysqli_query($dbcnx, $ins) or die("Medicine Information Update error".mysqli_error());
}
if($exqquery)
{
$emsg="<font color='#009900'>Medicine Information Successfully Updated</font>";
echo"<script>window.location.href='managemedicine'</script>";
}
}				  
?>
<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="managemedicine" style="text-decoration:none;color:#000">Manage Medicine</a> >> Update Medicine Details</div> <div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <div class="inner_title" ><div style="float:left; width:50%">Update Medicine Details</div></div>

  
   
   <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/>



      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
	  <tr>
            <td width="26%">Medicine Type</td>
            <td width="74%"> <label><select id="medicinetype" name="medicinetype">
			<option value="<? echo $res['medicinetype'];?>"><? echo $res['medicinetype'];?></option>
			<option value="">Medicine Type</option>
			<option value="Cap">Cap</option> 	
<option value="Gel">Gel</option>	
<option value="Inj">Inj</option> 	
<option value="MW">MW</option> 	
<option value="Syrp">Syrp</option>	
<option value="Tab">Tab</option>
</select>
			</label><div id="msg1" style="color:#FF0000"></div></td>
			</tr>
         <tr>
            <td width="26%">Medicine Name</td>
            <td width="74%"> <label><input type="text" name="medicinename" value="<?php echo $res['medicinename'];?>" maxlength="50"/>
			</label><div id="msg2" style="color:#FF0000"></div></td>
			</tr>
			  <tr>
            <td width="26%">Clinic Name</td>
            <td width="74%"> <label><input type="text" name="clinicname" value="<?php echo $res['clinicname'];?>" readonly=""/>
			</label></td>
			</tr>
			<tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="Register" value="Update" />&nbsp;&nbsp;
             <a href="managemedicine" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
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
var str=true;
document.getElementById("msg1").innerHTML="";
document.getElementById("msg2").innerHTML="";
if(document.newpatient.medicinetype.value=='')
{
document.getElementById("msg1").innerHTML="Pls Select Your Medicine Type";
str=false;
}
if(document.newpatient.medicinename.value=='')
{
document.getElementById("msg2").innerHTML="Pls Enter Your Medicine Name";
}
return  str;
}
</script>
 <script type="text/javascript">
$().ready(function() {
	   $('#Settings').addClass('active');
	});
</script>


<? include("footer.php");?>























\