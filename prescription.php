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

$id=$_SESSION['patientid'];

date_default_timezone_set("Asia/Calcutta");

$sql=mysql_query("select patientid,patientname,clinicname,age,gender,address,mobileno,createddate from patient_registeration where patientid='$id' and clinicname='$clinicname'") or die("select error".mysql_error());



//echo "select patientid,patientname,clinicname,age,gender,address,mobileno,createddate from patient_registeration where patientid='$id' and clinicname='$clinicname'";



$result=mysql_fetch_array($sql);

$result1=$result['patientname'];

//echo $result1;

$result2=$result['clinicname'];

//echo $result2;

$patientid=$_REQUEST['patientid'];

$patientname=$_REQUEST['patientname'];

$clinicname=$_REQUEST['clinicname'];

$no=$_REQUEST['no'];

$morning=$_REQUEST['morning'];

$afternoon=$_REQUEST['afternoon'];

$evening=$_REQUEST['evening'];

$SOS=$_REQUEST['SOS'];

$days=$_REQUEST['days'];

$notes=$_REQUEST['notes'];

$medicinename=$_REQUEST['medicinename'];

$Add=$_GET['action'];

//echo $Add;

$NOVACLOX = $_REQUEST['NOVACLOX'];

$FLAGYL = $_REQUEST['FLAGYL'];

$MOXIKIND = $_REQUEST['MOXIKIND'];

$HIFENAC = $_REQUEST['HIFENAC'];

//echo $NOVACLOX;

//$sql1=mysql_query("select patientid,patientname,clinicname,medicinename,no,morning,afternoon,evening,SOS,days,notes from prescription where patientid = '$id' and  patientname = '$result1' and clinicname='$result2' and  medicinename = '$medicinename' and  no = '$no' and morning = '$morning' and afternoon = '$afternoon' and evening = '$evening' and SOS='$SOS' and days = '$days' and notes = 'afterfood'") or die("select error".mysql_error());

//echo "select patientid,patientname,clinicname,medicinename,no,morning,afternoon,evening,SOS,days,notes from prescription where patientid = '$id' and  patientname = '$result1' and clinicname='$result2' and  medicinename = '$medicinename' and  no = '$no' and morning = '$morning' and afternoon = '$afternoon' and evening = '$evening' and SOS='$SOS' and days = '$days' and notes = 'afterfood'";

//$res=mysql_num_rows($sql1);

//echo $res;

 if($Add == 'Add' && $medicinename != '')

{

$qry = "insert into prescription set patientid = '$id', patientname = '$result1',clinicname='$result2', medicinename = '$medicinename', no = '$no', morning = '$morning', afternoon = '$afternoon', evening = '$evening', SOS='$SOS',days = '$days', notes = 'afterfood'";



//echo "insert into prescription set patientid = '$id', patientname = '$result1',clinicname='$result2', medicinename = '$medicinename', no = '$no', morning = '$morning', afternoon = '$afternoon', evening = '$evening', SOS='$SOS',days = '$days', notes = 'afterfood'";

	$exqquery=mysql_query($qry) or die("insert error".mysql_error());

}	





$sql2=mysql_query("select medicinename,clinicname from medicineinfo where medicinename='$medicinename'  and clinicname='$clinicname'") or die("select error".mysql_error());

$res=mysql_num_rows($sql2);

if($exqquery && $res>0)

{

}

else if($exqquery && $res==0)

{

$ins="insert into medicineinfo set

                 

				  medicinename='$medicinename',

				  clinicname='$clinicname',

				  createddate=date('d-m-y'),

				  createdperson='$username',

				  status='Active'";

$exqquery3=mysql_query($ins) or die("insert error".mysql_error());

}

else

{

}				  





if(isset($_GET['action'])=="submit")

{

$did=$_GET['patientid'];

$did1=$_GET['id'];



$sql="delete from prescription where patientid='$did' and id='$did1'";

$exqquery1=mysql_query($sql) or die("delete error".mysql_error());

}

if($exqquery1 || $exqqueryn || $exqqueryf || $exqquerym || $exqqueryh)

{

echo "<script>window.location.href='prescription?id='$did'</script>";

}

?>

<script type='text/javascript' src='js/jquery.autocomplete.js'></script>

<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />

  



 

<script type="text/javascript">

