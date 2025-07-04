<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
 include('config.php');
include("header.php");
if(isset($_GET['action'])&&($_GET['action']=="submit"))
{
  $did =$_GET['master_id'];
  $sql=mysqli_query($dbcnx,"select status from  master_login where master_id='$did'")or die("select error".mysqli_error());
  $result=mysqli_fetch_array($sql,MYSQLI_ASSOC);
  $result1=$result['status'];
   if($result1=='Active')
  {
  $delsql="update master_login set status='Inactive' where master_id='$did'";
  $delquery=mysqli_query($dbcnx,$delsql) or die("Master Information Update Error".mysqli_error());
  }
  else 
  {
  $delsql="update master_login set status='Active'  where master_id='$did'";
  $delquery=mysqli_query($dbcnx,$delsql) or die("Master Information Update Error".mysqli_error());
  }
  }
?>



<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000000">Dashboard >> </a>Manage Masters</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>

<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
    
   
   <td align="left" valign="top" class="rightmidlarge">
      <div class="inner_title" ><div style="float:left; width:50%">Manage Masters</div><div  style="float:left; width:50%">
    <div  style="width:120px; float:right   "  ><table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td align="center"><a href="newmaster" style="text-decoration:none"><img src="images/icon/newmaster1.png" width="25" height="25"/></a></td>
    <td align="center"><a href="newmaster" style="text-decoration:none">New Master</a></td>
  </tr>
  
</table>
</div>
	</div></div>
    
   
   <br/>
	<form name="" action="#" method="post">
	  <table width="100%"  cellpadding="0" cellspacing="0" border="0" align="center">
              <tr class="headtr">
			  <td width="30%" class='heading1'>&nbsp;<b>User Name</b></td>
			   <td width="25%" class='heading1'>&nbsp;<b>Created Date</b></td>
				   <td width="25%" class='heading1'>&nbsp;<b>Modified Date</b></td>
				     <td width="20%" class='heading1'>&nbsp;<b>Status</b></td>
                    
              </tr>
        	
            
          </table>
		 <table width="100%" border="0"   align="center" cellpadding="0" cellspacing="0" style="border-left:1px solid #dddddd;border-right:1px solid #dddddd" >
 <?php
				 				 
    
    include 'config.php';
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
	$query1="SELECT *
FROM master_login
";
    $result=mysqli_query($dbcnx,$query1)or die("error creating totaladmin table".mysqli_error());
    $tbl_name="master_login";    
    $targetpage = "managemasters";     //your file name  (the name of this file)
                      //how many items to show per page
      include('masterpagefunction.php');
	 $check=mysqli_num_rows($result);
						if($check==0)
						{
						$Msg="No Records Found!";
		                echo "<div>". $Msg ."</div>";
		                 }else{						
      
							while($row=mysqli_fetch_array($result,MYSQLI_ASSOC))
							  {   
							     
							      $master_id=($row['master_id']);
								  $username=($row['username']);
								  $createddate=($row['createddate']);
								  $modifieddate=($row['modifieddate']);
								  $status=($row['status']);
								 				 
							
								 				  
								  echo "<tr class='headinnertr'>
										   <td class='headinnerpad' width='30%'>$username</td>
										    <td class='headinnerpad' width='25%'>$createddate</td>
											 <td class='headinnerpad' width='25%'>$modifieddate</td>
											 <td class='headinnerpad' width='20%'><a href=\"managemasters?action=submit&master_id=$master_id\" style='text-decoration:none'>$status</a></td>
										 					 	
										
								</tr>";
								
						
						}
					}
				?>
 
 
        	
     
		
       
         
        </table>
      <center> <?  $emsg=''; if($emsg!='') echo $emsg; ?></center> </form> 
	  <?=$pagination ?> 
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>

<? include("footer.php");?>

