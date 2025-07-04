<?php

session_start();

error_reporting(1);

$username=$_SESSION['username'];

$clinicname=$_SESSION['clinicname'];

include('config.php');

include('header.php');

$did=$_GET['id'];

date_default_timezone_set("Asia/Calcutta");

$id=$_GET['patientid'];

$sql=mysqli_query($dbcnx, "select * from treatmentplan where id='$did'") or die("select error".mysqli_error());

$res=mysqli_fetch_array($sql, MYSQLI_ASSOC);

$payment=$_POST['payment'];
$discount=$_POST['discount'];
$fpayment=$_POST['fpayment'];


if(isset($_POST['action'])=="Register")

{

$up="update treatmentplan set 

                 payment='$payment',
				 
				 discount='$discount',
				 
				 fpayment='$fpayment'
				 
				 where id='$did'";

$exqquery=mysqli_query($dbcnx, $up) or die("Estimate Information Insert error".mysqli_error());				  

}


if($exqquery)

{

$emsg="<font color='#009900'>Estimate information Successfully Added</font>";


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



function Add()

{

  var a=parseInt(document.getElementById("total1").value);

  var b=parseInt(document.getElementById("discount").value);

   var e=a-b; 
  
 if(document.getElementById("discount").value=='')
  {
  document.getElementById("need").value=a;
  }
  else
  {
  document.getElementById("need").value=e;
  }

}

function Bal()

{

  var c=parseInt(document.getElementById("need").value);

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

$().ready(function() {

	

	$("#doctorname").autocomplete("autodoctor", {

		width:190,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#doctorname").result(function(event, data, formatted) {

		$("#course_val5").val(data[1]);

	});

});


</script>



<div id="centercontent">



<table width="100%" border="0" cellpadding="0" cellspacing="0">

  <tr>

   

    <td width="73%" class="righttoplarge">&nbsp;</td>

  </tr>

  <tr>

   

   <td align="left" valign="top" class="rightmidlarge">

      <div class="inner_title" ><div style="float:left; width:50%">Add Estimate Details</div></div>

<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">

          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>

   <form name="newpatient" action="#" method="post" onsubmit="return validate()">

<input type="hidden" name="action" value="Register"/> 

      

      <table width="100%" border="0" cellpadding="0" cellspacing="5">

        	 <tr>

            <td><strong>Treatment Name</strong><input type="text" name="treatmentname" value="<?php echo $res['treatmentname'];?>" style="width:200px;font-weight:bold;color:#9999FF;" />
            &nbsp;&nbsp;

			<strong>Date</strong>
			<input type="text_box" class="tcal" name="paymentdate" value="<?php echo date('d-m-Y',strtotime($res['treatmentdate']));?>"  style="width:80px;font-weight:bold;color:#9999FF;"/>&nbsp;&nbsp;<strong>Docotorname</strong><select name="doctorname"  style="width:200px;font-weight:bold;color:#666666;"><option value="<?php echo $res['doctorname'];?>"><?php echo $res['doctorname'];?></option><?php $docsql=mysqli_query($dbcnx, "select doctorname from doctorinfo where status='Active'")or die("select error".mysqli_error()); while($docdata=mysqli_fetch_array($docsql, MYSQLI_ASSOC))
			{
			echo"<option value='{$docdata['doctorname']}'>{$docdata['doctorname']}</option>";
			}?>
			</select></td>

			</tr>

			<tr><td>&nbsp;</td></tr>

			<tr>

			<td><strong>Estimate</strong>&nbsp;&nbsp;&nbsp;&nbsp; <?php $trt=$res['treatmentname']; $aut=$res['auto_value'];  if($trt=='Surgery' || $trt=='Laser' || $aut=='removal partial denture' || $trt=='Esthetic' || $aut=='Precision Attachment' || $trt=='Extraction' || $trt=='Scaling' || $aut=='pedo filling' || $aut=='splinting metal' || $aut=='c and b bonding' || $aut=='composite' || $aut=='fiber' || $aut=='denture repair' || $aut=='retainer' || $trt=='Suture Removal' || $aut=='soft splint' || $aut=='implant supported overdenture' || $aut=='tooth supported overdenture' || $aut=='pfm with 15 yrs warranty'){?><input type="text" name="payment"  id= "total1"  style="width:80px;font-weight:bold;color:#9999FF;" onkeyup="Add()" value="<?php echo $res['amount'];?>"><?php }else{?><input type="text" name="payment"  id= "total1"  style="width:80px;font-weight:bold;color:#9999FF;" onkeyup="Add()" value="<?php echo $res['amount'];?>"  readonly/><?php }?>&nbsp;&nbsp;<strong>Discount</strong>

    <input type="text" name="discount" id="discount" onchange="Add()" value="0"  style="width:140px;font-weight:bold;color:#9999FF;" onkeyup="Add()">

	
    			

			&nbsp;&nbsp;<strong>Need to PAY</strong>

    <input type="text" name="fpayment" id="need" style="width:140px;font-weight:bold;color:#9999FF;"  value="<?php echo $res['amount'];?>" readonly="" /></td>

		</tr>

		<tr><td>&nbsp;</td></tr>

			

			<tr>

	

           <input type="hidden" name="clinicname" value="<?php echo $res['clinicname'];?>" />

		   

           <input type="hidden" name="patientname" value="<?php echo $result['patientname'];?>" />

		

		

           <input type="hidden" name="mobileno" value="<?php echo $result['mobileno'];?>" />

		

			
			

			<tr>

             <td align="center"><input type="submit"  name="Register" value="Save"  style="width:100px;height:30px;font-weight:bold;"/>&nbsp;&nbsp;<a href="treatment_done_old?patientid=<?php echo $_GET['patientid'];?>">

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
