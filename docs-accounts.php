<?php
session_start();

if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);

$clinicname=$_SESSION['clinicname']; 
include 'config.php';
include("header.php");
$starting=$_REQUEST['startingdate'];
$startingdate = date('d-m-y',strtotime($starting));
$payment=$_REQUEST['paymentdate'];
$paymentdate = date('d-m-y',strtotime($payment));

$patname = $_REQUEST['patname'];
if(($starting!='') && ($payment!='') && ($patname!=''))
{
$query1 ="select * from payments where clinicname='$clinicname' and patientname like '%$paname%' and appointmentdate between '$startingdate' and '$paymentdate' ";
}
elseif(($starting!='') && ($payment!=''))
{
	$query1 ="select * from payments where  clinicname='$clinicname' and  appointmentdate between '$startingdate' and '$paymentdate'";
}
elseif(($patname!='') && ($payment!=''))
{
	$query1 ="select * from payments where clinicname='$clinicname' and patientname like '%$patname%' and appointmentdate='$paymentdate'";
}
elseif(($patname!=''))
{
	$query1 ="select * from payments where clinicname='$clinicname' and  patientname like '%$patname%'";
}
elseif(($payment!=''))
{
	$query1 ="select * from payments where clinicname='$clinicname' and appointmentdate  between '$paymentdate' and '$paymentdate' ";
}
else
{
	$query1 ="select * from payments where clinicname='$clinicname'";
}

?>



