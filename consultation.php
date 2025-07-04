<?php session_start();
error_reporting(1);
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
$clinicname=$_SESSION['clinicname'];
 include('header.php'); include('consultation1.php');?>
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
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Main</a>>>Consultation</div><div align="left"><a href="pat_search" style="text-decoration:none"><img src="images/icon/1355738418_search.png" width="25" height="25" title="Old patient"/></a>&nbsp;&nbsp;&nbsp;<a href="totalpatientreport" style="text-decoration:none"><img src="images/icon/1366210170_User Info.png" width="25" height="25"  title="Patient Total Profile"/></a>&nbsp;&nbsp;&nbsp;</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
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
    <td><table width="100%" border="0" cellpadding="0" cellspacing="5" align="left">
	    
       
		 <?php  $clinicname=$_SESSION['clinicname'];  if($clinicname=='cdc-ecr'){?> <tr>
            <td><strong>Name</strong><font color="#FF0000">*</font></td>
            <td>
              <input type="text" name="patientid" value="<?php $clinicname=$_SESSION['clinicname'];  $sql=mysqli_query($dbcnx, "select max(patientid)+1  as patientid from patient_registeration where clinicname='$clinicname'") or die("select error".mysqli_error());
			 $res=mysqli_fetch_array($sql, MYSQLI_ASSOC); 
			 $res1=$res['patientid']; 
			 if($res1!='')
			 {
			 echo $res1;
			 }
			 else
			 {
			 echo "10001";
			 }
			 ?>" readonly="" placeholder="patientid" style="width:50px;font-weight:bold;color:#9999FF" /><input type="text" name="firstname" maxlength="50" placeholder="First Name" style="width:100px;font-weight:bold;color:#9999FF"/><input type="text" name="lastname" maxlength="50" placeholder="Last Name" style="width:100px;font-weight:bold;color:#9999FF"/>&nbsp;&nbsp;&nbsp;&nbsp;<strong>Type</strong>
            V VIP<input type="radio" name="radio" value="V VIP" />&nbsp;&nbsp;VIP<input type="radio" name="radio" value="VIP" /></td> 
          </tr><?php } else if($clinicname=='cdc-omr'){?>
		  <tr>
            <td><strong>Name</strong><font color="#FF0000">*</font></td>
            <td>
              <input type="text" name="patientid" value="<?php  $clinicname=$_SESSION['clinicname'];  $sql=mysqli_query($dbcnx, "select max(patientid)+1  as patientid from patient_registeration where clinicname='$clinicname'") or die("select error".mysqli_error());
			 $res=mysqli_fetch_array($sql, MYSQLI_ASSOC); 
			 $res1=$res['patientid']; 
			 if($res1!='')
			 {
			 echo $res1;
			 }
			 else
			 {
			 echo "20001";
			 }
			 ?>" readonly="" placeholder="patientid" style="width:50px;font-weight:bold;color:#9999FF" /><input type="text" name="firstname" maxlength="50" placeholder="First Name" style="width:100px;font-weight:bold;color:#9999FF"/><input type="text" name="lastname" maxlength="50" placeholder="Last Name" style="width:100px;font-weight:bold;color:#9999FF"/>&nbsp;&nbsp;&nbsp;&nbsp;<strong>Type</strong>
            V VIP<input type="radio" name="radio" value="V VIP" />&nbsp;&nbsp;VIP<input type="radio" name="radio" value="VIP" /></td> 
          </tr> <?php }else if($clinicname=='cdc-tri'){?>
		 <tr>
            <td><strong>Name</strong><font color="#FF0000">*</font></td>
            <td>
              <input type="text" name="patientid" value="<?php $clinicname=$_SESSION['clinicname'];  $sql=mysqli_query($dbcnx, "select max(patientid)+1  as patientid from patient_registeration where clinicname='$clinicname'") or die("select error".mysqli_error());
			 $res=mysqli_fetch_array($sql, MYSQLI_ASSOC); 
			 $res1=$res['patientid']; 
			 if($res1!='')
			 {
			 echo $res1;
			 }
			 else
			 {
			 echo "30001";
			 }
			 ?>" readonly="" placeholder="patientid" style="width:50px;font-weight:bold;color:#9999FF" /><input type="text" name="firstname" maxlength="50" placeholder="First Name" style="width:100px;font-weight:bold;color:#9999FF"/><input type="text" name="lastname" maxlength="50" placeholder="Last Name" style="width:100px;font-weight:bold;color:#9999FF"/>&nbsp;&nbsp;&nbsp;&nbsp;<strong>Type</strong>
            V VIP<input type="radio" name="radio" value="V VIP" />&nbsp;&nbsp;VIP<input type="radio" name="radio" value="VIP" /></td> 
          </tr><?php } else if($clinicname=='cdc-ady'){?>
		 <tr>
            <td><strong>Name</strong><font color="#FF0000">*</font></td>
            <td>
              <input type="text" name="patientid" value="<?php  $clinicname=$_SESSION['clinicname'];  $sql=mysqli_query($dbcnx, "select max(patientid)+1  as patientid from patient_registeration where clinicname='$clinicname'") or die("select error".mysqli_error());
			 $res=mysqli_fetch_array($sql, MYSQLI_ASSOC); 
			 $res1=$res['patientid']; 
			 if($res1!='')
			 {
			 echo $res1;
			 }
			 else
			 {
			 echo "40001";
			 }
			 ?>" readonly="" placeholder="patientid" style="width:50px;font-weight:bold;color:#9999FF" /><input type="text" name="firstname" maxlength="50" placeholder="First Name" style="width:100px;font-weight:bold;color:#9999FF"/><input type="text" name="lastname" maxlength="50" placeholder="Last Name" style="width:100px;font-weight:bold;color:#9999FF"/>&nbsp;&nbsp;&nbsp;&nbsp;<strong>Type</strong>
            V VIP<input type="radio" name="radio" value="V VIP" />&nbsp;&nbsp;VIP<input type="radio" name="radio" value="VIP" /></td> 
          </tr><?php } else if($clinicname=='cdc-chr'){?>
		 <tr>
            <td><strong>Name</strong><font color="#FF0000">*</font></td>
            <td>
              <input type="text" name="patientid" value="<?php $clinicname=$_SESSION['clinicname'];   $sql=mysqli_query($dbcnx, "select max(patientid)+1  as patientid from patient_registeration where clinicname='$clinicname'") or die("select error".mysqli_error());
			 $res=mysqli_fetch_array($sql, MYSQLI_ASSOC); 
			 $res1=$res['patientid']; 
			 if($res1!='')
			 {
			 echo $res1;
			 }
			 else
			 {
			 echo "50001";
			 }
			 ?>" readonly="" placeholder="patientid" style="width:50px;font-weight:bold;color:#9999FF" /><input type="text" name="firstname" maxlength="50" placeholder="First Name" style="width:100px;font-weight:bold;color:#9999FF"/><input type="text" name="lastname" maxlength="50" placeholder="Last Name" style="width:100px;font-weight:bold;color:#9999FF"/>&nbsp;&nbsp;&nbsp;&nbsp;<strong>Type</strong>
            V VIP<input type="radio" name="radio" value="V VIP" />&nbsp;&nbsp;VIP<input type="radio" name="radio" value="VIP" /></td> 
          </tr><?php }else{} ?>
		  
		  	 <tr><td>&nbsp;&nbsp;</td></tr>
		
          <input type="hidden" name="clinicname" maxlength="50" placeholder="Clinic Name" value="<?php echo $clinicname;?>" readonly=""/>
		  <tr>
            <td><strong>Registeration Date</strong></td>
          <td><input type="text" name="createddate"   style="width:70px;font-weight:bold;color:#9999FF"  value="<?php echo $x=date('d-m-Y');?>"   onclick="this.value=''"/>&nbsp;&nbsp; <strong>Date Of Birth</strong>
           <input type="text" name="date"  value="04"  style="width:25px;font-weight:bold;color:#9999FF"  onclick="this.value=''"/><input type="text" name="month"   value="06" style="width:35px;font-weight:bold;color:#9999FF" onclick="this.value=''" /><input type="text" name="year" id="year"  value="1985" style="width:35px;font-weight:bold;color:#9999FF"  onclick="this.value=''" onkeyup="calculate()" />
          
           <input type="hidden" name="curdate"  id="curdate" value="<?php echo date('Y');?>" />&nbsp;&nbsp;<strong>Age</strong>
         <input type="text" name="age" maxlength="3" id="age"  placeholder="Age" value=""  style="width:20px;font-weight:bold;color:#9999FF"  />&nbsp;&nbsp; <strong>Gender</strong> Male<input type="radio" name="gender" id="male" value="male" />Female<input type="radio" name="gender" id="female" value="female"/></td></tr>
		 <tr><td>&nbsp;&nbsp;</td></tr>
          <tr>
            <td><strong>Mobileno</strong><font color="#FF0000">*</font></td>
            <td><input type="text" name="mobileno" value="" placeholder="Mobileno" maxlength="10" style="font-weight:bold;color:#9999FF;"/>&nbsp;&nbsp;<strong>Email Id&nbsp;&nbsp;</strong><input type="text" name="email" value="" placeholder="Email Id" style="font-weight:bold;color:#9999FF;"/></td>
          </tr>
		  		
		  <tr><td></td></tr>              
           <tr><td><strong>Referred By</strong><font color="#FF0000">*</font></td><td><input type="text" name="rperson"  value=""  style="font-weight:bold;color:#9999FF;" />&nbsp;&nbsp;<strong>Dr.Name</strong><font color="#FF0000">*</font><input type="text" name="doctorname" value="" id="doctorname" style="font-weight:bold;color:#9999FF"/></td></tr>
		   
		   <tr>
            <td><strong>Address</strong></td>
            <td><label>
              <textarea name="address"  rows="3" cols="20" maxlegth="150" placeholder="Address" style="font-weight:bold;color:#9999FF;"></textarea>
            </label></td>
          </tr>
		  
        </table></td>
    <td width="20%" valign="top">
      <img src="images/uploaded/profile/765-default-avatar.png" alt="" width="75" height="75"/>
      <input type="file" name="path"  /></td>
	    </tr>
   
