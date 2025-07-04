<?php 
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
include("config.php");
error_reporting(0);
include("header.php");
date_default_timezone_set("Asia/Calcutta");
if(isset($_REQUEST['submit'])=="Send")
{ 
  $mobileno=$_REQUEST['mobileno'];
  $drname=$_REQUEST['drname'];
  $message1=$_REQUEST['message'];
  $message=$message1.$drname;
   $curdate = date("Y-m-d");
   
   
   //new
$enew = mysqli_query($dbcnx,"SELECT distinct patientid FROM patient_registeration where createddate = '$curdate'");
$ecnew = mysqli_num_rows($enew);
//old
$eold = mysqli_query($dbcnx,"SELECT distinct patientid FROM payments where paymentdate = '$curdate'"); 
$ectot = mysqli_num_rows($eold); 
$ecold = $ectot - $ecnew;


  
    $cons = mysqli_query($dbcnx,"select sum(paid) as addtion from payments where `paymentdate` =  '$curdate' AND clinicname = 'cdc-brd' ");
	$total = mysqli_fetch_assoc($cons); 
	 $total = $total['addtion'];
	 $cons = mysqli_query($dbcnx,"select sum(paid) as addtion from payments where paymentmode='Cash' AND  `paymentdate` =  '$curdate' AND clinicname = 'cdc-brd' ");
	$cash = mysqli_fetch_assoc($cons); 
	 $cash = $cash['addtion'];
	$cons = mysqli_query($dbcnx,"select sum(paid) as addtion from payments where paymentmode='Card' AND  `paymentdate` =  '$curdate' AND clinicname = 'cdc-brd' ");
	$card = mysqli_fetch_assoc($cons); 
	 $card = $card['addtion'];
	 
	  $cons = mysqli_query($dbcnx,"select sum(paid) as addtion from payments where paymentmode='Religare' AND  `paymentdate` =  '$curdate' AND clinicname = 'cdc-brd' ");
	$religare = mysqli_fetch_assoc($cons); 
	 $religare = $religare['addtion'];
	 
	  $cons = mysqli_query($dbcnx,"select sum(paid) as addtion from payments where paymentmode='Cheque' AND  `paymentdate` =  '$curdate' AND clinicname = 'cdc-brd' ");
	$cheque = mysqli_fetch_assoc($cons); 
	 $cheque = $cheque['addtion'];
	 
	 
	 
	  $branch = 'BROADWAY-Branch';
	  $date = date('Y-m-d');
$curdate = date("Y-m-d");
$ydate=date('Y-m-d',strtotime("-1 days"));
$crep=mysqli_query($dbcnx,"SELECT *  from rsms where date = '$curdate ' ORDER BY date ASC");
$num = mysqli_num_rows($crep);

if($num == 0){

  $query="insert into rsms set dname ='$drname',total='$total',card='$card',cash='$cash',cheque='$cheque',religare='$religare',branch='$branch',date='$date'";

$exqquery=mysqli_query($dbcnx,$query) or die("select error".mysqli_error());


	  $ch = curl_init();
        $user="orangeonlineinformation@gmail.com:orange123";
		 
        $receipientno="<br>".$mobileno."<br>"; 
        $senderID="CDCBRD";
     $msgtxt="<br>".$message."<br>"; 
       curl_setopt($ch,CURLOPT_URL,  "http://api.mVaayoo.com/mvaayooapi/MessageCompose");
       curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
       curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "user=$user&senderID=$senderID&receipientno=$mobileno&msgtxt=$message");
       $buffer = curl_exec($ch);
	   
	  
       if(empty ($buffer))
    { echo " buffer is empty "; }
     else
     {  } 
       curl_close($ch);
		$emsg = '<small><b> Msg Has Been Sent!</b></small>';
				
	}	


}   
		    ?>

<?php include('menu.php');
$rep = date("Y-m-d");

?>

<div id="centercontent">
<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="reports" style="text-decoration:none;color:#000">Reports >> </a> Collection Sms</div>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>  
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
   <td align="left" valign="top" class="rightmidlarge">
      <div class="inner_title" ><div style="float:left; width:50%">Sms</div></div>
   
      
  <p>&nbsp;</p>

<table width="100%"  cellpadding="1" cellspacing="1" border="0" align="center"> 
   <form  name="" action="#" method="post">
   
  <input type="hidden" name="action" value="add">
  <tr bgcolor="#FFFFFF">
  <td height="25" align="right" valign="middle" class='content' style="padding-right:5px"><b>Mobile Number</b></td>
  <td align="left" valign="top" class='heading1' style="padding-left:5px;"><input class="txt_box" type="text" name="mobileno"  size="40" value="9383370890"  autocomplete="off" readonly="readonly"></td>
 </tr>  
 <tr bgcolor="#FFFFFF">
  <td height="25" align="right" valign="middle" class='content' style="padding-right:5px"><b>Msg</b></td>
  <td align="left" valign="top" class='heading1' style="padding-left:5px;"><span class="heading1" >
    <textarea class="txt_box" id="message" name="message" rows="5" cols="40" readonly="readonly"><?php 
	$cons = mysqli_query($dbcnx,"select sum(paid) as addtion from payments where `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");
	//echo "select sum(paid) as addtion from payments where `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ";
	$total = mysqli_fetch_assoc($cons); 
	 $total = $total['addtion'];
	 
	   //new
