<?php

session_start();

include 'config.php';

if (empty($_SESSION['username']))
    echo "<script>window.location.href='index'</script>";

if (empty($_SESSION['clinicname']))
    echo "<script>window.location.href='index'</script>";

$clinicname = $_SESSION['clinicname'];

include 'header.php';

ini_set('display_errors', 1);

error_reporting(E_ALL);

error_reporting(1);

date_default_timezone_set("Asia/Calcutta");

$date = date('d-m-Y');

$patientid = $_GET['patientid'];

$sql = mysqli_query($dbcnx, "select patientid,patientname,patienttype,age,createddate,gender,clinicname from patient_registeration where patientid='$patientid' and clinicname='$clinicname'") or die("select error" . mysqli_error());

$result = mysqli_fetch_array($sql, MYSQLI_ASSOC);

if (isset($_REQUEST['print'])) {
    
    $da = $_SESSION['date'] = $_REQUEST['date'];
    
    $treat1 = $_SESSION['treat1'] = $_REQUEST['treat1'];
    
    $treat2 = $_SESSION['treat2'] = $_REQUEST['treat2'];
    
    $treat3 = $_SESSION['treat3'] = $_REQUEST['treat3'];
    
    $treat4 = $_SESSION['treat4'] = $_REQUEST['treat4'];
    
    $treat5 = $_SESSION['treat5'] = $_REQUEST['treat5'];
    
    
    $amount1 = $_SESSION['amount1'] = $_REQUEST['amount1'];
    
    $amount2 = $_SESSION['amount2'] = $_REQUEST['amount2'];
    
    $amount3 = $_SESSION['amount3'] = $_REQUEST['amount3'];
    
    $amount4 = $_SESSION['amount4'] = $_REQUEST['amount4'];
    
    $amount5 = $_SESSION['amount5'] = $_REQUEST['amount5'];
    
    
    $res1 = $_REQUEST['radio'];
    
    $_SESSION['res1'] = $res1;
    
    
    
    $total = $_SESSION['total'] = $_REQUEST['total'];
    
    
    $sbilldate = $_SESSION['sbilldate'] = $_REQUEST['sbilldate'];
    
    $ebilldate = $_SESSION['ebilldate'] = $_REQUEST['ebilldate'];
    
    
    
    echo "<script>window.location.href='print?sbilldate=$sbilldate&ebilldate=$ebilldate'</script>";
    
}



?>

<script type="text/javascript" src="fancybox/jquery.fancybox-1.3.4.pack_mouse.js"></script>

    <link rel="stylesheet" type="text/css" href="fancybox/jquery.fancybox-1.3.4.css" media="screen" />

    <script type="text/javascript">

        $(document).ready(function() {

            /*

            *   Examples - images

            */



            $('#bill').addClass('active');





            $("a.example2").fancybox({

                'overlayShow'    : false,

                'transitionIn'    : 'elastic',

                'transitionOut'    : 'elastic'

            });



            

        });

    </script>





<script type="text/javascript">

function Add()

{

  var a=parseInt(document.getElementById("amount1").value);

  var b=parseInt(document.getElementById("amount2").value);

  var c=parseInt(document.getElementById("amount3").value);

  var d=parseInt(document.getElementById("amount4").value);

  var e=parseInt(document.getElementById("amount5").value);

 

  document.getElementById("total").value=a + b +c +d + e;

}

</script>

<?php
$patientid = $_SESSION['patientid'];
if ($patientid == '') {
?>  <?php
    include("menu.php");
?> <?php
}
?><?php
$patientid = $_SESSION['patientid'];
if ($patientid != '') {
?>

     <?php
    
    include 'menu_admin_patient_old.php';
    
?><?php
}
?>

<div id="centercontent">

<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >></a>Treatment Bill<a href="pat_search" style="text-decoration:none"><img src="images/icon/1355738418_search.png" width="25" height="25" title="Old patient"/></a>&nbsp;&nbsp;&nbsp;<a href="totalpatientreport" style="text-decoration:none"><img src="images/icon/1366210170_User Info.png" width="25" height="25"  title="Patient Total Profile"/></a>&nbsp;&nbsp;&nbsp;<a href="pendingcases" style="text-decoration:none"><img src="images/icon/pending.jpg" width="25" height="25"  title="Pending Cases"/></a>&nbsp;<a href="main" style="text-decoration:none"><img src="images/homeicon.png" height="25" width="25"  title="Main Page"  /></a></div>

<div class="gobackbutton"><a href="newpatient" style="text-decoration:none"><img src="images/icon/1355738137_contact-new.png" height="25" width="25"  title="New Patient"/></a><a style="float:right" href="javascript:history.go(-1)">

          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>

    

