<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
include("config.php");
include('header1.php');
$clinicname=$_SESSION['clinicname'];
$_SESSION['patientid']=isset($_GET['patientid']);
$id=isset($_SESSION['patientid']);
$sql=mysqli_query($dbcnx, "select patientid,patientname,clinicname,age,gender,address,mobileno,createddate from patient_registeration where patientid='$id' and clinicname='$clinicname'") or die("select error".mysqli_error());
$result=mysqli_fetch_array($sql, MYSQLI_ASSOC);
$result1=isset($result['patientname']);
//echo $result1;
$result2=$result['clinicname'];
//echo $result2;

$patientid=isset($_POST['patientid']);
$patientname=isset($_POST['patientname']);
$clinicname=isset($_POST['clinicname']);
$no=isset($_POST['no']);
$BID=isset($_POST['BID']);
$TID=isset($_POST['TID']);
$OD=isset($_POST['OD']);
$SOS=isset($_POST['SOS']);
$days=isset($_POST['days']);
$notes=isset($_POST['notes']);
$medicinename=isset($_POST['medicinename']);
$sql1=mysqli_query($dbcnx, "select patientid,patientname,clinicname,medicinename,no,BID,TID,OD,SOS,days,notes from prescription where patientid = '$id' and  patientname = '$result1' and clinicname='$result2' and  medicinename = '$medicinename' and  no = '$no' and BID = '$BID' and TID = '$TID' and OD = '$OD' and SOS='$SOS' and days = '$days' and notes = '$notes'") or die("select error".mysqli_error($dbcnx));
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if($_POST['Add'] && $res==0)
{
$qry = "insert into prescription set patientid = '$id', patientname = '$result1',clinicname='$result2', medicinename = '$medicinename', no = '$no', BID = '$BID', TID = '$TID', OD = '$OD', SOS='$SOS',days = '$days', notes = '$notes'";
	$exqquery=mysqli_query($dbcnx, $qry) or die("insert error".mysqli_error());
}	

$sql2=mysqli_query($dbcnx, "select medicinename,clinicname from medicineinfo where medicinename='$medicinename'  and clinicname='$clinicname'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql2);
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
$exqquery3=mysqli_query($dbcnx, $ins) or die("insert error".mysqli_error());
}
else
{
}				  
/*if($exqquery || $exqquery3)
{
echo "<script type='text/javascript'>
var x=window.confirm('Go to Next Page Press Ok')
if(x==true)
window.location=fixappointments_old?patientid='$id'
else
window.location=prescription_old?patientid='$id'
 </script>";
}*/

if(isset($_GET['action'])=="submit")
{
$did=$_GET['patientid'];
$did1=$_GET['id'];

$sql="delete from prescription where patientid='$did' and id='$did1'";
$exqquery1=mysqli_query($dbcnx, $sql) or die("delete error".mysqli_error());
}
if($exqquery1 || $exqqueryn || $exqqueryf || $exqquerym || $exqqueryh)
{

}
?>

<script type="text/javascript">
  $(function() {
  $('#prescription').addClass('active');
    var availableTags = [
      "Tablet Voveran 75 mg",
"Solution Candid Mouth Paint",
"Drops Locarp 5 ml",
"Tablet Geeox 100 mg",
"Tablet Campicilin 250 mg",
"Capsule Celcox 100 mg",
"Tablet Libotryp XL 10 mg",
"Tablet Cetrizin 25 mg",
"Tablet Cetrizin 150 mg",
"Tablet Crocin 250 mg",
"Tablet Flagyl 400 mg",
"Tablet Flagyl 200 mg",
"Tablet Metrogyl 400 mg",
"Tablet Metrogyl 200 mg",
"Capsule Amoxicillin 500 mg",
"Capsule Amoxicillin 250 mg",
"Injection Flumazenil 0.1 mg",
"Gargle Betadine Gargle 2 % w/v",
"Tablet Novamox 125 mg",
"Tablet Novamox 250 mg",
"Tablet Novaclox 125 mg",
"Tablet Novaclox 250 mg",
"Tablet Fol-5 5 mg"
    ];
    function split( val ) {
      return val.split( /,\s*/ );
    }
    function extractLast( term ) {
      return split( term ).pop();
    }
 
    $( "#tags" )
      // don't navigate away from the field on tab when selecting an item
      .bind( "keydown", function( event ) {
        if ( event.keyCode === $.ui.keyCode.TAB &&
            $( this ).data( "ui-autocomplete" ).menu.active ) {
          event.preventDefault();
        }
      })
      .autocomplete({
        minLength: 0,
        source: function( request, response ) {
          // delegate back to autocomplete, but extract the last term
          response( $.ui.autocomplete.filter(
            availableTags, extractLast( request.term ) ) );
        },
        focus: function() {
          // prevent value inserted on focus
          return false;
        },
        select: function( event, ui ) {
          var terms = split( this.value );
          // remove the current input
          terms.pop();
          // add the selected item
          terms.push( ui.item.value );
          // add placeholder to get the comma-and-space at the end
          terms.push( "" );
          this.value = terms.join( ", " );
          return false;
        }
      });
  });
  
  
		
		
