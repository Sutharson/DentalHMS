<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
 include 'header.php'; 
/*ini_set('display_errors',1);
error_reporting(E_ALL);*/
error_reporting(1);
?>

<script type="text/javascript" src="fancybox/jquery.fancybox-1.3.4.pack_mouse.js"></script>
	<link rel="stylesheet" type="text/css" href="fancybox/jquery.fancybox-1.3.4.css" media="screen" />
    <script type="text/javascript">
		$(document).ready(function() {
			/*
			*   Examples - images
			*/

			$('#bill').addClass('active');


			$("a.example2").fancybox({
				'overlayShow'	: false,
				'transitionIn'	: 'elastic',
				'transitionOut'	: 'elastic'
			});

			
		});
		
	</script>
	

<link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" src="js/tcal.js"></script>
<script type="text/javascript">
function Add()
{
  var a=parseInt(document.getElementById("cash").value);
  var b=parseInt(document.getElementById("card").value);
  
 
  document.getElementById("total").value=a + b;
}
</script>
 <?php include("menu.php");?> 
	 

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >><a href="cdcsettings" style="text-decoration:none">CDC Settings</a>>>Attendance Sheet </div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>  

<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>

   <td align="left" valign="top" class="rightmidlarge">
   
       <div class="inner_title" ><div style="float:left; width:35%">Attendance Sheet</div><div  style="float:left; width:65%">
  
  
       </div></div>
   
   
   
   
  <form  name="" action="" method="post">
<input type="hidden" name="action" value="Submit">

		

   
  
  
<br /><br />
</form>
<div align="right"><a href="attendanceprint" style="text-decoration:none" target="_blank"><button>Total Report</button></a></div>
<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
  <tr class="headtr">

    
	  <td width="30"  class="heading1">&nbsp;&nbsp;Employeename</td>
	   <td width="30"  class="heading1">Branch</td>
	     <td width="20"  class="heading1">In</td>
		   <td width="20"  class="heading1">Out</td>
   
  
    </tr>
	

 
  
  <?php
 include 'config.php';

 mysqli_query($dbcnx,"DROP TABLE totalattendance");
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
	date_default_timezone_set('Asia/Calcutta');
$x=date('d-m-Y');

  $query1 ="create table totalattendance(select * from attendance  where date='$x' order by branchname desc)";
   $result=mysqli_query($dbcnx,$query1)or die("Select error".mysqli_error());
	 $tbl_name="totalattendance";    
     $targetpage = "attendance"; 
	 include("dailyattendance.php");
  
  $check=mysqli_num_rows($result);
  if($check==0)
						{
						$Msg="<font color='#CC3300'>No Records Found!</font>";
		              
		                 }else{	
while($fet = mysqli_fetch_array($result,MYSQLI_ASSOC))
{
$id=$fet['id'];
$empname=$fet['empname'];
$date=date('d',strtotime($fet['date']));
$branchname=$fet['branchname'];
$intime=$fet['intime'];
$outtime=$fet['outtime'];

?>

   <tr class='headinnertr'>
                                         
										   
											 <td class='headinnerpad'><?php echo $empname;?></td> 
											  <td class='headinnerpad'><?php echo $branchname;?> </td>
											   <td class='headinnerpad'><?php echo $intime;?> </td>	
											    <td class='headinnerpad'><?php echo $outtime;?> 	</td>	
											
				</tr>
						
  
   
 <?php   }} ?>
</table>
<center> <?php  global $Msg; if($Msg!='') echo $Msg; ?></center> 
</form>
<?php=$pagination ?>

   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
<? include("footer.php");?>