$enew = mysqli_query($dbcnx,"SELECT distinct patientid FROM patient_registeration where createddate = '$rep'");
$ecnew = mysqli_num_rows($enew);
//old
$eold = mysqli_query($dbcnx,"SELECT distinct patientid FROM payments where paymentdate = '$rep'"); 
$ectot = mysqli_num_rows($eold); 
$ecold = $ectot - $ecnew;



	 $cons = mysqli_query($dbcnx,"select sum(paid) as addtion from payments where paymentmode='Cash' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");
	$cash = mysqli_fetch_assoc($cons); 
	 $cash = $cash['addtion'];
	 
	 
	$cons = mysqli_query($dbcnx,"select sum(paid) as addtion from payments where paymentmode='Card' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");
	$card = mysqli_fetch_assoc($cons); 
	 $card = $card['addtion'];
	 
	  $cons = mysqli_query($dbcnx,"select sum(paid) as addtion from payments where paymentmode='Cheque' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");
	$cheque = mysqli_fetch_assoc($cons); 
	 $cheque = $cheque['addtion'];
	 
	 $cons = mysqli_query($dbcnx,"select sum(paid) as addtion from payments where paymentmode='Religare' AND  `paymentdate` =  '$rep' AND clinicname = 'cdc-brd' ");
	$religare = mysqli_fetch_assoc($cons); 
	 $religare = $religare['addtion'];
	 
	 
	 
	 
	  $branch = 'BROADWAY-Branch';
$drname = $_REQUEST['drname'];
$rep1=date('d-m-Y',strtotime($rep));
	 //echo $card;Hi Sir XXXX , Total collection Amt XXXX Card Amt XXXX . Cash Amt XXXX . By XXXX
	?><?php  echo"$branch - $rep1 . N - $ecnew . O - $ecold . TA - $total . Card - $card . Cash - $cash . Cheque - $cheque . Insurance - $religare . Total - $cec ."; ?>
    
    </textarea>
  </span></td>
 </tr>   

 <tr bgcolor="#FFFFFF">
  <td height="25" align="right" valign="middle" class='content' style="padding-right:5px"><b>Dr Name</b></td>
  <td align="left" valign="top" class='heading1' style="padding-left:5px;"><input class="txt_box" type="text" name="drname" maxlength="25" min="3" placeholder="DR Name"     autocomplete="off" ></td>
 </tr> 		
 <tr bgcolor="#FFFFFF" height="20">
  <td align="center">&nbsp;</td>
  <td align="center">&nbsp;</td>
 </tr>
			
 <tr bgcolor="#FFFFFF">
   <td align="center">&nbsp;</td>
   <td align="left"><input type="submit" name="submit" value="Send" />
     <a href="main" style="text-decoration:none">
     <input type="button" name="cancel" value="Cancel" />
     </a></td>
 </tr>
</table>

</form>


   </td>
   </tr>
  
  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>

<table  width="100%" cellpadding="0" cellspacing="0" border="1" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>
	   <tr class="headtr">
	            
				<td width="10%" class="heading1">&nbsp;Date</td>
		        <td width="20%" class="heading1">&nbsp;DR NAME</td>
                <td width="10%" class="heading1">&nbsp;TOT AMT</td>
				<td width="10%" class="heading1">&nbsp;CASH</td>  
                <td width="10%" classs="heading1">&nbsp;CARD</td> 
				 <td width="10%" classs="heading1">&nbsp;CHEQUE</td> 
				  <td width="10%" classs="heading1">&nbsp;RELIGARE</td> 
                <td width="20%" class="heading1">&nbsp;BRANCH</td>
				
	   </tr><?php
	   
	   $result2=mysqli_query($dbcnx,"SELECT * FROM `rsms` order by `date` desc limit 30") or die("select error".mysqli_error());
       while($fetch=mysqli_fetch_array($result2,MYSQLI_ASSOC))
	   {
		   $dat=date('d-m-Y',strtotime($fetch['date'])); 
		   $dname=$fetch['dname']; 
		   $card=$fetch['card'];
		   $cash=$fetch['cash']; 
		   $cheque=$fetch['cheque'];
		   $religare=$fetch['religare'];
		   $total=$fetch['total'];
		   $branch=$fetch['branch']; 

	       
	    ?>
       <tr class="">
	            
				<td width="10%" class="heading1" >&nbsp;<?php echo $dat ;  ?></td>
		        <td width="20%" class="heading1" >&nbsp;<?php echo $dname ;  ?></td>
                <td width="10%" class="heading1" >&nbsp;<?php echo $total ;  ?></td>
				<td width="10%" class="heading1" >&nbsp;<?php echo $cash ;  ?></td>  
                <td width="10%" class="heading1" >&nbsp;<?php echo $card ;  ?></td>
				<td width="10%" class="heading1" >&nbsp;<?php echo $cheque;  ?></td>
				<td width="10%" class="heading1" >&nbsp;<?php echo $religare;  ?></td> 
                <td width="20%" class="heading1" >&nbsp;<?php echo $branch ;  ?></td>
				
	   </tr>
	 <?php } ?>
	    
  
</table>
</div>
<?php include("footer.php");?>

