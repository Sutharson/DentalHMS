<?php

session_start();

error_reporting(1);

$username=$_SESSION['username'];

include('config.php');
include('header.php');

$paymentid=$_GET['paymentid'];

$patientid=$_GET['patientid'];

$sql=mysqli_query($dbcnx,"select * from payments where paymentid='$paymentid'") or die("select error".mysqli_error());

$res=mysqli_fetch_array($sql,MYSQLI_ASSOC);
$patientname=$res['patientname'];
$mobileno=$res['mobileno'];
$patientid=$res['patientid'];
$treatmentname=$res['treatmentname'];
$clinicname=$res['clinicname'];
$doctorname=$res['doctorname'];
$paid=$res['paid'];
$balance=$res['balance'];
$paymentmode=$res['paymentmode'];

if(isset($_POST['action'])=="Register")

{
$paid=$_POST['paid'];

$balance=$_POST['balance'];

$paymentdate=date('Y-m-d',strtotime($_POST['paymentdate']));

$paymentmode=$_POST['paymentmode'];

$c=$balance-$paid;

/*$c=$balance-$paid;

$paid1=$res['paid']+$paid;

$ins="update payments set 

                 

				  treatmentname='$treatmentname',

				  paymentdate='$paymentdate',

				  doctorname=doctorname,

				  paid='$paid1',

				  balance='$c'

				  where patientid='$patientid' and paymentid='$paymentid'

				   ";

$exqquery=mysqli_query($ins) or die("Payments Information Update error".mysqli_error());

}

if($exqquery)

{
*/$inspayment="insert into payments set 
                patientname='$patientname',
				mobileno='$mobileno',
				patientid='$patientid',
				treatmentname='$treatmentname',
				clinicname='$clinicname',
				doctorname='$doctorname',
				paid='$paid',
				balance='$c',
				paymentmode='$paymentmode',
				paymentdate='$paymentdate'";
$paymentquery=mysqli_query($dbcnx,$inspayment) or die("insert error".mysqli_error());
}
if($paymentquery)
{
 
$emsg="<font color='#009900'>Payments information Successfully Updated</font>";

echo"<script>window.location.href='payments_old?patientid='$patientid'</script>";

}

			  

?>

<?php include('menu_admin_patient_old.php');?>

<div id="centercontent">

<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="payments_old?patientid=<?php echo $patientid;?>" style="text-decoration:none;color:#000">Payments</a> >> Update Payment Details</div>

<table width="100%" border="0" cellpadding="0" cellspacing="0">

  <tr>

   

    <td width="73%" class="righttoplarge">&nbsp;</td>

  </tr>

  <tr>

   

   <td align="left" valign="top" class="rightmidlarge">

      <div class="inner_title" ><div style="float:left; width:50%">Update Payment Details</div></div>

<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">

          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>

   <form name="newpatient" action="#" method="post" onsubmit="return validate()">

<input type="hidden" name="action" value="Register"/> 

      

      <table width="100%" border="0" cellpadding="0" cellspacing="5">

        	 

			<tr>

            <td width="26%">Paymentdate</td>

            <td width="74%"><label><input type="text" name="paymentdate" value="<?php echo date('d-m-Y');?>" class="tcal" />

			</label></td>

			</tr>

			<tr>

            <td width="26%">Balance</td>

            <td width="74%"><label><input type="text" name="balance" value="<?php echo $res['balance'];?>"/>

			</label></td>

			</tr>

			<tr>

            <td width="26%">Paid</td>

            <td width="74%"><label><input type="text" name="paid" value=""/>

			</label></td>
			
			</tr>
			<tr>
			  <td width="26%">Payment Mode</td> <td width="74%"><label><select name="paymentmode" id="paymentmode" style="width:240px;font-weight:bold;">

	<option value="">Payment Type</option>

	<option value="Card">Card</option>

	<option value="Cash">Cash</option>
	
	<option value="Religare">Religare</option>


	</select></label></td></tr>

			<tr>

             <td>&nbsp;</td>

              <td><input type="submit"  name="Register" value="Update"  style="height:50px;width:100px;font-weight:bold;"/>&nbsp;&nbsp;

             <a href="payments_old?patientid=<?php echo $_GET['patientid']; ?>"><input type="button"  name="Cancel" value="Cancel"  style="height:50px;width:100px;font-weight:bold;"/></a>

            </td>

          </tr>

        </table>

     </form><center><?php if($emsg!='') echo $emsg; ?></center>

   </td>

   </tr>

  

  <tr>

  

    <td class="rightbotlarge">&nbsp;</td>

  </tr>

  

</table>

</div>

<?php include("footer.php");?>
