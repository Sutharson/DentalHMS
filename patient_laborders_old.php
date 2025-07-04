<?php
session_start();

//include 'config.php';



// if(empty($_SESSION['username']))
// echo"<script>window.location.href='index'</script>";
// if(empty($_SESSION['clinicname']))
// echo"<script>window.location.href='index'</script>";
// $username=$_SESSION['username'];
// $clinicname=$_SESSION['clinicname'];

//echo $clinicname;
include("header.php");
include("config.php");
error_reporting(1);
$id = $_GET['patientid'];
$_SESSION['patientid']=$_GET['patientid'];
$query1 = mysqli_query($dbcnx ,"select patientid,patientname,age,gender,createddate,clinicname from patient_registeration where patientid = '$id' and clinicname='$clinicname' ");
  $fetch1 = mysqli_fetch_array($query1,MYSQLI_ASSOC);
  $result1 = $fetch1['patientname'];
  $result2=$fetch1['clinicname'];
  //echo $result2;
  if(isset($_POST['action'])=="Add")
  {
  $patientid=$_POST['patientid'];
  $list = $_POST['list'];
  $clinicname=$_POST['clinicname'];
  $listothers=$_POST['listothers'];
  $listothers1=$_POST['listothers1'];
  $listothers2=$_POST['listothers2'];
  $listothers3=$_POST['listothers3'];
$remark = $_POST['remarks'];
 $date=$_POST['date'];
  $month=$_POST['month'];
  $year=$_POST['year'];
  $date1=$_POST['date1'];
  $month1=$_POST['month1'];
  $year1=$_POST['year1'];
  $date2=$_POST['date2'];
  $month2=$_POST['month2'];
  $year2=$_POST['year2'];
$visit_date = $_POST['visit_date'];
$order_date = $_POST['order_date'];
$delivery_date = $_POST['del_date'];
$amount = $_POST['amount'];
$labname = $_POST['labname'];
$dname = $_POST['name'];
//echo $dname;
$cno = $_POST['cno'];
$enclosedwith = $_POST['enclosedwith'];
$restorationwith = $_POST['restorationwith'];

if(isset($_POST['fg']))
{
$fg = array();
foreach($_POST['fg'] as $val)
{
$fg[] = (int) $val;
}
$fg = implode(',', $fg);

//echo "Fruits Value are :- ".''.$fg;

}

$toothno = $fg;
//echo $toothno;
$shade = $_POST['shade'];
$material = $_POST['material'];
$stage = $_POST['stage'];
$remarks = $_POST['remarks'];


$sql4=mysqli_query($dbcnx ,"select patientid,clinicname,patientname,list,listothers,listothers1,listothers2,listothers3,remarks,created_date,order_date,delivery_date,amount,labname from patient_laborder where  patientid = '$id' and clinicname='$result2'and patientname='$result1'and list = '$list' and listothers='$listothers'and listothers1='$listothers1' and listothers2='$listothers2' 
and listothers3='$listothers3' and remarks ='$remarks' and created_date = '$date-$month-$year' and order_date= '$date1-$month1-$year1' and delivery_date = '$date2-$month2-$year2' and  
labname = '$labname' and doctorname = '$dname' and contactno = '$cno' and Enclosedwith='$enclosedwith' and restoration ='' and toothno = '' and shade = '$shade' and stage = '$stage' and material = '$material'  ") or die("select error".mysqli_error());


$res2=mysqli_num_rows($sql4);
if($res2>0)
{
}
else
{
$query="insert into patient_laborder set patientid = '$id',clinicname='$result2',patientname='$result1', list = '$list',listothers='$listothers',listothers1='$listothers1',listothers2='$listothers2',listothers3='$listothers3',remarks ='$remark',created_date = '$date-$month-$year', order_date= '$date1-$month1-$year1', delivery_date = '$date2-$month2-$year2', amount = '$amount' , labname = '$labname' , doctorname = '$dname' , contactno = '$cno' , Enclosedwith='$enclosedwith' , restoration ='$restorationwith' , toothno = '$toothno' , shade = '$shade' , stage = '$stage' , material = '$material'";
//echo "insert into patient_laborder set patientid = '$id',clinicname='$result2',patientname='$result1', list = '$list',listothers='$listothers',listothers1='$listothers1',listothers2='$listothers2',listothers3='$listothers3',remarks ='$remark',created_date = '$date-$month-$year', order_date= '$date1-$month1-$year1', delivery_date = '$date2-$month2-$year2', amount = '$amount' , labname = '$labname' , doctorname = '$dname' , contactno = '$cno' , Enclosedwith='$enclosedwith' , restoration ='$restorationwith' , toothno = '$toothno' , shade = '$shade' , stage = '$stage' , material = '$material'";

$exqquery=mysqli_query($dbcnx ,$query) or die("selecdt error".mysqli_error());
}
}
$sql2=mysqli_query($dbcnx ,"select labname,clinicname from labdetails where labname='$labname' and clinicname='$result2'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql2);
if($exqquery && $res>0)
{
//$emsg="<font color='#009933'>Your Lab Name Already In our Suggesstion List.Pls select</font>";
}
else if($exqquery && $res==0)
{
$ins="insert into labdetails set
labname='$labname',
createdperson='$username',
clinicname='$result2',
status='Active'
";
$exqquery2=mysqli_query($dbcnx ,$ins) or die("insert error".mysqli_error());
}
else
{
}
$sql3=mysqli_query($dbcnx ,"select type,type_name from list_type where type='$list' and type_name='$listothers $listothers1 $listothers2 $listothers3'") or die("select error".mysqli_error());
$res1=mysqli_num_rows($sql3);
if($exqquery && $res1>0)
{
//$emsg1="<font color='#009933'>Your List Type Already In our Suggesstion List.Pls select</font>";
}
else if($exqquery && $res1==0)
{
$ins1="insert into list_type set
type='$list',
type_name='$listothers $listothers1 $listothers2 $listothers3',
clinicname='$result2',
createddate=date('d-m-y')
";
$exqquery3=mysqli_query($dbcnx ,$ins1) or die("insert error".mysqli_error());
}
else
{
}
if($exqquery || $exqquery2 || $exqquery3)
{
echo "<script>window.location.href='patient_laborders_old?patientid='$id'</script>";
}

if(isset($_GET['action'])=="delete")
{
$did=$_GET['patientid'];
$did1=$_GET['order_id'];

$sql="delete from patient_laborder where patientid='$did' and order_id='$did1'";
$exqquery1=mysqli_query($dbcnx ,$sql) or die("delete error".mysqli_error());
}
if($exqquery1)
{
echo "<script>window.location.href='patient_laborders_old?patientid='$did'</script>";
}

?>
<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>
<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<script type="text/javascript">
$().ready(function() {
	$('#lab').addClass('active');
	$("#listothers").autocomplete("autoclinicinfo", {
		width: 240,
		matchContains: true,
		mustMatch:false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#listothers").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});

$().ready(function() {
	
	$("#listothers1").autocomplete("autoclinicinfo1", {
		width: 240,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#listothers1").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});


$().ready(function() {
	
	$("#listothers2").autocomplete("autoclinicinfo2", {
		width: 240,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#listothers2").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});

$().ready(function() {
	
	$("#listothers3").autocomplete("autoclinicinfo3", {
		width: 240,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#listothers3").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
$().ready(function() {
	
	$("#labname").autocomplete("autolabname", {
		width: 240,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#labname").result(function(event, data, formatted) {
		$("#course_val1").val(data[1]);
	});
});
$().ready(function() {
	
	$("#date").autocomplete("autodate", {
		width: 40,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#date").result(function(event, data, formatted) {
		$("#course_val2").val(data[1]);
	});
});
$().ready(function() {
	
	$("#month").autocomplete("automonth", {
		width: 90,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#month").result(function(event, data, formatted) {
		$("#course_val3").val(data[1]);
	});
});
$().ready(function() {
	
	$("#year").autocomplete("autoyear", {
		width: 60,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#year").result(function(event, data, formatted) {
		$("#course_val4").val(data[1]);
	});
});
$().ready(function() {
	
	$("#date1").autocomplete("autodate", {
		width: 40,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#date1").result(function(event, data, formatted) {
		$("#course_val21").val(data[1]);
	});
});
$().ready(function() {
	
	$("#month1").autocomplete("automonth", {
		width: 90,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#month1").result(function(event, data, formatted) {
		$("#course_val31").val(data[1]);
	});
});
$().ready(function() {
	
	$("#year1").autocomplete("autoyear", {
		width: 60,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#year1").result(function(event, data, formatted) {
		$("#course_val41").val(data[1]);
	});
});
$().ready(function() {
	
	$("#date2").autocomplete("autodate", {
		width: 40,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#date2").result(function(event, data, formatted) {
		$("#course_val22").val(data[1]);
	});
});
$().ready(function() {
	
	$("#month2").autocomplete("automonth", {
		width: 90,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#month2").result(function(event, data, formatted) {
		$("#course_val32").val(data[1]);
	});
});
$().ready(function() {
	
	$("#year2").autocomplete("autoyear", {
		width: 60,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#year2").result(function(event, data, formatted) {
		$("#course_val42").val(data[1]);
	});
});
</script>
<script type="text/javascript">
        function show() { document.getElementById('listothers').style.display = 'block'; }
        function hide() { document.getElementById('listothers').style.display = 'none'; }
		
		function show1() { document.getElementById('listothers1').style.display = 'block'; }
        function hide1() { document.getElementById('listothers1').style.display = 'none'; }
		
		function show2() { document.getElementById('listothers2').style.display = 'block'; }
        function hide2() { document.getElementById('listothers2').style.display = 'none'; }
		
		function show3() { document.getElementById('listothers3').style.display = 'block'; }
        function hide3() { document.getElementById('listothers3').style.display = 'none'; }
</script>
 <?php include 'menu_admin_patient_old.php';?>
<div id="centercontent">
<div class="smallmenu"><a href="pat_index" style="text-decoration:none;color:#000">Home >> </a>Patient Lab Orders<a href="pat_search" style="text-decoration:none"><img src="images/icon/1355738418_search.png" width="25" height="25" title="Old patient"/></a>&nbsp;&nbsp;&nbsp;<a href="totalpatientreport" style="text-decoration:none"><img src="images/icon/1366210170_User Info.png" width="25" height="25"  title="Patient Total Profile"/></a>&nbsp;&nbsp;&nbsp;<a href="pendingcases" style="text-decoration:none"><img src="images/icon/pending.jpg" width="25" height="25"  title="Pending Cases"/></a>&nbsp;<a href="main" style="text-decoration:none"><img src="images/homeicon.png" height="25" width="25"  title="Main Page"  /></a>&nbsp;<a  style="cursor:pointer" onClick="window.open('profile_old?patientid=<?php echo $_GET['patientid'];?>','popup','width=1200,height=650,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/useredit.jpg" height="25" width="25"  title="update patient profile information"/></a></div>
<div class="gobackbutton"><a href="newpatient" style="text-decoration:none"><img src="images/icon/1355738137_contact-new.png" height="25" width="25"  title="New Patient"/></a><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>  
 
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>

   <td align="left" valign="top" class="rightmidlarge">
   
   <div class="inner_title" ><div style="float:left; width:35%">Lab Orders</div><div  style="float:left; width:65%">
  
  <table width="100%" border="0" cellpadding="0" cellspacing="5">
           <tr>
         <td style="width:50%" align="center"><b><?php echo $fetch1['patientid'];?></b>&nbsp;&nbsp;<b><?php echo $fetch1['patientname'];?></b></td>
           <td style="width:25%" align="center"><b><?php echo $fetch1['age'];?>  <strong> / </strong> <?php echo $fetch1['gender'];?></b></td>
                        <td style="width:25%" align="center"><b><?php echo $fetch1['createddate'];?></b></td>
           </tr>
       </table>
       </div></div>
   
   
   
   <form name="cms" id="cms" action="#" method="post" onSubmit="return sayHello()">
<input type="hidden" name="action" value="Add"/> 
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
	  
			 <tr>
    <td width="18%"><strong>Visit Date</strong></td>
    <td width="82%"><input type="text" name="date"   value="" style="width:30px;font-weight:bold" placeholder="Date"
	/><input type="text" name="month"  value="" style="width:80px;font-weight:bold" placeholder="Month"/><input type="text" name="year"  value="" style="width:50px;font-weight:bold" placeholder="Year"/></td>
  </tr>
  <tr>
    <td><strong>Order Date</strong></td>
    <td><input type="text" name="date1"  value="" style="width:30px;font-weight:bold" placeholder="Date"/><input type="text" name="month1"   value="" style="width:80px;font-weight:bold" placeholder="Month"/><input type="text" name="year1"  value="" style="width:50px;font-weight:bold" placeholder="Year"/></td>
  </tr>
  <tr>
    <td><strong>Delivery Date</strong></td>
    <td><input type="text" name="date2"   value="" style="width:30px;font-weight:bold" placeholder="Date"/><input type="text" name="month2"   value="" style="width:80px;font-weight:bold" placeholder="Month"/><input type="text" name="year2"   value="" style="width:50px;font-weight:bold" placeholder="Year"/></td>
  </tr>
  <tr>
    <td><strong>Lab Name</strong></td>
    <td><select name="labname">
  <option value="">--Select--</option>
  <option value="AP DENTAL LAB">AP DENTAL LAB</option>
  <option value="ILLUSION">ILLUSION</option>
  <option value="DENT CARE">DENT CARE</option>
  <option value="JAFFER DENTAL CARE">JAFFER DENTAL CARE</option>
   <option value="CRYSTAL DENTAL LAB">CRYSTAL DENTAL LAB</option>
</select>&nbsp;&nbsp;<a style="cursor:pointer;" onclick="window.open('addlab','newlab','width=725,height=350,scrollbars=no,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280'); return false"><img src="images/1349441595_document_edit.png" height="18" width="18" /></a>
	<input type="hidden" name="course_val1" id="course_val1" />
    </td>
	<tr><td></td><td></td></tr>
	<tr><td><strong>Doctor Name</strong></td>
   
    
	<td><input type="text" name="name" value="" />
	</td>
  </tr> 
  
  <tr><td><strong>Contact No </strong></td>
	<td><input type="text" name="cno" value="" />
	</td>
  </tr>
  
  <tr>
    <td><strong>Enclosed With </strong></td>
	<td>
  <select name="enclosedwith">
  <option value="">--Select--</option>
  <option value="IMP LOWER">IMP LOWER</option>
  <option value="IMP UPPER">IMP UPPER</option>
  <option value="IMP UPPER and LOWER">IMP UPPER and LOWER</option>
  <option value="MODEL UPPER">MODEL UPPER</option>
  <option value="MODEL LOWER">MODEL LOWER</option>
  <option value="MODEL LOWER and LOWER">MODEL UPPER and LOWER </option>
  </select>
	</td>
  </tr>     
  <tr>
    <td><strong>Restoration Type </strong></td>
	<td>
    <select name="restorationwith">
  <option value="">--Select--</option>
  <option value="JOINT CROWNS">JOINT CROWNS</option>
  <option value="SEPARATE CROWN">SEPARATE CROWN</option>
  <option value="BRIDGE">BRIDGE</option>
  
  </select>
	</td>
  </tr>   
   <tr>
    <td><strong>Tooth No </strong></td>
	<td><table width="303" height="68" >
  <tr border="1">
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="11"> 11</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="12"> 12</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="13"> 13</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="14"> 14</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="15"> 15</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="16"> 16</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="17"> 17</td>
    
     <td width="37">&nbsp;<input type="checkbox" name="fq18" value="fq18"> 18</td>
    <td width="37">&nbsp;  </td>
    <td width="37">&nbsp;  </td>
    <td width="37">&nbsp;  </td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="21"> 21</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="22"> 22</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="23"> 23</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="24"> 24</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="25"> 25</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="26"> 26</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="27"> 27</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="28"> 28</td>
   
  </tr>
 <tr border="1">
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="48"> 48</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="47"> 47</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="46"> 46</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="45"> 45</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="44"> 44</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="43"> 43</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="42"> 42</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="41"> 41</td>
    <td width="37">&nbsp;  </td>
    <td width="37">&nbsp;  </td>
    <td width="37">&nbsp;  </td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="31"> 31</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="32"> 32</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="33"> 33</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="34"> 34</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="35"> 35</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="36"> 36</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="37"> 37</td>
    <td width="37">&nbsp;<input type="checkbox" name="fg[]" value="38"> 38</td>
   
  </tr>
</table>

	</td>
  </tr>
  
  <tr>
    <td><strong>Shade  </strong></td>
	<td><input type="text" name="shade" value="" />
	</td>
  </tr>  
   <tr>
    <td><strong>Nature of Work </strong></td>
	<td><input type="text" name="material" value="" />
	</td>
  </tr> 
   <tr>
    <td><strong>Stage </strong></td>
	<td><select name="stage">
  <option value="">--Select--</option>
  <option value="Metal-try-in">Metal-try-in</option>
  <option value="Bisque-try-in">Bisque-try-in</option>
  <option value="Copying-try-in">Copying-try-in</option>
  <option value="Finish">Finish</option>
  
  </select>
	</td>
  </tr> 
   
    
		<!--<tr>
		<td><strong>List</strong></td>	
		<td><input id="list" name="list" value="RPD" onclick="show(); hide1(); hide2(); hide3();" type="radio">RPD &nbsp; 
			<input id="list" name="list" value="FPD" onclick="show1(); hide(); hide2(); hide3();" type="radio">FPD&nbsp; 
			<input id="list" name="list" onclick="show2(); hide1(); hide(); hide3();" value="CD" type="radio">CD &nbsp; 
			<input id="list" name="list" onclick="show3(); hide1(); hide2(); hide();" value="Appliances" type="radio">Appliances &nbsp;&nbsp;&nbsp;<a style="cursor:pointer;" title="Click here to add finidings" onclick="window.open('patient_laborder_add','popup','width=740,height=250,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280'); return false"><img src="images/1349441595_document_edit.png" height="18" width="18" /></a></td>
		</tr>-->
		<!--<tr><td></td><td colspan="2"><?php if($emsg!=''){ echo $emsg;}?></td></tr>-->
        
		<tr><td></td><td><?php if($emsg1!=''){ echo $emsg1;}?>
		         <tr>
			<td><strong>Specification:(mandatory)</strong></td>
			<td><textarea name="remarks" id="remarks" cols="30" rows="5"></textarea> </td>
			</tr>
			   <tr>
             <td>&nbsp;&nbsp;</td>
              <td><a href="fixappointments_old?patientid=<?php  echo $_GET['patientid'];?>" style="text-decoration:none;color:#FFFFFF">&nbsp;&nbsp;&nbsp;<input type="button"  name="Cancel" value="Cancel"  style="width:60px;height:30px;font-weight:bold;"/></a>&nbsp;&nbsp;
             <a href="patient_bill_old?patientid=<?php echo $_GET['patientid'];?>" style="text-decoration:none"><input type="submit"  name="Add" value="Save" style="width:60px;height:30px;font-weight:bold;" /></a>
            </td>
          </tr>
		  <tr><td></td>
		 <td> <a href="fixappointments_old?patientid=<?php  echo $_GET['patientid'];?>" style="text-decoration:none;color:#FFFFFF"><img src="images/icon/back.png" title="Back" height="30" width="30"/></a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; <a href="patient_bill_old?patientid=<?php echo $patientid;?>" style="text-decoration:none">   <a href="patient_bill_old?patientid=<?php echo $_GET['patientid'];?>" style="text-decoration:none"><img src="images/icon/next.png" height="30" width="30"/></a></td>
		 </tr>
        </table>
     </form><center></center>
     
     <br/>
    <div align="right"> <button href="#collapse1" class="nav-toggle" style="color:#666666"><img src="images/viewdetails.png" height="18" width="18" title="View details" /></button></div>
	 <div id="collapse1">
 <p>
	  <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
	   <tr class="headtr">
	            
				  <td width="10%" class="heading1">&nbsp;Visit</td>
		         <td width="10%" class="heading1">&nbsp;Order</td>
                <td width="10%" class="heading1">&nbsp;Delivery</td>
				<td width="10%" class="heading1">&nbsp;Name</td>  
                <td width="15%" classs="heading1">&nbsp;Lab</td> 
                <td width="25%" class="heading1">&nbsp;Tooth No</td>
				<td width="10%" class="heading1" align="center">Manage</td>
                <td width="10%" class="heading1" align="center">Print</td>
	   </tr>
	 
	    <?php
		include 'config.php';
			 mysqli_query($dbcnx ,"DROP TABLE totalpatientlaborders");
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
   $query1="create table totalpatientlaborders(select order_id,created_date,order_date,patientid,list,delivery_date,amount,labname,remarks,listothers,listothers1,listothers2,listothers3,doctorname,contactno,	Enclosedwith,restoration,toothno,shade,material,stage from patient_laborder where patientid = '$id'  order by order_id desc)";

  $result=mysqli_query($dbcnx ,$query1)or die("Select error".mysqli_error());
	 $tbl_name="totalpatientlaborders";    
     $targetpage = "patient_laborders_old"; 
	 include("pagefunction.php");
  $check=mysqli_num_rows($result);
  if($check==0)
	{
	$Msg="<font color='#CC3300'>No Records Found!</font>";
	 }else{	
     while($fetch=mysqli_fetch_array($result,MYSQLI_ASSOC))
   {
	$order_id=$fetch['order_id'];
	$created_date=str_replace('01-01-70','-',$fetch['created_date']);
	 $order_date=str_replace('01-01-70','-',$fetch['order_date']);
	$patientid=$fetch['patientid'];		
			   
	$list=$fetch['list']; 
     $delivery_date=str_replace('01-01-70','-',$fetch['delivery_date']);
       $amount=$fetch['amount']; 
       $labname=$fetch['labname'];
       $remarks=$fetch['remarks'];
	   $listothers=$fetch['listothers'];
	   $listothers1=$fetch['listothers1'];
	   $listothers2=$fetch['listothers2'];
	   $listothers3=$fetch['listothers3'];
	   $doctorname=$fetch['doctorname'];
	   $toothno=$fetch['toothno'];
	                                    if($listothers!='')
										{
	                                     echo "<tr class='headinnertr'>
                                           <td class='headinnerpad'>$created_date</td>
										   <td class='headinnerpad'>$order_date</td>
										    <td class='headinnerpad'>$delivery_date</td>
											   <td class='headinnerpad'>$amount</td>
												  <td class='headinnerpad'>$labname</td>
												  <td class='headinnerpad'>$remarks($list)($listothers)</td>
												   							 	
											  <td class='headinnerpadimage'><a href=\"patient_laborders_old?action=delete&patientid=$patientid & order_id=$order_id\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>	
											     							 	
											  <td class='headinnerpadimage'><a href=\"laorderprint?order_id=$order_id&cno=$cno\" target='_blank'><img src='images/printer.png' height='18' width='18'/></a></td>	
												 	
										
								</tr>";
								}
								else if($listothers1!='')
								{
   echo "<tr class='headinnertr'>
                                            
                                         
											<td class='headinnerpad'>$created_date</td>
										   <td class='headinnerpad'>$order_date</td>
										    <td class='headinnerpad'>$delivery_date</td>
											   <td class='headinnerpad'>$amount</td>
												  <td class='headinnerpad'>$labname</td>
												  <td class='headinnerpad'>$remarks ($list),($listothers1)</td>
												   							 	
											  <td class='headinnerpadimage'><a href=\"patient_laborders_old?action=delete&patientid=$patientid & order_id=$order_id\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>	
											     							 	
											  <td class='headinnerpadimage'><a href=\"laorderprint?order_id=$order_id&cno=$cno\" target='_blank'><img src='images/printer.png' height='18' width='18'/></a></td>	
												 	
										
								</tr>";
								}
                                else if($listothers2!='')
								{
								 echo "<tr class='headinnertr'>
                                             
                                         
											<td class='headinnerpad'>$created_date</td>
										   <td class='headinnerpad'>$order_date</td>
										    <td class='headinnerpad'>$delivery_date</td>
											   <td class='headinnerpad'>$doctorname</td>
												  <td class='headinnerpad'>$labname</td>
												  <td class='headinnerpad' >$toothno ($list),($listothers2)</td>
												   							 	
											  <td class='headinnerpadimage'><a href=\"patient_laborders_old?action=delete&patientid=$patientid & order_id=$order_id\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>	
											     							 	
											  <td class='headinnerpadimage'><a href=\"laorderprint?order_id=$order_id\" target='_blank'><img src='images/printer.png' height='18' width='18'/></a></td>	
												 	
										
								</tr>";
								}
								else if($listothers3!='') 
								{
  echo "<tr class='headinnertr'>
                                            
                                           
											<td class='headinnerpad'>$created_date</td>
										   <td class='headinnerpad'>$order_date</td>
										    <td class='headinnerpad'>$delivery_date</td>
											   <td class='headinnerpad'>$doctorname</td>
												  <td class='headinnerpad'>$labname</td>
												   <td class='headinnerpad'>$remarks ($list),($listothers3)</td>
												   							 	
											  <td class='headinnerpadimage'><a href=\"patient_laborders_old?action=delete&patientid=$patientid & order_id=$order_id\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>	
											     							 	
											  <td class='headinnerpadimage'><a href=\"laorderprint?order_id=$order_id\" target='_blank'><img src='images/printer.png' height='18' width='18'/></a></td>	
												 	
										
								</tr>";
								}
								else
								{
									 echo "<tr class='headinnertr'>
                                            
                                           
											<td class='headinnerpad'>$created_date</td>
										   <td class='headinnerpad'>$order_date</td>
										    <td class='headinnerpad'>$delivery_date</td>
											  <td class='headinnerpad'>$doctorname</td>
												  <td class='headinnerpad'>$labname</td>
												  <td class='headinnerpad'>$toothno</td>
												 
												   							 	
											  <td class='headinnerpadimage'><a href=\"patient_laborders_old?action=delete&patientid=$patientid & order_id=$order_id\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>	
											     							 	
											  <td class='headinnerpadimage'><a href=\"laorderprint?order_id=$order_id\" target='_blank'><img src='images/printer.png' height='18' width='18'/></a></td>	
												 	
										
								</tr>";
								}
 }} ?>
  
</table><center> <?php if($Msg!='') echo $Msg; ?></center> 
<?php=$pagination ?> </p></div>
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>



<?php include("footer.php");?>


<script language="javascript">
function sayHello()
{
alert("Lab Order Details Are Successfully Saved-Thank You");
return true;
}
</script>

















