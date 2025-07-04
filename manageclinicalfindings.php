<?php
  include('config.php');
  include("header.php");
error_reporting(1);
if(isset($_GET['action'])&&($_GET['action']=="submit"))
{
  $did =$_GET['cfindid'];
  $sql=mysqli_query($dbcnx, "select status from clinicfinddetails where cfindid='$did'")or die("select error".mysqli_error());
  $result=mysqli_fetch_array($sql, MYSQLI_ASSOC);
  $result1=$result['status'];
   if($result1=='Active')
  {
  $delsql="update clinicfinddetails set status='Inactive' where cfindid='$did'";
  $delquery=mysqli_query($dbcnx, $delsql) or die("Clinical Finding Information Update Error".mysqli_error());
  }
  else 
  {
  $delsql="update clinicfinddetails set status='Active'  where cfindid='$did'";
  $delquery=mysqli_query($dbcnx, $delsql) or die("Clinical Finding Information Update Error".mysqli_error());
  }
  }
?>
<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="managetreatments" style="text-decoration:none;color:#000"> Manage Treatments </a> >> Manage Clinical Findings</strong></div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   
       <div class="inner_title" >
   <div style="float:left; width:50%">Manage Clinical Findings</div>
   
   <div  style="float:left; width:50%">
	<div style="float:right;border:0px solid #666666; width:100px;"><a href="totalclinicalfindings" style="text-decoration:none"><img src="images/printButton.gif" /></a></div>
    <div  style="float:right; border:0px solid #666666; width:110px;"><div style="width:30px; float:left"><a href="addnewclinicalfindings" style="text-decoration:none"><img src="images/icon/1353842857_file_search.png" width="22" height="22" /></a></div>
     <div style="width:60px;border:0px solid #666666; float:left; line-height:normal; font-size:13px;"><a href="addnewclinicalfindings" style="text-decoration:none">Add New</a> </div></div>
    </div></div>
   
   
   
 <br/>
  
   <form name="" action="#" method="post">


      
      
	  <table width="100%"  cellpadding="0" cellspacing="0" border="0" align="center">
              <tr class="headtr">
			   <td width="25%" class='heading1'>&nbsp;<b>Clinic Find</b></td>
			     <td width="25%" class='heading1'>&nbsp;<b>Created Date</b></td>
				   <td width="25%" class='heading1'>&nbsp;<b>Modified Date</b></td>
				     <td width="15%" class='heading1'>&nbsp;<b>Status</b></td>
					 <td width="10%" class='heading1'>&nbsp;<b>Manage</b></td>
              
              </tr>
        	
            
          </table>
		  <table width="100%" border="0" cellpadding="0" cellspacing="5">
                  <?php
				 session_start();
				 $clinicname=$_SESSION['clinicname'];
    
     if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
	$query1="SELECT *
FROM clinicfinddetails where clinicname='$clinicname'
";
    $result=mysqli_query($dbcnx, $query1)or die("Select Error".mysqli_error());
    $tbl_name="clinicfinddetails";    
    $targetpage = "manageclinicalfindings";     //your file name  (the name of this file)
     //how many items to show per page
      include('cfpagefunction.php');
	 $check=mysqli_num_rows($result);
						if($check==0)
						{
						$Msg="No Records Found!";
		                echo "<div>". $Msg ."</div>";
		                 }else{						
      
							while($row=mysqli_fetch_array($result))
							  {   
							     
							      $cfindid=($row['cfindid']);
								  $clinicfind=($row['clinicfind']);
								   $createddate=($row['createddate']);
								  $modifieddate=($row['modifieddate']);
								    $status=($row['status']);
								 				 
								 
								 
								
								 				  
								  echo "<div><table width='100%' border='0'   align='center' cellpadding='0' cellspacing='0' style='border-left:1px solid #dddddd;border-right:1px solid #dddddd'>
								          <tr class='headinnertr'>
										   <td class='headinnerpad' width='25%'>$clinicfind</td>
										    <td class='headinnerpad' width='25%'>$createddate</td>
											 <td class='headinnerpad' width='25%'>$modifieddate</td>
											 <td class='headinnerpad' width='15%'><a href=\"manageclinicalfindings?action=submit&cfindid=$cfindid\" style='text-decoration:none'>$status</a></td>
											  <td class='headinnerpad' width='15%'><a href=\"editclinicalfindings?cfindid=$cfindid\" style='text-decoration:none'><img src='images/1349441595_document_edit.png' height='18' width='18'></a></td>
									 	
										
								</tr>";
										
						
						}
					}
				?>
 
 
        	
     
	
       
         
        </table>
     <center><?php if($emsg!='') echo $emsg; ?></center> </form>	<?=$pagination ?> 
   
   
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