$().ready(function() {

 $('#prescription').addClass('active');	

	$("#medicinename").autocomplete("automedicinename", {

		width: 860,

		matchContains: true,

		mustMatch: false,

		//minChars: 0,

		//multiple: true,

		//highlight: false,

		//multipleSeparator: ",",

		selectFirst: false

	});

	

	$("#medicinename").result(function(event, data, formatted) {

		$("#course_val").val(data[1]);

	});

});

</script>

 		

		





<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>

<script type="text/javascript" src="jquery.valid ate.min.js"></script>

<style>

.error {

    color: #FB3A3A;

    display: inline-block;

    

	padding: 0;

    text-align: left;

   

}

</style>

<script type="text/javascript" src="js/validation.js"></script>



<?php include('menu_admin_patient.php');?>



<div id="centercontent">





<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a>Prescription<a href="pat_search" style="text-decoration:none"><img src="images/icon/1355738418_search.png" width="25" height="25" title="Old patient"/></a>&nbsp;&nbsp;&nbsp;<a href="totalpatientreport" style="text-decoration:none"><img src="images/icon/1366210170_User Info.png" width="25" height="25"  title="Patient Total Profile"/></a>&nbsp;&nbsp;&nbsp;<a href="pendingcases" style="text-decoration:none"><img src="images/icon/pending.jpg" width="25" height="25"  title="Pending Cases"/></a>&nbsp;<a href="main" style="text-decoration:none"><img src="images/homeicon.png" height="25" width="25"  title="Main Page"  /></a>&nbsp;<a  style="cursor:pointer" onClick="window.open('profile?patientid=<? echo $_SESSION['patientid'];?>','popup','width=1200,height=650,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/useredit.jpg" height="25" width="25"  title="update patient profile information"/></a></div>

<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">

          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>  

 

<table width="100%" border="0" cellpadding="0" cellspacing="0">

  <tr>

    <td width="73%" class="righttoplarge">&nbsp;</td>

  </tr>

  <tr>



   <td align="left" valign="top" class="rightmidlarge">

   

   <div class="inner_title" ><div style="float:left; width:35%">Prescription</div><div  style="float:left; width:65%">

  

  <table width="100%" border="0" cellpadding="0" cellspacing="5">

           <tr>

         <td style="width:50%" align="center"><b><? echo $result['patientid'];?></b>&nbsp;&nbsp;<b><? echo $result['patientname'];?></b></td>

           <td style="width:25%" align="center"><b><? echo $result['age'];?>  <strong> / </strong> <? echo $result['gender'];?></b></td>

                        <td style="width:25%" align="center"><b><? echo date('d-m-Y',strtotime($result['createddate']));?></b></td>

           </tr>

       </table>

       </div></div><br />

	

   <form name="cms" id="cms" action="#" methevening="post" onSubmit="return sayHello()">

<input type="hidden" name="action" value="Add"/>

<input type="hidden"  name="patientid" id="patientid" value="<?php echo $_SESSION['patientid']; ?>"/>





 

 <table width="100%" border="0" cellpadding="0" cellspacing="5">

        

			

			 <tr>

            <td><strong>Rx</strong></td>

            <td><label>

             <textarea name="medicinename" rows="2" cols="10"  id="medicinename" style="width:850px;font-weight:bold;color:#9999FF;"  placeholder="Medicine Name"></textarea>

			

			

            </label>&nbsp;&nbsp;&nbsp;<a href="" onclick="window.open('pop','popup','width=825,height=290,scrollbars=no,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280'); return false"><img src="images/1349441595_document_edit.png" height="18" width="18"></a></td>

            

          </tr>

			 <tr><td>&nbsp;&nbsp;</td>

		  </tr>

			<!--<tr>

            <td height="33"><strong>no's</strong></td>

            <td>

              <input type="text" name="no" value="" maxlength="2" style="width:30px;font-weight:bold;color:#9999FF;"/>&nbsp;&nbsp;<strong>Days</strong>&nbsp;&nbsp;&nbsp;&nbsp;<strong>morning</strong><input type="checkbox" name="morning" value="morning">&nbsp;&nbsp;<strong>afternoon</strong><input type="checkbox" name="afternoon" value="afternoon">&nbsp;&nbsp;<strong>evening</strong><input type="checkbox" name="evening" value="evening">&nbsp;&nbsp;<strong>SOS</strong><input type="checkbox" name="SOS" value="SOS"> &nbsp;&nbsp;<strong>Notes</strong>&nbsp;&nbsp;<textarea name="notes"  style="width:500px;height:20px;font-weight:bold;color:#9999FF;" value=""></textarea>

            </td>

          </tr>-->

          

          

          

          <tr>

            <td height="33"><strong>no's</strong></td>

            <td>

              <input type="text" name="no" value="" maxlength="2" style="width:30px;font-weight:bold;color:#9999FF;"/>&nbsp;&nbsp;<strong>Days</strong>&nbsp;&nbsp;<input type="text" name="days"  maxlength="2" style="width:50px;font-weight:bold;color:#9999FF;" />&nbsp;&nbsp;<strong>MORNING</strong><input type="checkbox" name="morning" value="1">&nbsp;&nbsp;<strong>AFTERNOON</strong><input type="checkbox" name="afternoon" value="1">&nbsp;&nbsp;<strong>EVENING</strong><input type="checkbox" name="evening" value="1">&nbsp;&nbsp;&nbsp;&nbsp;<strong>Notes</strong>&nbsp;&nbsp;<textarea name="notes"  style="width:300px;height:20px;font-weight:bold;color:#9999FF;" value=""></textarea>

            </td>

          </tr>

		

		<tr><td></td><td><a href="" onclick="<? $patientid=$_SESSION['patientid'];

		 if($NOVACLOX != '')