</table>
<table width="17%" border="0" cellpadding="0" cellspacing="5">
  <center>
    
  </center>
  <tr>
    <td width="41%"><strong>Chief Complaint</strong></td>
    <td colspan="2"><label>
      <input type="text" name="chief" id="complaint" value="<?php $query = mysqli_query($dbcnx, "select * from patient_home where patientid = '$result2' ");
	  $fetch = mysqli_fetch_array($query, MYSQLI_ASSOC); echo $fetch['complaint'] ?>"   style="width:510px;font-weight:bold;color:#9999FF"/>
    </label></td>
     
  </tr>
  <tr>
    <td><strong>Medical History</strong></td>
    <td colspan="2"><label>
      <input type="text"  name="history"  id="history"  value="<?php if($fetch['history']==''){ echo "Nil";} else { echo $fetch['history'];} ?>"  onclick="this.value=''" style="width:510px;font-weight:bold;color:#9999FF" />
    </label></td>
     
  </tr>
  <tr>
    <td><strong>Allergic to</strong></td>
    <td colspan="2"><label>
      <input type="text"  name="allergic"  id="allergic"  value="<?php if($fetch['allergic']==''){ echo "Nil";} else { echo $fetch['allergic'];} ?>" style="width:510px;font-weight:bold;color:#9999FF"  onclick="this.value=''"/>
    </label></td>
     
  </tr>
  <tr>
    <td><strong>UnderMedication</strong></td>
    <td colspan="2"><label>
      <input type="text" name="medication"  id="medication"  value="<?php if($fetch['medication']==''){ echo "Nil";} else { echo $fetch['medication'];} ?>" style="width:510px;font-weight:bold;color:#9999FF" onclick="this.value=''"/>
    </label></td>
     
  </tr>
  <tr>
    <td><strong>Special Notes</strong></td>
    <td colspan="2"><label>
      <input type="text"   name="notes"  value="<?php if($fetch['notes']==''){ echo "Nil";} else { echo $fetch['notes'];} ?>" style="width:510px;font-weight:bold;color:#9999FF" onclick="this.value=''" />
      </textarea>
    </label></td>
  </tr>
  