<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<script type="text/javascript">
$().ready(function() {
	  $('#Settings').addClass('active');
	$("#mobileno").autocomplete("automobileno", {
		width:230,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#mobileno").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
$().ready(function() {
	
	$("#patname").autocomplete("autopatientname", {
		width:238,
		matchContains: true,
		mustMatch: true,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#patname").result(function(event, data, formatted) {
		$("#course_val1").val(data[1]);
	});
});

</script>


<script type="text/javascript">
$().ready(function() {
	
	$("#esthetic1").autocomplete("note_esthetic", {
		width: 150,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#esthetic1").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
$().ready(function() {
	
	$("#RCT1").autocomplete("note_rct", {
		width: 150,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#RCT1").result(function(event, data, formatted) {
		$("#course_val").val(data[1]);
	});
});
	$().ready(function() {
	
	$("#doctorname").autocomplete("autodoctor", {
		width:150,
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
	
	$().ready(function() {
	
	$("#doctorname1").autocomplete("autodoctor", {
		width:150,
		matchContains: true,
		mustMatch: false,
		//minChars: 0,
		//multiple: true,
		//highlight: false,
		//multipleSeparator: ",",
		selectFirst: false
	});
	
	$("#doctorname1").result(function(event, data, formatted) {
		$("#course_val5").val(data[1]);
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
		$("#course_val1").val(data[1]);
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
		$("#course_val11").val(data[1]);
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
		$("#course_val21").val(data[1]);
	});
});
</script>
<?php include('menu.php');?>

<div id="centercontent">

<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="reports" style="text-decoration:none;color:#000">Reports</a> >> Doctors Accounts</div><div class="gobackbutton"></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
	
   <td align="left" valign="top" class="rightmidlarge">
      
<form name="niw" action="#" method="POST" onmouseover="numinwrd() ">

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
	
	<table width="100%" border="0" align="center">
 
  <tr>
  
  <td width="29%" height="40" align="right"><input type="text" name="doctorname" id="doctorname" required="required"   placeholder="Doctorname" style="width:135px;height:10px;font-weight:bold;color:#9999FF;" /></td>
  <td width="3%">&nbsp;</td>
    <td width="19%" height="40" align="right"><input type="text_box" class="tcal" value="" name="startingdate" placeholder="From Date" required="required" /></td>
    <td width="3%">&nbsp;</td>
	<td width="11%"><input type="text_box" class="tcal" name="enddate" value="" placeholder="End Date" /></td>
	<td width="3%">&nbsp;</td>
    <td width="28%"><input type="submit" value="Search" name="search" /></td>
  </tr>
</table></td>
    </tr>
  
</table>
</div>
<?php
$sdate = $_REQUEST['startingdate'];
	$sdate = str_replace('/', '-', $sdate);
    $sdate = date('Y-m-d', strtotime($sdate));
	$edate = $_REQUEST['enddate'];
	$edate = str_replace('/', '-', $edate);
    $edate = date('Y-m-d', strtotime($edate));
	$doctorname = $_REQUEST['doctorname'];
?>

  <br />
  <table><tr  class="">
  <td width="1232" height="53"  class="">&nbsp;<div align="right"><a href="docs-print?startingdate=<?php echo $sdate; ?> && enddate=<?php echo $edate ; ?> && doctorname=<?php echo $doctorname ; ?>" style="text-decoration:none"><img src="images/printButton.gif"/></a>
 </div></td>
  </tr></table>
 
 <table border="1"><tr  class="headtr">
  <td width="229"  class="heading1">&nbsp;<b>Doctor Name</b></td>
  <td width="34"  class="heading1">&nbsp;<b>New</b></td>
   <td width="38" class="heading1">&nbsp;<b>OLD</b></td>
    <td width="38" class="heading1">&nbsp;<b>Cons</b></td>
    <td width="39" class="heading1">&nbsp;<b>OPG</b></td>
    <td width="79" class="heading1">&nbsp;<b>IPOA</b></td>
	<td width="62"  class="heading1">&nbsp;<b>Scaling</b></td>
    <td width="96"  class="heading1">&nbsp;<b>Filling (Rest/T.F/E.F)</b></td>
    <td width="37"  class="heading1">&nbsp;<b>RCT</b></td>
    <td width="123"  class="heading1">&nbsp;<b>Prothiesis</b>
      <b>(T.P/CD/RPD)</b></td>
    <td width="73"  class="heading1">&nbsp;<b>Impact</b></td>
    <td width="53"  class="heading1">&nbsp;<b>Ortho</b></td>
    <td width="58"  class="heading1">&nbsp;<b>Esthetic</b></td>
    <td width="88"  class="heading1">&nbsp;<b>FlapSurgery</b></td>
     <td width="61"  class="heading1">&nbsp;<b>Card </b></td>
      <td width="65"  class="heading1">&nbsp;<b>Cash </b></td>
    <td width="74"  class="heading1">&nbsp;<b>Total </b></td>
    
    </tr>
    <?php
    include 'config.php'; 
	$sdate = $_REQUEST['startingdate'];
	$sdate = str_replace('/', '-', $sdate);
    $sdate = date('Y-m-d', strtotime($sdate));
	$edate = $_REQUEST['enddate'];
	$edate = str_replace('/', '-', $edate);
    $edate = date('Y-m-d', strtotime($edate));
	
	if( $edate == '') 
	{
	$rpt = mysqli_query($dbcnx,"SELECT DISTINCT paymentdate FROM payments order by paymentdate asc");
	
	}
	else
	{
	$rpt = mysqli_query($dbcnx,"SELECT DISTINCT paymentdate FROM payments where paymentdate between '$sdate' and '$edate' order by paymentdate desc");
	
	}
	 while($report = mysqli_fetch_array($rpt,MYSQLI_ASSOC))
	 
  {
	  $rep = $report['paymentdate'];
	 
	
  }?>
    
    
    
    
    <tr  >
  <td width="229"  class="heading1">&nbsp;<b><?php echo $doctorname; ?></b></td>
  <td width="34"  class="heading1">&nbsp;<b><?php $new = mysqli_query($dbcnx," SELECT distinct patientid FROM patient_registeration where `createddate` between '$sdate' and '$edate' and doctorname = '$doctorname' "); 
  $pnew = mysqli_num_rows($new);  if($pnew==''){echo "0";}else{echo $pnew;}?></b></td>
   <td width="38" class="heading1">&nbsp;<b><?php $new = mysqli_query($dbcnx," SELECT distinct patientid FROM patient_registeration where `createddate` between '$sdate' and '$edate' and doctorname = '$doctorname' ");  $new = mysqli_num_rows($new);  
	
	
	$new = mysqli_query($dbcnx,"SELECT distinct patientid FROM payments where `paymentdate` between '$sdate' and '$edate' and doctorname = '$doctorname'"); 
	
	$tot = mysqli_num_rows($new); 
	$old = $tot -  $pnew;
	echo abs($old); ?></b></td>
    <td width="38" class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx,"SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Consultation' AND  doctorname = '$doctorname' ");  $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;} ?></b></td>
    <td width="39" class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx,"SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'OPG' AND  doctorname = '$doctorname' ");  $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;} ?></b></td>
    <td width="79" class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx,"SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'OPG' AND  doctorname = '$doctorname' ");  $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;} ?></b></td>
	<td width="62"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx,"SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Scaling' AND  doctorname = '$doctorname' ");  $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;} ?></b></td>
    <td width="96"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx,"SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Filling' AND  doctorname = '$doctorname' ");  $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;} ?></b></td>
    <td width="37"  class="heading1">&nbsp;<b><?  $cons = mysqli_query($dbcnx,"SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'RCT' AND  doctorname = '$doctorname' ");  $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;} ?></b></td>
    <td width="123"  class="heading1">&nbsp;
     <b><?  $cons = mysqli_query($dbcnx,"SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Prosthesis' AND  doctorname = '$doctorname' ");  $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;} ?></b>
      </td>
    <td width="73"  class="heading1">&nbsp;<b><?  $cons = mysqli_query($dbcnx,"SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Esthetic' AND  doctorname = '$doctorname' ");  $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;} ?></b></td>
    <td width="53"  class="heading1">&nbsp;<b><?  $cons = mysqli_query($dbcnx,"SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Ortho' AND  doctorname = '$doctorname' ");  $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;} ?></b></td>
    <td width="58"  class="heading1">&nbsp;<b><?  $cons = mysqli_query($dbcnx,"SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Esthetic' AND  doctorname = '$doctorname' ");  $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;} ?></b></td>
    <td width="88"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx,"SELECT * FROM  `payments` WHERE paymentdate between '$sdate' and '$edate' AND  `treatmentname` =  'Flap Surgery' AND  doctorname = '$doctorname' ");  $pcons = mysqli_num_rows($cons); if($pcons==''){echo "0";}else{echo $pcons;} ?></b></td>
     <td width="61" align="left"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx,"select sum(paid) as addtion from payments where paymentdate between '$sdate' and '$edate' and paymentmode='Card' AND  doctorname = '$doctorname' ");
	$pcons = mysqli_fetch_assoc($cons); 
	if($pcons['addtion']==''){echo"<font color='#FF0000'>-Nil-</font>";}else{echo $pcons ['addtion']; }?>  </b></td>
      <td width="65" align="left"  class="heading1">&nbsp;<b><?php  $cons = mysqli_query($dbcnx,"select sum(paid) as addtion from payments where paymentdate between '$sdate' and '$edate' and paymentmode='Cash' AND  doctorname = '$doctorname' ");
	$pcons = mysqli_fetch_assoc($cons); 
	if($pcons['addtion']==''){echo"<font color='#FF0000'>-Nil-</font>";}else{echo $pcons ['addtion']; }?>  </b></td>
    <td width="74" align="right"  class="heading1">&nbsp;<b><?php $cons = mysqli_query($dbcnx,"select sum(paid) as addtion from payments where paymentdate between '$sdate' and '$edate'  AND  doctorname = '$doctorname' ");
	$pcons = mysqli_fetch_assoc($cons); 
	if($pcons['addtion']==''){echo"<font color='#FF0000'>-Nil-</font>";}else{echo $pcons ['addtion']; }?> </b></td>
    
    </tr>
    </table>
 

 <table width="970" height="72" border="1"><tr  class="headtr">
  <td width="89" height="40"  class="heading1">&nbsp;<b>Date</b></td>
  <td width="98"  class="heading1">&nbsp;<b>DOCTOR NAME</b></td>
   <td width="131" class="heading1">&nbsp;<b>PAT NAME</b></td>
    <td width="115" class="heading1">&nbsp;<b>TREAT NAME</b></td>
    <td width="138" class="heading1">&nbsp;<b>TREAT kDOCTOR</b></td>
    <td width="110" class="heading1">&nbsp;<b>PAYMENT AMT</b></td>
	<td width="114"  class="heading1">&nbsp;<b>PAYMENT OPTION</b></td>
    <td width="139"  class="heading1">&nbsp;<b>NOTES</b></td>

    
   
    </tr>
    <?php
	$doctorname = $_REQUEST['doctorname'];
    $new = mysqli_query($dbcnx,"SELECT * FROM payments where paymentdate between '$sdate' and '$edate' and doctorname = '$doctorname' order by paymentdate desc");
    while($docname = mysqli_fetch_array($new,MYSQLI_ASSOC))
	 
  {
	  $dname = $docname['doctorname'];
  
  ?>
    
    <tr  class="">
  <td width="89" height="21" >&nbsp; <?php 
  $paymentdate = $docname['paymentdate'];
if($paymentdate=='1970-01-01'){echo "";}else{echo date('d-m-Y',strtotime($paymentdate));}
  ?></td>
  <td width="98"  class="">&nbsp;
	
	
  
  
  
  <?php
    if($dname==''){echo "";}else{echo $dname; }?></td>
   <td width="131" class="">&nbsp;
   
   <?php $patientname = $docname['patientname'];
if($patientname==''){echo "";}else{echo $patientname ;} ?> 
   
   
   
   </td>
    <td width="115" class="">&nbsp;<?php $treatmentname = $docname['treatmentname'];
if($treatmentname==''){echo"";}else{echo $treatmentname ;} ?> </td>
    <td width="138" class="">&nbsp;
	
	
	<?php $treatmentname = $docname['treatmentname'];  
	
	   $patientid = $docname['patientid'];
	   
	    $trt = mysqli_query($dbcnx,"SELECT * FROM treatmentdone where treatment = '$treatmentname' and patientid = '$patientid' ");
		//echo "SELECT * FROM treatmentdone where treatment = '$treatmentname' and patientid = '$patientid' ";
		$tname = mysqli_fetch_array($trt,MYSQLI_ASSOC);
		$tname = $tname['doctorname'];
		if($tname==''){echo"";}else{echo $tname;}
	   ?>
    
    
    
     </td>
    <td width="110" class="">&nbsp;<?php $paid = $docname['paid'];
if($paid==''){echo "";}else{echo $paid ;} ?> </td>
	<td width="114"  class="">&nbsp;<?php $paymentmode = $docname['paymentmode'];
if($paymentmode==''){echo"";}else{echo $paymentmode ;} ?> </td>
    <td width="139"  class="">&nbsp;<?php $treatmentname = $docname['treatmentname'];  
	
	   $patientid = $docname['patientid'];
	   
	    $trt = mysqli_query($dbcnx,"SELECT * FROM treatmentdone where treatment = '$treatmentname' and patientid = '$patientid' ");
		$tname = mysqli_fetch_array($trt,MYSQLI_ASSOC);
		$note_other = $tname['note_other'];
		$teeth = $tname['teeth'];
		echo $note_other; ?> &nbsp;<?php  echo $teeth;?> </td>
   
  
    <?php 
  
	}
	 ?>
   
    
    </tr>
    
    
    <tr>
  
  
   
    
    
    
	
    
    
   
   
    
    </tr>
    </table>
 <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
 
  <tr class="headtr">
  
 
    </tr>
 
 <?php  ?>
 <tr height="30" align="right">
   			 <td colspan="10">
             Total Collection Amount:<input type="text" name="num" id="num" maxlength=9 readonly="readonly"  align="right"  onmouseover="isNumeric()" value= "<?php
			 $cons = mysqli_query("select sum(paid) as addtion from payments where paymentdate between '$sdate' and '$edate' AND doctorname = '$doctorname' ");
	$pcons = mysqli_fetch_assoc($dbcnx,$cons); 
	echo $pcons ['addtion'];
			 
			  ?>">
		 <div id="number"></div></td></tr>
	</table>
    
		<table width='100%' border='0'   align='center' cellpadding='0' cellspacing='0'  style='border-left:1px solid #dddddd;border-right:1px solid #dddddd'>
  
  
	
