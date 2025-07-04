<?php
	session_start();

	if(empty($_SESSION['username']))
	echo"<script>window.location.href='index'</script>";

	if(empty($_SESSION['clinicname']))
	echo"<script>window.location.href='index'</script>";

	$clinicname=$_SESSION['clinicname'];

	error_reporting(1);
	include('config.php');
	include("header.php");

	$sql=mysqli_query($dbcnx,"select code,clinicname from admin_login where clinicname='$clinicname'") 	or die("select error".mysqli_error());
	//echo $count=mysqli_num_rows($sql);
	$res=mysqli_fetch_array($sql, MYSQLI_ASSOC);

	$rescode=$res['code'];

	$patientid=$_POST['patientid'];
	$patientname=strtoupper($_POST['patientname']);
	$firstname=strtoupper($_POST['firstname']);
	$lastname=strtoupper($_POST['lastname']);
	$patienttype=$_POST['radio'];
	$rperson=$_POST['rperson'];
	$patientcode=$_POST['patientcode'];
	$clinicname=$_POST['clinicname'];
	$patienttype=$_POST['patienttype'];
	$date=$_POST['date'];
	$month=$_POST['month'];
	$year=$_POST['year'];
	$age=$_POST['age'];
	$gender=$_POST['gender'];
	$address=$_POST['address'];
	$occupation=ucfirst($_POST['occupation']);
	$rpmob=$_POST['rpmob'];
	$mobileno=$_POST['mobileno'];
	$cemail=$_POST['email'];
	$status=$_POST['status'];
	$createddate=$_POST['createddate'];

	$createddate = $createddate;
	$createddate = str_replace('/', '-', $createddate);
	$createddate = date('Y-m-d', strtotime($createddate));
	$doctorname=$_POST['doctorname'];	

	$_SESSION['patientid']=$patientid;
	//echo $patientid;
	date_default_timezone_set('Asia/Calcutta');
	// To get today date
	$x=date('d-m-Y');

	$sql1=mysqli_query($dbcnx,"select patientid,clinicname,address from patient_registeration where  patientid='$patientid'  and clinicname='$clinicname' and  address='$address' and  mobileno='$mobileno'") or die("select error".mysqli_error());
	$count=mysqli_num_rows($sql1);

	$sql2=mysqli_query($dbcnx,"select patientid,clinicname from patient_profile where  patientid='$patientid'  and clinicname='$clinicname'") or die("select error".mysqli_error());
	$count2=mysqli_num_rows($sql2);

		if($count==0 && $_REQUEST['register'])
		{
			$mobileno=$_REQUEST['mobileno'];
  			$message=$_REQUEST['message'];
  			$message="Hi Mr/Mrs $firstname ,Welcome to Chennai Dental Centre your Reg.No: $patientid . For your detailed Report log On to http://patient.chennaidental.com/ and download  Chennai Dental Centre app in google play store. Further details Please Contact CDC-BRD 9543170890";
     		//user Email//
	  		$ch = curl_init();
        	$user="orangeonlineinformation@gmail.com:orange123";
		 
			$receipientno="<br>".$mobileno."<br>";
			$senderID="CDCBRD"; 
			$msgtxt="<br>".$message."<br>"; 
			curl_setopt($ch,CURLOPT_URL,  "http://api.mVaayoo.com/mvaayooapi/MessageCompose");
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_POSTFIELDS, "user=$user&senderID=$senderID&receipientno=$mobileno&msgtxt=$message");
			$buffer = curl_exec($ch);
	   
	     		if(empty ($buffer))
    			{ 
						echo " buffer is empty "; 
				}
     			else
				{

				} 

       			curl_close($ch);
	   			/*** Referred Mobileno****/
	    		if($rpmob!='')
	   			{

					$message1="Thank you for referring Mr/Mrs"." ".$rperson." "."to our Clinic.Regards,Chennai Dental Centre!";

					$ch = curl_init();

					$user="orangeonlineinformation@gmail.com:orange123";
	
					$senderID="CDCBRD";
					curl_setopt($ch,CURLOPT_URL,  "http://api.mVaayoo.com/mvaayooapi/MessageCompose");
					curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
					curl_setopt($ch, CURLOPT_POST, 1);
					curl_setopt($ch, CURLOPT_POSTFIELDS, "user=$user&senderID=$senderID&receipientno=$rpmob&msgtxt=$message1");
					$buffer1 = curl_exec($ch);
	   
						//$//
	   
					if(empty ($buffer1))
					{ 
						echo " buffer is empty ";
					}
					else
					{ 

					 } 
					curl_close($ch);
				}
	   
			$emsg = '<small><b> Msg Has Been Sent!</b></small>';  
	   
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
				occupation='$occupation',
				rpmob='$rpmob',
				mobileno='$mobileno',
				status='Active',
				email='$cemail',
				createddate='$createddate',doctorname='$doctorname' ";
				  
				$exqquery=mysqli_query($dbcnx, $ins) or die("insert error".mysqli_error());

				if($rep=='1970-01-01'){}else{echo date('d-m-Y',strtotime($rep));}

				//echo "current date" , $rep ; "<br>";

				echo $date = date('Y-m-d');"<br>";

				$cons = mysqli_query($dbcnx, "SELECT distinct patientid FROM patient_registeration where createddate = '$date' order by patientid desc LIMIT 1");
				$pcons = mysqli_fetch_assoc($cons); 
				echo $pcons ['patientid']; 	
				$lastPatientId = $pcons ['patientid']; 
				
				if($lastPatientId){
					echo '<script type="text/javascript">';
					echo 'alert("New patient saved successfully")';
					echo '</script>';
					
					echo"<script>window.location.href='patient_clinical_old?patientid=$lastPatientId'</script>";
				}
				else{
					echo '<script type="text/javascript">';
					echo 'alert("New patient not saved")';
					echo '</script>';					
				}

				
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
				occupation='$occupation',
				rpmob='$rpmob',
				mobileno='$mobileno',
				email='$cemail',
				status='Active',
				createddate='$createddate',
				doctorname='$doctorname'
				where   patientname='$firstname $lastname'
				";
			$exqquery1=mysqli_query($dbcnx, $ins) or die("insert error".mysqli_error());
		}
		else
		{
		}

		if($exqquery || $exqquery1)
		{
			$occsql=mysqli_query($dbcnx, "select occupation from occupationlist where occupation='$occupation'") or die("select error".mysqli_error());
			$occsqlno=mysqli_num_rows($occsql);
			if($occsqlno>0)
			{
			}
			else if($occupation!='')
			{
				$insocsql="insert into occupationlist set occupation='$occupation'";
				$exqocquery=mysqli_query($dbcnx, $insocsql) or die("insert error".mysqli_error());
			}
			else{}
		}

		// if($exqquery || $exqquery1 || $exqocquery)
		// {
		// 	echo"<script>window.location.href='patient_clinical?id=$patientid'</script>";
		// }
