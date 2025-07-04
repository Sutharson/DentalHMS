<?php

session_start();

if(empty($_SESSION['username']))

echo"<script>window.location.href='index'</script>";

if(empty($_SESSION['clinicname']))

echo"<script>window.location.href='index'</script>";

include("config.php");

include('header.php');

error_reporting(1);

$clinicname=$_SESSION['clinicname'];

$str=$clinicname;

$id=$_SESSION['patientid'];

date_default_timezone_set("Asia/Calcutta");

$sql=mysqli_query($dbcnx, "select patientid,patientname,clinicname,age,gender,address,mobileno,createddate from patient_registeration where patientid='$id' and clinicname='$clinicname'") or die("select error".mysqli_error());

$result=mysqli_fetch_array($sql, MYSQLI_ASSOC);

$result1=$result['patientname'];

//echo $result1;

$result2=$result['clinicname'];

$result3=$result['patientid'];

$result4=$result['mobileno'];

//echo $result2;

$patientid=$_POST['patientid'];

$date=$_POST['date'];

$month=$_POST['month'];

$year=$_POST['year'];

$time=$_POST['time'];

 $date1=$_POST['date1'];

  $month1=$_POST['month1'];

  $year1=$_POST['year1'];

$patientname=$_POST['patientname'];

$mobileno=$_POST['mobileno'];

$appointmentdate=$_POST['appointmentdate'];

$treatmentname=$_POST['treatmentname'];

$doctorname=$_POST['doctorname'];

$total=$_POST['total'];

$discount=$_POST['discount'];

$need=$_POST['need'];

$paid=$_POST['paid'];

$balance=$_POST['balance'];

$paymentmode=$_POST['paymentmode'];

$paymentdate=$_POST['paymentdate'];

date_default_timezone_set('Asia/Calcutta');

$sql1=mysqli_query($dbcnx, "select patientid,appointmentdate,time,treatmentname from payments where appointmentdate='$date-$month-$year' and time='$time' and treatmentname='$treatmentname' and patientid='$id'") or die("select error".mysqli_error());

$res=mysqli_num_rows($sql1);

if(isset($_POST['submit'])  && $res>0) 

{

$ins=" payments set

appointmentdate='$date-$month-$year',

time='$time',

treatmentname='$treatmentname',

doctorname='$doctorname',

patientname='$result1',

mobileno='$result4',

paymentdate='$paymentdate',

clinicname='$str',

total='$total',

discount='$discount',

need='$need',

paid='$paid',

balance='$balance',

paymentmode='$paymentmode' where patientid='$result3'



";

$exqquery=mysqli_query($dbcnx, $ins) or die("Update error".mysqli_error());

}

else

{

}

if(isset($_GET['action'])=="delete")

{

$did=$_GET['patientid'];

$did1=$_GET['paymentid'];



$sql="delete from payments where patientid='$did' and paymentid='$did1'";

$exqquery1=mysqli_query($dbcnx, $sql) or die("delete error".mysqli_error());

}

if($exqquery1)

{

echo "<script>window.location.href='payments?id='$did'</script>";

}

?>

<script type='text/javascript' src='js/jquery.autocomplete.js'></script>

<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />



<script type="text/javascript">

