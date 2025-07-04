<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(E_ALL & ~E_NOTICE);
ini_set("display_errors",1);
$clinicname=$_SESSION['clinicname'];
 include('config.php');
include("header.php");
error_reporting(1);
if(isset($_GET['action'])=="submit")
{
$id=$_GET['id'];
$sql="delete from remainder where id='$id'";
$exqquery=mysqli_query($dbcnx, $sql) or die("delete error".mysqli_error());
}
if($exqquery)
{
echo"<script>window.location.href='deleteremainder.php'</script>";
}
?>

<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main.php">Dashboard >> </a>Remainder Information</div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
    
    
   <td align="left" valign="top" class="rightmidlarge">
   
	<div align="right"></div>
	<form name="" action="#" method="post">
  <table width="100%"  cellpadding="0" cellspacing="0" border="1" align="center">
              <tr class="headtr">
			    <td width="25%" class='heading1'>&nbsp;<b>Clinic Name</b></td>
			     <td width="20%" class='heading1'>&nbsp;<b>title</b></td>
				   <td width="20%" class='heading1'>&nbsp;<b>Date</b></td>
				     <td width="25%" class='heading1'>&nbsp;<b>Message</b></td>
					  <td width="25%" class='heading1'>&nbsp;<b>Delete</b></td>
              </tr>
          </table>
		 <table width="100%" border="0"   align="center" cellpadding="0" cellspacing="0" style="border-left:1px solid #dddddd;border-right:1px solid #dddddd">
 <?php
				 				 
    
     if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
	$query1="SELECT *
FROM remainder where clinicname='$clinicname'
";
    $result=mysqli_query($dbcnx, $query1)or die("error creating totaladmin table".mysqli_error());
    $tbl_name="remainder";    
    $targetpage = "remainderdisplay.php";     //your file name  (the name of this file)
                      //how many items to show per page
   	 $check=mysqli_num_rows($result);
						if($check==0)
						{
						$Msg="No Records Found!";
		                echo "<div>". $Msg ."</div>";
		                 }else{						
      
							while($row=mysqli_fetch_array($result, MYSQLI_ASSOC))
							  {   
							       $id=($row['id']);
								   $clinicname=($row['clinicname']);
								   $title=($row['title']);
								  $date=($row['date']);
								  $message=($row['message']);
								 				 
														 
								 				  
								  echo "  <tr class='headinnertr'>
										  <td class='headinnerpad' width='25%'>$clinicname</td>
										   <td class='headinnerpad' width='20%'>$title</td>
										  <td class='headinnerpad' width='20%'>$date</td>
										  <td class='headinnerpad' width='25%'>$message</td>
										    <td class='headinnerpad' width='20%'><a href=\"deleteremainder.php?action=submit&id=$id\" style='text-decoration:none'><img src='images/icon/1355122016_delete.png' height = '18' width='20'/></a></td>
										 					 	
										
								</tr>";
								
										
						
						}
					}
				?>
 
 </table><?=$pagination ?> 
      <center> <?php if($emsg!='') echo $emsg; ?></center> </form> 
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
</table>
</div>

<?php include("footer.php");?>
