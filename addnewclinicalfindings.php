<?php
  session_start();
  error_reporting(1);

  $username=$_SESSION['username'];
  $clinicname=$_SESSION['clinicname'];

  include('config.php');
  include('header.php');

    if(isset($_POST['action'])=="Register")
    {
      $clinicfind=$_POST['clinicfind'];
      $clinicname=$_POST['clinicname'];
      $createddate=$_POST['createddate'];
      $createdperson=$_POST['createdperson'];
      $status=$_POST['status'];

      $sql=mysqli_query($dbcnx, "select clinicfind,clinicname from clinicfinddetails where clinicfind='$clinicfind' and clinicname='$clinicname'") or die("select error".mysql_error());
      $result=mysqli_num_rows($sql);
        if($result>0)
        {
        $emsg="<font color='#CC3300'>Clinical Finding Information Already Exists</font>";
        }
        else
        { 
          $ins="insert into clinicfinddetails set
                clinicfind='$clinicfind',
                clinicname='$clinicname',
                createddate=date('Y-M-D'),
                createdperson='$username',
                status='Inactive' ";

          $exqquery=mysqli_query($dbcnx, $ins) or die("Clinical Finding Information insert error".mysqli_error());
        }
        if($exqquery)
          {
          $emsg="<font color='#009900'>Clinical Finding information Successfully Saved</font>";
          echo"<script>window.location.href='manageclinicalfindings'</script>";
        }
}				  
?>

<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>
<script type="text/javascript" src="jquery.validate.min.js"></script>
<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="manageclinicalfindings" style="text-decoration:none;color:#000">Manage Clinical Findings</a> >> New Clinical Findings</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
  <tr>
   <td align="left" valign="top" class="rightmidlarge">
   
   <form name="cms" id="cms" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> <fieldset><legend><b>New Clinical Findings</b></legend>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
        	 <tr>
            <td width="26%">Clinic Find Name</td>
            <td width="74%"><label><input type="text" name="clinicfind" value="" maxlength="20"/>
			</label><div id="msg1" style="color:#FF0000"></div></td>
			</tr>
			 <tr>
            <td width="26%">Clinic Name</td>
            <td width="74%"><label><input type="text" name="clinicname" value="<?php echo $clinicname;?>" readonly=""/>
			</label></td>
			</tr>
			<tr>
             <td>&nbsp;</td>
              <td><input type="submit"  name="Register" value="Register" />&nbsp;&nbsp;
             <a href="manageclinicalfindings" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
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
<script language="javascript">

$().ready(function() {
	   $('#Settings').addClass('active');
	});



function validate()
{
var str=true;
document.getElementById("msg1").innerHTML="";

if(document.cms.clinicfind.value=='')
{
document.getElementById("msg1").innerHTML="Pls Enter Your Clinic Find Name";
str=false;
}
return  str;
}
</script>
<? include("footer.php");?>