</table>
<center> <?php if($Msg!='') echo $Msg; ?></center> 
</form>
<?=$pagination ?> 

   </td>
   </tr>

  <tr>
  
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
  
</table>
</div>
</form>
<script type="text/javascript">

var nume=document.getElementById('num').value;

   function isNumeric()
  {
	
      var elem=document.niw.num.value;
     if(elem!="") 
      {
        var numericExpression = /^[0-9]+$/;
	       if(elem.match(numericExpression))
          {
		      return true;
        	}
         else
         {
		    alert("Please Enter Only Number ");
		  document.niw.num.value="";
	 	   return false;
	     }
    }
}
function numinwrd()
  {
     var numbr=document.getElementById('num').value;
     var str=new String(numbr)   
     var splt=str.split("");
     var rev=splt.reverse();
     var once=['Zero', ' One', 'Two', 'Three', 'Four',  'Five', 'Six', 'Seven', 'Eight', 'Nine'];
     var twos=['Ten', ' Eleven', ' Twelve', ' Thirteen', ' Fourteen', ' Fifteen', ' Sixteen', ' Seventeen', ' Eighteen', ' Nineteen'];
     var tens=[ '', 'Ten', ' Twenty', ' Thirty', ' Forty', ' Fifty', ' Sixty', ' Seventy', ' Eighty', ' Ninety' ];
     numlen=rev.length;
     var word=new Array();
     
      var j=0;   
     for(i=0;i<numlen;i++)
       {
          switch(i)
           {
            case 0:
                  if((rev[i]==0) || (rev[i+1]==1))
                   {
                      word[j]='';                    
                   }
                   else
                   {
                     word[j]=once[rev[i]];
                    }
                   word[j]=word[j] ;
                   
                   break;
            case 1:
                abovetens();  
                   break;
              case 2:
                if(rev[i]==0)
                {
                  word[j]='';
                } 
               else if((rev[i-1]==0) || (rev[i-2]==0) )
                {
                   word[j]=once[rev[i]]+"Hundred ";                
                }
                else 
                {
                    word[j]=once[rev[i]]+"Hundred and";
                } 
               break;
             case 3:
                    if(rev[i]==0 || rev[i+1]==1)
                   {
                      word[j]='';                    
                   } 
                   else
                   {
                     word[j]=once[rev[i]];
                   }
                if((rev[i+1]!=0) || (rev[i] > 0))
                {
	                 word[j]= word[j]+" Thousand";
	              }
                  break;  
             case 4:
                  abovetens(); 
                    break;  
           
              case 5:
                   if((rev[i]==0) || (rev[i+1]==1))
                   {
                      word[j]='';                    
                   } 
                   else
                   {
                     word[j]=once[rev[i]];
                   }
                word[j]=word[j]+"Lakhs";
                  break;  
          
           case 6:
                  abovetens(); 
                    break;
         
          case 7:
                   if((rev[i]==0) || (rev[i+1]==1))
                   {
                      word[j]='';                    
                   } 
                   else
                   {
                     word[j]=once[rev[i]];
                   }
              word[j]= word[j]+"Crore";
                    break;  
          
           case 8:
                  abovetens(); 
                    break;    
                 default:
	               break;
              }
       
          j++;  
       
       }   
  
 function abovetens()
{
     if(rev[i]==0)
        {
            word[j]='';
        } 
    else if(rev[i]==1)
        {
           word[j]=twos[rev[i-1]];
        }
       else
         {
             word[j]=tens[rev[i]];
         }
}

word.reverse();
var finalw='';
for(i=0;i<numlen;i++)
{

  finalw= finalw+word[i];

}
document.getElementById('number').innerHTML=finalw;
}
function ctck()
{
     var sds = document.getElementById("dum");
     if(sds == null){
        alert("You are using a free package.\n You are not allowed to remove the tag.\n");
     }
     var sdss = document.getElementById("dumdiv");
     if(sdss == null){
         alert("You are using a free package.\n You are not allowed to remove the tag.\n");
     }
}
document.onload ="ctck()";

</script>  


<? include('footer.php');?>