</script>

 

 

<style>
.error {
    color: #FB3A3A;
    display: inline-block;
    
	padding: 0;
    text-align: left;
   
}
</style>


<div id="centercontent">

<div class="smallmenu"></div>
  
 
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>

   <td align="left" valign="top" class="rightmidlarge">
   
   
	   

   <form name="cms" id="cms" action="#" method="post"  onSubmit="return sayHello()">
<input type="hidden" name="action" value="Add"/>
<?php if($emsg!=''){ echo $emsg;}?>
 <table width="100%" border="0" cellpadding="0" cellspacing="5">
        
			
			 <tr>
            <td><strong>Rx</strong></td>
            <td><label>
             <textarea name="medicinename" rows="2" cols="10"  id="tags" style="width:850px;font-weight:bold;color:#9999FF;"  placeholder="Medicine Name"></textarea>
			
			
            </label>&nbsp;&nbsp;&nbsp;<a href="" onclick="window.open('pop','popup','width=825,height=290,scrollbars=no,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280'); return false"><img src="images/1349441595_document_edit.png" height="18" width="18"></a></td>
            
          </tr>
		  <tr><td>&nbsp;&nbsp;</td>
		  </tr>
			<tr>
            <td><strong>no's</strong></td>
            <td>
              <input type="text" name="no" value="" maxlength="2" style="width:30px;font-weight:bold;color:#9999FF;"/>&nbsp;&nbsp;<strong>Days</strong>&nbsp;&nbsp;<input type="text" name="days"  maxlength="2" style="width:50px;font-weight:bold;color:#9999FF;" />&nbsp;&nbsp;<strong>BID</strong><input type="checkbox" name="BID" value="BID">&nbsp;&nbsp;<strong>TID</strong><input type="checkbox" name="TID" value="TID">&nbsp;&nbsp;<strong>OD</strong><input type="checkbox" name="OD" value="OD">&nbsp;&nbsp;<strong>SOS</strong><input type="checkbox" name="SOS" value="SOS"> &nbsp;&nbsp;<strong>Notes</strong>&nbsp;&nbsp;<textarea name="notes"  style="width:500px;height:20px;font-weight:bold;color:#9999FF;" value=""></textarea>
            </td>
          </tr>
		  
		<tr><td></td><td><a href="" onclick="<?php  session_start(); $id=$_SESSION['patientid']; $sql1=mysqli_query($dbcnx, "select patientid,patientname,clinicname,medicinename,no,BID,TID,OD,SOS,days,notes from prescription where patientid = '$id' and  patientname = '$result1' and clinicname='$result2' and  medicinename='Cap NOVACLOX<br>Tab FLAGYL-400mg<br>Tab ZERODOL-P' and  no = '6' and BID = '1' and TID = '$TID' and OD = '$OD' and SOS='$sos' and days = '3' and notes = 'After Food'") or die("select error".mysqli_error());
$resn=mysqli_num_rows($sql1);
if($resn>0)
{
}
else if($_POST['NOVACLOX'] && $resn==0)
{
$qry = "insert into prescription set patientid = '$id', patientname = '$result1',clinicname='$result2', medicinename = 'Cap NOVACLOX<br>Tab FLAGYL-400mg<br>Tab ZERODOL-P', no = '6', BID = '1', TID = '$TID', OD = '$OD', SOS='$SOS',days = '3', notes = 'After Food'";
	$exqqueryn=mysqli_query($dbcnx, $qry) or die("insert error".mysqli_error());
}	

