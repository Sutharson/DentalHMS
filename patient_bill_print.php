
<table border="0" cellpadding="0" cellspacing="0" width="100%">
  <tbody>
  <tr>
  <td align="center" colspan="5">
  <img src="images/cdc.jpg"  />
  </td>
  </tr>
    <tr style="color:#FF6633">
      <td width="21%">KOTTIVAKKAM(OMR)<br />
        044-24542121/24542122</td>
      <td width="20%">KOTTIVAKKAM(ECR)<br />
        044-24516111/24516112</td>
      <td width="18%">TRIPLICANE<br />
        Phone:044 -28444596</td>
      <td width="20%">ADYAR <br />
        Phone: 24901111/24901112</td>
      <td width="19%">CHROMPET<br />
        Phone: 22383871/22383872</td>
    </tr>
  </tbody>
</table>
<?php 
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
$date = date('Y-m-d');
$patientid = $_GET['patientid'];
$da = $_SESSION['date'];
$treat1 = $_SESSION['treat1'];
$treat2 = $_SESSION['treat2'];
$treat3 = $_SESSION['treat3'];
$treat4 = $_SESSION['treat4'];
$treat5 = $_SESSION['treat5'];
$treat6 = $_SESSION['treat6'];
$treat7 = $_SESSION['treat7'];
$treat8 = $_SESSION['treat8'];
$treat9 = $_SESSION['treat9'];
$treat10 = $_SESSION['treat10'];

$amount1 = $_SESSION['amount1'];
$amount2 = $_SESSION['amount2'];
$amount3 = $_SESSION['amount3'];
$amount4 = $_SESSION['amount4'];
$amount5 = $_SESSION['amount5'];
$amount6 = $_SESSION['amount6'];
$amount7 = $_SESSION['amount7'];
$amount8 = $_SESSION['amount8'];
$amount9 = $_SESSION['amount9'];
$amount10 = $_SESSION['amount10'];

$total = $_SESSION['total'];

?>
<table width="31%" align="center">
  <tr>
    <td colspan="2">Bill Date:<?php echo $da; ?></td>
    
  </tr>
  <tr bgcolor="#CCCCCC">
    <td width="74%">Treatment Procedure</td>
    <td width="26%">Amount Rs.</td>
  </tr>
  <tr>
    <td><?php echo $treat1 ?></td>
    <td><?php echo $amount1 ?></td>
  </tr>
  <tr>
    <td><?php echo $treat2 ?></td>
    <td><?php echo $amount2 ?></td>
  </tr>
  <tr>
    <td><?php echo $treat3 ?></td>
    <td><?php echo $amount3 ?></td>
  </tr>
  <tr>
    <td><?php echo $treat4 ?></td>
    <td><?php echo $amount4 ?></td>
  </tr>
  <tr>
    <td><?php echo $treat5 ?></td>
    <td><?php echo $amount5 ?></td>
  </tr>
  <tr>
    <td><?php echo $treat6 ?></td>
    <td><?php echo $amount6 ?></td>
  </tr>
  <tr>
    <td><?php echo $treat7 ?></td>
    <td><?php echo $amount7 ?></td>
  </tr>
  <tr>
    <td><?php echo $treat8 ?></td>
    <td><?php echo $amount8 ?></td>
  </tr>
  <tr>
    <td><?php echo $treat9 ?></td>
    <td><?php echo $amount9 ?></td>
  </tr>
  <tr>
    <td><?php echo $treat10 ?></td>
    <td><?php echo $amount10 ?></td>
  </tr>
  <tr bgcolor="#CCCCCC">
    <td>Total Amount</td>
    <td><?php echo $total ?></td>
  </tr>
</table>
<table width="100%">
<tr>
<td align="center"><a href="javascript:window.print()">
<img src="images/printButton.gif" /></td>
</td>
</tr>
</table>

