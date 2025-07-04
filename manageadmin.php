<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
 include('config.php');
include("header.php");
/*if(isset($_GET['action'])&&($_GET['action']=="submit"))
{
  $did =$_GET['admin_id'];
  $sql=mysqli_query($dbcnx, "select status from  admin_login where admin_id='$did'")or die("select error".mysql_error());
  $result=mysqli_fetch_array($sql);
  $result1=$result['status'];
   if($result1=='Active')
  {
  $delsql="update admin_login set status='Inactive' where admin_id='$did'";
  $delquery=mysqli_query($dbcnx, $delsql) or die("Branch Information Update Error".mysql_error());
  }
  else 
  {
  $delsql="update admin_login set status='Active'  where admin_id='$did'";
  $delquery=mysqli_query($dbcnx, $delsql) or die("Admin Information Update Error".mysql_error());
  }
  }*/
?>

 <?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="adminsettings" style="text-decoration:none;color:#000">Admin Settings</a> >> Manage Admin Users</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
<td align="left" valign="top" class="rightmidlarge">
   
    <div class="inner_title" >
   <div style="float:left; width:50%">Manage Admin</div>
   <div  style="float:left; width:50%">
	<div style="float:right;border:0px solid #666666; width:100px;"><a href="adminlist" style="text-decoration:none"><img src="images/printButton.gif" /></a></div>
    <div  style="float:right; border:0px solid #666666; width:150px;"><? session_start(); $role=$_SESSION['role']; if($role!='User'){?><div style="width:40px; float:left"><a href="newuser" style="text-decoration:none"><img src="images/adduser.png" width="34" height="22" /></a></div>
    <a href="newuser" style="text-decoration:none"><div style="width:100px;border:0px solid #666666; float:left; line-height:normal; font-size:13px;">Add New User</div></a><? }?></div>
    </div></div>
   
   
	
	<form name="" action="#" method="post">

 <table width="100%"  cellpadding="0" cellspacing="0" border="0" align="center">
              <tr class="headtr">
			  <td width="20%" class='heading1'>&nbsp;<b>User Name</b></td>
			     <td width="20%" class='heading1'>&nbsp;<b>Created Date</b></td>
				   <td width="20%" class='heading1'>&nbsp;<b>Modified Date</b></td>
				     <td width="20%" class='heading1'>&nbsp;<b>Status</b></td>
                     <td width="20%" class='heading1'>&nbsp;<b>Update</b></td>
              </tr>
        	
            
          </table>
		 <table width="100%" border="0"   align="center" cellpadding="0" cellspacing="0" style="border-left:1px solid #dddddd;border-right:1px solid #dddddd" >
 <?php
		//session_start();
		$clinicname=$_SESSION['clinicname'];
		 $username=$_SESSION['username'];
					 
    mysqli_query($dbcnx, "DROP TABLE totaladmin");
     if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
	$query1="create table totaladmin(SELECT *
FROM admin_login where clinicname='$clinicname' and  role='User'
)";
    $result=mysqli_query($dbcnx, $query1)or die("error creating totaladmin table".mysql_error());
    $tbl_name="totaladmin";    
    $targetpage = "manageadmin";     //your file name  (the name of this file)
          include("pagefunction.php");            //how many items to show per page
      $check=mysqli_num_rows($result);
						if($check==0)
						{
						$Msg="No Records Found!";
		                echo "<div>". $Msg ."</div>";
		                 }else{						
      
							while($row=mysqli_fetch_array($result, MYSQLI_ASSOC))
							  {   
							     
							      $admin_id=($row['admin_id']);
								  $username=($row['username']);
								  $username1=($row['username']);
								   $createddate=($row['createddate']);
								  $modifieddate=($row['modifieddate']);
								  $role=($row['role']);
								  $status=($row['status']);
								 							 
									  echo "  <div><table width='100%' border='0'   align='center' cellpadding='0' cellspacing='0' style='border-left:1px solid #dddddd;border-right:1px solid #dddddd' >
								          <tr class='headinnertr'>
										   <td class='headinnerpad' width='20%'>$username</td>
										    <td class='headinnerpad' width='20%'>$createddate</td>
											 <td class='headinnerpad' width='20%'>$modifieddate</td>
											 <td class='headinnerpad' width='20%'>$status</td>
										 			
													<td class='headinnerpad' width='20%'><a href='userupdate?admin_id=$admin_id'><img height = '18' width='20' src='images/1349441595_document_edit.png' /></a></td>			 	
										
								</tr>";
								
							
						
						}
					}
				?>
 
 
        	
     
		
       
         
        </table>
      </fieldset><center> <? if($emsg!='') echo $emsg; ?></center> </form> <?=$pagination ?> 
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>

 <script type="text/javascript">
$().ready(function() {
	   $('#Settings').addClass('active');
	});
</script>





<?php include("footer.php");?>