{

$qry = "insert into prescription set patientid = '$patientid', patientname = '$result1',clinicname='$result2', medicinename = 'Cap NOVACLOX-LB', no = '6', morning = '1', afternoon = '0', evening = '1', SOS='$SOS',days = '3', notes = 'afterfood'";

	$exqqueryn=mysql_query($qry) or die("insert error".mysql_error());

	

	$qry = "insert into prescription set patientid = '$patientid', patientname = '$result1',clinicname='$result2', medicinename = 'Tab FLAGYL-400mg', no = '6', morning = '1', afternoon = '0', evening = '1', SOS='$SOS',days = '3', notes = 'afterfood'";

	$exqqueryn=mysql_query($qry) or die("insert error".mysql_error());

	

	$qry = "insert into prescription set patientid = '$patientid', patientname = '$result1',clinicname='$result2', medicinename = 'Tab ZERODOL-P', no = '6', morning = '1', afternoon = '0', evening = '1', SOS='$SOS',days = '3', notes = 'afterfood'";

	$exqqueryn=mysql_query($qry) or die("insert error".mysql_error());

}	



?>"><input type="submit" name="NOVACLOX" id="NOVACLOX" value="NOVACLOX,FLAGYL-400mg,ZERODOL-P" style="width:450px;height:30px;font-weight:bold;text-align:center" /></a>&nbsp;







<a href="" onclick="<?  $patientid=$_SESSION['patientid']; if($FLAGYL != '')

{

$qry = "insert into prescription set patientid = '$patientid', patientname = '$result1',clinicname='$result2', medicinename = 'Cap NOVACLOX-LB', no = '6', morning = '1', afternoon = '0', evening = '1', SOS='$SOS',days = '3', notes = 'afterfood'";

$exqqueryf=mysql_query($qry) or die("insert error".mysql_error());

$qry = "insert into prescription set patientid = '$patientid', patientname = '$result1',clinicname='$result2', medicinename = 'Tab FLAGYL-400mg ', no = '6', morning = '1', afternoon = '0', evening = '1', SOS='$SOS',days = '3', notes = 'afterfood'";

$exqqueryf=mysql_query($qry) or die("insert error".mysql_error());

$qry = "insert into prescription set patientid = '$patientid', patientname = '$result1',clinicname='$result2', medicinename = 'Tab P-650', no = '6', morning = '1', afternoon = '0', evening = '1', SOS='$SOS',days = '3', notes = 'afterfood'";

$exqqueryf=mysql_query($qry) or die("insert error".mysql_error());

}	



?>"><input type="submit" name="FLAGYL" id="FLAGYL"  value="NOVACLOX,FLAGYL-400mg,P-650" style="width:450px;height:30px;font-weight:bold;text-align:center" /></a></td></tr>



<tr><td></td><td></td></tr>

		

			<tr><td></td><td><a href="" onclick="<?   $patientid=$_SESSION['patientid']; if($MOXIKIND != '')

