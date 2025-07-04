<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
 include 'header.php'; 
include 'config.php';
$id = $_GET['id'];

$sql = mysqli_query($dbcnx, "select * from expadd where id = '$id'");
$fsql = mysqli_fetch_array($sql);
$value = $fsql['expensetype'];
  
  if(isset($_POST['submit']))
{
	 $usql = $_REQUEST['expensetype'];
	 $modifieddate=$_REQUEST['modifieddate'];
	
	$psql = mysqli_query($dbcnx, "update expadd set expensetype = '$usql' and modifieddate=date('Y-M-D') where id = '$id'");
}
if($psql)
{
	?><script>
alert("Updated Successfull");
location = "addexpenses";
</script>
<?php }


?>
<div id="centrecontent">
<div class="maincontent">
<table width="100%" border="0" cellpadding="0" cellspacing="5">

       <tr>
        <td width="16%" height="347" align="left" valign="top">
        
        <?php include("menu.php");?>        </td>
     
   
    <td width="84%" align="left" valign="top"><form name="newpatient" action="#" method="post" onsubmit="return validate()">
<input type="hidden" name="action" value="Register"/> <fieldset><legend><b>Update Expense Type</b></legend>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
         <tr>
		 <td>Expense Type:
		<input type="text" name="expensetype" value="<?php echo $value;?>"/></td>
		 </tr>
		 <tr>
		  <td><input type="submit" name="submit" value="Update"/><a href="addexpenses"><input type="button" name="submit" value="Back"/></a></td>
		 </tr>
        </table>
      </fieldset> </form></td>
  </tr>
</table> <?php if($emsg!='') echo $emsg; ?>
</div>
</div>
</body>