<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
 include 'header.php'; 
/*ini_set('display_errors',1);
error_reporting(E_ALL);*/
error_reporting(1);
global $exqquery,$exqquery1;
if(isset($_POST['action'])=="Submit")
{
$date=$_POST['date'];
$clinicname=$_POST['clinicname'];
$new=$_POST['new'];
$old=$_POST['old'];
$opg=$_POST['opg'];
$fmop=$_POST['fmop'];
$rest=$_POST['rest'];
$tf=$_POST['tf'];
$rao=$_POST['rao'];
$robt=$_POST['robt'];
$ef=$_POST['ef'];
$tp=$_POST['tp'];
$rpd=$_POST['rpd'];
$fpd=$_POST['fpd'];
$cd=$_POST['cd'];
$lutg=$_POST['lutg'];
$extracn=$_POST['extracn'];
$impacn=$_POST['impacn'];
$pedo=$_POST['pedo'];
$perio=$_POST['perio'];
$ortho=$_POST['ortho'];
$others=$_POST['others'];
$cb=$_POST['cb'];
$eb=$_POST['eb'];
$cash=$_POST['cash'];
$card=$_POST['card'];
$total=$_POST['total'];
$expense=$_POST['expense'];
$er=$_POST['er'];
$expenditure=$_POST['expenditure'];
date_default_timezone_set('Asia/Calcutta');
$x=date('d-m-Y');

$ins="insert into dailysheet set
clinicname='$clinicname',
date='$x',
new='$new',
old='$old',
opg='$opg',
fmop='$fmop',
rest='$rest',
rpd='$rpd',
fpd='$fpd',
cd='$cd',
tf='$tf',
rao='$rao',
robt='$robt',
ef='$ef',
tp='$tp',
lutg='$lutg',
extracn='$extracn',
impacn='$impacn',
pedo='$pedo',
perio='$perio',
ortho='$ortho',
others='$others',
cb='$cb',
eb='$eb',
cash='$cash',
card='$card',
total='$total',
expense='$expense',
er='$er',
expenditure='$expenditure'";
$exqquery=mysqli_query($dbcnx,$ins) or die("insert error".mysql_error());
}

if(isset($_GET['action'])=="delete")
{
$did=$_GET['id'];
$sql="delete from dailysheet where id='$did'";
$exqquery1=mysqli_query($dbcnx,$sql) or die("delete error".mysql_error());
}
if($exqquery || $exqquery1)
{
	echo"<script>window.location.href='dailysheet'</script>";
	//echo "success"; 
}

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
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >></a><a href="cdcsettings" style="text-decoration:none">CDC Settings</a>>>Daily Sheet</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>  

<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>

   <td align="left" valign="top" class="rightmidlarge">
   
       <div class="inner_title" ><div style="float:left; width:35%">Daily Sheet</div><div  style="float:left; width:65%">
  
  
       </div></div>
   
   
   
   
  <form  name="" action="" method="post">
<input type="hidden" name="action" value="Submit">

		

   
  
  <table width="100%" border="0" cellpadding="0" cellspacing="5" >
 
  <tr>
   
    <td><strong>New</strong>
      <input type="text" name="new" placeholder="" style="width:30px;" />
      &nbsp;&nbsp;<strong>Old</strong>
      <input type="text" name="old" style="width:30px;"  />&nbsp;&nbsp;<strong>OPG</strong>
    <input type="text" name="opg" style="width:30px;"  />&nbsp;&nbsp;<strong>FMOP
</strong><input type="text" name="fmop" style="width:30px;"  />&nbsp;&nbsp;
<strong>Rest
</strong><input type="text" name="rest" style="width:30px;"  />&nbsp;&nbsp;<strong>RPD
</strong><input type="text" name="rpd" style="width:30px;"  />&nbsp;&nbsp;<strong>FPD
</strong><input type="text" name="fpd" style="width:30px;"  />&nbsp;&nbsp;<strong>CD
</strong><input type="text" name="cd" style="width:30px;"  />
</td>
    </tr>
	<tr><td>&nbsp;&nbsp;</td><td></td></tr>
	
  <tr>
  
  <td>
  <strong>T.F

</strong><input type="text" name="tf" style="width:30px;"  />&nbsp;&nbsp;
<strong>R A.O

</strong><input type="text" name="rao" style="width:30px;"  />&nbsp;
<strong>R obt 

</strong><input type="text" name="robt " style="width:30px;"  />&nbsp;&nbsp;
<strong>E.F

</strong><input type="text" name="ef" style="width:30px;"  />&nbsp;&nbsp;
<strong>T.P</strong><input type="tp" name="treat2" style="width:30px;"  />&nbsp;<strong>Clinicname</strong>&nbsp;&nbsp;<select name="clinicname" style="width:150px;font-weight:bold;" />
<option value="cdc-ecr">ECR</option>
<option value="cdc-omr">OMR</option>
<option value="cdc-chr">CHROMPET</option>
<option value="cdc-ady">ADYAR</option>
<option value="cdc-tri">TRIPLICANE</option>
</td>
  
  </tr>
 <tr><td>&nbsp;&nbsp;</td><td></td></tr>
  
  <tr>
  
  <td>
  <strong>Lut'g


