<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
include('config.php');
include('header.php');
$id=$_GET['id'];
$sql=mysqli_query($dbcnx,"select id,title,message from news where id='$id'") or die("select error".mysqli_error());
$res=mysqli_fetch_array($sql,MYSQLI_ASSOC);
$res1=$res['message'];
if(isset($_POST['action'])=="Register")
{
$title=$_POST['title'];
$message=$_POST['message'];
$modifieddate=$_POST['modifieddate'];
if($message=='')
{
$emsg="<font color='#CC3300'>Please Enter  Your Message</font>";
}
else
{ 
$ins="Update news set
                 title='$title',
				  message='$message',
				  modifieddate=now()
				  where id='$id' and message='$res1'
				  				  				  
				  ";
$exqquery=mysqli_query($dbcnx,$ins) or die("News Message Update error".mysqli_error());
}
if($exqquery)
{
$emsg="<font color='#009900'>News Message Successfully Updated</font>";
echo"<script>window.location.href='news'</script>";
}
}				  
?>


<div id="centercontent">
<div class="smallmenu"><a href="news" style="text-decoration:none;color:#000">News Details</a> >> Update News Information</div><div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
     <div class="inner_title" ><div style="float:left; width:50%">Update News Details</div></div>
	 
   <form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> 
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
          <tr>
            <td width="26%">Title</td>
            <td width="74%"><label><input type="text" name="title" value="<?php echo $res['title'];?>" style="width:500px;"/>
			</label><div id="msg1" style="color:#FF0000"></div></td>
			</tr>
			 <tr>
            <td width="26%">Message</td>
            <td width="74%"><label><textarea  name="message" style="width:500px; height:200px" value=""><?php echo $res['message'];?></textarea></label>
			</label></td>
			</tr>
			<tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="Register" value="Update" />&nbsp;&nbsp;
             <a href="news" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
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


<?php include("footer.php");?>