{

$qry = "insert into prescription set patientid = '$patientid', patientname = '$result1',clinicname='$result2', medicinename = 'Tab MOXIKIND_CV_625Mg', no = '6', morning = '1', afternoon = '0', evening = '1', SOS='$sos',days = '3', notes = 'afterfood'";

$exqquerym=mysql_query($qry) or die("insert error".mysql_error());

$qry = "insert into prescription set patientid = '$patientid', patientname = '$result1',clinicname='$result2', medicinename = 'Tab ZERODOL-P', no = '6', morning = '1', afternoon = '0', evening = '1', SOS='$sos',days = '3', notes = 'afterfood'";

$exqquerym=mysql_query($qry) or die("insert error".mysql_error());

$qry = "insert into prescription set patientid = '$patientid', patientname = '$result1',clinicname='$result2', medicinename = 'Tab MULTIVITAMIN A  To Z', no = '6', morning = '1', afternoon = '0', evening = '1', SOS='$sos',days = '3', notes = 'afterfood'";

$exqquerym=mysql_query($qry) or die("insert error".mysql_error());

}	



?>"><input type="submit" name="MOXIKIND" id="MOXIKIND"  value="MOXIKIND_CV_625Mg,FLAGYL-400mg,ZERODOL-P,MULTIVITAMIN" style="width:450px;height:30px;font-weight:bold;text-align:center" /></a>&nbsp;











<a href="" onclick="<? $patientid=$_SESSION['patientid'];



if($HIFENAC != '')

{

$qry = "insert into prescription set patientid = '$patientid', patientname = '$result1',clinicname='$result2', medicinename = 'Tab MOXIKIND_CV_625Mg', no = '6', morning = '1', afternoon = '0', evening = '1', SOS='$sos',days = '3', notes = 'afterfood'";

$exqqueryh=mysql_query($qry) or die("insert error".mysql_error());

$qry = "insert into prescription set patientid = '$patientid', patientname = '$result1',clinicname='$result2', medicinename = 'Tab FLAGYL-400mg', no = '6', morning = '1', afternoon = '0', evening = '1', SOS='$sos',days = '3', notes = 'afterfood'";

$exqqueryh=mysql_query($qry) or die("insert error".mysql_error());

$qry = "insert into prescription set patientid = '$patientid', patientname = '$result1',clinicname='$result2', medicinename = 'Tab HIFENAC_P', no = '6', morning = '1', afternoon = '0', evening = '1', SOS='$sos',days = '3', notes = 'afterfood'";

$exqqueryh=mysql_query($qry) or die("insert error".mysql_error());

$qry = "insert into prescription set patientid = '$patientid', patientname = '$result1',clinicname='$result2', medicinename = 'Tab RANTAC-150mg', no = '6', morning = '1', afternoon = '0', evening = '0', SOS='$sos',days = '3', notes = 'beforefood'";

$exqqueryh=mysql_query($qry) or die("insert error".mysql_error());

}	



?>"><input type="submit" name="HIFENAC" id="HIFENAC"  value="MOXIKIND_CV_625Mg,FLAGYL-400mg,HIFENAC_P,RANTAC-150mg" style="width:450px;height:30px;font-weight:bold;text-align:center" /></a></td></tr>

			

           <tr>

  <td>&nbsp;&nbsp;</td>

   

    

    <td><a href="treatmentdone?id=<? echo $_SESSION['patientid'];?>" style="text-decoration:none;color:#FFFFFF">

      <input type="button" name="" value="Cancel" style="width:60px;height:30px;font-weight:bold;"/></a>&nbsp;&nbsp;<a href="prescription?id=<? echo $_SESSION['patientid'];?>" ><input type="submit" name="Add" id="Add" value="Save" onClick="confirmation()" style="width:60px;height:30px;font-weight:bold;"/></a></td>

  </tr>

  <tr><td></td>

		 <td> <a href="treatmentdone?id=<? echo $_SESSION['patientid'];?>" style="text-decoration:none;color:#FFFFFF"><img src="images/icon/back.png" title="Back" height="30" width="30"/></a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp; <a href="fixappointments?id=<? echo $_SESSION['patientid'];?>"> <img src="images/icon/next.png" height="30" width="30"/></a></td>

		 </tr>

        </table>

       </form><br />

	  

 





<div align="right">