?>

<?php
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
					$select = mysqli_query($dbcnx, "select pat_name,clinicname,patientid from patient_profile where pat_name = '$firstname $lastname' and clinicname='$clinicname'");
					$count1 = mysqli_num_rows($select);

					if($count1==0 && $_REQUEST['register'])
					{
						$qu = mysqli_query($dbcnx, "insert into patient_profile set pat_name = '$firstname $lastname',patientid='$patientid',clinicname='$clinicname', date = '$date', name = '$name1', admin_name = '$username'");
					}
					elseif($count2==1 && $_REQUEST['register'])
					{
						$qu = mysqli_query($dbcnx, "update patient_profile set pat_name = '$firstname $lastname',patientid='$patientid',clinicname='$clinicname',date = '$date', name = '$name1', admin_name = '$username' where pat_name = '$firstname $lastname'");			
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
	  
<?php
	$clinicname=$_REQUEST['clinicname'];
	$chief = $_REQUEST['chief'];
	$history = $_REQUEST['history'];
	$historydate=$_REQUEST['historydate'];
	$allergic = $_REQUEST['allergic'];
	$medication = $_REQUEST['medication'];
	$notes = $_REQUEST['notes'];
	$firstname=strtoupper($_REQUEST['firstname']);
	$lastname=strtoupper($_REQUEST['lastname']);
	$sel = mysqli_query($dbcnx, "select pat_name,clinicname,patientid from patient_home where pat_name = '$firstname $lastname' and clinicname='$clinicname'");
	$count = mysqli_num_rows($sel);
	$sel2 = mysqli_query($dbcnx, "select pat_name,clinicname,patientid from patient_profile where pat_name = '$firstname $lastname' and clinicname='$clinicname'");
	$count2 = mysqli_num_rows($sel2);
	$his=date('Y-m-d');

	if($_REQUEST['register'] && $count=='0')
	{
		$qu ="insert into patient_home set clinicname='$clinicname',complaint = '$chief', history = '$history',historydate='$his', allergic = '$allergic', medication = '$medication', notes = '$notes', patientid='$patientid', pat_name = '$firstname $lastname'";
		$exqquery=mysqli_query($dbcnx, $qu) or die("insert error".mysqli_error());
	}
	elseif($_REQUEST['register'] && $count>0)
	{
		$qu="update patient_home set clinicname='$clinicname', complaint = '$chief', history = '$history',historydate='$his', allergic = '$allergic', medication = '$medication', notes = '$notes',pat_name = '$firstname $lastname' where patientid='$patientid' ";
		$exqquery1=mysqli_query($dbcnx, $qu) or die("update error".mysqli_error());
	}

	$sql4=mysqli_query($dbcnx, "select complaint,clinicname from complaint where complaint='$chief' and clinicname='$clinicname'") or die("select error".mysqli_error());
	$res3=mysqli_num_rows($sql4);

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
				  
		$exqquery5=mysqli_query($dbcnx, $ins4) or die("insert error".mysqli_error());
	}
	else
	{
	}	
	$sql1=mysqli_query($dbcnx, "select history,clinicname from medicalhistory where history='$history' and clinicname='$clinicname'") or die("select error".mysqli_error());
	$res=mysqli_num_rows($sql1);

	if(($exqquery || $exqquery1) && $res>0)
	{
	//$emsg1="<font color='#009933'>Your History Already In our Suggesstion List.Pls select</font>";
	}
	else if(($exqquery || $exqquery1) && $res==0)
	{
		$ins="insert into medicalhistory set
			history='$history',
			clinicname='$clinicname',
			createddate=date('d-m-y'),
			createdperson='$username',
			status='Active'";

			$exqquery2=mysqli_query($dbcnx, $ins) or die("insert error".mysqli_error());
	}
	else
	{

	}

	$sql2=mysqli_query($dbcnx, "select allergic,clinicname from medicalallergic where allergic='$allergic' and clinicname='$clinicname'") or die("select error".mysqli_error());
	$res1=mysqli_num_rows($sql2);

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
				  
		$exqquery3=mysqli_query($dbcnx, $ins2) or die("insert error".mysqli_error());
	}
	else
	{
	}

	$sql3=mysqli_query($dbcnx, "select medication,clinicname from medicalmedication where medication='$medication' and clinicname='$clinicname'") or die("select error".mysqli_error());
	$res2=mysqli_num_rows($sql3);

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
		$exqquery4=mysqli_query($dbcnx, $ins3) or die("insert error".mysqli_error());				  
	}
	else
	{
	}
