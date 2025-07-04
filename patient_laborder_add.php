<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
include 'config.php';
$clinicname=$_SESSION['clinicname'];
$res=$clinicname;

if(isset($_POST['btnUpdate']))
{
$date = date('d-m-Y');
$type = $_POST['type'];
$type_name = $_POST['type_name'];
$new_type_name=$_POST['new_type_name'];
$clinicname=isset($_POST['clinicname']);
$modifieddate=isset($_POST['modifieddate']);
if($type=='')
{ 
$emsg1="<font color='#CC3300'>Please select Your List Type and Nam</font>";
}
else
{
$ins1="update list_type set
                  type='$type',
				  type_name='$new_type_name',
				  clinicname='$res',
				  modifieddate=now()  where type_name='$type_name'			  			  
				  ";
$exqquery1=mysqli_query($dbcnx,$ins1) or die("List Type and Name update error".mysqli_error());
}
if($exqquery1)
{
$emsg1="<font color='#009900'>List Type and Name information Successfully Updated</font>";
}
}
 			  
include("header1.php");
?>
  <script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />

<script type="text/javascript">
$().ready(function() {
	
	$("#type_name").autocomplete("autlistypename.php", {
		width: 190,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#type_name").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
</script>

<table width="715px" border="0" align="center" cellpadding="0" cellspacing="0">

  <tr>
    <td width="73%" class="righttop">&nbsp;</td>
  </tr>
  
  <tr>
    <td height="140"  align="center" valign="top" class="rightmid">
    
    <table width="100%" border="0" cellpadding="0" cellspacing="0">
      <tr>
        <td>
		
	  <div align="center"><strong>Update Lab Details</strong></div>
	  <form name="patient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Update"/> 
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
	      <td><strong>Type:</strong></td>
            <td><select name="type"><option value="all">--ALL--</option>
    
    <option value="RPD">RPD</option>
     <option value="FPD">FPD</option>
      <option value="CD">CD</option>
       <option value="Appliances">Appliances</option>
    
    </select>
</td>
</tr>

<tr>
<td><strong>Old Type Name:</strong></td>
<td><input type="text" name="type_name" id="type_name"   />
</td>
</tr>
<tr>
<td><strong>New Type Name:</strong></td>
<td><input type="text" name="new_type_name"  />
</td>
</tr>
<tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="btnUpdate" id="btnUpdate" value="Register" />&nbsp;&nbsp;
             <input type="button"  name="close" value="Close"  onClick="window.close()"/>
            </td>
          </tr>
        </table>
     </form><center><?php  global $emsg1; if($emsg1!=''){ echo $emsg1;} ?></center>
	 		
   		
</td>
      </tr>
      
    </table></td>
  </tr>
  
  <tr>
    <td class="rightbot">&nbsp;</td>
  </tr>
</table>

