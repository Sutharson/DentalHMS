<?php 
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
$clinicname=$_SESSION['clinicname'];

$patientid=$_GET['patientid'];
$result2=$patientid;
include('config.php');
include('header.php');

$sql=mysqli_query($dbcnx, "select patientname,patientid,clinicname,age,gender,address,mobileno,createddate from patient_registeration where patientid='$patientid' and clinicname='$clinicname'") or die("select error".mysqli_error());
$result=mysqli_fetch_array($sql, MYSQLI_ASSOC);


isset($cOTLdata['char_data']);

$patient = isset($result['patientname']);
$result1=isset($result['clinicname']);
$clinicname=isset($_REQUEST['clinicname']);
$chief = isset($_REQUEST['chief']);
$medicine = isset($_REQUEST['history']);
$allergic = isset($_REQUEST['allergic']);
$medication = isset($_REQUEST['medication']);

$notes = isset($_REQUEST['notes']);

$sel = mysqli_query($dbcnx, "select pat_name,clinicname from patient_home where pat_name = '$patient' and clinicname='$result1'");
$count = mysqli_num_rows($sel);
$sel2 = mysqli_query($dbcnx,  "select pat_name,clinicname from patient_profile where pat_name = '$patient' and clinicname='$result1'");
$count2 = mysqli_num_rows($sel2);
if($count==0 && isset($_REQUEST['update']))
{

	
		$qu ="insert into patient_home set clinicname='$result1',complaint = '$chief', history = '$medicine', allergic = '$allergic', medication = '$medication', notes = '$notes',patientid='$result2',pat_name = '$patient'";
		$exqquery=mysqli_query($dbcnx, $qu) or die("insert error".mysqli_error());
		
	

}elseif($count==1 && isset($_REQUEST['update']))
{
	$qu="update patient_home set clinicname='$result1', complaint = '$chief', history = '$medicine', allergic = '$allergic', medication = '$medication', notes = '$notes', pat_name = '$patient', pat_name = '$patient' where patientid='$result2'";
	$exqquery1=mysqli_query($dbcnx, $qu) or die("update error".mysqli_error());
}

