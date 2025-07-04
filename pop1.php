 <?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(1);
$clinicname=$_SESSION['clinicname'];
$username=$_SESSION['username'];
//echo $clinicname;
include'config.php';
include 'header1.php';
if(isset($_POST['btnAdd']))
{
$treatmentname=$_POST['treatmentname'];
$clinicname=$_POST['clinicname']; 
$createddate=$_POST['createddate'];
$createdperson=$_POST['createdperson'];
$status=$_POST['status'];
$sql=mysqli_query($dbcnx,"select * from treatmentappinfo where treatmentname='$treatmentname'") or die("select error".mysqli_error());
$result=mysqli_num_rows($sql);
if($result>0)
{
$emsg="<font color='#CC3300'>Treatment name Already Exists</font>";
}
else if($treatmentname=='')
{ 
$emsg="<font color='#CC3300'>Please Enter Your treatmentname</font>";
}
else
{
$ins="insert into treatmentappinfo set
                 
				  treatmentname='$treatmentname',
				  clinicname='$clinicname',
				  createddate=date('d-m-y'),
				  createdperson='$username',
				  status='Active'
				  
				  ";
$exqquery=mysqli_query($dbcnx,$ins) or die("Treatment name insert error".mysqli_error());
}
if($exqquery)
{
$emsg="<font color='#009900'>Treatment name information Successfully Saved</font>";
}
}	
if(isset($_POST['btnUpdate']))
{
$treatmentname=$_POST['treatmentname'];
$newtreatmentname=$_POST['newtreatmentname'];
$clinicname=$_POST['clinicname']; 
$modifieddate=$_POST['modifieddate'];
$createdperson=$_POST['createdperson'];
$status=$_POST['status'];
if($newtreatmentname=='')
{ 
$emsg1="<font color='#CC3300'>Please enter your  new treatmentname</font>";
}
else
{
$ins1="update treatmentappinfo set
                  treatmentname='$newtreatmentname',
				  clinicname='$clinicname',
				  modifieddate=now(),
				  createdperson='$username',
				  status='Active' where treatmentname='$treatmentname'
				  ";
$exqquery1=mysqli_query($dbcnx,$ins1) or die("Treatment name update error".mysqli_error());
}
if($exqquery1)
{
$emsg1="<font color='#009900'>Treatment name information Successfully Updated</font>";
}
}				  			  
?>
  <script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />

<script type="text/javascript">
$().ready(function() {
	
	$("#treatmentname").autocomplete("autotreatmentname.php", {
		width: 190,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#treatmentname").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
</script>

<table width="715px" border="0" align="center" cellpadding="0" cellspacing="0">

  <tr>
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  
  <tr>
    <td height="140"  align="center" valign="top" class="rightmidlarge">
    
    <table width="100%" border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td>
		<form name="newpatient" action="#" method="post" onsubmit="return validate()">
		<input type="hidden" name="action" value="Add"/>

      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
         <tr>
            <td width="26%">Treatment Name</td>
            <td width="74%"><label><input type="text" name="treatmentname" value="" placeholder="Enter Your Treatment Name"/>
			</label></td>
			</tr>
			<input type="hidden" name="clinicname" value="<? echo $clinicname;?>"/>
			<tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="btnAdd"  id="btnAdd" value="Add" />&nbsp;&nbsp;
             <a href="patient_home.php" style="text-decoration:none"><input type="button"  name="close" value="Close"  onClick="window.close()"/></a>
            </td>
          </tr>
        </table>
     </form><center><?  global $emsg; if($emsg!=''){ echo $emsg;} ?></center>
	 <form name="patient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Update"/> 
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
         <tr>
            <td width="26%">Old Treatment Name</td>
            <td width="74%"><label><input type="text" name="treatmentname" id="treatmentname" value="" placeholder="Enter Your Treatment  First Letter"/>
			</label><input type="hidden" class="course_val" id="course_val"/></td>
			</tr>
			 <tr>
            <td width="26%">New Name</td>
            <td width="74%"><label><input type="text" name="newtreatmentname" value="" placeholder="Enter Your New Treatment"/>
			</label></td>
			</tr>
			<input type="hidden" name="clinicname" value="<? echo $clinicname;?>"/>
			<tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="btnUpdate" id="btnUpdate" value="Update" />&nbsp;&nbsp;
             <a href="patient_home.php" style="text-decoration:none"><input type="button"  name="close" value="Close"  onClick="window.close()"/></a>
            </td>
          </tr>
        </table>
     </form><center><?  global $emsg1; if($emsg1!=''){ echo $emsg1;} ?></center>
		
</td>
      </tr>
      
    </table></td>
  </tr>
  
  <tr>
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
</table>

