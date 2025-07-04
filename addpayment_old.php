<?php

session_start();

error_reporting(0);

$username=$_SESSION['username'];

$clinicname=$_SESSION['clinicname'];

include('config.php');

include('header.php');

$did=$_GET['id'];

$id=$_SESSION['patientid'];

$sql=mysqli_query($dbcnx, "select * from treatmentdone where id='$did'") or die("select error".mysqli_error());


$res=mysqli_fetch_array($sql, MYSQLI_ASSOC);

$sqlpr=mysqli_query($dbcnx, "select patientname,mobileno from patient_registeration where patientid='$id'") or die("select error".mysqli_error());

$result=mysqli_fetch_array($sqlpr, MYSQLI_ASSOC);

if(isset($_POST['action'])=="Register")

{

$patientid=$_POST['patientid'];

$tid=$_POST['tid'];

$date=$_POST['date'];

$month=$_POST['month'];

$year=$_POST['year'];

$time=$_POST['time'];

$appointmentdate=$_POST['appointmentdate'];

$appointmentdate = str_replace('/', '-', $appointmentdate);

$appointmentdate = date('Y-m-d', strtotime($appointmentdate));

$patientname=$_POST['patientname'];

$mobileno=$_POST['mobileno'];

$treatmentname=$_POST['treatmentname'];

$paymentdate=$_POST['paymentdate'];

$doctorname=$_POST['doctorname'];

$clinicname=$_POST['clinicname'];

$total=$_POST['total'];

$discount=$_POST['discount'];

$need=$_POST['need'];

$paid=$_POST['paid'];

$balance=$_POST['balance'];

$paymentmode=$_POST['paymentmode'];

$chname=$_POST['chname'];

$chdate=$_POST['chdate'];

$chno=$_POST['chno'];

date_default_timezone_set('Asia/Calcutta');

$x=date('d-m-y');

$paymentdate = date('Y-m-d', strtotime($paymentdate));

$sql=mysqli_query($dbcnx, "select * from payments where patientid='$id' and treatmentname='$treatmentname' and paymentdate='$paymentdate' and doctorname='$doctorname' and clinicname='$clinicname' and total='$total' and discount='$discount' and need='$need' and paid='$paid' and balance='$balance' and 

paymentmode='$paymentmode' and tid='$did'") or die("select error".mysqli_error());

$res=mysqli_num_rows($sql);

if($res>0)

{

$up="update payments set 

              

                 treatmentname='$treatmentname',

				  paymentdate='$paymentdate',

				  patientname='$patientname',

				  mobileno='$mobileno',

				  doctorname='$doctorname',

				  clinicname='$clinicname',

				  total='$total',

discount='$discount',

need='$need',

paid='$paid',

balance='$balance',

paymentmode='$paymentmode',
chname='$chname',
chno='$chno',
chdate='$chdate' 
where tid='$did'";

$exqquery=mysqli_query($dbcnx, $up) or die("Payments Information Insert error".mysqli_error());				  

}

else

{

$ins="insert into  payments set 

                   patientid='$id',
                   
                   tid='$did',

				   patientname='$patientname',

				   mobileno='$mobileno',

				   appointmentdate='$date-$month-$year',

                 treatmentname='$treatmentname',

				  paymentdate='$paymentdate',

				  doctorname='$doctorname',

				  clinicname='$clinicname',

				  total='$total',

discount='$discount',

need='$need',

paid='$paid',

balance='$balance',

paymentmode='$paymentmode',
chname='$chname',
chno='$chno',
chdate='$chdate'";

$exqquery=mysqli_query($dbcnx, $ins) or die("Payments Information Insert error".mysqli_error());

}

if($exqquery)

{

$emsg="<font color='#009900'>Payments information Successfully Added</font>";





}

}

				  

?>



<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script>

<script type="text/javascript">

    $(function () {

        $("#paymentmode").change(function () {

            if ($(this).val() == "Cheque") {

                $("#paym").show();

            } else {

                $("#paym").hide();

            }

        });

    });

</script>



<script type='text/javascript' src='js/jquery.autocomplete.js'></script>

<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />



<script type="text/javascript">



function Addition3()

{

var resultVal = 0.0;

               $(".amount1").each ( function() {

                   resultVal += parseFloat ( $(this).val().replace(/\s/g,'').replace(',','.'));

                });

                document.getElementById("total1").value=resultVal;





}

function Addition2()

{

   var resultVal = 0.0;

               $(".amount").each ( function() {

                   resultVal += parseFloat ( $(this).val().replace(/\s/g,'').replace(',','.'));

                });

                document.getElementById("subtotal").value=resultVal;



}



function Add()

{

  var a=parseInt(document.getElementById("total1").value);

  var b=parseInt(document.getElementById("discount").value);

   var e=a*b/100; 
  

  document.getElementById("need").value=a-e;

}

function Bal()

{

  var c=parseInt(document.getElementById("total1").value);

  var d=parseInt(document.getElementById("paid").value);

  

  document.getElementById("balance").value=c-d;

}



$().ready(function() {

	

	$("#time").autocomplete("autotime", {

		width: 60,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#time").result(function(event, data, formatted) {

		$("#course_val4").val(data[1]);

	});

});

</script>



<div id="centercontent">

<div class="smallmenu">Add Payment Details</div>

<table width="100%" border="0" cellpadding="0" cellspacing="0">

  <tr>

   

    <td width="73%" class="righttoplarge">&nbsp;</td>

  </tr>

  <tr>

   

   <td align="left" valign="top" class="rightmidlarge">

      <div class="inner_title" ><div style="float:left; width:50%">Add Payment Details</div></div>

<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">

          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>

   <form name="newpatient" action="#" method="post" onsubmit="return validate()">

<input type="hidden" name="action" value="Register"/> 

      

      <table width="100%" border="0" cellpadding="0" cellspacing="5">

        	 <tr>

            <td><strong>Treatment Name</strong><input type="text" name="treatmentname" value="<?php echo $res['treatment'];?>" style="width:200px;font-weight:bold;color:#9999FF;" />&nbsp;&nbsp;

			<strong>Paymentdate</strong><input type="text" class="tcal" name="paymentdate" value="<?php echo date('d-m-Y',strtotime($res['paymentdate']));?>"  style="width:80px;font-weight:bold;color:#9999FF;"/>&nbsp;&nbsp;<strong>Docotorname</strong><select name="doctorname" style="width:200px;font-weight:bold;color:#333333;"><option value="<?php echo $res['doctorname'];?>"><?php echo $res['doctorname'];?></option><?php $docsql=mysqli_query($dbcnx, "select doctorname from doctorinfo where doctorname!='{$res['doctorname']}'") or die("select error".mysqli_error());
			while($doc=mysqli_fetch_array($docsql, MYSQLI_ASSOC))
			{
			echo"<option value='{$doc['doctorname']}'>{$doc['doctorname']}</option>";
			}?></select></td>

			</tr>

			<tr><td>&nbsp;</td></tr>

			<tr>

			<td><strong>Estimate</strong>&nbsp;&nbsp;&nbsp;&nbsp;<input type="text" name="total1"  id = "total1"  style="width:80px;font-weight:bold;color:#9999FF;" onkeyup="Add()" value="<?php $sqla=mysqli_query($dbcnx, "select amount from treatmentdone where id='$did'") or die("select error".mysqli_error());

			$resa=mysqli_fetch_array($sqla, MYSQLI_ASSOC); echo $resa['amount'];?>" readonly=""/>
    			
&nbsp;&nbsp;<strong>Paid Amount</strong>

    <input type="text" name="paid" id="paid" onkeyup="Bal()"  style="width:130px;font-weight:bold;" autocomplete="off"/>&nbsp;&nbsp;<strong>Balance Amount</strong>

   <input type="text" name="balance" id="balance" readonly="readonly" style="width:140px;font-weight:bold;" />&nbsp;&nbsp;<strong>Payment Mode</strong>

  <select name="paymentmode" id="paymentmode" style="width:140px;font-weight:bold;">

	<option value="">Payment Type</option>

	<option value="Card">Card</option>

	<option value="Cash">Cash</option>
	
	<option value="Religare">Religare</option>

	<option value="Cheque">Cheque</option>

	</select></td>

		</tr>

		<tr><td>&nbsp;</td></tr>

			<tr><td></td>



	</tr>

			<tr>

	<td></br><div id="paym" style="display: none">

    Bank Name:

    <input type="text" name="chname" id="chname" style="width:130px;font-weight:bold;" />

	  Cheque Date :

    <input type="text" name="chdate" id="chdate" style="width:130px;font-weight:bold;" />

	Cheque No  :

    <input type="text" name="chno" id="chno" style="width:130px;font-weight:bold;" />

</div></td></tr>	

           <input type="hidden" name="clinicname" value="<?php echo $res['clinicname'];?>" />

		   

           <input type="hidden" name="patientname" value="<?php echo $result['patientname'];?>" />

		

		

           <input type="hidden" name="mobileno" value="<?php echo $result['mobileno'];?>" />

		

			

			<tr>&nbsp;&nbsp;</tr>

			

			<tr>

             <td align="center"><input type="submit"  name="Register" value="Save"  style="width:100px;height:30px;font-weight:bold;"/>&nbsp;&nbsp;<a href="payments_old?patientid=<?php echo $_SESSION['patientid'];?>">

               <input type="button"  name="Close" value="Close" style="width:100px;height:30px;font-weight:bold;" onclick="window.close();" />

             </a></td>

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