<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>



<script type="text/javascript" src="jquery.validate.min.js"></script>

<style>

.error {

    color: #FB3A3A;

    display: inline-block;

    

    padding: 0;

    text-align: left;

  

}

</style>

<script type="text/javascript" src="js/validation.js"></script>

<table width="100%" border="0" cellpadding="0" cellspacing="0">

  <tr>

    <td width="73%" class="righttoplarge">&nbsp;</td>

  </tr>

  <tr>

     <td align="left" valign="top" class="rightmidlarge">

  

     <div class="inner_title" ><div style="float:left; width:35%">Treatment Bill</div><div  style="float:left; width:65%">

     <table width="100%" border="0" cellpadding="0" cellspacing="5">

<tr>

<td style="width:50%" align="center"><b><?php
echo $result['patientid'];
?></b>&nbsp;&nbsp;<b><?php
echo $result['patientname'];
?></b></td>

<td style="width:25%" align="center"><b><?php
echo $result['age'];
?>  <strong> / </strong> <?php
echo $result['gender'];
?></b></td>

             <td style="width:25%" align="center"><b><?php
echo date('d-m-Y', strtotime($result['createddate']));
?></b></td>

</tr>

</table>

</div></div>




<br />


<form  name="" action="#" method="get">


<table width="100%">

  <tr>

    <td width="13%">Bill Date</td>

    <td width="22%" align="left"><input type="text_box"  class="tcal" name="sbilldate"  placeholder="Start Date" style="font-weight:bold;"value=""/>&nbsp;&nbsp;<input type="text_box"  class="tcal" name="ebilldate"   placeholder="End Date"  style="font-weight:bold;" value=""/>&nbsp;&nbsp;<input type="hidden" name="patientid" value="<?php
echo $_GET['patientid'];
?>" /><input type="submit" value="Search" name="Search" style="width:80px;height:30px;font-weight:bold;" /></td>

       <td width="1%">&nbsp;</td>

  </tr>

  

  </table>
  
  </form>
  
  
  <form  name="" action="" method="post">



  

  

     <div class="inner_titlesmall" >Treatment Details</div>

     <?php
$sbilldate = str_replace('1970-01-01', '', date('Y-m-d', strtotime($_GET['sbilldate'])));

$ebilldate = str_replace('1970-01-01', '', date('Y-m-d', strtotime($_GET['ebilldate'])));


$patientid = $_GET['patientid'];

if ($sbilldate == '' && $ebilldate == '') {
    $sqld = mysqli_query($dbcnx, "select discount,balance from payments where patientid='$patientid'") or die("select error" . mysqli_error());
    
    $resd = mysqli_fetch_array($sqld, MYSQLI_ASSOC);
} else {
    $sqld = mysqli_query($dbcnx, "select discount,balance,paymentdate from payments where patientid='$patientid' and paymentdate between '$sbilldate' and '$ebilldate'") or die("select error" . mysqli_error());
    
    $resd = mysqli_fetch_array($sqld, MYSQLI_ASSOC);
}
?>

      <div align="right"> <a href="#" onClick="setInterval(alert('Discount       <?php
echo $resd['discount']--;
?>Rs  Balance  <?php
echo $resd['balance'];
?>'),0)"><marquee><?php
if ($result['patienttype'] == 'VVIP') {
?>0 Rs Discount<?php
}
?>Discount Details</marquee></a></div>

<table width="100%">

  <tr>

    <td width="2%">&nbsp;</td>

    <td width="10%">Date</td>

    <td width="14%">Treatment Procedure</td>

  

     <td width="20%">Paid Amt Rs.</td>

      <td width="12%">Bal Amt Rs.</td>

      <td width="11%">Payment Mode</td>

       <td width="31%"></td>

  </tr>

   <?php
$sbilldate = str_replace('1970-01-01', '', date('Y-m-d', strtotime($_GET['sbilldate'])));

$ebilldate = str_replace('1970-01-01', '', date('Y-m-d', strtotime($_GET['ebilldate'])));


$patientid = $_GET['patientid'];


if ($sbilldate == '' && $ebilldate == '') {
    
    $sql = mysqli_query($dbcnx, "select * from payments where patientid='$patientid'") or die("select error" . mysqli_error());
    
    
    
} else {
    $sql = mysqli_query($dbcnx, "select * from payments where patientid='$patientid' and paymentdate between '$sbilldate' and '$ebilldate'") or die("select error" . mysqli_error());
    
    
}

$check = mysqli_num_rows($sql);