$().ready(function() {

	$('#payments').addClass('active');

	$("#course").autocomplete("get_course_list1", {

		width: 240,

		matchContains: true,

		mustMatch:false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#course").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});

});

$().ready(function() {

	

	$("#date").autocomplete("autodate", {

		width: 40,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#date").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});

});

$().ready(function() {

	

	$("#month").autocomplete("automonth", {

		width: 90,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#month").result(function(event, data, formatted) {

		$("#course_val1").val(data[1]);

	});

});

$().ready(function() {

	

	$("#year").autocomplete("autoyear", {

		width: 60,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#year").result(function(event, data, formatted) {

		$("#course_val2").val(data[1]);

	});

});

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

	

	$("#date1").autocomplete("autodate", {

		width: 40,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#date1").result(function(event, data, formatted) {

		$("#course_val21").val(data[1]);

	});

});

$().ready(function() {

	

	$("#month1").autocomplete("automonth", {

		width: 90,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#month1").result(function(event, data, formatted) {

		$("#course_val31").val(data[1]);

	});

});

$().ready(function() {

	

	$("#year1").autocomplete("autoyear", {

		width: 100,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#year1").result(function(event, data, formatted) {

		$("#course_val41").val(data[1]);

	});

});

</script>

  <script>

        $(document).ready ( function () {

            $("#btn1").click ( function () {

              var resultVal = 0.0;

               $(".test").each ( function() {

                   resultVal += parseFloat ( $(this).val().replace(/\s/g,'').replace(',','.'));

                });

                alert ( resultVal );  

            });

        });

    </script>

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

  

  document.getElementById("need").value=a * (100-b)/100;

}

function Bal()

{

  var c=parseInt(document.getElementById("need").value);

  var d=parseInt(document.getElementById("paid").value);

  

  document.getElementById("balance").value=c-d;

}





</script>







<?php include('menu_admin_patient.php');?>

<link rel="stylesheet" type="text/css" href="style/tcal.css" />

<script type="text/javascript" src="js/tcal.js"></script>

<div id="centercontent">

<div class="smallmenu"> <a href="pat_index" style="text-decoration:none;color:#000">Home</a> >>Payments &nbsp;&nbsp; <a href="pat_search" style="text-decoration:none"><img src="images/icon/1355738418_search.png" width="25" height="25" title="Old patient"/></a>&nbsp;&nbsp;&nbsp;<a href="totalpatientreport" style="text-decoration:none"><img src="images/icon/1366210170_User Info.png" width="25" height="25"  title="Patient Total Profile"/></a>&nbsp;&nbsp;&nbsp;<a href="pendingcases" style="text-decoration:none"><img src="images/icon/pending.jpg" width="25" height="25"  title="Pending Cases"/></a>&nbsp;<a href="main" style="text-decoration:none"><img src="images/homeicon.png" height="25" width="25"  title="Main Page"  /></a>&nbsp;<a  style="cursor:pointer" onClick="window.open('profile?id=<?php echo $_SESSION['patientid'];?>','popup','width=1200,height=650,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/useredit.jpg" height="25" width="25"  title="update patient profile information"/></a></div>

<div class="gobackbutton"><a href="newpatient" style="text-decoration:none"><img src="images/icon/1355738137_contact-new.png" height="25" width="25"  title="New Patient"/></a>   &nbsp;<a style="float:right" href="javascript:history.go(-1)">



          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>  

		   



<table width="100%" border="0" cellpadding="0" cellspacing="0">

  <tr>

   

    <td width="73%" class="righttoplarge">&nbsp;</td>

  </tr>

  <tr>





   <td align="left" valign="top" class="rightmidlarge">

   

   <div class="inner_title" ><div style="float:left; width:35%">Payment Details</div><div  style="float:left; width:65%">

  

  <table width="100%" border="0" cellpadding="0" cellspacing="5">

           <tr>

         <td style="width:50%" align="center"><b><?php echo $result['patientid'];?></b>&nbsp;&nbsp;<b><?php echo $result['patientname'];?></b></td>

           <td style="width:25%" align="center"><b><?php echo $result['age'];?>  <strong> / </strong> <?php echo $result['gender'];?></b></td>

                        <td style="width:25%" align="center"><b><?php echo date('d-m-Y',strtotime($result['createddate']));?></b></td>

           </tr>

       </table>

       </div></div>

	   

  <form  action=""  method="post">

		
 <div align="left"><strong>Treatment Done</strong></div>

	 
		<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;' >
  <tr class="headtr">
            <td width="20%" class="heading1">&nbsp;Date</td>
	      <td width="30%" class="heading1">&nbsp;Treatment Name</td>
		   <td width="30%" class="heading1">&nbsp;Doctor Name</td>
		     <td width="10%" class="heading1">&nbsp;Amount</td>
		    <td width="10%" class="heading1">&nbsp;Add</td>
	  
  </tr>
 
  <?php
    include 'config.php';
	$patientid=$_SESSION['patientid'];
		 
		mysqli_query($dbcnx, "DROP TABLE totaltreatmentdone");

if(isset($_POST['name']))

    $names = explode(" ", $_POST['name']);
   
				 
	  $query1 ="create table totaltreatmentdone(select * from treatmentdone  where  patientid = '$patientid' order by id desc)";
  $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());
  
   $tbl_name="totaltreatmentdone";    

     $targetpage = "payments"; 

	 include("pagefunction.php");
	 

   $check=mysqli_num_rows($result);
  if($check==0)
						{
					
		              
		                 }else{	
while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))
{
$id=$fet['id'];
$patientid=$fet['patientid'];
$doctorname=$fet['doctorname'];
$_SESSION['doctorname']=$doctorname;
$treatmentname=$fet['treatment'];
$_SESSION['treatmentname']=$treatmentname;
$paymentdate=date('d-m-Y',strtotime($fet['paymentdate']));
$amount=$fet['amount']
   ?> <tr class='headinnertr'>
                                            
											<td class='headinnerpad'><?php echo $paymentdate;?></td>										   
										   <td class='headinnerpad' ><?php echo $treatmentname; $cnt =substr_count($treatmentname, '<br />'); $count=$cnt+1; ?></td>
										    <td class='headinnerpad' ><?php  echo $doctorname ?></td>
											 <td class='headinnerpad' ><?php  echo $amount; ?></td>
										    									   
										      <td class='headinnerpad' ><a href="#" onClick="window.open('addpayment?patientid=<?php echo $_SESSION['patientid'];?>&id=<?php echo $id;?>','popup','width=1200,height=550,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');"><img src="images/add.png" height="18" width="18" /></a></td>
											 
										 						 	
														 	
										
								</tr><?php
  
  
 
 }}  ?>
  <tr><td colspan="3"></td>
 <td></td></tr>
			
        </table>
		<?=$pagination ?>
		<br />
		<center> <? if($Msg!='') echo $Msg; ?></center>
