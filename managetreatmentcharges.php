<?php
error_reporting(1);
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
 include('config.php');
include("header.php");
if(isset($_GET['action'])&&($_GET['action']=="submit"))
{
  $did =$_GET['admin_id'];
  $sql=mysqli_query($dbcnx, "select status from  admin_login where admin_id='$did'")or die("select error".mysqli_error());
  $result=mysqli_fetch_array($sql, MYSQLI_ASSOC);
  $result1=$result['status'];
   if($result1=='Active')
  {
  $delsql="update admin_login set status='Inactive' where admin_id='$did'";
  $delquery=mysqli_query($dbcnx, $delsql) or die("Branch Information Update Error".mysqli_error());
  }
  else 
  {
  $delsql="update admin_login set status='Active'  where admin_id='$did'";
  $delquery=mysqli_query($dbcnx, $delsql) or die("Admin Information Update Error".mysqli_error());
  }
  }
?>

<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="managetreatments" style="text-decoration:none;color:#000">Manage Treatments</a> >> Manage Treatment Charges</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
<td align="left" valign="top" class="rightmidlarge">
   
    <div class="inner_title" >
   <div style="float:left; width:50%">Manage Treatment Charges </div>
   <div  style="float:left; width:50%">
	<div style="float:right;border:0px solid #666666; width:100px;"></div>
    <div  style="float:right; border:0px solid #666666; width:150px;"><div style="width:40px; float:left"><a href="treatmentcharges" style="text-decoration:none"><img src="images/add.png" width="24" height="22" /></a></div>
    <a href="treatmentcharges" style="text-decoration:none"><div style="width:100px;border:0px solid #666666; float:left; line-height:normal; font-size:13px;">Treatmentamount</div></a> </div>
    </div></div>
   
	<form name="" action="#" method="post">

 <table width="100%"  cellpadding="0" cellspacing="0" border="0" align="center">
              <tr class="headtr">
			  <td width="50%" class='heading1'>&nbsp;<b>Treatmentname</b></td>
			     <td width="50%" class='heading1'>&nbsp;<b>Amount</b></td>
				
				
                     
              </tr>
        	
            
          </table>
		 <table width="100%" border="0"   align="center" cellpadding="0" cellspacing="0" style="border-left:1px solid #dddddd;border-right:1px solid #dddddd" >


		 <?php
		session_start();
		$clinicname=$_SESSION['clinicname'];
		 $username=$_SESSION['username'];
					 
    //mysqli_query($dbcnx, "DROP TABLE totaltreatmentcharges");
     if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
	$query1="create table totaltreatmentcharges(SELECT *
FROM treatmentcharges where clinicname='cdc-brd' and username='cdc-brd')";


$result=mysqli_query($dbcnx, $query1);

    $tbl_name="totaltreatmentcharges";    
    $targetpage = "managetreatmentcharges";     //your file name  (the name of this file)
          include("pagefunction.php");            //how many items to show per page
      $check=mysqli_num_rows($result);

?>