?>

<?php
	$patientid=$_REQUEST['patientid'];
	$treatmentname=$_REQUEST['treatmentname'];
	$date = $_REQUEST['date'];
	$firstname=strtoupper($_REQUEST['firstname']);
	$lastname=strtoupper($_REQUEST['lastname']);
	$im = mysqli_query($dbcnx, "select id,photo,treatmentname,date from image where pat_name = '$firstname $lastname'");
	$disp=mysqli_fetch_array($im, MYSQLI_ASSOC);
	$cnt = mysqli_num_rows($im);


	if($cnt < 100)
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
						$sql1=mysqli_query($dbcnx, "select photo,patientid,admin_name,pat_name,clinicname,treatmentname,date from image where photo='$name1' and patientid='$patientid'and admin_name = '$username' and pat_name = '$firstname $lastname' and clinicname='$clinicname' and treatmentname='$treatmentname' and  date = '$date'") or die("select error".mysqli_error());
						$res=mysqli_num_rows($sql1);
					if($res>0)
					{
					}
					else
					{
						$query="insert into image set photo='$name1' ,patientid='$patientid', admin_name = '$username', pat_name = '$firstname $lastname',clinicname='$clinicname',treatmentname='$treatmentname', date = '$date' ";
						$exqquery1=mysqli_query ($dbcnx, $query) or die ('could not updated:'.mysqli_error());
					}

				}
			}
		}
 	}
	else
	{ 
		?>
		<script>
			alert("Alert Notification: UPLOAD LIMIT EXCEEDS Delete old one photo to Insert a new one");
		</script>

		<?php 

	}
	if(isset($_GET['action'])=="delete")
	{
		$id=$_GET['id'];
		$did=$_GET['patientid'];
		$sql="delete from image where patientid='$did' and id='$id'";
		$exqquery=mysqli_query($dbcnx, $sql) or die("delete error".mysqli_error());
	}

