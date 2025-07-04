<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
 include('config.php');
include("header.php");
if(isset($_GET['action'])&&($_GET['action']=="submit"))
{
  $did =$_GET['tappid'];
  $sql=mysqli_query($dbcnx,"select status from treatmentappinfo where tappid='$did'")or die("select error".mysqli_error());
  $result=mysqli_fetch_array($sql,MYSQLI_ASSOC);
  $result1=$result['status'];
   if($result1=='Active')
  {
  $delsql="update treatmentappinfo set status='Inactive' where tappid='$did'";
  $delquery=mysqli_query($dbcnx,$delsql) or die("Treatment Information Update Error".mysqli_error());
  }
  else 
  {
  $delsql="update treatmentappinfo set status='Active'  where tappid='$did'";
  $delquery=mysqli_query($dbcnx,$delsql) or die("Treatment Information Update Error".mysqli_error());
  }
  }
?>
<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main.php">Home >> </a><a href="configuration.php" style="text-decoration:none">Configuration</a> >>Manage Treatment Appointments</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   <div align="right"><img src="images/icon/1353842350_antivirus.png" /><a href="newtreatmentapp.php" style="text-decoration:none">Add New Treatment</a></div>
   <form name="" action="#" method="post">

<fieldset><legend><b>Manage Treatment Appointments</b></legend>
      
      
	  <table width="100%"  cellpadding="0" cellspacing="0" border="0" align="center">
              <tr class="headtr">
			   <td width="25%" class='heading1'>&nbsp;<b>User Name</b></td>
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
FROM treatmentappinfo
";
    $result=mysqli_query($dbcnx,$query1)or die("error creating treatmentappinfo table".mysqli_error());
    $tbl_name="treatmentappinfo";    
    $targetpage = "managetreatmentapp.php";     //your file name  (the name of this file)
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
							     
							      $tappid=($row['tappid']);
								  $treatmentname=($row['treatmentname']);
								   $createddate=($row['createddate']);
								  $modifieddate=($row['modifieddate']);
								  $status=($row['status']);
								 				 
								 
								 
								
								 				  
								  echo "  <div><table width='100%' border='0'   align='center' cellpadding='0' cellspacing='0' style='border-left:1px solid #dddddd;border-right:1px solid #dddddd' >
								          <tr class='headinnertr'>
										   <td class='headinnerpad' width='25%'>$treatmentname</td>
										    <td class='headinnerpad' width='25%'>$createddate</td>
											 <td class='headinnerpad' width='25%'>$modifieddate</td>
											 <td class='headinnerpad' width='15%'><a href=\"managetreatmentapp.php?action=submit&tappid=$tappid\" style='text-decoration:none'>$status</a></td>
											   <td class='headinnerpad' width='10%'><a href=\"edittreatmentapp.php?tappid=$tappid\" style='text-decoration:none'><img src='images/1349441595_document_edit.png' height='18' width='18'></a></td>
										 						 	
										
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