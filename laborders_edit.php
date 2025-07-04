<?php 
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
include 'header.php';
include 'config.php';
include 'menu.php';
error_reporting(1);
$order_id = $_GET['order_id'];
$query = mysqli_query($dbcnx,"select * from patient_laborder where order_id = '$order_id'");
$fetch = mysqli_fetch_array($query,MYSQLI_ASSOC);
$pat_id = $fetch['pat_id'];
$query1 = mysqli_query($dbcnx,"select patientname from patient_registeration where patientid = '$pat_id' ");
  $fetch1 = mysqli_fetch_array($query1,MYSQLI_ASSOC);
  $pat_name = $fetch1['patient,name'];
  $order_date = $_REQUEST[''];
?>
<form action="" method="">
<table align="center">
  <tr>
    <td>Patient Name:</td>
    <td><input type="text" name="name" value="<?php echo $pat_name; ?>" readonly="readonly" /></td>
  </tr>
  <tr>
    <td>Visit Date:</td>
    <td><input type="text" name="date" value="<?php echo $fetch['created_date']; ?>" readonly="readonly" /></td>
  </tr>
  <tr>
    <td>Order Date:</td>
    <td><input type="date" name="order_date"  /></td>
  </tr>
  <tr>
    <td>Delivery Date:</td>
    <td><input type="date" name="del_date"  /></td>
  </tr>
  <tr>
    <td>Amount Rs:</td>
    <td><input type="text" name="rupee" /></td>
  </tr>
  <tr>
    <td>Lab Name:</td>
    <td><select><option value="all">--ALL--</option>
    <?php 
	$qu = mysqli_query($dbcnx,"select labname from labdetails");
	while($fet = mysqli_fetch_array($qu,MYSQLI_ASSOC))
	{
	?>
    <option value="<?php echo $fet['labname']; ?>"><?php echo $fet['labname']; ?></option>
    <?php } ?>
    </select></td>
  </tr>
  <tr>
    <td><input type="submit" value="Update" name="submit" /></td>
    <td><a href="laborders.php"><input type="button" name="cancel" value="Cancel" /></a></td>
  </tr>
</table>

</form>

<?php include 'footer.php'; ?>