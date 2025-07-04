<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
 include('config.php');
include("header.php");

error_reporting(1);

if(isset($_GET['action'])&&($_GET['action']=="submit"))
{
  $did =$_GET['labid'];
  $sql=mysqli_query($dbcnx,  "select status from labdetails where labid='$did'")or die("select error".mysqli_error());
  $result=mysqli_fetch_array($sql, MYSQLI_ASSOC);
  $result1=$result['status'];
   if($result1=='Active')
  {
  $delsql="update labdetails set status='Inactive' where labid='$did'";
  $delquery=mysqli_query($dbcnx, $delsql) or die("Lab Details Update Error".mysqli_error());
  }
  else 
  {
  $delsql="update labdetails set status='Active'  where labid='$did'";
  $delquery=mysqli_query($dbcnx, $delsql) or die("Lab Details Information Update Error".mysqli_error());
  }
  }
?>
<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main.php" style="text-decoration:none;color:#000">Home >></a><a href="settings.php" style="text-decoration:none;color:#000">Settings</a>>>Manage Lab Details</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <div align="right"><a href="addnewlab.php" style="text-decoration:none"><img src="images/laboratory.png" />Add New</a></div>
   	<form name="" action="#" method="post">

<fieldset><legend><b>Manage Lab Details</b></legend>
      
      
	  <table width="100%"  cellpadding="0" cellspacing="0" border="0" align="center">
              <tr class="headtr">
			   <td width="25%" class='heading1'>&nbsp;<b>Lab Name</b></td>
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
FROM labdetails
";
    $result=mysqli_query($dbcnx, $query1)or die("Select Error".mysqli_error());
    $tbl_name="labdetails";    
    $targetpage = "managelabdetails.php";     //your file name  (the name of this file)
                      //how many items to show per page
      include('pagefunction.php');
	 $check=mysqli_num_rows($result);
						if($check==0)
						{
						$Msg="No Records Found!";
		                echo "<div>". $Msg ."</div>";
		                 }else{						
      
							while($row=mysqli_fetch_array($result, MYSQLI_ASSOC))
							  {   
							     
							      $labid=($row['labid']);
								  $labname=($row['labname']);
								   $createddate=($row['createddate']);
								  $modifieddate=($row['modifieddate']);
								  $status=($row['status']);
								 				 
								 
								 
								
								 				  
								  echo "  <div><table width='100%' border='0'   align='center' cellpadding='0' cellspacing='0' style='border-left:1px solid #dddddd;border-right:1px solid #dddddd' >
								          <tr class='headinnertr'>
										   <td class='headinnerpad' width='25%'>$labname</td>
										    <td class='headinnerpad' width='25%'>$createddate</td>
											 <td class='headinnerpad' width='25%'>$modifieddate</td>
											 <td class='headinnerpad' width='15%'><a href=\"managelabdetails.php?action=submit&labid=$labid\" style='text-decoration:none'>$status</a></td>											  <td class='headinnerpad' width='10%'><a href=\"editlabdetails.php?labid=$labid\" style='text-decoration:none'><img src='images/1349441595_document_edit.png' height='18' width='18'></a></td>
										 						 	
										
								</tr>";
										
						
						}
					}
				?>
 
 
        	
     
		<?=$pagination ?> 
       
         
        </table>
      </fieldset><center> <?php if($emsg!='') echo $emsg; ?></center> </form>
   
   
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>

<?php include("footer.php");?>

