<?php
session_start();

include 'config.php';
$id=$_GET['patientid'];
date_default_timezone_set("Asia/Calcutta");
$sql=mysqli_query($dbcnx, "select treatment from treatmentdone where treatment LIKE '%OPG%' and patientid='$id'") or die("select error".mysqli_error());
$sql2=mysqli_query($dbcnx, "select treatment from treatmentdone where `treatment` LIKE  '%IOPA%' and patientid='$id'") or die("select error".mysqli_error());
//echo "SELECT * FROM  `treatmentdone` WHERE  `treatment` LIKE  '%OPG%' OR `treatment` LIKE  '%IOPA%' and patientid='$id' ";
$result=mysqli_fetch_array($sql, MYSQLI_ASSOC);
$result1=mysqli_num_rows($sql);
//echo $result1;
$result=mysqli_fetch_array($sql2, MYSQLI_ASSOC);
$result2=mysqli_num_rows($sql2);
//echo $result2;
$result3 = $result1 + $result2 ;

if($result3 != '0')
{


$sql=mysqli_query($dbcnx, "select pat_name from image where patientid='$id'") or die("select error".mysqli_error());
//echo "select pat_name from image where patientid='$id' ";
$result=mysqli_fetch_array($sql, MYSQLI_ASSOC);
$result1=mysqli_num_rows($sql);
//echo $result1;

if($result1 == '0')
{
echo("<SCRIPT LANGUAGE='JavaScript'>
    window.alert(' Kindly Upload the patient OPG OR RVG Images')
    window.location.href='patient_xray_photos_old?patientid=$id';
    </SCRIPT>");
//header('Location: patient_xray_photos_old.php');
//exit;
}
}
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
include("config.php");
include('header.php');
$clinicname=$_SESSION['clinicname'];
$str=$clinicname;
$id=$_GET['patientid'];
$_SESSION['patientid']=$_GET['patientid'];
$sql=mysqli_query($dbcnx, "select patientid,patientname,clinicname,age,gender,address,mobileno,createddate from patient_registeration where patientid='$id' and clinicname='$clinicname'") or die("select error".mysqli_error());
$result=mysqli_fetch_array($sql, MYSQLI_ASSOC);
$result1=$result['patientname'];
//echo $result1;
$result2=$result['clinicname'];
$result3=$result['patientid'];
$result4=$result['mobileno'];
//echo $result2;

if (isset($_POST["patientid"], $_POST["date"],$_POST["month"],$_POST["year"]
,	$_POST["time"],	$_POST["date1"],	$_POST["month1"],	$_POST["year1"],	$_POST["patientname"]
,	$_POST["mobileno"],	$_POST["appointmentdate"],	$_POST["treatmentname"],	$_POST["doctorname"],	$_POST["total"]
,	$_POST["discount"],	$_POST["need"],	$_POST["paid"],	$_POST["balance"],	$_POST["paymentmode"]
,	$_POST["paymentdate"])) {
	$patientid= $_POST["patientid"];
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
  
}


date_default_timezone_set('Asia/Calcutta');
//$sql1=mysqli_query($dbcnx, "select patientid,appointmentdate,time,treatmentname from payments where appointmentdate='$date-$month-$year' and time='$time' and treatmentname='$treatmentname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if(isset($_POST['submit'])&&  $res>0)
{
}
else if(isset($_POST['submit'])  && $res==0) 
{
$ins="insert into payments set
patientid='$result3',
appointmentdate='$date-$month-$year',
time='$time',
treatmentname='$treatmentname',
doctorname='$doctorname',
patientname='$result1',
mobileno='$result4',
paymentdate='$date1-$month1-$year1',
clinicname='$str',
total='$total',
discount='$discount',
need='$need',
paid='$paid',
balance='$balance',
paymentmode='$paymentmode'

";
$exqquery=mysqli_query($dbcnx, $ins) or die("insert error".mysqli_error());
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
if(isset($exqquery1))
{
echo "<script>window.location.href='payments_old?patientid='$did'</script>";
}
?>

<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<script type="text/javascript">
$().ready(function() {
	$('#payment').addClass('active');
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
<?php include('menu_admin_patient_old.php');?>
<div id="centercontent">
<div class="smallmenu"><a href="pat_index" style="text-decoration:none;color:#000">Home</a> >> Payments <a href="pat_search" style="text-decoration:none"><img src="images/icon/1355738418_search.png" width="25" height="25" title="Old patient"/></a>&nbsp;&nbsp;&nbsp;<a href="totalpatientreport" style="text-decoration:none"><img src="images/icon/1366210170_User Info.png" width="25" height="25"  title="Patient Total Profile"/></a>&nbsp;&nbsp;&nbsp;<a href="pendingcases" style="text-decoration:none"><img src="images/icon/pending.jpg" width="25" height="25"  title="Pending Cases"/></a>&nbsp;<a href="main" style="text-decoration:none"><img src="images/homeicon.png" height="25" width="25"  title="Main Page"  /></a>&nbsp;<a  style="cursor:pointer" onClick="window.open('profile_old?patientid=<?php echo $_GET['patientid'];?>','popup','width=1200,height=650,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/useredit.jpg" height="25" width="25"  title="update patient profile information"/></a></div>
<div class="gobackbutton"><a href="newpatient" style="text-decoration:none"><img src="images/icon/1355738137_contact-new.png" height="25" width="25"  title="New Patient"/></a><a style="float:right" href="javascript:history.go(-1)">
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

		<br />
		<strong>Treatment Done</strong>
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
	
		mysqli_query($dbcnx, "DROP TABLE totaltreatmentdone");

if(isset($_POST['name']))

    $names = explode(" ", $_POST['name']);
   
$id = $_GET['patientid'];

	$clinicname=$_SESSION['clinicname'];

  $query1 ="create table totaltreatmentdone(select id,patname,patientid,treatment,teeth,note_other,auto_value,paymentdate,doctorname,clinicname,amount from treatmentdone where patientid='$id' order by id desc)";


   $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());
   
    $tbl_name="totaltreatmentdone";    

     $targetpage = "payments_old"; 

	 include("oldpagefunction.php");
	 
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
										    									   
										      <td class='headinnerpad' ><a href="#" onClick="window.open('addpayment_old?patientid=<?php echo $_GET['patientid'];?>&id=<?php echo $id;?>','popup','width=1200,height=550,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');"><img src="images/add.png" height="18" width="18" /></a></td>
											 
										 						 	
														 	
										
								</tr><?php
  
  
 
 }}  ?>
  <tr><td colspan="3"></td>
 <td></td></tr>
			
        </table>
		
<?=$pagination ?>

		<br />
		
		
   
</form>
<br />
<div align="center" > 
<font color="#009966"><strong>*After Closing add payment window please refresh this page</strong></font>
<div align="right"><button href="#collapse1" class="nav-toggle"><img src="images/viewdetails.png" height="18" width="18" title="View details" /></button><a href="paymentprint?patientid=<? echo $_GET['patientid'];?>" style="text-decoration:none" target="_blank"><img src="images/printer.png" height="18" width="18" /></a></div>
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
	$patientid=$_GET['patientid'];
		  $query1 ="create table totalpayments(select paymentid,patientid,treatmentname,appointmentdate,doctorname,paid,balance,paymentmode,paymentdate from payments where patientid = '$patientid' order by paymentid desc)";
		 $result=mysqli_query($dbcnx, $query1)or die("create table error".mysqli_error());
	    $tbl_name="totalpayments"; 
	$targetpage = "payments_old"; 
	  include("oldpagefunction.php");   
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
$appointmentdate=str_replace('01-01-70','-',$fet2['appointmentdate']);
$paid=$fet2['paid'];
$balance=$fet2['balance'];
$paymentmode=$fet2['paymentmode'];
$paymentdate=date('d-m-y',strtotime($fet2['paymentdate']));
echo "<tr class='headinnertr'>
                                            
																					   
										   <td class='headinnerpad'>$treatmentname</td>
										     <td class='headinnerpad'>$paymentdate</td>
										    <td class='headinnerpad'>$doctorname</td>
										     <td class='headinnerpad'>$paid</td>
											 <td class='headinnerpad'>$balance</td>
											 <td class='headinnerpad'><a href=\"payments_edit_old?patientid=$patientid&paymentid=$paymentid\"><img src='images/1349441595_document_edit.png' height='18' width='18'></a></td>&nbsp;&nbsp;
										  <td class='headinnerpad'><a href=\"payments_old?action=delete&patientid=$patientid&paymentid=$paymentid\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; } else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'> </a></td>
														 	
										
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