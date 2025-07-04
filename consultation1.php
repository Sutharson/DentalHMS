<?
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
$clinicname=$_SESSION['clinicname'];
error_reporting(0);
include('config.php');
$sql=mysql_query("select code,clinicname from admin_login where clinicname='$clinicname'") or die("select error".mysql_error());
$res=mysql_fetch_array($sql);
$rescode=$res['code'];
$patientid=$_POST['patientid'];
$patientname=strtoupper($_POST['patientname']);
$firstname=strtoupper($_POST['firstname']);
$lastname=strtoupper($_POST['lastname']);
$patienttype=$_POST['radio'];
$rperson=$_POST['rperson'];
$patientcode=$_POST['patientcode'];
$clinicname=$_POST['clinicname'];
$patienttype=$_POST['radio'];
$date=$_POST['date'];
$month=$_POST['month'];
$year=$_POST['year'];
$age=$_POST['age'];
$gender=$_POST['gender'];
$address=$_POST['address'];
$mobileno=$_POST['mobileno'];
$email=$_POST['email'];
$createddate=$_POST['createddate'];
$doctorname=$_POST['doctorname'];
$_SESSION['patientid']=$patientid;
//echo $patientid;
date_default_timezone_set('Asia/Calcutta');
// To get today date
$x=date('d-m-Y');

$sql1=mysql_query("select patientid,clinicname,address from patient_registeration where  patientid='$patientid'  and clinicname='$clinicname' and  address='$address' and  mobileno='$mobileno'") or die("select error".mysql_error());
$count=mysql_num_rows($sql1);

$sql2=mysql_query("select patientid,clinicname from patient_profile where  patientid='$patientid'  and clinicname='$clinicname'") or die("select error".mysql_error());
$count2=mysql_num_rows($sql2);
if($count==0 && $_REQUEST['register'])
{
$ins="insert into patient_registeration set
                   patientid='$patientid',
				  patientname='$firstname $lastname',
				  patientcode='$rescode$patientid',
				  patienttype='$patienttype',
				  clinicname='$clinicname',
				 date='$date',
				 month='$month',
				 year='$year',
				  age='$age',
				  gender='$gender',
				   address='$address',
				   rperson='$rperson',
				  mobileno='$mobileno',
				  email='$email',
				  createddate='$createddate',doctorname='$doctorname'
				  ";
$exqquery=mysql_query($ins) or die("insert error".mysql_error());
}
else if($count==1 && $_REQUEST['register'])
{
$ins="update patient_registeration set
                   patientid='$patientid',
				  patientcode='$rescode$patientid',
				  patienttype='$patienttype',
				  clinicname='$clinicname',
				 date='$date',
				 month='$month',
				 year='$year',
				  age='$age',
				  gender='$gender',
				   address='$address',
				   rperson='$rperson',
				  mobileno='$mobileno',
				  email='$email',
				  createddate='$createddate',
				  doctorname='$doctorname'
				  where   patientname='$firstname $lastname'
				  ";
$exqquery1=mysql_query($ins) or die("insert error".mysql_error());
}
else
{
}
if($exqquery || $exqquery1)
{
/*$resurl='http://chennaidental.com/dms/patient/index';
$message=html_entity_decode("Dear ".$firstname."  ".$lastname.","."Your Login Id ".$rescode.$patientid."."."Login Url ". $resurl." . "."Thank you"." -".strtoupper($clinicname));
     //user Email//
	  $ch = curl_init();
        $user="orangeonlineinformation@gmail.com:orange123";
		 
        $receipientno="<br>".$mobileno."<br>"; 
        $senderID="TEST SMS"; 
     $msgtxt="<br>".$message."<br>"; 
       curl_setopt($ch,CURLOPT_URL,  "http://api.mVaayoo.com/mvaayooapi/MessageCompose");
       curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
       curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "user=$user&senderID=$senderID&receipientno=$mobileno&msgtxt=$message");
       $buffer = curl_exec($ch);
       if(empty ($buffer))
    { echo " buffer is empty "; }
     else
     {  } 
       curl_close($ch);
		$emsg = '<small><b> Msg Has Been Sent!</b></small>';*/
		
		
}
?>
<?
$clinicname=$_SESSION['clinicname'];
//echo $clinicname;
	  if($_REQUEST['register'] )
{
	$date = date('d-M-Y(D)');
	
	$file = $_FILES ['path'];
	$name1 = $file ['name'];
	$type = $file ['type'];
	
	$size = $file ['size'];
	$tmppath = $file ['tmp_name']; 
	
	if($type == 'image/jpeg' || $type == 'image/gif' || $type == 'image/png' || $type == 'image/bmp')
		{
		//image  uploading size upto 5 mb
	if($size<=5242880)
	{
		
	if(move_uploaded_file($tmppath,"images/uploaded/profile/".$name1))
	{
		$select = mysql_query("select pat_name,clinicname,patientid from patient_profile where pat_name = '$firstname $lastname' and clinicname='$clinicname'");
		$count1 = mysql_num_rows($select);
		if($count1==0 && $_REQUEST['register'])
		{
			$qu = mysql_query("insert into patient_profile set pat_name = '$firstname $lastname',patientid='$patientid',clinicname='$clinicname', date = '$date', name = '$name1', admin_name = '$username'");
		}
		elseif($count2==1 && $_REQUEST['register'])
		{
			$qu = mysql_query("update patient_profile set pat_name = '$firstname $lastname',patientid='$patientid',clinicname='$clinicname',date = '$date', name = '$name1', admin_name = '$username' where pat_name = '$patient'");			
		}
		else
		{
			echo "Error";
		}
		
	}
	}
	else
	{
		$emsg =  "<font color='#CC3300'>Upload a file upto 5 MB</font>";
	}
		}
		else
		{
			$emsg =  "<font color='#CC3300'>Upload a valid file formats - .JPG, .GIF, .PNG, .BMP</font>";
		}
}
	  ?>
	  
	   <? 

