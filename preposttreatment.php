<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
$patientid=isset($_SESSION['patientid']);
include('config.php');
include('header1.php');
$sql=mysqli_query($dbcnx,"select patientname,age,gender,dob,address from patient_registeration where patientid='$patientid'") or die("select error".mysqli_error());
$result=mysqli_fetch_array($sql,MYSQLI_ASSOC);
?>
 <?php
include 'menu_admin_patient_old.php';
	  ?>
<div id="centrecontent">
<div class="maincontent">
<table width="100%" border="0" cellpadding="0" cellspacing="5">
  <tr>
   
    <td height="347" align="left" valign="top">
	<form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/>	
		<table width="100%" border="0" cellpadding="0" cellspacing="5">
          <tr>
            <td height="36" colspan="2"><h2><strong>Pre And Post Treatment Page</strong></h2></td>
            </tr>
		</table>
			<table>
			<th>Personal Details</th>
			<tr>
            <td>Name</td>
            <td><label>
              <input type="text" name="" value="<?php echo $result['patientname'];?>"/>
            </label></td>
         </tr>
		 <tr>		 
            <td>Age</td>
            <td><label>
              <input type="text" name="" value="<?php echo $result['age'];?>"/>
            </label></td>
		</tr>
		<tr>
          <td>Gender</td>
            <td><label>
             <input type="text" name="" value="<?php echo $result['gender'];?>"/>
            </label></td>
           	<tr>
			<td>Address</td>
            <td><label>
              <textarea name="address" rows="5" cols="15"><?php echo $result['address'];?></textarea>
            </label></td>
          </tr>
	 		</table>
					
			<table>
			<th>Image Details</th>
			<tr>
            <td>Pretreatment Name</td>
            <td><label>
              <input type="text" name="" value=""/>
            </label></td>
			<td>date</td>
            <td><label>
              <input type="text" name="" value=""/>
            </label></td>
			</tr>
			<tr><td>&nbsp;&nbsp;</td></tr>
			<tr>
			<td></td>
			<td></td>
			<td colspan="3"><input type="file" name=""/></td>
			</tr>
			<tr><td>&nbsp;&nbsp;</td></tr>
			<tr>
            <td>Posttreatment Name</td>
            <td><label>
              <input type="text" name="" value=""/>
            </label></td>
			 <td>date</td>
            <td><label>
              <input type="text" name="" value=""/>
            </label></td>
			</tr>
			<tr><td>&nbsp;</td></tr>
			<tr>
			<td></td>
			<td></td>
			<td colspan="3"><input type="file" name=""/></td>
			</tr>
		    <tr>
            <td>&nbsp;</td>
            <td>
              <input type="submit"  name="Update" value="Update" />&nbsp;&nbsp;<input type="submit"  name="reset" value="Refresh" />&nbsp;&nbsp;<input type="submit"  name="cancel" value="Exit" />            </td>
          </tr>
		  </table>
		  <table>
		  <th>Pre Treatment Details</th>
		  <tr>		   </tr>
		  </table>	
		   <table>
		  <tr>
		  <th>Post Treatment Details</th>
		  </tr>
		  </table>		
	 </form>	   </td></tr>
	  
	  
    </td>
    <td width="32%" align="left" valign="top">&nbsp;</td>
  </tr>
</table> 



<?php if($emsg!='') echo $emsg; ?>
</div>
</div>
</body>
<?php include("footer.php");?>
<script type="text/javascript">
function validate()
{
if(document.newpatient.patientid.value=="")
{
alert("Please Enter The Patient ID");
document.newpatient.patientid.focus();
return false
}
return true;
}</script>