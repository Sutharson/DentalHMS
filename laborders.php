<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
include('header.php');
error_reporting(1); 
include 'config.php';
$labname=$_REQUEST['labname'];
if($labname!='')
{
$query1 ="select * from patient_laborder where labname='$labname' ";
}
else
{
$query1="select * from patient_laborder";
}  
if(isset($_GET['action'])=="submit")
{
$did=$_GET['patientid'];
$did1=$_GET['order_id'];
$sql="delete from patient_laborder where patientid='$did' and order_id='$did1'";
$exqquery=mysqli_query($dbcnx, $sql) or die("delete error".mysqli_error());
}
?>
<?php include('menu.php');?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home</a> >> <a href="settings" style="text-decoration:none;color:#000">Settings</a> >> Laborders</div><div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   <td align="left" valign="top" class="rightmidlarge">
  <form name="" action="" onClick="delete()">

<div class="searchbg"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="10%" align="left" valign="top"><div class="searchbgsmall">
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td class="bord-txt">Search By  </td>
          <td><img src="images/search.png" width="18" height="18" /></td>
          </tr>
      </table>
      </div></td>
    <td width="72%">&nbsp;</td>
    <td width="9%">&nbsp;</td>
    <td width="9%">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="4">
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td width="24%" align="right" class="searchtxt">Lab Name: </td>
        <td width="0%" align="left"><label></label></td>
        <td width="22%" align="left"><select name="labname" id="labname">
          <option value="">Select Your Lab</option>
          <? $sql=mysqli_query($dbcnx, "select * from labdetails where status='Active'") or die("select error".mysqli_error());
	while($row=mysqli_fetch_array($sql, MYSQLI_ASSOC))
	{
	echo"<option value='{$row['labname']}'>{$row['labname']}</option>";
	}?>
        </select></td>
        <td width="49%" align="left"><input type="submit" value="Search" name="search" /></td>
        <td width="5%" align="center">&nbsp;</td>
      </tr>
      <tr>
        <td align="right">&nbsp;</td>
        <td align="right">&nbsp;</td>
        <td align="right">&nbsp;</td>
        <td align="center">&nbsp;</td>
        <td align="center">&nbsp;</td>
      </tr>
    </table></td>
    </tr>
  
</table>
</div>
<br/>
</form>
  <table width="100%"  cellpadding="0" cellspacing="0" border="0" align="center">
              <tr class="headtr">
			   <td width="10%" class='heading1'>&nbsp;<b>No</b></td>
			   <td width="25%" class='heading1'>&nbsp;<b>Patient Name</b></td>
			     <td width="15%" class='heading1'>&nbsp;<b>Visit Date</b></td>
				   <td width="15%" class='heading1'>&nbsp;<b>Order Date</b></td>
				     <td width="15%" class='heading1'>&nbsp;<b>Delivery Date</b></td>
					  <td width="10%" class='heading1'>&nbsp;<b>Amount</b></td>
					    <td width="10%" class='heading1'>&nbsp;<b>Manage</b></td>
              
              </tr>
        	
            
          </table>
		  <table width="100%" border="0" cellpadding="0" cellspacing="0" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd'>
		 <?php  include 'config.php';
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
    $result=mysqli_query($dbcnx, $query1)or die("Select error".mysqli_error());
    $tbl_name="patient_laborder"; 
	$targetpage = "laborders"; 
	if(!$_REQUEST['search'])
	{
	 include("pagefunction.php");   
	}
   $check=mysqli_num_rows($result);
  if($check==0)
						{
						$Msg="<font color='#CC3300'>No Records Found!</font>";
		              
		                 }else{	
						 while($fet = mysqli_fetch_array($result, MYSQLI_ASSOC))
						 {
						 $order_id=$fet['order_id'];
						 $patientid=$fet['patientid'];
						 $patientname= $fet['patientname']; 
 $created_date=date('d-m-y',strtotime($fet['created_date'])); 
 $order_date=date('d-m-y',strtotime($fet['order_date'])); 
 $delivery_date=date('d-m-y',strtotime($fet['delivery_date']));
$amount=$fet['amount']; 
                                           echo " <tr class='headinnertr'>
                                            <td class='headinnerpad' width='10%'>$order_id</td>
										    <td class='headinnerpad' width='25%'>$patientname</td>
											  <td class='headinnerpad' width='15%'>$created_date</td>
											  <td class='headinnerpad' width='15%'>$order_date</td>
											  <td class='headinnerpad' width='15%'>$delivery_date</td>
										 	  <td class='headinnerpad' width='10%'>$amount</td>
											 
											  <td class='headinnerpad' width='10%'><a href=\"laborders?action=submit&patientid=$patientid & order_id=$order_id\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>	
										 						 	
								</tr>";
  
  
 
 }} ?>

 
         
        </table>
     <center> <? if($emsg!='') echo $emsg; ?></center> </form><?=$pagination ?> 
	
	 </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
<script type="text/javascript">
$().ready(function() {
	   $('#Settings').addClass('active');
	});
</script>

<? include("footer.php");?>
