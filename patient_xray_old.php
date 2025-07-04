<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>"; 
$clinicname=$_SESSION['clinicname'];
error_reporting(0);
include("header.php");
include 'config.php';
$exqquery = '';
$emsg1  = '';
$emsg = '';
$Msg1 = '';
$patientid=$_GET['patientid'];
date_default_timezone_set("Asia/Calcutta");
$sql=mysqli_query($dbcnx,  "select patientid,patientname,age,gender,address,mobileno,createddate,clinicname from patient_registeration where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysqli_error());
$result=mysqli_fetch_array($sql, MYSQLI_ASSOC);

// if (isset($_POST["patientname"], $_POST["patientid"],$_POST["clinicname"])) {
// 	$patient = $result['patientname'];
// $clinicname=$result['clinicname'];
// $patientid=$result['patientid'];

// }
$patient = $result['patientname'];
$clinicname=$result['clinicname'];
$patientid=$result['patientid'];

$username=$_SESSION['username'];
$patientid=$_GET['patientid'];

if (isset($_REQUEST["treatmentname"], $_REQUEST["notes"], $_REQUEST["date"])) {
  $treatmentname=$_REQUEST['treatmentname'];
  $notes=$_REQUEST['notes'];
  $date = $_REQUEST['date'];date("Y/m/d");
}

// $treatmentname=$_REQUEST['treatmentname'];
// $notes=$_REQUEST['notes'];
//$date = $_REQUEST['date'];date("Y/m/d")

$date=date('Y-m-d',strtotime($_REQUEST['date']));

//echo $date;
$im = mysqli_query($dbcnx,  "select id,photo,treatmentname,date,clinicname from image where pat_name = '$patient' and clinicname='$clinicname'");
$disp=mysqli_fetch_array($im, MYSQLI_ASSOC);
	  $cnt = mysqli_num_rows($im);
	
	  if($cnt < 10)
	  {
if(@$_POST ['submit'])
{
$file = $_FILES ['file'];
$name1 = $file ['name'];
$type = $file ['type'];
$size = $file ['size'];
$tmppath = $file ['tmp_name']; 

if($name1!="")
{
	
if(move_uploaded_file($tmppath, 'images/uploaded/xray/'.$name1))//image is a folder in which you will save image
{
$sql1=mysqli_query($dbcnx,  "select photo,patientid,admin_name,pat_name,clinicname,treatmentname,date,notes from image where photo='$name1' and patientid='$patientid'and admin_name = '$username' and pat_name = '$patient' and clinicname='$clinicname' and treatmentname='$treatmentname' and  date = '$date' and notes='$notes'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else
{

$query="insert into image set photo='$name1',patientid='$patientid', admin_name = '$username', pat_name = '$patient',clinicname='$clinicname',treatmentname='$treatmentname', date = '$date',notes='$notes' ";
mysqli_query ($dbcnx, $query) or die ('could not updated:'.mysqli_error());
$emsg1 = "<font color='#009966'>Your image upload successfully !!</font>";
}

}
}
}
	  }
	  else
	{ ?>
		<script>
		alert("Alert Notification: UPLOAD LIMIT EXCEEDS Delete old one photo to Insert a new one");
		</script>
	<?php }
if(isset($_GET['action'])=="delete")
{
$id=$_GET['id'];
$did=$_GET['patientid'];
$sql="delete from image where patientid='$did' and id='$id'";
$exqquery=mysqli_query($dbcnx,  $sql) or die("delete error".mysqli_error());
}
if($exqquery)
{
$emsg="<font color='#009966'>Record Successfully Deleted</font>";
}

?>

	 <?php
	 include 'menu_admin_patient_old.php';
	  ?>
    <script type="text/javascript" src="fancybox/jquery.fancybox-1.3.4.pack_mouse.js"></script>
	<link rel="stylesheet" type="text/css" href="fancybox/jquery.fancybox-1.3.4.css" media="screen" />
	<script type='text/javascript' src='js/jquery.autocomplete.js'></script>

<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />

    <script type="text/javascript">
		$(document).ready(function() {
			/*
			*   Examples - images
			*/
 $('#xray').addClass('active');
			

			$("a.example2").fancybox({
				'overlayShow'	: false,
				'transitionIn'	: 'elastic',
				'transitionOut'	: 'elastic'
			});

			
		});
		$().ready(function() {

	

	$("#notes").autocomplete("note_xray", {

		width:243,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#notes").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});

});
	</script>
<div id="centercontent">
<div class="smallmenu"><a href="pat_index" style="text-decoration:none;color:#000">Home >> </a><a href="patient_xray_photos_old?patientid=<?php echo $patientid;?>" style="text-decoration:none;color:#000">Patient X-ray / Photos</a> >> X-ray Images<a href="pat_search" style="text-decoration:none"><img src="images/icon/1355738418_search.png" width="25" height="25" title="Old patient"/></a>&nbsp;&nbsp;&nbsp;<a href="totalpatientreport" style="text-decoration:none"><img src="images/icon/1366210170_User Info.png" width="25" height="25"  title="Patient Total Profile"/></a>&nbsp;&nbsp;&nbsp;<a href="pendingcases" style="text-decoration:none"><img src="images/icon/pending.jpg" width="25" height="25"  title="Pending Cases"/></a>&nbsp;<a href="main" style="text-decoration:none"><img src="images/homeicon.png" height="25" width="25"  title="Main Page"  /></a>&nbsp;<a  style="cursor:pointer" onClick="window.open('profile_old?patientid=<?php echo $_GET['patientid'];?>','popup','width=1200,height=650,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/useredit.jpg" height="25" width="25"  title="update patient profile information"/></a></div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>

<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>

   <td align="left" valign="top" class="rightmidlarge">
   
   <div class="inner_title" ><div style="float:left; width:35%">Image Details</div><div  style="float:left; width:65%">
  
  <table width="100%" border="0" cellpadding="0" cellspacing="5">
           <tr>
         <td style="width:50%" align="center"><b><?php echo $result['patientid'];?></b>&nbsp;&nbsp;<b><?php echo $result['patientname'];?></b></td>
           <td style="width:25%" align="center"><b><?php echo $result['age'];?>  <strong> / </strong> <?php echo $result['gender'];?></b></td>
                        <td style="width:25%" align="center"><b><?php echo date('d-m-Y',strtotime($result['createddate']));?></b></td>
           </tr>
       </table>
       </div></div>
   
   
   
    
		<center><?php if($emsg1!=''){ echo $emsg1;}?><?php if($emsg!='') { echo $emsg;}?></center>
        <br/><form name="newpatient" action="#" method="post" enctype="multipart/form-data">
        <table width="100%" border="0" cellpadding="0" cellspacing="5">
          <tr>
            <td width="10%">X-ray Name</td>
            <td width="24%"><label>
               <input type="text" name="treatmentname" />
            </label></td>
			</tr>
			<tr>
             <td width="4%">Date</td>
            <td width="24%"><label>
               <input type="text_box" name = "date"  class="tcal" value="<?php echo date("d-m-Y"); ?>"/>
            </label></td>
			</tr>
			<tr>
             <td width="6%">Image</td>
            <td width="32%"><label>
               <input type="file" name="file" />
            </label></td>
			</tr>
			
			<tr>
             <td width="6%">Notes</td>
            <td width="32%"><label>
               <input type="text" name="notes" id="notes" value="" />
            </label></td>
			</tr>
            <tr>
            <td>&nbsp;&nbsp;</td>
			<td><a href="patient_xray_photos_old?patientid=<?php echo $_GET['patientid'];?>" style="text-decoration:none;color:#FFFFFF"><input type="button" name="" value="Cancel"   style="width:70px;height:30px;font-weight:bold;text-align:center;cursor:pointer"/></a>&nbsp;&nbsp;&nbsp;<input type="submit" name="submit" value="Save"  style="width:70px;height:30px;font-weight:bold;text-align:center;cursor:pointer" /></td>
          </tr>
		 <tr><td></td>
		 <td> <a href="patient_xray_photos_old?patientid=<?php echo $_GET['patientid'];?>"><img src="images/icon/back.png" title="Back" height="30" width="30"/></a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;  <a href="treatment_plan_old?patientid=<?php echo $_GET['patientid'];?>" style="text-decoration:none;color:#FFFFFF"><img src="images/icon/next.png" height="30" width="30" title="Next"/></a></td>

		 </tr>
        </table> 
        </form> 
	<table width="8%" border='0'>
    <tr>   <?php 
	  
	  $im = mysqli_query($dbcnx,  "select id,photo,treatmentname,date,clinicname from image where pat_name = '$patient' and clinicname='$clinicname'");
	  while($all = mysqli_fetch_array($im, MYSQLI_ASSOC))
	  {   
	      $id=$all['id'];
		  $imgname = $all['photo'];
		  $date=$all['date'];
		  $treatmentname=$all['treatmentname'];?>
	  
    <td><b><font color='#993399' style="margin:0px 0px 0px 25px;">&nbsp;<?php echo date('d-m-Y',strtotime($date));?><br /><?php echo $treatmentname; ?></font></b><br/>
	
                     <a class="example2" href="images/uploaded/xray/<?php echo $imgname; ?>"><img height='92' width="92" id='one' src='images/uploaded/xray/<?php echo $imgname; ?>'/></a>
        <br />
			
           
      <label>
               <a href="patient_xray_old?action=delete&patientid=<?php echo  $patientid;?>&id=<?php echo $id;?>" onClick="if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }"><input style="margin:10px 0px 0px 5px;width:100px;height:50px;font-weight:bold;" type="submit"  name="delete" value="Delete"  /></a>
             
            </label></td>
			
            <?php } ?></tr>
      </table>
        
    <div align="right"><button href="#collapse1" class="nav-toggle" style="color:#666666"><font color="#9999FF"> <strong>Xray print</strong></font><img src="images/viewdetails.png" height="18" width="18" title="View details" /></button><a href="totalxrayprint?patientid=<?php echo $patid=$_GET['patientid'];?>" style="text-decoration:none" target="_blank"><img src="images/printer.png" height="18" width="18" /></a></div>

 

 <div id="collapse1">

 <p>

<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>

  <tr class="headtr">

 

   <td width="10%" class="heading1">&nbsp;Date</td>

   <td width="20%" class="heading1">Doctor Name </td>

   <td width="20%" class="heading1">Treatment Name </td>

    <td width="40%" class="heading1">Notes</td>

   	
    <td width="10%" class="heading1" align="center" >Print</td>

  </tr>

	

  <?php

  include 'config.php';

date_default_timezone_set("Asia/Calcutta");

   mysqli_query($dbcnx,  "DROP TABLE totalxray");

if(isset($_POST['name']))

    $names = explode(" ", $_POST['name']);

	$patientid=$_GET['patientid'];

	$clinicname = $_SESSION['clinicname'];

  $query1 ="create table totalxray(select id,patientid,photo,pat_name,treatmentname,date,notes from image where patientid='$patientid' and clinicname='$clinicname' order by id desc)";

  

   $result=mysqli_query($dbcnx,  $query1)or die("Select error".mysqli_error());

    $tbl_name="totalxray";    

     $targetpage = "patient_xray_old"; 

	 include("oldpagefunction.php");

   $check=mysqli_num_rows($result);

  if($check==0)

						{

						$Msg1="<font color='#CC3300'>No Records Found!</font>";

		              

		                 }else{	

while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))

{

  if (isset($fet["id"], $fet["patname"], $fet["patientid"])) {

    $id=$fet['id'];

 $patname=$fet['patname']; 

 $patid=$fet['patientid'];
   
}


 
 $seldoc=mysqli_query($dbcnx,  "select doctorname from patient_registeration where patientid='$patid'") or die("select error".mysqli_error());
 $seldocvalue=mysqli_fetch_array($seldoc, MYSQLI_ASSOC);
 $seldocdata=$seldocvalue['doctorname'];

   $treatmentname=$fet['treatmentname'];

 

$date=date('d-m-Y',strtotime($fet['date']));

$notes=$fet['notes'];

  $xdate=str_replace('01-01-1970','-',date('d-m-Y',strtotime($fet['date'])));

    echo " <tr class='headinnertr'>

                                           

										   <td class='headinnerpad' >$xdate</td>

										   <td class='headinnerpad' >$seldocdata</td>

										    <td class='headinnerpad' >$treatmentname</td>

											 <td class='headinnerpad' >$notes</td>

											 							 	

											  	  <td class='headinnerpadimage'><a href=\"xrayprint?id=$id\" target='_blank'><img src='images/printer.png' height='18' width='18'/></a></td>	

										 						 	

										

								</tr>";

  

  

 

 }} ?>

</table><center> <?php if($Msg1!='') echo $Msg1; ?></center>  </p></div>  
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>



</div>
<?php include("footer.php");?>

