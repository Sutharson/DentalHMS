<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
$clinicname=$_SESSION['clinicname'];
error_reporting(1);
include("header.php");
include 'config.php';
$emsg ='';
$msg ='';
$query= '';
$patientid=$_GET['patientid'];
$sql=mysqli_query($dbcnx,"select patientid,patientname,age,gender,address,mobileno,createddate,clinicname from patient_registeration where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysqli_error());
$result=mysqli_fetch_array($sql, MYSQLI_ASSOC);
$patient = $result['patientname'];
$clinicname=$result['clinicname'];

$username=$_SESSION['username'];
$res=$username;

$date=date('Y-m-d',strtotime($_REQUEST['date']));

if (isset($_REQUEST["date"], $_REQUEST["pretreatmentname"], $_REQUEST["posttreatmentname"], $_REQUEST["file"]
, $_REQUEST["file1"])) {
  $date = $_REQUEST['date'];
$pretreatmentname=$_REQUEST['pretreatmentname'];
$posttreatmentname=$_REQUEST['posttreatmentname'];
// $file = $_FILES ['file'];
// $file2 = $_FILES ['file1'];

}


// $date = $_REQUEST['date'];
// $pretreatmentname=$_REQUEST['pretreatmentname'];
// $posttreatmentname=$_REQUEST['posttreatmentname'];

$file = $_FILES ['file'];
$name1 = $file ['name'];
$type = $file ['type'];
$size = $file ['size'];
$tmppath = $file ['tmp_name']; 

$file2 = $_FILES ['file1'];
$name2 = $file2 ['name'];
$type2 = $file2 ['type'];
$size2 =$file2 ['size'];
$tmppath2 =$file2 ['tmp_name'];
$que = mysqli_query($dbcnx,"select  pat_name,clinicname from prepost_upload where pat_name = '$patient' and clinicname='$clinicname' ");
$cnt = mysqli_num_rows($que);

if($cnt < 100)
	  {
if(@$_POST ['submit'] || @$_POST['submit2'])
{



if($name1!="" || $name2!="")
{
if( (move_uploaded_file($tmppath, 'images/uploaded/prepost/'.$name1) || move_uploaded_file($tmppath2, 'images/uploaded/prepost/'.$name2)))//image is a folder in which you will save image
{

$query="insert into prepost_upload set pre_photo='$name1',patientid='$patientid', post_photo ='$name2' , admin_name = '$res', pat_name = '$patient',clinicname='$clinicname',pretreatmentname='$pretreatmentname',posttreatmentname='$posttreatmentname', date = '$date' ";
mysqli_query ($dbcnx, $query) or die ('could not updated:'.mysqli_error());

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
$sql="delete from prepost_upload where patientid='$did' and id='$id'";
$exqquery=mysqli_query($dbcnx,$sql) or die("delete error".mysqli_error());
}
if($exqquery)
{
$msg="<font color='#009966'>Record Successfully Deleted</font>";

}
if($query)
{
$emsg = "<font color='#009966'>Your image upload successfully !!</font>";
}

?>
<?php $patientid=$_SESSION['patientid']; if($patientid==''){?>  <?php include("menu.php");?> <?php }?><?php $patientid=$_SESSION['patientid'];if($patientid!=''){?>
	 <?php
	 include 'menu_admin_patient_old.php';
	  ?><?php }?>
    
 <script type="text/javascript" src="fancybox/jquery.fancybox-1.3.4.pack_mouse.js"></script>
	<link rel="stylesheet" type="text/css" href="fancybox/jquery.fancybox-1.3.4.css" media="screen" />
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
	</script>
<div id="centercontent">
<div class="smallmenu"><a href="pat_index" style="text-decoration:none;color:#000">Home >></a><a href="patient_xray_photos_old?patientid=<?php echo $patientid;?>" style="text-decoration:none;color:#000">Patient X-Ray/Photos >> </a>Pre and Post Treatment Images<a href="pat_search" style="text-decoration:none"><img src="images/icon/1355738418_search.png" width="25" height="25" title="Old patient"/></a>&nbsp;&nbsp;&nbsp;<a href="totalpatientreport" style="text-decoration:none"><img src="images/icon/1366210170_User Info.png" width="25" height="25"  title="Patient Total Profile"/></a>&nbsp;&nbsp;&nbsp;<a href="pendingcases" style="text-decoration:none"><img src="images/icon/pending.jpg" width="25" height="25"  title="Pending Cases"/></a>&nbsp;<a href="main" style="text-decoration:none"><img src="images/homeicon.png" height="25" width="25"  title="Main Page"  /></a>&nbsp;<a  style="cursor:pointer" onClick="window.open('profile_old?patientid=<?php echo $_GET['patientid'];?>','popup','width=1200,height=650,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/useredit.jpg" height="25" width="25"  title="update patient profile information"/></a></div>
<div class="gobackbutton"><a href="newpatient" style="text-decoration:none"><img src="images/icon/1355738137_contact-new.png" height="25" width="25"  title="New Patient"/></a><a style="float:right" href="javascript:history.go(-1)">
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
   
   
   
   
      <center><?php if($emsg!='') {echo $emsg;}if($msg!='') {echo $msg;}?></center>
		
		<form name="newpatient" action="#" method="post"  enctype="multipart/form-data" ><input type="hidden" name="action" value="Register"/>
		<table width="100%" border="0" cellpadding="0" cellspacing="5"><br/>
          <tr>
            <td width="10%">Pre Treatment</td>
            <td width="32%"><label>
               <input type="text" name="pretreatmentname" />
            </label></td>
			</tr>
			<tr>
             <td width="10%">Date</td>
            <td width="32%"><label>
               <input type="text" name="date" value="<?php echo date("d-m-Y"); ?>" />
            </label></td>
			</tr>
			<tr>
			  <td width="10%">Image</td>
			  <td width="32%"><label>
			    <input type="file" name="file" />
		      </label></td>
		    </tr>
            
           
            <tr>
              <td>&nbsp;&nbsp;</td>
              <td><a href="patient_xray_photos_old?patientid=<?php echo $patientid;?>" style="text-decoration:none;color:#FFFFFF"><input type="button" name="" value="Cancel" style="width:60px;height:30px;font-weight:bold;" ></a>&nbsp;&nbsp;&nbsp;
                <input type="submit" name="submit2" value="Save"  style="width:60px;height:30px;font-weight:bold;" />
                <a href="treatment_plan_old?patientid=<?php echo $patientid;?>" style="text-decoration:none;color:#FFFFFF"></a></td>
            </tr>
			<tr><td></td>
		 <td> <img src="images/icon/back.png" title="Back" height="30" width="30"/> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;  <img src="images/icon/next.png" height="30" width="30"/></td>
		 </tr>
            <tr>
              <td width="10%">Post Treatment</td>
              <td width="32%"><label>
                <input type="text" name="posttreatmentname" />
              </label></td>
            </tr>
			<tr>
             <td width="10%">Date</td>
            <td width="32%"><label>
               <input type="text" name="date1" value="<?php echo date("d-m-Y"); ?>" />
            </label></td>
			</tr>
			<tr>
             <td width="10%">Image</td>
            <td width="32%"><label>
               <input type="file" name="file1" />
            </label></td>
			</tr>
			<tr>
            <td>&nbsp;&nbsp;</td>
			<td><a href="patient_xray_photos_old?patientid=<?php echo $patientid;?>" style="text-decoration:none;color:#FFFFFF"><input type="button" name="" value="Cancel"  style="width:60px;height:30px;font-weight:bold;" /></a>&nbsp;&nbsp;&nbsp;<input type="submit" name="submit" value="Save" style="width:60px;height:30px;font-weight:bold;" /><a href="treatment_plan_old?patientid=<?php echo $patientid;?>" style="text-decoration:none;color:#FFFFFF"></a></td>
          </tr>
		  <tr><td></td>
		 <td> <img src="images/icon/back.png" title="Back" height="30" width="30"/> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;  <img src="images/icon/next.png" height="30" width="30"/></td>
		 </tr>
        </table> 
		</form>
        
    <div class="inner_titlesmall" >Pre Treatment Details</div>
     <table width="9%" border='0'>
      <tr>
      <?php
	  date_default_timezone_set("Asia/Calcutta");
	  $qu = mysqli_query($dbcnx,"select date,id,pretreatmentname,pre_photo,clinicname from prepost_upload where pat_name = '$patient' and clinicname='$clinicname' ");
	  
	  
	  while($fet = mysqli_fetch_array($qu, MYSQLI_ASSOC))
	  {
	      $id=$fet['id'];
		  $img = $fet['pre_photo'];
		   $date_1 = date('d-m-Y',strtotime($fet['date']));
		  $pretreatmentname=$fet['pretreatmentname'];
		  if(!empty($fet['pre_photo']))
	  {
	  ?>
     
      <td align="center" width="89"><font color='#993399'><?php echo $pretreatmentname."</br>". $date_1; ?></font><a class="example2" href="images/uploaded/prepost/<?php echo $img; ?>"><img height='92' width="92" src='images/uploaded/prepost/<?php echo $img; ?>' /></a>
			 <label>
             <a href="patient_prepost_old?action=delete&patientid=<?php echo $patientid;?>&id=<?php echo $id;?>" onclick="if(confirm('Do You Want To Delete This Record?')){ return true;} else{ return false;}">  <input type="submit"  name="delete2" value="Delete"  style="width:100px;height:50px;font-weight:bold;"/></a>
             
            </label></td>
     <?php } }?> </tr>
      
      </table>
      
    <div class="inner_titlesmall" >Post Treatment Details</div>
    <table width="9%" border='0'>
      <tr>
      <?php
	  $que = mysqli_query($dbcnx,"select date,id,posttreatmentname,post_photo,clinicname from prepost_upload where pat_name = '$patient' and clinicname='$clinicname'");
	  
	 
	  while($fetc = mysqli_fetch_array($que, MYSQLI_ASSOC))
	  {   
	  $id=$fetc['id'];
	  $date_2 = date('d-m-Y',strtotime($fetc['date']));
		  $img1 = $fetc['post_photo'];
		  
		  $posttreatmentname=$fetc['posttreatmentname'];
		   if(!empty($fetc['post_photo']))
	  {
	  ?>
      
      <td align="center" width="72"><font color='#993399'><?php echo $posttreatmentname."</br>". $date_2; ?></font><a class="example2" href="images/uploaded/prepost/<?php echo $img1; ?>"><img height='92' width="92" src='images/uploaded/prepost/<?php echo $img1; ?>' /></a>
			
     
      <label>
             <a href="patient_prepost_old?action=delete&patientid=<?php echo $patientid;?>&id=<?php echo $id;?>" onclick="if(confirm('Do You Want To Delete This Record?')){ return true;} else{ return false;}">  <input type="submit"  name="delete" value="Delete"  style="width:100px;height:50px;font-weight:bold;"/></a>
             
            </label>
			</td>
        <?php } }?>
      
</tr>   
      </table>
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
<?php include("footer.php");?>

