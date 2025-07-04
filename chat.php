 <?php 
  @session_start();
  $clinic=$_SESSION['clinicname'];
 $resuser=$_SESSION['username'];
 include('config.php');
 error_reporting(1);
 $username='';
 $clinicname='';
  if(isset($_POST['submit']))
  {
  $clinicname=$_POST['clinicname'];
  $username=$_POST['username'];
  $usermessage=$_POST['usermessage'];
  $ins="insert into chat set
  clinicname='$clinic',
  username='$resuser',
  usermessage='$usermessage'";
  $exqquery=mysqli_query($dbcnx, $ins) or die("insert error".mysqli_error());
  $insh="insert into chathistory set
  clinicname='$clinic',
  username='$resuser',
  usermessage='$usermessage'";
  $exqquery=mysqli_query($dbcnx, $insh) or die("insert error".mysqli_error());
  }
  
  if(isset($_GET['action'])=="delete")
{
$did=$_GET['username'];
$did1=$_GET['clinicname'];

$sql="delete from chat where username='$did' and clinicname='$did1'";
$exqquery4=mysqli_query($dbcnx, $sql) or die("delete error".mysqli_error());
}
if($exqquery4){
echo "<script>window.location.href='chat'</script>";
}
  ?>
  
  
  

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Dms</title>

<link href="css/style2.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="style.css" type="text/css" media="screen" />


<!--Stylesheets-->
	<link rel="stylesheet" href="css/styles.css">

	<!--HTML5 Shiv-->
	<!--[if lt IE 9]>
			<script src="//html5shiv.googlecode.com/svn/trunk/html5.js"></script>
	<![endif]-->
	


	
</head>

<body>


<div id="chat">
<div class="chatimg" ><img src="images/chat.png" align="Live Chat" /> </div>
<div class="chatcont" >Live Chat &nbsp;<a href="#" onclick="DeleteText()"><img src="images/reload_icon.png" align="right" height="15" width="15" title="clear" /></a> 

<a href="chat?action=delete&username=<?php echo $resuser;?>&clinicname=<?php echo $clinic;?>" onClick="if( confirm('Do You Want To Delete Your Chat History?')) { return true; }  else { return false; }"><img src="images/delete.jpg" align="right" height="15" width="15"  title='Delete'/></a>&nbsp;&nbsp;<table><form name="" action="#" method="post" onsubmit="window.location.reload()"><tr><td><textarea name="adminreply"  id="adminreply"  style="height:250px;width:600px;font-weight:bold;color:#33CC99"  readonly="readonly"><?php @session_start(); $clinicname=$_SESSION['clinicname']; $username=$_SESSION['username'];  include("config.php"); $sql=mysqli_query($dbcnx, "select max(id) as id from chat") or die("select error".mysqli_error());
$reschid=mysqli_fetch_array($sql, MYSQLI_ASSOC);
 $resid=$reschid['id'];  $sqlu=mysqli_query($dbcnx, "select * from chat where clinicname='$clinicname'") or die("select error".mysqli_error());
 while($resu=mysqli_fetch_array($sqlu, MYSQLI_ASSOC)){?>
<?php echo $resu['username'];?><?php if($resu['username']!=''){?> :<?php }?>  <?php  echo $resu['usermessage'];?><?php echo "\n\n";?>
<?php echo $resu['adminname'];?><?php if($resu['adminname']!=''){?> :<?php }?>  <?php  echo $resu['adminreply'];?><?php echo ':)';?><?php echo "\n\n";?><?php }?></textarea></td></tr><tr><td colspan="2"><input type="text" name="usermessage" style="height:50px;width:600px;font-weight:bold;color:#6699FF"  value="Enter Your Message" onclick="this.value=''" autocomplete="off"/>&nbsp;<input type="submit" name="submit" value="Send" style="height:30px;width:50px;color:#66CCCC"></td></tr> </form> </table> </div></div></div>
 
  
  
<style>
  body
{
	font-family:Arial; background:url(images/uploaded/themes/<?php if($res1!=''){ echo $res1;} else { echo $res2;}?>) top repeat !important; 
	font-size:12px;
	margin:0 auto;
}
</style>


<script>
function DeleteText() {
   document.getElementById('adminreply').value = '';
   }</script>


<!--jQuery-->