</strong><input type="text" name="lutg" style="width:30px;"  />&nbsp;&nbsp;
<strong>Extrac'n


</strong><input type="text" name="extracn" style="width:30px;"  />&nbsp;
<strong>Impac'n


</strong><input type="text" name="impacn" style="width:30px;"  />&nbsp;&nbsp;
<strong>Pedo


</strong><input type="text" name="pedo" style="width:30px;"  />&nbsp;&nbsp;<strong>Perio


</strong><input type="text" name="Perio" style="width:30px;"  />&nbsp;&nbsp;
<strong>Ortho
</strong><input type="text" name="ortho" style="width:30px;"  />&nbsp;&nbsp;<strong>Expense Reason
</strong><textarea name="er"  value="" style="width:200px;height:30px;"></textarea>
</td>
  
  </tr>
  <tr><td>&nbsp;&nbsp;</td><td></td></tr>
  
  <tr><td><strong>Others



</strong><textarea  name="others"  value="" style="width:400px;height:20px;" /></textarea>&nbsp;&nbsp;<strong>Cash Box</strong><input type="text" name="cb" value="" style="width:50px;">&nbsp;&nbsp;<strong>Emergency Box</strong><input type="text" name="eb" value="" style="width:50px;"></td></tr>
<tr><td>&nbsp;&nbsp;</td><td></td></tr>
    <tr>
  
  <td>
  
<strong>Cash



</strong><input type="text" name="cash" id="cash" onkeyup="Add()" autocomplete="off" onclick="this.value=''" style="width:80px;"  />&nbsp;
<strong>Card



</strong><input type="text" name="card" id="card" onkeyup="Add()" autocomplete="off" onclick="this.value=''"  style="width:80px;"  />&nbsp;&nbsp;
<strong>Total



</strong><input type="text" name="total" id="total" style="width:80px;"  />&nbsp;&nbsp;
<strong>Expense

</strong><input type="text" name="expense" style="width:80px;"  /> &nbsp;&nbsp;<strong>Expenditure


</strong><textarea name="expenditure"  style="width:200px;height:20px;"></textarea>
</td>
  
  </tr>
  <tr><td></td><td></td></tr>
  <tr><td align="center"><input type="Submit" name="Submit"  value="Submit"  style="width:150px;height:50px;"/></td>
 
</table>
<br /><br />
</form>
<div align="right"><a href="totalreport" style="text-decoration:none" target="_blank"><button>Monthly Report</button></a>
<div id="collapse1">
				<p>
<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
  <tr class="headtr">

     <td width="85" class="heading1">&nbsp;Date</td>
	  <td width="155"  class="heading1">Clinicname</td>
	   <td width="155"  class="heading1">Total</td>
     <td width="126" class="heading1">Expense</td>
     <td width="208" class="heading1">Expenditure</td>
	<td width="144" class="heading1">Manage</td>
	<td width="85" class="heading1">Print</td>
  
  
    </tr>
	

 
  
  <?php
 include 'config.php';

 mysqli_query($dbcnx,"DROP TABLE totaldailysheet");
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
  $query1 ="create table totaldailysheet(select * from dailysheet where date='$x'  order by id desc)";
   $result=mysqli_query($dbcnx,$query1)or die("Select error".mysql_error());
	 $tbl_name="totaldailysheet";    
     $targetpage = "dailysheet"; 
	 include("dailypage.php");
  
  $check=mysqli_num_rows($result);
  if($check==0)
						{
						$Msg="<font color='#CC3300'>Today  No Records Updated!</font>";
		              
		                 }else{	
while($fet = mysqli_fetch_array($result,MYSQLI_ASSOC))
{
$id=$fet['id'];
$clinicname=$fet['clinicname'];
$date=$fet['date'];
$total=$fet['total'];
$expense=$fet['expense'];
$expenditure=$fet['expenditure'];

    echo " <tr class='headinnertr'>
                                         
										   <td class='headinnerpad' >$date</td>
										      <td class='headinnerpad' >$clinicname</td>
										    <td class='headinnerpad' >$total</td>
											 <td class='headinnerpad'>$expense</td>
											  <td class='headinnerpad' >$expenditure</td>
											 										 	
											 										 	
											  <td class='headinnerpad'><a href=\"dailysheet?action=delete&id=$id \" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>	  <td class='headinnerpad' width='5%'><a href=\"dailysheetprint?id=$id\" target='_blank'><img src='images/printer.png' height='18' width='18' /></a></td>	
				</tr>";
						
  
   
   }} ?>
</table>
<center> <?php  global $Msg; if($Msg!='') echo $Msg; ?></center> 
</form>
<?php=$pagination ?></p></div>

   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
<? include("footer.php");?>

