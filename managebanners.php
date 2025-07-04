<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
 include('config.php');
include("header.php");
error_reporting(1);
if(isset($_GET['action'])&&($_GET['action']=="submit"))
{
  $did =$_GET['bannerid'];
  $sql=mysqli_query($dbcnx, "select status from bannerinfo where bannerid='$did'")or die("select error".mysqli_error());
  $result=mysqli_fetch_array($sql, MYSQLI_ASSOC);
  $result1=$result['status'];
   if($result1=='Inactive')
  {
  $delsql="update bannerinfo set status='Active' where bannerid='$did'";
  $delquery=mysqli_query($dbcnx, $delsql) or die("banner Information Update Error".mysqli_error());
  }
  else 
  {
  $delsql="update bannerinfo set status='Inactive'  where bannerid='$did'";
  $delquery=mysqli_query($dbcnx, $delsql) or die("banner  Information Update Error".mysqli_error());
  }
  }
  if($delquery)
  {
  echo"<script>window.location.href='managebanners'</script>";
  }
 

?>

<?php include('menu.php');?>

<div id="centercontent">

<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="clinicmanagement" style="text-decoration:none;color:#000">Clinicmanagement</a> >> Manage Banners</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>

<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   
   
    
    <div class="inner_title" >
   <div style="float:left; width:50%">Manage Banner Details</div>
   <div  style="float:left; width:50%">
	<div style="float:right;border:0px solid #666666; width:100px;"><a href="bannerslist" style="text-decoration:none"><img src="images/printButton.gif" /></a></div>
    <div  style="float:right; border:0px solid #666666; width:110px;"><div style="width:40px; float:left"><a href="addnewbanner" style="text-decoration:none"><img src="images/icon/1359119785_Axialis Icon Workshop.png" width="32" height="22" /></a></div>
     <div style="width:60px;border:0px solid #666666; float:left; line-height:normal; font-size:13px;"><a href="addnewbanner" style="text-decoration:none">Add New</a> </div></div>
    </div></div>
    
   
   
   <br/>
    
	<form name="" action="#" method="post">
	  <table width="100%"  cellpadding="0" cellspacing="0" border="0" align="center">
              <tr class="headtr">
			   <td width="40%" class='heading1'>&nbsp;<b>Clinicname</b></td>
			     <td width="30%" class='heading1'>&nbsp;<b>Created Date</b></td>
				 
				     <td width="30%" class='heading1'>&nbsp;<b>Status</b></td>
              
              </tr>
        	
            
          </table>
		  <table width="100%" border="0" cellpadding="0" cellspacing="5">
                  <?php
				 	//session_start();
					$clinicname=$_SESSION['clinicname'];
					//echo $clinicname;
    
     
	$query1="SELECT *
FROM bannerinfo where clinicname='$clinicname'
";
    $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());
   
     
	 $check=mysqli_num_rows($result);
						if($check==0)
						{
						$Msg="No Records Found!";
		                echo "<div>". $Msg ."</div>";
		                 }else{						
      
							while($row=mysqli_fetch_array($result, MYSQLI_ASSOC))
							  {   
							     
							      $bannerid=($row['bannerid']);
								  $clinicname=($row['clinicname']);
								   $createddate=($row['createddate']);
								  $modifieddate=($row['modifieddate']);
								  $status=($row['status']);
								 				 
								 
								 
								
								 				  
								  echo "  <div><table width='100%' border='0'   align='center' cellpadding='0' cellspacing='0' style='border-left:1px solid #dddddd;border-right:1px solid #dddddd' >
								          <tr class='headinnertr'>
										   <td class='headinnerpad' width='40%'>$clinicname</td>
										    <td class='headinnerpad' width='30%'>$createddate</td>
											 <td class='headinnerpad' width='30%'><a href=\"managebanners?action=submit&bannerid=$bannerid\" style='text-decoration:none'>$status</a></td>	
											 	
											
										 						 	
										
								</tr>";
										
						
						}
					}
				?>
 
 
        	
     
	         
        </table>
      <center> <? if($emsg!='') echo $emsg; ?></center> </form>	
       
	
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


<? include("footer.php");?>