<br />


		

		<table width="100%" align="center">

<!--<tr align="center">

<td colspan="3"></td>

</tr>

  <input type="hidden" name="treatmentname" value="<?php echo $_SESSION['treatmentname'];?>" />

   <input type="hidden" name="doctorname" value="<?php echo $_SESSION['doctorname'];?>" />

   <input type="hidden" name="mobileno" value="<?php echo $result4;?>" />

     <tr>

	   <td></td>

    <td><strong>Date</strong></td>

    <td><input type="text" name="date1"  id="date1" value="<?php echo date('d');?>" style="font-weight:bold;width:30px" placeholder="Date"/><input type="hidden" class="course_val21" id="course_val21"  /><input type="text" name="month1"  id="month1" value="<?php echo date('m');?>" style="font-weight:bold;width:35px" placeholder="Month"/><input type="hidden" class="course_val31" id="course_val31" /><input type="text" name="year1"  id="year1" value="<?php echo date('Y');?>" style="font-weight:bold;width:50px" placeholder="Year"/><input type="hidden" class="course_val41" id="course_val41" /></td>

  </tr>

  <tr>

    <td width="10">&nbsp;</td>

    <td width="318"><strong>Estimate</strong></td>

    <td width="292"><input type="text" name="total1"  id = "total1"  style="width:140px;font-weight:bold;" onkeyup="Add()" readonly=""/></td>

  

    <td width="212"><strong>Discount</strong></td>

    <td width="438"><select name="discount" id="discount" onchange="Add()"  style="width:140px;font-weight:bold;" onkeyup="Add()">

    			<option value="0" >---Select---</option>

				<option value="0" selected="selected">Nil</option>

				<option value="2" >2%</option> 

				<option value="3" >3%</option>

				<option value="5" >5%</option>

				<option value="10" >10%</option>

				<option value="N">Full Discount</option>

			</select></td>

  </tr>

  <tr>

    <td>&nbsp;</td>

    <td><strong>Need to PAY</strong></td>

    <td><input type="text" name="need" id="need"  onkeyup="Bal()" style="width:140px;font-weight:bold" readonly="" /></td>

  

    <td><strong>Total Paid Amount</strong></td>

    <td><input type="text" name="paid" id="paid" onkeyup="Bal()"  style="width:130px;font-weight:bold;"/></td>

  </tr>

  <tr>

    <td>&nbsp;</td>

    <td><strong>Balance Amount</strong></td>

    <td><input type="text" name="balance" id="balance" readonly="readonly" style="width:140px;font-weight:bold;" /></td>

   

    <td><strong>Payment Mode</strong></td>

    <td><select name="paymentmode" id="paymentmode" style="width:140px;font-weight:bold;">

	<option value="">Payment Type</option>

	<option value="Card">Card</option>

	<option value="Cash">Cash</option></select></td>

  </tr>

  <tr>

    <td>&nbsp;</td>

  <td>&nbsp;&nbsp;</td>

  <td></td>

  </tr>-->

  <tr>

    <td colspan="2" align="center">&nbsp;</td>

         <td align="center"> Back<a href="fixappointments?id=<?php echo $_SESSION['patientid'];?>" style="text-decoration:none;color:#FFFFFF"><img src="images/icon/back.png" title="Back" height="30" width="30"/></a>&nbsp;&nbsp; 

         &nbsp;&nbsp;Next<a href="patient_bill?id=<?php echo $_SESSION['patientid'];?>" style="text-decoration:none;color:#FFFFFF"><img src="images/icon/next.png" title="Next" height="30" width="30" /></a></td>

  </tr>

