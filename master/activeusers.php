<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);

 include('config.php');
include("header.php");
if(isset($_GET['action'])&&($_GET['action']=="submit"))
{
  $did =$_GET['admin_id'];
  $sql=mysqli_query($dbcnx,"select status from admin_login where admin_id='$did'")or die("select error".mysqli_error());
  $result=mysqli_fetch_array($sql,MYSQLI_ASSOC);
  $result1=$result['status'];
   if($result1=='Active')
  {
  $delsql="update admin_login set status='Inactive' where admin_id='$did'";
  $delquery=mysqli_query($dbcnx,$delsql) or die("Branch Information Update Error".mysqli_error());
  }
  else 
  {
  $delsql="update admin_login set status='Active'  where admin_id='$did'";
  $delquery=mysqli_query($dbcnx,$delsql) or die("Admin Information Update Error".mysqli_error());
  }
  }
?>


<?php

$per_page = 10;

$sql = "select * from admin_login ";
$rsd = mysqli_query($dbcnx,$sql);
$count = mysqli_num_rows($rsd);
$pages = ceil($count/$per_page);?>


<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000000">Dashboard >> </a>Active Users</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
    
    
   <td align="left" valign="top" class="rightmidlarge">
   
	<div class="inner_title" ><div style="float:left; width:50%">Active User</div></div>
   
<br/>
	<form name="" action="#" method="post">


      
      
	  <table width="100%"  cellpadding="0" cellspacing="0" border="0" align="center">
              <tr class="headtr">
			  <td width="20%" class='heading1'>&nbsp;<b>User Name</b></td>
			    <td width="20%" class='heading1'>&nbsp;<b>Clinic Name</b></td>
			     <td width="20%" class='heading1'>&nbsp;<b>Created Date</b></td>
				   <td width="20%" class='heading1'>&nbsp;<b>Modified Date</b></td>
				     <td width="20%" class='heading1'>&nbsp;<b>Status</b></td>
                    
              </tr>
        	
            
          </table>
		 <table width="100%" border="0"   align="center" cellpadding="0" cellspacing="0" style="border-left:1px solid #dddddd;border-right:1px solid #dddddd">
 <?php
 				 				 
  mysqli_query($dbcnx,"DROP TABLE activeusers");
				 
    if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
	mysqli_query($dbcnx,"SET SQL_BIG_SELECTS=1"); 
	$query1="create table activeusers(SELECT admin_id,username,clinicname,createddate,modifieddate,status
FROM admin_login where status='Active' order by admin_id  desc
)";
    $result=mysqli_query($dbcnx,$query1)or die("error creating totaladmin table".mysqli_error());
    $tbl_name="activeusers";    
    $targetpage = "activeusers";   
                     
      include('activeuserspage.php');
	 $check=mysqli_num_rows($result);
						if($check==0)
						{
						$Msg="No Records Found!";
		                    }else{						
      
							while($row=mysqli_fetch_array($result,MYSQLI_ASSOC))
							  {   
							     
							      $admin_id=($row['admin_id']);
								  $username=($row['username']);
								  $clinicname=($row['clinicname']);
								   $createddate=($row['createddate']);
								  $modifieddate=($row['modifieddate']);
								  $status=($row['status']);
								 				 
								 if($status=='Active')
								 {							 
								 				  
								  echo "  <tr class='headinnertr'>
										  <td class='headinnerpad' width='20%'>$username</td>
                                          <td class='headinnerpad' width='20%'>$clinicname</td>
										  <td class='headinnerpad' width='20%'>$createddate</td>
										  <td class='headinnerpad' width='20%'>$modifieddate</td>
										  <td class='headinnerpad' width='20%'><a href=\"activeusers?action=submit&admin_id=$admin_id\" style='text-decoration:none'>$status</a></td>
										 					 	
										
								</tr>";
								}
								else
								{
								}
										
						
						}
					}
				?>
 
 </table>
      <center> <?php if($Msg!='') echo $Msg; ?></center> </form> 
	  <?=$pagination ?> 
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
</table>
</div>

<? include("footer.php");?>
