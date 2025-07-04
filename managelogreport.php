<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";

error_reporting(0);
 include('config.php');
include("header.php");
?>

  <?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="reports" style="text-decoration:none;color:#000">Reports</a> >> Log Report</div><div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
    
  
        
   
   <td align="left" valign="top" class="rightmidlarge">
   
    <div class="inner_title" ><div style="float:left; width:50%">User History</div><div  style="float:left; width:50%">
    <div align="right"><a href="logreport" style="text-decoration:none"><img src="images/printButton.gif" /></a></div>
	</div></div>
    
   
   	<form name="" action="#" method="post">


       
	  <table width="100%"  cellpadding="0" cellspacing="0" border="0" align="center">
              <tr class="headtr">
			  <td width="20%" class='heading1'>&nbsp;<b>User Name</b></td>
			      <td width="20%" class='heading1'>&nbsp;<b>Login Date</b></td>
				     <td width="20%" class='heading1'>&nbsp;<b>Logoutdate</b></td>
				     <td width="20%" class='heading1'>&nbsp;<b>Ip address</b></td>
					 	  <td width="20%" class='heading1'>&nbsp;<b>Status</b></td>
              </tr>
        	
            
          </table>
		 <table width="100%" border="0"   align="center" cellpadding="0" cellspacing="0" style="border-left:1px solid #dddddd;border-right:1px solid #dddddd" >
 <?php
		session_start();
		$clinicname=$_SESSION['clinicname'];		 				 
    
     if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
	$query1="SELECT username,logindate,logoutdate,status,ip
FROM logreport where  clinicname='$clinicname'
";
    $result=mysqli_query($dbcnx,$query1)or die("error creating totaladmin table".mysqli_error());
    $tbl_name="logreport";    
    $targetpage = "managelogreport";     //your file name  (the name of this file)
     include("logpagefunction.php");                 //how many items to show per page
      $check=mysqli_num_rows($result);
						if($check==0)
						{
						$Msg="No Records Found!";
		                echo "<div>". $Msg ."</div>";
		                 }else{						
      
							while($row=mysqli_fetch_array($result,MYSQLI_ASSOC))
							  {   
							     
							     
								  $username=($row['username']);
								   $logindate=($row['logindate']);
								  $logoutdate=($row['logoutdate']);
								  $status=($row['status']);
								    $ip=($row['ip']);
								 				 
								 
								 
								
								 				  
								  echo "  <div><table width='100%' border='0'   align='center' cellpadding='0' cellspacing='0' style='border-left:1px solid #dddddd;border-right:1px solid #dddddd' >
								          <tr class='headinnertr'>
										   <td class='headinnerpad' width='20%'>$username</td>
										    <td class='headinnerpad' width='20%'>$logindate</td>
											 <td class='headinnerpad' width='20%'>$logoutdate</td>
											 	<td class='headinnerpad' width='20%'>$ip</td>			 
											 <td class='headinnerpad' width='20%'>$status</td>
										 			
													
										
								</tr>";
										
						
						}
					}
				?>
 
 
        	
     
	       
         
        </table>
   <center> <?php if($emsg!='') echo $emsg; ?></center> </form> 
	  <?=$pagination ?> 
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