</table>

   

</form>

<br />

<div  align="center"><font color="#009966"><strong>*After Closing add payment window please refresh this page</strong></font>

<div align="right"><button href="#collapse1" class="nav-toggle"><img src="images/viewdetails.png" height="18" width="18" title="View details" /></button><a href="paymentprint?patientid=<?php echo $_SESSION['patientid'];?>" style="text-decoration:none"><img src="images/printer.png" height="18" width="18" /></a></div>

<div id="collapse1" style="display:block">

				<p>

				

<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>

  <tr class="headtr">

    

	      <td width="30%" class="heading1">&nbsp;Treatment Name</td>

		   <td width="20%" class="heading1">&nbsp;Date</td>

		   <td width="25%" class="heading1">&nbsp;Doctor Name</td>

		   <td width="10%" class="heading1">&nbsp;Paid</td>

		    <td width="10%" class="heading1">&nbsp;Balance</td>

			 <td width="10%" class="heading1">&nbsp;Update</td>

			 <td width="10%" class="heading1">&nbsp;Delete</td>

	  

  </tr>

 

  <?php

   include 'config.php';

    mysqli_query($dbcnx, "DROP TABLE totalpayments");

if(isset($_POST['name']))

    $names = explode(" ", $_POST['name']);

	$patientid=$_SESSION['patientid'];

		  $query1 ="create table totalpayments(select paymentid,patientid,treatmentname,appointmentdate,doctorname,paid,balance,paymentmode,paymentdate,clinicname from payments where patientid = '$patientid' order by paymentid desc)";

		 $result=mysqli_query($dbcnx, $query1)or die("create table error".mysqli_error());

	    $tbl_name="totalpayments"; 

	$targetpage = "payments"; 

	  include("pagefunction.php");   

    $check=mysqli_num_rows($result);

  if($check==0)

						{

					

		              

		                 }else{	

while($fet2 = mysqli_fetch_array($result, MYSQLI_ASSOC))

{

$paymentid=$fet2['paymentid'];

$patientid=$fet2['patientid'];

$doctorname=$fet2['doctorname'];

$treatmentname=$fet2['treatmentname'];

$appointmentdate=str_replace('01-01-1970','-',$fet2['appointmentdate']);

$paid=$fet2['paid'];

$balance=$fet2['balance'];

$paymentmode=$fet2['paymentmode'];

$paymentdate=date('d-m-Y',strtotime($fet2['paymentdate']));

  echo" <tr class='headinnertr'>

                                            

																					   

										   <td class='headinnerpad'>$treatmentname</td>

										     <td class='headinnerpad'>$paymentdate</td>

										    <td class='headinnerpad'>$doctorname</td>

										     <td class='headinnerpad'>$paid</td>

											 <td class='headinnerpad'>$balance</td>

											 <td class='headinnerpad'><a href=\"payments_edit?patientid=$patientid&paymentid=$paymentid\"><img src='images/1349441595_document_edit.png' height='18' width='18'></a></td>&nbsp;&nbsp;

										  <td class='headinnerpad'><a href=\"payments?action=delete&patientid=$patientid&paymentid=$paymentid\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>	

														 	

										

	</tr>";

  

  

 

 }}  ?>

  

			

        </table>
		
		<?=$pagination ?>
		</p></div>

 

   </td>

   </tr>

  

  <tr>

  

    <td class="rightbotlarge">&nbsp;</td>

  </tr>

  

</table>



</div>

<?php include("footer.php");?>