</table>
<div align="center"><h5>&nbsp;</h5>
</div>

				 
			 <table width="100%" border="0" cellpadding="0" cellspacing="0" >
  <tr>
    <td height="38">
   
</td>
  </tr>
  <tr>
    <td>
  

</td>
  </tr>
  <?php $clinicname=$_SESSION['clinicname']; $sql=mysqli_query($dbcnx, "select max(patientid) as patientid from patient_registeration where clinicname='$clinicname'") or die("select error".mysqli_error());
  $res=mysqli_fetch_array($sql, MYSQLI_ASSOC); $patientid=$res['patientid'];?>
  <tr><td align="center"><input type="submit" name="register" value="Save"  style="width:140px;height:50px;font-weight:bold;text-align:center;cursor:pointer"  onsubmit="return sayHello()"/>&nbsp;&nbsp;<a  style="cursor:pointer" onClick="window.open('consultationfindings?patientid=<?php echo $patientid;?>','popup','width=1500,height=850,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><input type="button" name="" value="Findings"  style="width:140px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a>&nbsp;
  <a  style="cursor:pointer" onClick="window.open('consultationrx?patientid=<?php echo $patientid;?>','popup','width=1500,height=850,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><input type="button" name="" value="RX-Plan"  style="width:140px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a>&nbsp;
  <a  style="cursor:pointer" onClick="window.open('consultationrxdone?patientid=<?php echo $patientid;?>','popup','width=1500,height=850,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><input type="button" name="" value="RX-done"  style="width:140px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a>
  &nbsp;<a  style="cursor:pointer" onClick="window.open('consultationprescription?patientid=<?php echo $patientid;?>','popup','width=1500,height=850,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><input type="button" name="" value="Prescription"  style="width:140px;height:50px;font-weight:bold;text-align:center;cursor:pointer"/></a>
  </td></tr>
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
if(document.dms.rperson.value=='')
{
alert("Pls Enter Referencename");
document.dms.rperson.focus();
return false;
}
return true;
}
</script>
<script language="javascript">
function sayHello()
{
alert("Patient Regsitration Details Are Successfully Saved-Thank You");
return true;
}
</script>

