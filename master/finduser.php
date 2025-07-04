<?php
session_start(); 
error_reporting(1);
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
include 'config.php';
include('header.php');
if(isset($_GET['action'])=="submit")
{
$did=$_GET['admin_id'];
$sql="delete from admin_login where admin_id='$did'";
$exqquery=mysqli_query($dbcnx, $sql) or die("delete error".mysqli_error());
}
if($exqquery)
{
echo "<script>window.location.href='finduser'</script>";
}
?>
<?php 

$username=$_REQUEST['username'];
$clinicname =$_REQUEST['clinicname'];
if(empty($clinicname))
{
	$query1 ="select admin_id,username,clinicname,role,mobileno,email from admin_login where username='$username'";
}
elseif(empty($username))
{
	$query1 ="select admin_id,username,clinicname,role,mobileno,email from admin_login where clinicname='$clinicname' ";
}
elseif(!empty($username) && !empty($clinicname))
{
	$query1 ="select admin_id,username,clinicname,role,mobileno,email  from admin_login where username='$username' and clinicname='$clinicname'";
}
else
{
	$query1 = "select admin_id,username,clinicname,role,mobileno,email from admin_login";
}
?>
<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<script type="text/javascript">
$().ready(function() {
	
	$("#username").autocomplete("autousername", {
		width:240,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#username").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
$().ready(function() {
	
	$("#clinicname").autocomplete("autoclinicname", {
		width:240,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#clinicname").result(function(event, data, formatted) {
		$("#course_val1").val(data[1]);
	});
});

</script>


<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000000">Dashboard</a> >> Find User</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
  <form name="cms" action="" method="post"  onsubmit="return validate()">
  
  <div class="searchbg"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="10%" align="left" valign="top"><div class="searchbgsmall">
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td class="bord-txt">Search By  </td>
          <td><img src="images/search.png" width="18" height="18" /></td>
          </tr>
      </table>
      </div></td>
    <td width="72%">&nbsp;</td>
    <td width="9%">&nbsp;</td>
    <td width="9%">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="4">
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td width="34%" align="right" class="searchtxt"><input type="text" name="username"  id="username" placeholder="User Name"/></td>
        <td width="7%" align="left"><input type="hidden" name="course_val" id="course_val" /></td>
        <td width="25%" align="left"><input type="text" name="clinicname"  id="clinicname" placeholder="Clinic Name"/>
          <input type="hidden" name="course_val1" id="course_val1" /></td>
        <td width="18%" align="left"><input type="submit" value="Search" name="search" /></td>
        <td width="16%" align="left">&nbsp;</td>
      </tr>
      <tr>
        <td align="right">&nbsp;</td>
        <td align="right">&nbsp;</td>
        <td align="right">&nbsp;</td>
        <td align="center">&nbsp;</td>
        <td align="center">&nbsp;</td>
      </tr>
    </table></td>
    </tr>
  
</table>
</div>

</form>
<script type="text/javascript">
function validate()
{
var a=document.cms.username.value;
var b=document.cms.clinicname.value;
if(a=="" && b=="")
{
alert("Please Enter Any One Field For Your Search");
return false;
}
return true;
}
</script>	
<br/>
<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
  <tr class="headtr">
  <td width="10%" class="heading1">No</td>
        
    <td width="20%" class="heading1">Username</td>
   
    <td width="15%" class="heading1">Clinicname</td>
    <td width="15%" class="heading1">Role</td>
    <td width="10%" class="heading1">Mobileno</td>
	<td width="20%" class="heading1">Email</td>
	<td width="10%" class="heading1">Manage</td>
    </tr>
	</table>
	<table width='100%' border='0'   align='center' cellpadding='0' cellspacing='0'  style='border-left:1px solid #dddddd;border-right:1px solid #dddddd'>
	
 <?php
include 'config.php';
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
	 $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());
	 $tbl_name="admin_login";    
     $targetpage = "finduser"; 
	 if(!isset($_REQUEST['search']))
	 {
	 include("adminpagefunction.php");
	 }
 $check=mysqli_num_rows($result);
  if($check==0)
						{
						$Msg="<font color='#CC3300'>No Records Found!</font>";
		              
		                 }else{	
while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))
{
$admin_id=$fet['admin_id'];
$username=$fet['username'];
$clinicname=$fet['clinicname'];
$role=$fet['role'];
$mobileno=$fet['mobileno'];
$email=$fet['email'];
    echo " <tr class='headinnertr'>
	                                         
										    <td class='headinnerpad' width='10%'>$admin_id</td>
											  <td class='headinnerpad' width='20%'>$username</td>
											  <td class='headinnerpad' width='15%'>$clinicname</td>
											  <td class='headinnerpad' width='15%'>$role</td>
											  <td class='headinnerpad' width='10%'>$mobileno</td>
											    <td class='headinnerpad' width='20%'>$email</td>
										 	
											  <td class='headinnerpad' width='10%'><a href=\"finduser?action=submit&admin_id=$admin_id & id=$id\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>	
										 						 	
										
								</tr>";
  
  
 
 }} ?>
</table><center> <?php if($Msg!='') echo $Msg; ?></center>
  <?=$pagination ?> 

       
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>

 
<?php include('footer.php');?>
