<?php
  session_start();
  error_reporting(1);
  $username=$_SESSION['username'];

  include('config.php');
  include('header.php');

  $cfindid=$_GET['cfindid'];

  $sql=mysqli_query($dbcnx, "select * from clinicfinddetails where cfindid='$cfindid'") or die("select error".mysqli_error());
  $res=mysqli_fetch_array($sql, MYSQLI_ASSOC);

  $res1=$res['clinicfind'];
    if(isset($_POST['action'])=="Register")
    {
      $clinicfind=$_POST['clinicfind'];
      $clinicname=$_SESSION['clinicname'];
      $modifieddate=$_POST['modifieddate'];
        if($clinicfind=='')
        {
          $emsg="<font color='#CC3300'>Clinical Finding Information Already Exists</font>";
        }
        else
        { 
        $ins="update clinicfinddetails set
                clinicfind='$clinicfind',
                clinicname='$clinicname',
                modifieddate=now() 
                where clinicfind='$res1' ";
          $exqquery=mysqli_query($dbcnx, $ins) or die("Clinical Finding Information Update error".mysqli_error());
        }
      if($exqquery)
      {
      $emsg="<font color='#009900'>Clinical Finding information Successfully Updated</font>";
      echo"<script>window.location.href='manageclinicalfindings'</script>";
      }
  }				  
?>
<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="manageclinicalfindings" style="text-decoration:none;color:#000">Manage Clinical Findings</a> >> Update Clinical Findings</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
      <div class="inner_title" ><div style="float:left; width:50%">Update Clinical Findings</div></div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
   <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> 
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
        	 <tr>
            <td width="26%">Clinic Find Name</td>
            <td width="74%"><label><input type="text" name="clinicfind" value="<?php echo $res['clinicfind'];?>"/>
			</label><div id="msg1" style="color:#FF0000"></div></td>
			</tr>
			<tr>
            <td width="26%">Clinic Name</td>
            <td width="74%"><label><input type="text" name="clinicname" value="<?php echo $res['clinicname'];?>" readonly=""/>
			</label></td>
			</tr>
			<tr>
             <td>&nbsp;</td>
              <td><input type="submit"  name="Register" value="Register" />&nbsp;&nbsp;
             <a href="manageclinicalfindings" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
            </td>
          </tr>
        </table>
     </form><center><?php if($emsg!='') echo $emsg; ?></center>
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

if(document.newpatient.clinicfind.value=='')
{
document.getElementById("msg1").innerHTML="Pls Enter Your Clinic Find Name";
str=false;
}
return  str;
}
</script>
<?php include("footer.php");?>

