<a href="#" onClick="window.open('presmsg?patientid=<? echo $_SESSION['patientid'];?>&id=<? echo $id;?>','popup','width=1200,height=550,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');"><input type="button" name="presmsg" id="presmsg" value="Message" /></a>





<button href="#collapse1" class="nav-toggle" style="color:#666666"><font color="#9999FF;"><strong>Prescription</strong></font><img src="images/viewdetails.png" height="18" width="18" title="View details" /></button><a href="totpresprint?patientid=<? echo $_SESSION['patientid'];?>" style="text-decoration:none;color:#FFFFFF" target="_blank"><img src="images/printer.png"  height="18" width="18"/></a>

				</div>

			

			<div id="collapse1"  style="display:block">

				<p><table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>

  <tr class="headtr">

    

    <td width="34%" class="heading1">&nbsp;Medicine</td>

    <td width="14%" class="heading1">&nbsp;Total</td>

   <td width="12%" class="heading1">&nbsp;Morning</td>

    <td width="10%" class="heading1">&nbsp;Afternoon</td>

    <td width="10%" class="heading1">&nbsp;Night</td>

    <td width="10%" class="heading1">&nbsp;Days</td>

   	<td width="5%" class="heading1" align="center">&nbsp;Manage</td>

    <td width="5%" class="heading1" align="center">&nbsp;Print</td>

  </tr>

 

 

  <?php 

 include 'config.php';

  mysql_query("DROP TABLE totalprescriptiondetails");

if(isset($_POST['name']))

    $names = explode(" ", $_POST['name']);

	$id=$_SESSION['patientid'];
$clinicname=$_SESSION['clinicname'];

  $query1 ="create table totalprescriptiondetails(select id,patientid,medicinename,no,morning,afternoon,evening,SOS,days,notes,clinicname from prescription where patientid ='$id' and clinicname='$clinicname' order by id desc)";

   $result=mysql_query($query1)or die("Select error".mysql_error());

     $tbl_name="totalprescriptiondetails"; 

	$targetpage = "prescription"; 

	 include("pagefunction.php");   

  $check=mysql_num_rows($result);

  if($check==0)

						{

						$Msg="<font color='#CC3300'>No Records Found!</font>";

		              

		                 }else{	

  

  while($fet = mysql_fetch_array($result))

  {

$id=$fet['id']; 

$patientid=$fet['patientid'];

  $medicinename=$fet['medicinename']; 

 $no=$fet['no']; 

 $morning=$fet['morning'];

  $afternoon=$fet['afternoon']; 

   $evening=$fet['evening'];

    $SOS=$fet['SOS'];

  $days=$fet['days'];

 $notes=$fet['notes'];



   ?>                               <tr class='headinnertr'>



							   <td class='headinnerpad'><? echo $medicinename;?></td>

										    <td class='headinnerpad'><? echo $no;?></td>

											  <td class='headinnerpad'>

											  

											  <? if($morning =='1'){?><input type="checkbox" name="" checked="checked" disabled="disabled" /><? }?></td>

											  

											    <td class='headinnerpad'><? if($afternoon =='1'){?><input type="checkbox" name="" checked="checked" disabled="disabled" /><? }?></td>	

																							                                               

                                                                                                                                           

                                                <td class='headinnerpad'><? if($evening =='1'){?><input type="checkbox" name="" checked="checked" disabled="disabled" /><? }?></td>

												<td class='headinnerpad'><? echo $days;?></td>

													 

													    

										 	

											  <? echo "<td class='headinnerpadimage'><a href=\"prescription?action=submit&patientid=$patientid & id=$id\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>

											  	  <td class='headinnerpadimage'><a href=\"presprint?patientid=$patientid & id=$id\" target='_blank'><img src='images/printer.png' height='18' width='18'/></a></td>		

										 						 	

										

								</tr>";?>

										 	

							<?

								

  

  

 

 }} ?>

  

</table><center> <? if($Msg!='') echo $Msg; ?></center>

<?=$pagination ?> </p></div>



	 

   </td>

   </tr>

  

  <tr>

  

    <td class="rightbotlarge">&nbsp;</td>

  </tr>

  

</table>



</div>



<? include("footer.php");?>

<script language="javascript">

function sayHello()

{

alert("Prescription Details Are Successfully Saved-Thank You");

return true;

}

</script>



 