if ($check == 0) {
    echo "No Records Found";
} else {
    
    while ($res = mysqli_fetch_array($sql, MYSQLI_ASSOC)) {
?>

   <tr>

    <td>&nbsp;</td>


     <td><input type="text" name="treat1" style="width:80px;" width="" placeholder="Payment Date"  value="<?php
        echo date('d-m-Y', strtotime($res['paymentdate']));
?>"/></td>

        <td><input type="text" name="treat1" style="width:150px;" placeholder="Treatment Procedure"  value="<?php
        echo $res['treatmentname'];
?>"/></td>

    

     <td><input type="text" name="treat1" style="width:150px;" placeholder="Paid Amt"  value="<?php
        echo $res['paid'];
?>"/></td>

      <td><input type="text" name="treat1" style="width:100px;" placeholder="Bal Amt"  value="<?php
        echo $res['balance'];
?>"/></td>

       <td><input type="text" name="treat1" style="width:100px;" placeholder=" "  value="<?php
        echo $res['paymentmode'];
?>"/></td>

        <td><a href="printsingle?patientid=<?php
        echo $res['patientid'];
?>&paymentid=<?php
        echo $res['paymentid'];
?>" target="_blank" ><input type="button" value="PRINT" name="submit" placeholder="total amount" style="width:60px;height:30px;font-weight:bold;"/></a></td>

  </tr><?php
    }
}
?>
 
  

  <tr>

    

    <td colspan="3" align="right"><strong>Total Paid Amount Rs:</strong></td>

    <td><input type="text" id="total" name="total"  value="<?php
    $sbilldate = str_replace('1970-01-01', '', date('Y-m-d', strtotime($_GET['sbilldate'])));
    //echo $sbilldate;

    

    $ebilldate = str_replace('1970-01-01', '', date('Y-m-d', strtotime($_GET['ebilldate'])));
if ($sbilldate != '' && $ebilldate != '') {
    $sql = mysqli_query($dbcnx, "select sum(paid) as amount from payments where patientid='$patientid' and paymentdate between '$sbilldate' and '$ebilldate'") or die("select error" . mysqli_error());
    $resa = mysqli_fetch_array($sql, MYSQLI_ASSOC);
    echo $resa['amount'];
} else {
    $sql = mysqli_query($dbcnx, "select sum(paid) as amount from payments where patientid='$patientid'") or die("select error" . mysqli_error());
    $resa = mysqli_fetch_array($sql, MYSQLI_ASSOC);
    echo $resa['amount'];
}
?>" onkeyup="Add()" autocomplete="off" onclick="this.value=''" placeholder="amount"/>

       Card

       <a  style="cursor:pointer" onClick="window.open('card?patientid=<?php
echo $patientid;
?>','popup','width=810,height=350,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><input type="radio"  name="radio" id="radio" value="Cash" /></a>

       Cheque

       <a  style="cursor:pointer" onClick="window.open('cheque?patientid=<?php
echo $patientid;
?>','popup','width=810,height=350,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><input type="radio"  name="radio" id="radio" value="Cash" /></a>

       Cash

       <a  style="cursor:pointer" onClick="window.open('cash?patientid=<?php
echo $patientid;
?>','popup','width=810,height=450,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><input type="radio"  name="radio" id="radio" value="CreditCard"/></a>

       </td>

  </tr>

 

  <tr>

       <td>&nbsp;&nbsp;&nbsp;</td>

    <td>&nbsp;</td>

    <td>&nbsp;</td>



     <td><a href="payments_old?patientid=<?php
echo $_GET['patientid'];
?>" style="text-decoration:none;color:#FFFFFF"><input type="button" name="" value="Cancel"  style="width:60px;height:30px;font-weight:bold;"/></a>&nbsp;&nbsp; <input type="submit" value="PRINT" name="print" placeholder="total amount" style="width:60px;height:30px;font-weight:bold;"/>&nbsp;&nbsp;<a href="pat_search" style="text-decoration:none;"></a></td>

  </tr>

  <tr>

            <td>&nbsp;&nbsp;&nbsp;</td>

    <td>&nbsp;&nbsp;&nbsp;&nbsp;</td>

    <td>&nbsp;&nbsp;&nbsp;&nbsp;</td>

    <td><a href="payments_old?patientid=<?php
echo $_GET['patientid'];
?>" style="text-decoration:none;color:#FFFFFF"> <img src="images/icon/back.png" title="Back" height="30" width="30" /></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <a href="pat_search" style="text-decoration:none;"> <img src="images/icon/next.png" height="30" width="30"/></a></td>

         </tr>

</table>

<br /><br />

</form>

   </td>

   </tr>

  

  <tr>

  

    <td class="rightbotlarge">&nbsp;</td>

  </tr>

  

</table>

</div>



<?php
include("footer.php");
?>

  