?>"><input type="submit" name="NOVACLOX" id="NOVACLOX" value="NOVACLOX,FLAGYL-400mg,ZERODOL-P" style="width:450px;height:30px;font-weight:bold;text-align:center" /></a>&nbsp;



<a href="" onclick="<?php $sql1=mysqli_query($dbcnx, "select patientid,patientname,clinicname,medicinename,no,BID,TID,OD,SOS,days,notes from prescription where patientid = '$id' and  patientname = '$result1' and clinicname='$result2' and  medicinename='Cap NOVACLOX<br>Tab FLAGYL-400mg<br>Tab P-650' and  no = '6' and BID = '1' and TID = '$TID' and OD = '$OD' and SOS='$SOS' and days = '3' and notes = 'After Food'") or die("select error".mysqli_error());
$resn=mysqli_num_rows($sql1);
if($resn>0)
{
}
else if($_POST['FLAGYL'] && $resn==0)
{
$qry = "insert into prescription set patientid = '$id', patientname = '$result1',clinicname='$result2', medicinename = 'Cap NOVACLOX<br>Tab FLAGYL-400mg<br>Tab P-650', no = '6', BID = '1', TID = '$TID', OD = '$OD', SOS='$SOS',days = '3', notes = 'After Food'";
	$exqqueryf=mysqli_query($dbcnx, $qry) or die("insert error".mysqli_error());
}	

?>"><input type="submit" name="FLAGYL" id="FLAGYL"  value="NOVACLOX,FLAGYL-400mg,P-650" style="width:450px;height:30px;font-weight:bold;text-align:center" /></a></td></tr>

<tr><td></td><td></td></tr>
		
			<tr><td></td><td><a href="" onclick="<?php $sql1=mysqli_query($dbcnx, "select patientid,patientname,clinicname,medicinename,no,BID,TID,OD,SOS,days,notes from prescription where patientid = '$id' and  patientname = '$result1' and clinicname='$result2' and  medicinename='Tab MOXIKIND_CV_625Mg<br>Tab FLAGYL-400mg<br>Tab ZERODOL-P<br>Tab MULTIVITAMIN A  To Z' and  no = '6' and BID = '1' and TID = '$TID' and OD = '$OD' and SOS='$SOS' and days = '3' and notes = 'After Food'") or die("select error".mysqli_error());
$resn=mysqli_num_rows($sql1);
if($resn>0)
{
}
else if($_POST['MOXIKIND'] && $resn==0)
{
$qry = "insert into prescription set patientid = '$id', patientname = '$result1',clinicname='$result2', medicinename = 'Tab MOXIKIND_CV_625Mg<br>Tab FLAGYL-400mg<br>Tab ZERODOL-P<br>Tab MULTIVITAMIN A  To Z', no = '6', BID = '1', TID = '$TID', OD = '$OD', SOS='$sos',days = '3', notes = 'After Food'";
	$exqquerym=mysqli_query($dbcnx, $qry) or die("insert error".mysqli_error());
}	

?>"><input type="submit" name="MOXIKIND" id="MOXIKIND"  value="MOXIKIND_CV_625Mg,FLAGYL-400mg,ZERODOL-P,MULTIVITAMIN" style="width:450px;height:30px;font-weight:bold;text-align:center" /></a>&nbsp;





<a href="" onclick="<?php $sql1=mysqli_query($dbcnx, "select patientid,patientname,clinicname,medicinename,no,BID,TID,OD,SOS,days,notes from prescription where patientid = '$id' and  patientname = '$result1' and clinicname='$result2' and  medicinename='Tab MOXIKIND_CV_625Mg<br>Tab FLAGYL-400mg<br>Tab HIFENAC_P<br>Tab RANTAC-150mg' and  no = '6' and BID = '1' and TID = '$TID' and OD = '$OD' and SOS='$SOS' and days = '3' and notes = 'After Food'") or die("select error".mysqli_error());
$resn=mysqli_num_rows($sql1);
if($resn>0)
{
}
else if($_POST['HIFENAC'] && $resn==0)
{
$qry = "insert into prescription set patientid = '$id', patientname = '$result1',clinicname='$result2', medicinename = 'Tab MOXIKIND_CV_625Mg<br>Tab FLAGYL-400mg<br>Tab HIFENAC_P<br>Tab RANTAC-150mg', no = '6', BID = '1', TID = '$TID', OD = '$OD', SOS='$sos',days = '3', notes = 'After Food'";
	$exqqueryh=mysqli_query($dbcnx, $qry) or die("insert error".mysqli_error());
}	

