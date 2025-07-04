<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";

 include('config.php');
include("header.php");
if(isset($_GET['action'])&&($_GET['action']=="submit"))
{
  $did =$_GET['medicineid'];
  $sql=mysqli_query($dbcnx,"select status from medicineinfo where medicineid='$did'")or die("select error".mysqli_error());
  $result=mysqli_fetch_array($sql,MYSQLI_ASSOC);
  $result1=$result['status'];
   if($result1=='Active')
  {
  $delsql="update medicineinfo set status='Inactive' where medicineid='$did'";
  $delquery=mysqli_query($dbcnx,$delsql) or die("Medicine Information Update Error".mysqli_error());
  }
  else 
  {
  $delsql="update medicineinfo set status='Active'  where medicineid='$did'";
  $delquery=mysqli_query($dbcnx,$delsql) or die("Medicine Information Update Error".mysqli_error());
  }
  }
  if(isset($_GET['action'])&&($_GET['action']=="delete"))
  {
  $did=$_GET['medicineid'];
  
  $sql="delete from medicineinfo where medicineid='$did'";
  $res=mysqli_query($dbcnx,$sql) or die("delete error".mysqli_error());
  }
  
?>


<div id="centercontent">
<div class="smallmenu"><a href="settings" style="text-decoration:none;color:#000">Settings</a> >> Manage Medicine Details</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
         <div class="inner_title" >
   <div style="float:left; width:50%">Manage Medicine Details</div>
   <div  style="float:left; width:50%">
	<div style="float:right;border:0px solid #666666; width:100px;"><a href="medicinelist" style="text-decoration:none"><img src="images/printButton.gif" /></a></div>
    <div  style="float:right; border:0px solid #666666; width:110px;"><div style="width:30px; float:left"><img src="images/medicine.png" width="25" height="22" /></a></div>
     <div style="width:60px;border:0px solid #666666; float:left; line-height:normal; font-size:13px;"><a href="addnewmedicine" style="text-decoration:none">Add New</a> </div></div>
    </div></div>
      
 <br/>
  
  
    
   <form name="" action="#" method="post">


      
      
	  <table width="100%"  cellpadding="0" cellspacing="0" border="0" align="center">
              <tr class="headtr">
			   <td width="40%" class='heading1'>&nbsp;<b>Medicine Name</b></td>
			     <td width="20%" class='heading1'>&nbsp;<b>Created Date</b></td>
				   <td width="10%" class='heading1'>&nbsp;<b>Status</b></td>
					  <td width="10%" class='heading1'>&nbsp;</td>
					   <td width="10%" class='heading1'>&nbsp;</td>
					    <td width="10%" class='heading1'>&nbsp;</td>
              
              </tr>
        	
            
          </table>
		  <table width="100%" border="0" cellpadding="0" cellspacing="5">
                  <?php
				 					   
     if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
		 
	$query1="SELECT medicineid,clinicname,medicinename,medicinetype,createddate,status
FROM medicineinfo  where clinicname='trial'";
    $result=mysqli_query($dbcnx,$query1)or die("Select error".mysqli_error());
    $tbl_name="medicineinfo";    
    $targetpage = "managemedicine";     //your file name  (the name of this file)
                      //how many items to show per page
	 include("medicinelistpage.php");
      $check=mysqli_num_rows($result);
						if($check==0)
						{
						$Msg="No Records Found!";
		                echo "<div>". $Msg ."</div>";
		                 }else{						
      
							while($row=mysqli_fetch_array($result,MYSQLI_ASSOC))
							  {   
							     
							      $medicineid=($row['medicineid']);
								  $clinicname=($row['clinicname']);
								   $medicinename=($row['medicinename']);
								  $medicinetype=($row['medicinetype']);
								   $createddate=($row['createddate']);
								
								  $status=($row['status']);
								 			  
								  echo "  <div><table width='100%' border='0'   align='center' cellpadding='0' cellspacing='0' style='border-left:1px solid #dddddd;border-right:1px solid #dddddd' >
								          <tr class='headinnertr'>
										   <td class='headinnerpad' width='40%'><b>$medicinename</b></td>
										    <td class='headinnerpad' width='20%'><b>$createddate</b></td>
											 <td class='headinnerpad' width='10%'><a href=\"managemedicine?action=submit&medicineid=$medicineid\" style='text-decoration:none'><b>$status</b></a></td>
										 			 <td class='headinnerpad' width='10%'><a href=\"addnewmedicine\" style='text-decoration:none'><img src='images/add.png' height='18' width='18'></a></td>
													 <td class='headinnerpad' width='10%'> <a href=\"editmedicinesettings?medicineid=$medicineid\" style='text-decoration:none'><img src='images/1349441595_document_edit.png' height='18' width='18'></a></td>
													<td class='headinnerpad' width='10%'><a href=\"managemedicine?action=delete&medicineid=$medicineid\" onclick=\"if(confirm ('Do you want to delete this record?')){return true;} else{return false;}\" style='text-decoration:none'><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>
										 						 	
										
								</tr>";
								
										
						
						}
					}
				?>
    
        </table>
   <center> <?php if($emsg!='') echo $emsg; ?></center> </form><?=$pagination ?> 
   
   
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