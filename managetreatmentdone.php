<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(1);
 include('config.php');
include("header.php");
if(isset($_GET['action'])&&($_GET['action']=="submit"))
{
  $did =$_GET['tdoneid'];
  $sql=mysqli_query($dbcnx,"select status from treatmentdoneinfo where tdoneid='$did'")or die("select error".mysqli_error());
  $result=mysqli_fetch_array($sql,MYSQLI_ASSOC);
  $result1=$result['status'];
   if($result1=='Active')
  {
  $delsql="update treatmentdoneinfo set status='Inactive' where tdoneid='$did'";
  $delquery=mysqli_query($dbcnx,$delsql) or die("Treatment done Information Update Error".mysqli_error());
  }
  else 
  {
  $delsql="update treatmentdoneinfo set status='Active'  where tdoneid='$did'";
  $delquery=mysqli_query($dbcnx,$delsql) or die("Treatment done Information Update Error".mysqli_error());
  }
  }
?>
<?php include('menu.php');?>
<div id="centercontent">
<div class="smallmenu"><a style="font-size:11px;" href="main.php">Home >></a><a href="accountsettings.php" style="text-decoration:none; color:#030303; font-size:11px;">Account Settings</a> <span style="font-size:11px;">>>Treatment Done</span></div>

<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge"></td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <div align="right"><img src="images/patient.jpg" /><a href="treatmentdone.php" style="text-decoration:none">Add New Treatment</a></div>
   	<form name="" action="#" method="post">

<fieldset><legend><b>Treatment Done</b></legend>
      
      
	  <table width="100%"  cellpadding="0" cellspacing="0" border="0" align="center">
              <tr class="headtr">
			   <td width="25%" class='heading1'>&nbsp;<b>Treatment</b></td>
			     <td width="25%" class='heading1'>&nbsp;<b>Created Date</b></td>
				   <td width="25%" class='heading1'>&nbsp;<b>Modified Date</b></td>
				     <td width="15%" class='heading1'>&nbsp;<b>Status</b></td>
                     <td width="10%" class='heading1'>&nbsp;<b>Manage</b></td>
              </tr>
        	
            
          </table>
		  <table width="100%" border="0" cellpadding="0" cellspacing="5">
                  <?php
				 				 
    
     if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
	$query1="SELECT *
FROM treatmentdoneinfo
";
    $result=mysqli_query($dbcnx,$query1)or die("error creating treatmentadvisedinfo table".mysqli_error());
    $tbl_name="treatmentdoneinfo";    
    $targetpage = "managetreatmentdone.php";     //your file name  (the name of this file)
                      //how many items to show per page
      include('pagefunction.php');
	 $check=mysqli_num_rows($result);
						if($check==0)
						{
						$Msg="No Records Found!";
		                echo "<div>". $Msg ."</div>";
		                 }else{						
      
							while($row=mysqli_fetch_array($result,MYSQLI_ASSOC))
							  {   
							     
							      $tdoneid=($row['tdoneid']);
								  $treatment=($row['treatment']);
								   $createddate=($row['createddate']);
								  $modifieddate=($row['modifieddate']);
								  $status=($row['status']);
								 				 
								 
								 
								
								 				  
								  echo "  <div><table width='100%' border='0'   align='center' cellpadding='0' cellspacing='0' style='border-left:1px solid #dddddd;border-right:1px solid #dddddd' >
								          <tr class='headinnertr'>
										   <td class='headinnerpad' width='25%'>$treatment</td>
										    <td class='headinnerpad' width='25%'>$createddate</td>
											 <td class='headinnerpad' width='25%'>$modifieddate</td>
											 <td class='headinnerpad' width='15%'><a href=\"managetreatmentdone.php?action=submit&tdoneid=$tdoneid\" style='text-decoration:none'>$status</a></td>
											   <td class='headinnerpad' width='10%'><a href=\"edittreatmentdone.php?tdoneid=$tdoneid\" style='text-decoration:none'><img src='images/1349441595_document_edit.png' height='18' width='18'></a></td>
										 						 	
										
								</tr>";
										
						
						}
					}
				?>
 
 
        	
     
		<?php=$pagination ?> 
       
         
        </table>
      </fieldset> </form><center> <?php if($emsg!='') echo $emsg; ?></center>
   
   
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>

<?php include("footer.php");?>












