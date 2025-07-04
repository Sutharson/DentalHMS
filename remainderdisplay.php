<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
error_reporting(E_ALL & ~E_NOTICE);
ini_set("display_errors",1);
$clinicname=$_SESSION['clinicname'];
 include('config.php');
include("header.php");
if(isset($_GET['action'])=="submit")
{
$did=$_GET['id'];
$sql="delete from remainder where id='$did'";
$exqquery=mysqli_query($dbcnx,$sql) or die("delete error".mysqli_error());
}
if(isset($exqquery))
{
echo '<script type="text/javascript">';
echo 'alert("record successfully deleted")';
echo '</script>';
echo "<script>window.location.href='remainderdisplay'</script>";
}
?>


<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home</a> >> <a href="mainreminder" style="text-decoration:none;color:#000">Reminder</a> >> Reminder Display</div> <div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
           
   <td align="left" valign="top" class="rightmidlarge">
   
      <div class="inner_title" >
	     <div style="float:left; width:50%">Reminder Display</div>
    </div></div> 
 <br/>

	<form name="" action="#" method="post">
	<div style="float:right;border:0px solid #666666; width:100px;"><a href="remainderreport" style="text-decoration:none"><img src="images/printButton.gif" /></a></div>
	<br /></br>	
   <table width="100%"  cellpadding="0" cellspacing="0" border="0" align="center">
              <tr class="headtr">
			    <td width="25%" class='heading1'>&nbsp;<b>Clinic Name</b></td>
			    <td width="20%" class='heading1'>&nbsp;<b>title</b></td>
				<td width="15%" class='heading1'>&nbsp;<b>Date</b></td>
			    <td width="20%" class='heading1'>&nbsp;<b>Message</b></td>
				<td width="5%" class='heading1'>&nbsp;<b>Edit</b></td>
				<td width="5%" class='heading1'>&nbsp;<b>Manage</b></td>
              </tr>
          </table>
   <table width="100%" border="0"   align="center" cellpadding="0" cellspacing="0" style="border-left:1px solid #dddddd;border-right:1px solid #dddddd">
 <?php
		
 include 'config.php';

 mysqli_query($dbcnx,"drop table totalremainder");

 $clinicname=$_SESSION['clinicname'];
if(isset($_POST['name']))
$names = explode(" ", $_POST['name']);
  $query1 ="create table totalremainder(select * from remainder where clinicname='$clinicname' order by id desc)";
  $result=mysqli_query($dbcnx,$query1)or die("Select error".mysqli_error());
     $tbl_name="totalremainder";    
     $targetpage = "remainderdisplay"; 
	 include("pagefunction1.php");
   $check=mysqli_num_rows($result);
		if($check==0)
						{
						$Msg="<font color='#CC3300'>No Records Found!</font>";
		                       }else{						
      
							while($row=mysqli_fetch_array($result,MYSQLI_ASSOC))
							  {   $id=($row['id']);
							       $clinicname=($row['clinicname']);
								   $title=($row['title']);
								  $reminderdate=($row['reminderdate']);
								  $message=($row['message']); 				  
								  echo "  <tr class='headinnertr'>
										  <td class='headinnerpad' width='25%'>$clinicname</td>
										   <td class='headinnerpad' width='20%'>$title</td>
										  <td class='headinnerpad' width='15%'>$reminderdate</td>
										  <td class='headinnerpad' width='20%'>$message</td>
										   <td class='headinnerpad' width='5%'><a href=\"resremainder?id=$id\"><img src='images/1349441595_document_edit.png' height='18' width='18'></a></td>				
										   <td class='headinnerpad' width='5%'><a href=\"remainderdisplay?action=submit&id=$id\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\">
					<img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>	
								</tr>";

						}
					}
				?>
 </table>
      <center> <?php if($Msg!='') echo $Msg; ?></center> </form> 
	  <?php=$pagination ?> 
   </td>
   </tr> 
  <tr> 
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
</table>
</div>

<?php include("footer.php");?>
