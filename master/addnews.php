<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
$username=$_SESSION['username'];
include('config.php');
include('header.php');
if(isset($_POST['action'])=="Register")
{
$title=$_POST['title'];
$message=$_POST['message'];
$createddate=$_POST['createddate'];
$createdperson=$_POST['createdperson'];
$status=$_POST['status'];
$sql=mysqli_query($dbcnx,"select message from news where message='$message'") or die("insert error".mysql_error());
$result=mysqli_num_rows($sql);
if($result>0)
{
$emsg="<font color='#CC3300'>News Message Already Exists</font>";
}
else
{ 
$ins="insert into news set
                 
				  title='$title',
				  message='$message',
				  createddate=date('Y-M-D'),
				  createdperson='$username',
				  status='Inactive'
				  
				  ";
$exqquery=mysqli_query($ins) or die("News Message insert error".mysql_error());
}
if($exqquery)
{
$emsg="<font color='#009900'>News Message Successfully Saved</font>";
echo"<script>window.location.href='news'</script>";
}
}				  
?>
<link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>
<script type="text/javascript" src="js/tcal.js"></script>
<script type="text/javascript" src="jquery.validate.min.js"></script>


<div id="centercontent">
<div class="smallmenu"><a href="news" style="text-decoration:none;color:#000">News List</a> >> Today News</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <form name="cms"  id="cms" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> <fieldset><legend><b>New News Details</b></legend>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
         <tr>
            <td width="26%">Title</td>
            <td width="74%"><label><input type="text" name="title" value="" style="width:500px;"/>
			</label><div id="msg1" style="color:#FF0000"></div></td>
			</tr>
			 <tr>
            <td width="26%">Message</td>
            <td width="74%"><label><textarea  name="message" style="width:500px; height:200px" value=""></textarea></label>
			</label></td>
			</tr>
			<tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="Register" value="Register" />&nbsp;&nbsp;
             <a href="news" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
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
<script language="javascript">
function validate()
{
str=true;
document.getElementById("msg1").innerHTML="";
if(document.cms.title.value=='')
{
document.getElementById("msg1").innerHTML="Pls Enter Your Title Name";
str=false;
}
return str;
}
</script>
     


<?php include("footer.php");?>