$clinicname=$_REQUEST['clinicname'];
$chief = $_REQUEST['chief'];
$medicine = $_REQUEST['history'];
$allergic = $_REQUEST['allergic'];
$medication = $_REQUEST['medication'];
$notes = $_REQUEST['notes'];
$firstname=strtoupper($_REQUEST['firstname']);
$lastname=strtoupper($_REQUEST['lastname']);
$sel = mysql_query("select pat_name,clinicname,patientid from patient_home where pat_name = '$pat_name' and clinicname='$clinicname'");
$count = mysql_num_rows($sel);
$sel2 = mysql_query("select pat_name,clinicname,patientid from patient_profile where pat_name = '$pat_name' and clinicname='$clinicname'");
$count2 = mysql_num_rows($sel2);
if($count==0 && $_REQUEST['register'])
{

		$qu ="insert into patient_home set clinicname='$clinicname',complaint = '$chief', history = '$medicine', allergic = '$allergic', medication = '$medication', notes = '$notes', patientid='$patientid', pat_name = '$firstname $lastname'";
		$exqquery=mysql_query($qu) or die("insert error".mysql_error());
		
	

}elseif($count==1 && $_REQUEST['register'])
{
	$qu="update patient_home set clinicname='$clinicname', complaint = '$chief', history = '$medicine', allergic = '$allergic', medication = '$medication', notes = '$notes',pat_name = '$firstname $lastname' where patientid='$patientid' ";
	$exqquery1=mysql_query($qu) or die("update error".mysql_error());
}

$sql4=mysql_query("select complaint,clinicname from complaint where complaint='$chief' and clinicname='$clinicname'") or die("select error".mysql_error());
$res3=mysql_num_rows($sql4);
if(($exqquery || $exqquery1) && $res3>0)
{
}
else if(($exqquery || $exqquery1) && $res3==0)
{
$ins4="insert into complaint set

complaint='$chief',
clinicname='$clinicname',
				  createddate=date('d-m-y'),
				  createdperson='$username',
				  status='Active'";
				  
$exqquery5=mysql_query($ins4) or die("insert error".mysql_error());
}
else
{
}				  


