<?php
  session_start();
  if(empty($_SESSION['username']))
  echo"<script>window.location.href='index'</script>";
  if(empty($_SESSION['clinicname']))
  echo"<script>window.location.href='index'</script>";
  error_reporting(1);

  include('config.php');
  include("header.php");

  if(isset($_GET['action'])&&($_GET['action']=="submit"))
  {
    $did =$_GET['treatmentid'];
    $sql=mysqli_query($dbcnx,  "select status from treatmentinfo where treatmentid='$did'")or die("select error".mysqli_error ());
    $result=mysqli_fetch_array($sql, MYSQLI_ASSOC);
    $result1=$result['status'];
    if($result1=='Active')
    {
      $delsql="update treatmentinfo set status='Inactive' where treatmentid='$did'";
      $delquery=mysqli_query($dbcnx,  $delsql) or die("Treatment Information Update Error".mysqli_error ());
    }
    else 
    {
      $delsql="update treatmentinfo set status='Active'  where treatmentid='$did'";
      $delquery=mysqli_query($dbcnx,  $delsql) or die("Treatment Information Update Error".mysqli_error ());
    }
  }
  
?>

<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="managetreatments" style="text-decoration:none;color:#000">Manage Treatments</a> >> Treatment Details</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
   
   
         <div class="inner_title" >
   <div style="float:left; width:50%">Manage Treatment Details</div>
   <div  style="float:left; width:50%">
	<div style="float:right;border:0px solid #666666; width:100px;"><a href="treatmentlist" style="text-decoration:none"><img src="images/printButton.gif" /></a></div>
    <div  style="float:right; border:0px solid #666666; width:110px;"><div style="width:35px; float:left"><a href="addnewtreatment" style="text-decoration:none"><img src="images/treat.jpg" width="34" height="25" /></a></div>
     <div style="width:60px;border:0px solid #666666; float:left; line-height:normal; font-size:13px;"><a href="addnewtreatment" style="text-decoration:none">Add New</a> </div></div>
 </div></div>
   
 <br/>

 <form name="" action="#" method="post">


      
      
	  <table width="100%"  cellpadding="0" cellspacing="0" border="0" align="center">
              <tr class="headtr">
			   <td width="25%" class='heading1'>&nbsp;<b>Treatment Name</b></td>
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
FROM treatmentinfo where clinicname='$clinicname'";
    $result=mysqli_query($dbcnx,  $query1)or die("Select error".mysqli_error ());
    $tbl_name="treatmentinfo";    
    $targetpage = "treatmentdisplay";     //your file name  (the name of this file)
      include("treatpagefunction.php");               //how many items to show per page    //$// Need to work
     	 $check=mysqli_num_rows($result);
						if($check==0)
						{
						$Msg="No Records Found!";
		                echo "<div>". $Msg ."</div>";
		                 }else{						
      
							while($row=mysqli_fetch_array($result, MYSQLI_ASSOC))
							  {   
							     
							      $treatmentid=($row['treatmentid']);
								  $treatmentname=($row['treatmentname']);
								   $createddate=($row['createddate']);
								  $modifieddate=($row['modifieddate']);
								  $status=($row['status']);
								 				 
								 
								 
								
								 				  
								  echo "  <div><table width='100%' border='0'   align='center' cellpadding='0' cellspacing='0' style='border-left:1px solid #dddddd;border-right:1px solid #dddddd' >
								          <tr class='headinnertr'>
										   <td class='headinnerpad' width='25%'>$treatmentname</td>
										    <td class='headinnerpad' width='25%'>$createddate</td>
											 <td class='headinnerpad' width='25%'>$modifieddate</td>
											 <td class='headinnerpad' width='15%'><a href=\"treatmentdisplay?action=submit&treatmentid=$treatmentid\" style='text-decoration:none'>$status</a></td>
											  <td class='headinnerpad' width='10%'><a href=\"edittreatments?treatmentid=$treatmentid\" style='text-decoration:none'><img src='images/1349441595_document_edit.png' height='18' width='18'></a></td>
										 						 	
										
								</tr>";
										
						
						}
					}
				?>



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


<?php include("footer.php");?>