$sql1=mysqli_query($dbcnx, "select history,clinicname from medicalhistory where history='$medicine' and clinicname='$result1'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);

// if(($exqquery || $exqquery1) && $res>0)              //#$// Need to fix
// {
// //$emsg1="<font color='#009933'>Your History Already In our Suggesstion List.Pls select</font>";
// }
// else if(($exqquery || $exqquery1) && $res==0)
// {
// $ins="insert into medicalhistory set
//                    history='$medicine',
// 				  clinicname='$result1',
// 				  createddate=date('d-m-y'),
// 				  createdperson='$username',
// 				  status='Active'";
// $exqquery2=mysqli_query($dbcnx, $ins) or die("insert error".mysqli_error());
// }
// else
// {

// }
// $sql2=mysqli_query($dbcnx,  "select allergic,clinicname from medicalallergic where allergic='$allergic' and clinicname='$result1'") or die("select error".mysqli_error());
// $res1=mysqli_num_rows($sql2);
// if(($exqquery || $exqquery1) && $res1>0)
// {
// //$emsg2="<font color='#009933'>Your Allergic Already In our Suggesstion List.Pls select</font>";
// }
// else if(($exqquery || $exqquery1) && $res1==0)
// {			  
// $ins2="insert into 	medicalallergic set
//                    allergic='$allergic',
// 				  clinicname='$result1',
// 				  createddate=date('d-m-y'),
// 				  createdperson='$username',
// 				  status='Active'";
				  
// $exqquery3=mysqli_query($dbcnx, $ins2) or die("insert error".mysqli_error());
// }
// else
// {
// }
// $sql3=mysqli_query($dbcnx, "select medication,clinicname from medicalmedication where medication='$medication' and clinicname='$result1'") or die("select error".mysqli_error());
// $res2=mysqli_num_rows($sql3);
// if(($exqquery || $exqquery1) && $res2>0)
// {
// //$emsg3="<font color='#009933'>Your Medication Already In our Suggesstion List.Pls select</font>";
// }				  		  
// else if(($exqquery || $exqquery1) && $res2==0)
// {
// $ins3="insert into medicalmedication set
//            medication='$medication',
// 				  clinicname='$result1',
// 				  createddate=date('d-m-y'),
// 				  createdperson='$username',
// 				  status='Active'";
// $exqquery4=mysqli_query($dbcnx, $ins3) or die("insert error".mysqli_error());				  
// }
// else
// {
// }
	
?>
<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<script type="text/javascript">
$().ready(function() {
	
        $('#patienthome').addClass('active');
    
	$("#history").autocomplete("automedicalhistory.php", {
		width: 520,
		matchContains:true,
		mustMatch:false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",
		selectFirst: false
	});
	
	$("#history").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
$().ready(function() {
	
	$("#allergic").autocomplete("automedicalallergic.php", {
		width: 520,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#allergic").result(function(event, data, formatted) {
		$("#course_val1").val(data[1]);
	});
});
$().ready(function() {
	
	$("#medication").autocomplete("automedication.php", {
		width: 520,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#medication").result(function(event, data, formatted) {
		$("#course_val2").val(data[1]);
	});
});
	
</script>
	


  
 <?php 
	 include 'menu_admin_patient_old.php';
	  ?>
	  
	  <div id="centercontent" >
	  
<div class="smallmenu"><a href="pat_index" style="text-decoration:none;">Home</a>>><a href="profile_old?patientid=<?php echo $patientid;?>" style="text-decoration:none;color:#000">Patient Registeration Details >> </a>Case Sheet</div>

	<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>

<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
    
   <td align="left" valign="top" class="rightmidlarge">
  
	<form name="newpatient" action="#" method="post" onsubmit="return validate()" enctype="multipart/form-data">
<input type="hidden" name="action" value="Register"/>

<div class="inner_title" ><div style="float:left; width:35%">Case Sheet Details</div><div  style="float:left; width:65%">
  
  <table width="100%" border="0" cellpadding="0" cellspacing="5">
           <tr>
         <td style="width:50%" align="center"><b><?php echo $result['patientid'];?></b> &nbsp;&nbsp;<b><?php echo $result['patientname'];?></b></td>
           <td style="width:25%" align="center"><b><?php echo $result['age'];?>  <strong> / </strong> <?php echo $result['gender'];?></b></td>
                        <td style="width:25%" align="center"><b><?php echo $result['createddate'];?></b></td>
           </tr>
       </table>
       </div></div>
      
      
        
		
        <div style="float:left; width:300px;"><table width="17%" border="0" cellpadding="0" cellspacing="5">
  <center>
    <? if($emsg!=''){echo $emsg;}?>
  </center>
   <tr>
    <td width="41%"><strong>Chief Complaint</strong></td>
    <td colspan="2"><label>
      <input type="text" name="chief"  id="complaint" value="<?php $query = mysqli_query($dbcnx,  "select * from patient_home where patientid = '$result2' ");
	  $fetch = mysqli_fetch_array($query, MYSQLI_ASSOC); echo $fetch['complaint'] ?>"   style="width:510px;font-weight:bold;color:#9999FF" onclick="this.value=''"/>
    </label></td>
       <td>&nbsp; </td>
  </tr>
  <tr>
    <td><strong>Medical History</strong></td>
    <td colspan="2"><label>
      <input type="text"  name="history"  id="history"  value="<?php if($fetch['history']==''){ echo "Nil";} else { echo $fetch['history'];} ?>" style="width:510px;font-weight:bold;color:#9999FF" onclick="this.value=''"/>
    </label></td>
     <td> <a href="" onclick="window.open('history','popup','width=790,height=270,scrollbars=no,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280'); return false"><img src="images/1349441595_document_edit.png" alt="" width="18" height="18" /></a>
      <input type="hidden" id="course_val" class="course_val"/></td>
  </tr>
  <tr>
    <td><strong>Allergic to</strong></td>
    <td colspan="2"><label>
      <input type="text"  name="allergic"  id="allergic"  value="<?php if($fetch['allergic']==''){ echo "Nil";} else { echo $fetch['allergic'];} ?>" style="width:510px;font-weight:bold;color:#9999FF"  onclick="this.value=''"/>
    </label></td>
     <td> 
      <a href="" onclick="window.open('allergic','popup','width=790,height=270,scrollbars=no,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280'); return false"><img src="images/1349441595_document_edit.png" alt="" width="18" height="18" /></a>
      <input type="hidden" id="course_val1" class="course_val1"/></td>
  </tr>
  <tr>
    <td><strong>UnderMedication</strong></td>
    <td colspan="2"><label>
      <input type="text" name="medication"  id="medication"  value="<?php if($fetch['medication']==''){ echo "Nil";} else { echo $fetch['medication'];} ?>" style="width:510px;font-weight:bold;color:#9999FF" onclick="this.value=''"/>
    </label></td>
     <td> 
      <a href="" onclick="window.open('medication','popup','width=790,height=270,scrollbars=no,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280'); return false"><img src="images/1349441595_document_edit.png" alt="" width="18" height="18" /></a>
      <input type="hidden" id="course_val2" class="course_val2"/></td>
  </tr>
  <tr>
    <td><strong>Special Notes</strong></td>
    <td colspan="2"><label>
      <input type="text"   name="notes"  value="<?php if($fetch['notes']==''){ echo "Nil";} else { echo $fetch['notes'];} ?>" style="width:510px;font-weight:bold;color:#9999FF"  onclick="this.value=''"/>
      </textarea>
    </label></td>
  </tr>
  <tr>
    <td>&nbsp;</td>
    <td width="17%"><label>
      <input type="submit" name="update" value="Save"  style="width:100px;height:50px;font-weight:bold;"/>
    </label></td>
    <td width="42%" valign="top">&nbsp;</td>
  </tr>
</table></div><div style="margin-top:50px; margin-left:800px;"><table width="13%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="96%" align="right">Next</td>
    <td width="4%" align="right"><a href="patient_clinical_old?patientid=<?php echo $patientid;?>"><img src="images/icon/next.png" alt="" width="30" height="30" border="0" /></a></td>
  </tr>
</table></div>
	</form>
   </td>
   </tr>
  <tr>
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>

<?php include("footer.php");?>