?>


<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<script type="text/javascript">

	$().ready(function() {
		$('#Patient').addClass('active');
	});
	$().ready(function() {	
		$("#doctorname").autocomplete("autodoctor", {
			width: 240,
			matchContains: true,
			mustMatch: false,
			//minChars: 0,
			//multiple: true,
			//highlight: false,
			//multipleSeparator: ",",
			selectFirst: false
		});
	
		$("#doctorname").result(function(event, data, formatted) {
			$("#course_val5").val(data[1]);
		});
	
		$("#occupation").autocomplete("autooccupation", {
			width: 240,
			matchContains: true,
			mustMatch: false,
			//minChars: 0,
			//multiple: true,
			//highlight: false,
			//multipleSeparator: ",",
			selectFirst: false
		});
	
		$("#occupation").result(function(event, data, formatted) {
			$("#course_val50").val(data[1]);
		});	
	});

</script>

<script type="text/javascript">
	$().ready(function() {	        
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

$().ready(function() {	
	$("#complaint").autocomplete("autocomplaint.php", {
		width: 520,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#complaint").result(function(event, data, formatted) {
		$("#course_val3").val(data[1]);
	});
});
</script>

<script type="text/javascript">
	
	$(document).ready(function() {
	
		/* see if anything is previously checked and reflect that in the view*/
		$(".checklist input:checked").parent().addClass("selected");
		
		/* handle the user selections */
		$(".checklist .checkbox-select").click(
			function(event) {
				event.preventDefault();
				$(this).parent().addClass("selected");
				$(this).parent().find(":checkbox").attr("checked","checked");
			}
		);
		$(".checklist .checkbox-deselect").click(
			function(event) {
				event.preventDefault();
				$(this).parent().removeClass("selected");
				$(this).parent().find(":checkbox").removeAttr("checked");
			}
		);
	});	
</script>

<script type="text/javascript">
	
	$(document).ready(function() {
	
	/* see if anything is previously checked and reflect that in the view*/
		$(".checklist1 input:checked").parent().addClass("selected");
		
		/* handle the user selections */
		$(".checklist1 .checkbox-select").click(
			function(event) {
				event.preventDefault();
				$(this).parent().addClass("selected");
				$(this).parent().find(":checkbox").attr("checked","checked");
			}
		);
	
		$(".checklist1 .checkbox-deselect").click(
			function(event) {
				event.preventDefault();
				$(this).parent().removeClass("selected");
				$(this).parent().find(":checkbox").removeAttr("checked");
			}
		);	
	});
	
</script>

<script type="text/javascript">
	function show() { document.getElementById('adult').style.display = 'block'; }
	function hide() { document.getElementById('adult').style.display = 'none'; }
	function show1() { document.getElementById('child').style.display = 'block'; }
	function hide1() { document.getElementById('child').style.display = 'none'; }
	function show2() { document.getElementById('text').style.display = 'block'; }
	function hide2() { document.getElementById('text').style.display = 'none'; }
	function submitform()
	{
		document.cart.submit();
	}
</script>

<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="pat_index" style="text-decoration:none;color:#000">Home</a>>> Newpatient</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
   <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a>
</div>
<div align="left"><a href="pat_search" style="text-decoration:none"><img src="images/icon/1355738418_search.png" width="25" height="25" title="Old patient"/></a>&nbsp;&nbsp;&nbsp;<a href="totalpatientreport" style="text-decoration:none"><img src="images/icon/1366210170_User Info.png" width="25" height="25"  title="Patient Total Profile"/></a>&nbsp;&nbsp;&nbsp;&nbsp;<a href="main" style="text-decoration:none"><img src="images/homeicon.png" height="25" width="25"  title="Main Page"  /></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
   <tr>
      <td width="73%" class="righttoplarge">&nbsp;</td>
   </tr>
   <tr>
      <td align="left" valign="top" class="rightmidlarge">
         <form name="dms" id="dms" action="" method="post" onSubmit="javascript:return validate();" enctype="multipart/form-data">
            <input type="hidden" name="action" value="update"/>
            <div class="inner_title" >Newpatient</div>
            <table width="100%" border="0">
               <tr>
                  <td>
                     <table width="100%" border="0" cellpadding="0" cellspacing="5" align="left">
                        <tr>
                           <td><strong>Name</strong><font color="#FF0000">*</font></td>
                           <td>
                              <input type="text" name="patientid" value="<?php $clinicname=$_SESSION['clinicname']; $sql=mysqli_query($dbcnx, "select max(patientid)+1  as patientid from patient_registeration where clinicname='$clinicname'") or die("select error".mysqli_error());
                                 $res=mysqli_fetch_array($sql, MYSQLI_ASSOC);
                                 $res1=$res['patientid']; 
                                 if($res1!='')
                                 {
                                 echo $res1;
                                 }
                                 else
                                 {
                                 echo "70001";
                                 }
                                  ?>" readonly="" placeholder="patientid" style="width:50px;font-weight:bold;color:#9999FF" /><input type="text" name="firstname" maxlength="50" placeholder="First Name" style="width:100px;font-weight:bold;color:#9999FF"/><input type="text" name="lastname" maxlength="50" placeholder="Last Name" style="width:100px;font-weight:bold;color:#9999FF"/>&nbsp;&nbsp;&nbsp;&nbsp;<strong>Type</strong>
                              <select name="patienttype" style="font-weight:bold;">
                                 <option value="">Patient Type</option>
                                 <option value="V VIP">V VIP</option>
                                 <option value="VIP">VIP</option>
                                 <option value="FREE">FREE</option>
                                 <option value="Known Patient">Known Patient</option>
								 <option value="Religare">Religare</option>
                              </select>
                           </td>
                        </tr>
                        <tr>
                           <td>&nbsp;&nbsp;
                           </td>
                        </tr>
                        <input type="hidden" name="clinicname" maxlength="50" placeholder="Clinic Name" value="<?php echo $clinicname;?>" readonly=""/>
                        <tr>
                           <td>
                              <strong>Registeration Date</strong>
                           </td>
                           <td>
                              <input  type="text" name="createddate"   style="width:70px;font-weight:bold;color:#9999FF"  value="<?php echo $x=date('d-m-Y');?>" readonly />&nbsp;&nbsp; <strong>Date Of Birth</strong>
                              <input type="text" name="date"  value="04"  style="width:25px;font-weight:bold;color:#9999FF"  onclick="this.value=''"/><input type="text" name="month"   value="06" style="width:35px;font-weight:bold;color:#9999FF" onclick="this.value=''" /><input type="text" name="year" id="year"  value="1985" style="width:35px;font-weight:bold;color:#9999FF"  onclick="this.value=''" onkeyup="calculate()" />
                              <!-- <input type="text" onkeyup="this.value = this.value.replace(/[^a-z]/, '')" />-->
                              <input type="hidden" name="curdate"  id="curdate" value="<?php echo date('Y');?>" />&nbsp;&nbsp;<strong>Age</strong>
                              <input type="text" name="age" maxlength="3" id="age"  placeholder="Age" value=""  style="width:20px;font-weight:bold;color:#9999FF"  />&nbsp;&nbsp; <strong>Gender</strong> Male<input type="radio" name="gender" id="male" value="male" />Female<input type="radio" name="gender" id="female" value="female"/>
                           </td>
                        </tr>
                        <tr>
                           <td></td>
                        </tr>
                        <tr>
                           <td><strong>Occupation</strong></td>
                           <td><input type="text" name="occupation" id="occupation" value="" placeholder="occupation"  style="font-weight:bold;color:#9999FF;"/>&nbsp;&nbsp;<strong>Email Id&nbsp;&nbsp;</strong><input type="text" name="email" value="" placeholder="Email Id" style="font-weight:bold;color:#9999FF;"/></td>
                        </tr>
                        <tr>
                           <td></td>
                        </tr>
                        <tr>
                           <td><strong>Mobileno</strong><font color="#FF0000">*</font></td>
                           <td>
                              <input type="text" name="mobileno" value="" placeholder="Mobileno" maxlength="10" style="font-weight:bold;color:#9999FF;"/>&nbsp;&nbsp;<strong>Dr.Name</strong><font color="#FF0000">*</font>
                              <select name="doctorname" style="font-weight:bold;">
                                 <option value="">Doctor Name</option>
                                 <?php $dsql = mysqli_query($dbcnx, "select DISTINCT doctorname from doctorinfo where clinicname='$clinicname' and status='Active'")or die("select error".mysqli_error());
                                    while($drow=mysqli_fetch_array($dsql, MYSQLI_ASSOC))
                                    {
                                    echo"<option value='{$drow['doctorname']}'>{$drow['doctorname']}</option>";
                                    }?>
                              </select>
                           </td>
                        </tr>
                        <tr>
                           <td></td>
                        </tr>
                        <tr>
                           <td><strong>Referred By</strong><font color="#FF0000">*</font></td>
                           <td><input type="text" name="rperson"  value=""  style="font-weight:bold;color:#9999FF;" />&nbsp;&nbsp;<strong>Ref Mob&nbsp;&nbsp;</strong><input type="text" name="rpmob" value="" placeholder="Referred Person Mobileno" style="font-weight:bold;color:#9999FF;"/></td>
                        </tr>
                        <tr>
                           <td><strong>Address</strong></td>
                           <td><label>
                              <textarea name="address"  rows="3" cols="20" maxlegth="150" placeholder="Address" style="font-weight:bold;color:#9999FF;"></textarea>
                              </label>
                           </td>
                        </tr>
                     </table>
                  </td>
                  <td width="20%" valign="top">
                     <img src="images/uploaded/profile/765-default-avatar.png" alt="" width="75" height="75"/>
                     <input type="file" name="path"  />
                  </td>
               </tr>
            </table>
            <table width="17%" border="0" cellpadding="0" cellspacing="5">
               <center>
               </center>
               <tr>
                  <td width="41%"><strong>Chief Complaint</strong></td>
                  <td colspan="2"><label>
                     <input type="text" name="chief"  id="chief"  value="<?php $query = mysqli_query($dbcnx, "select * from patient_home where patientid = '$result2' ");
                        $fetch = mysqli_fetch_array($query, MYSQLI_ASSOC); echo $fetch['complaint'] ?>"   style="width:510px;font-weight:bold;color:#9999FF"/>
                     </label>
                  </td>
               </tr>
               <tr>
                  <td><strong>Medical History</strong></td>
                  <td colspan="2"><label>
                     <input type="text"  name="history"  id="history"  value="<?php if($fetch['history']==''){ echo "Nil";} else { echo $fetch['history'];} ?>"  onclick="this.value=''" style="width:510px;font-weight:bold;color:#9999FF" />
                     </label>
                  </td>
               </tr>
               <tr>
                  <td><strong>Allergic to</strong></td>
                  <td colspan="2"><label>
                     <input type="text"  name="allergic"  id="allergic"  value="<?php if($fetch['allergic']==''){ echo "Nil";} else { echo $fetch['allergic'];} ?>" style="width:510px;font-weight:bold;color:#9999FF"  onclick="this.value=''"/>
                     </label>
                  </td>
               </tr>
               <tr>
                  <td><strong>UnderMedication</strong></td>
                  <td colspan="2"><label>
                     <input type="text" name="medication"  id="medication"  value="<?php if($fetch['medication']==''){ echo "Nil";} else { echo $fetch['medication'];} ?>" style="width:510px;font-weight:bold;color:#9999FF" onclick="this.value=''"/>
                     </label>
                  </td>
               </tr>
               <tr>
                  <td><strong>Special Notes</strong></td>
                  <td colspan="2"><label>
                     <input type="text"   name="notes"  value="<?php if($fetch['notes']==''){ echo "Nil";} else { echo $fetch['notes'];} ?>" style="width:510px;font-weight:bold;color:#9999FF" onclick="this.value=''" />
                     </textarea>
                     </label>
                  </td>
               </tr>
            </table>
            <div align="center">
               <h5>&nbsp;</h5>
            </div>
            <table width="100%" border="0" cellpadding="0" cellspacing="0" >
               <tr>
                  <td width="22%" height="2"></td>
               </tr>
               <?php $clinicname=$_SESSION['clinicname']; $sql=mysqli_query($dbcnx, "select max(patientid) as patientid from patient_registeration where clinicname='$clinicname'") or die("select error".mysqli_error());
                  $res=mysqli_fetch_array($sql, MYSQLI_ASSOC); $patientid=$res['patientid'];?>
               <tr>
                  <td>&nbsp;&nbsp;&nbsp;</td>
                  <td width="78%"><a href="pat_index" style="text-decoration:none">
                     <input type="button" name="" value="Cancel"  style="width:140px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a>&nbsp;&nbsp;&nbsp;<a href="patient_clinical?patientid=<?php  echo $_SESSION['patientid'];?>"><input type="submit" name="register" value="Save"  style="width:140px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a>
                  </td>
               </tr>
            </table>
         </form>
      </td>
   </tr>
   <tr>
      <td class="rightbotlarge">&nbsp;</td>
   </tr>
</table>
</div>

<?php include('footer.php');?>

<script type="text/javascript">
   function calculate()
   {
     var a=parseInt(document.getElementById("year").value);
     var b=parseInt(document.getElementById("curdate").value);
        
     document.getElementById("age").value=b-a;
   }
   
   
   function validate()
   {
		if(document.dms.firstname.value=='')
		{
				alert("Pls Enter Firstname");
				document.dms.firstname.focus();
				return false;
		}
		if(document.dms.lastname.value=='')
		{
				alert("Pls Enter Lastname");
				document.dms.lastname.focus();
				return false;
		}
		if(document.dms.createddate.value=='')
		{
				alert("Pls Enter Registerationdate");
				document.dms.createddate.focus();
				return false;
		}
		if(document.dms.mobileno.value=='')
		{
				alert("Pls Enter Mobileno");
				document.dms.mobileno.focus();
				return false;
		}
		if(document.dms.doctorname.value=='')
		{
				alert("Pls Enter doctorname");
				document.dms.doctorname.focus();
				return false;
		}   
		if(document.dms.chief.value=='')
		{
			alert("Pls Enter Chief Complaint");
			document.dms.chief.focus();
			return false;
		}
		if(document.dms.rperson.value=='')
		{
			alert("Pls Enter Referencename");
			document.dms.rperson.focus();
			return false;
		}
   		return true;
   }
</script>