$sql1=mysql_query("select history,clinicname from medicalhistory where history='$medicine' and clinicname='$clinicname'") or die("select error".mysql_error());
$res=mysql_num_rows($sql1);
if(($exqquery || $exqquery1) && $res>0)
{
//$emsg1="<font color='#009933'>Your History Already In our Suggesstion List.Pls select</font>";
}
else if(($exqquery || $exqquery1) && $res==0)
{
$ins="insert into medicalhistory set
                   history='$medicine',
				  clinicname='$clinicname',
				  createddate=date('d-m-y'),
				  createdperson='$username',
				  status='Active'";
$exqquery2=mysql_query($ins) or die("insert error".mysql_error());
}
else
{

}
$sql2=mysql_query("select allergic,clinicname from medicalallergic where allergic='$allergic' and clinicname='$clinicname'") or die("select error".mysql_error());
$res1=mysql_num_rows($sql2);
if(($exqquery || $exqquery1) && $res1>0)
{
//$emsg2="<font color='#009933'>Your Allergic Already In our Suggesstion List.Pls select</font>";
}
else if(($exqquery || $exqquery1) && $res1==0)
{			  
$ins2="insert into 	medicalallergic set
                   allergic='$allergic',
				  clinicname='$clinicname',
				  createddate=date('d-m-y'),
				  createdperson='$username',
				  status='Active'";
				  
$exqquery3=mysql_query($ins2) or die("insert error".mysql_error());
}
else
{
}
$sql3=mysql_query("select medication,clinicname from medicalmedication where medication='$medication' and clinicname='$clinicname'") or die("select error".mysql_error());
$res2=mysql_num_rows($sql3);
if(($exqquery || $exqquery1) && $res2>0)
{
//$emsg3="<font color='#009933'>Your Medication Already In our Suggesstion List.Pls select</font>";
}				  		  
else if(($exqquery || $exqquery1) && $res2==0)
{
$ins3="insert into medicalmedication set
           medication='$medication',
				  clinicname='$clinicname',
				  createddate=date('d-m-y'),
				  createdperson='$username',
				  status='Active'";
$exqquery4=mysql_query($ins3) or die("insert error".mysql_error());				  
}
else
{
}
?>
<?
$patientid=$_REQUEST['patientid'];
$treatmentname=$_REQUEST['treatmentname'];
$date = $_REQUEST['date'];
$firstname=strtoupper($_REQUEST['firstname']);
$lastname=strtoupper($_REQUEST['lastname']);
$im = mysql_query("select id,photo,treatmentname,date from image where pat_name = '$pat_name'");
$disp=mysql_fetch_array($im);
$cnt = mysql_num_rows($im);
if($cnt < 6)
	  {
if(@$_POST ['register'])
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
$sql1=mysql_query("select photo,patientid,admin_name,pat_name,clinicname,treatmentname,date from image where photo='$name1' and patientid='$patientid'and admin_name = '$username' and pat_name = '$firstname $lastname' and clinicname='$clinicname' and treatmentname='$treatmentname' and  date = '$date'") or die("select error".mysql_error());
$res=mysql_num_rows($sql1);
if($res>0)
{
}
else
{
$query="insert into image set photo='$name1' ,patientid='$patientid', admin_name = '$username', pat_name = '$firstname $lastname',clinicname='$clinicname',treatmentname='$treatmentname', date = '$date' ";
$exqquery1=mysql_query ($query) or die ('could not updated:'.mysql_error());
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
	<? }
if(isset($_GET['action'])=="delete")
{
$id=$_GET['id'];
$did=$_GET['patientid'];
$sql="delete from image where patientid='$did' and id='$id'";
$exqquery=mysql_query($sql) or die("delete error".mysql_error());
}


?>

