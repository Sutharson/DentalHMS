<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>"; 
error_reporting(0);
include 'header.php'; 
include 'config.php';
$id = $_GET['treatment_id'];

$qu2 = mysqli_query($dbcnx,"select * from treatment_advised where id = '$id'");
$fet = mysqli_fetch_array($qu2,MYSQLI_ASSOC);
$pre = $fet['treatment'];
  
  if(isset($_POST['submit'])=="update")
{
	 $treat = $_REQUEST['treatment'];
	
	$up = mysqli_query($dbcnx,"update treatment_advised set treatment = '$treat' where id = '$id'");
}
if($up)
{
	?><script>
alert("Updated Successfull");
location = "treatment_advised";
</script>
<?php }


?>
<form name="treatmentname" method="post" action="#">
 <input type="hidden" name="action" value="update">
<table>
<tr>
<td> <input type="text" name="treatment" value="<?php echo $pre; ?>" /></td>
<td><input type="submit" name="submit" value="Update"/></td>
<td><a href="treatment_advised"><input type="button" name="cancel" value="Back" /></a></td>
</tr>
</table></form>


<?php include 'footer.php'; ?>