?>"><input type="submit" name="HIFENAC" id="HIFENAC"  value="MOXIKIND_CV_625Mg,FLAGYL-400mg,HIFENAC_P,RANTAC-150mg" style="width:450px;height:30px;font-weight:bold;text-align:center" /></a></td></tr>
			
		       <tr>
  <td>&nbsp;&nbsp;</td>
  
    <td><input type="submit" name="Add" id="Add" value="Save" style="width:50px;height:30px;font-weight:bold;"/>&nbsp;<input type="button" name="" value="Close" onclick="window.close()" style="width:50px;height:30px;font-weight:bold;align:center" /></td>
  </tr>
        </table>
       </form><br />
	
	 <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
  <tr class="headtr">
    
    <td width="34%" class="heading1">&nbsp;Medicine</td>
    <td width="14%" class="heading1">&nbsp;Total</td>
    <td width="12%" class="heading1">&nbsp;Morning</td>
    <td width="10%" class="heading1">&nbsp;Evening</td>
    <td width="10%" class="heading1">&nbsp;Night</td>
    <td width="10%" class="heading1">&nbsp;Days</td>
   	<td width="5%" class="heading1" align="center">&nbsp;Manage</td>
    <td width="5%" class="heading1" align="center">&nbsp;Print</td>
  </tr>
 
 
  <?php 
  session_start();
 include 'config.php';
  mysqli_query($dbcnx, "DROP TABLE totalprescriptiondetails");
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
$_SESSION['patientid']=$_GET['patientid'];
$id=$_SESSION['patientid'];
$clinicname=$_SESSION['clinicname'];
  $query1 ="create table totalprescriptiondetails(select id,patientid,medicinename,no,BID,TID,OD,SOS,days,notes,clinicname from prescription where patientid ='$id' and clinicname='$clinicname' order by id desc)";
   $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());
   
 
     $tbl_name="totalprescriptiondetails"; 
	$targetpage = "consultationprescription"; 
	 include("pagefunction.php");   
  $check=mysqli_num_rows($result);
  if($check==0)
						{
						$Msg1="<font color='#CC3300'>No Records Found!</font>";
		              
		                 }else{	
  
  while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))
  {
$id=$fet['id']; 
$patientid=$fet['patientid'];
 $medicinename=$fet['medicinename']; 
 $no=$fet['no']; 
 $BID=$fet['BID'];
  $TID=$fet['TID']; 
   $OD=$fet['OD'];
    $SOS=$fet['SOS'];
  $days=$fet['days'];
 $notes=$fet['notes'];


                                          
?>			



                                  <tr class='headinnertr'>

							 <td class='headinnerpad'><?php echo $medicinename;?></td>
										    <td class='headinnerpad'><?php echo $no;?></td>
											  <td class='headinnerpad'><?php if($BID!=''){?><input type="checkbox" name="" checked="checked" disabled="disabled" /><?php }?><?php if($TID!=''){?><input type="checkbox" name="" checked="checked" disabled="disabled" /><?php }?></td>
											  
											    <td class='headinnerpad'><?php if($TID!=''){?><input type="checkbox" name="" checked="checked" disabled="disabled" /><?php }?></td>	
																							                                               <td class='headinnerpad'><?php if($BID!=''){?><input type="checkbox" name="" checked="checked" disabled="disabled" /><?php }?><?php if($TID!=''){?><input type="checkbox" name="" checked="checked" disabled="disabled" /><?php }?><?php if($OD!=''){?><input type="checkbox" name="" checked="checked" disabled="disabled" /><?php }?></td>
												<td class='headinnerpad'><?php echo $days;?></td>
													    
										 	
											  <?php echo "<td class='headinnerpadimage'><a href=\"prescription?action=submit&patientid=$patientid & id=$id\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>
											  	  <td class='headinnerpadimage'><a href=\"presprint?id=$id\" target='_blank'><img src='images/printer.png' height='18' width='18'/></a></td>		
										 						 	
										
								</tr>";?>
											
										
							
								
  
  
 <?php 
 }} ?>
</table>
<br /><br /><br />
<?=$pagination ?>
   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>

</div>


<script language="javascript">
function sayHello()
{
alert("Prescription Details Are Successfully Saved-Thank You");
return true;
}
</script>

