<?php
session_start();
/*if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";*/
error_reporting(1);
$clinicname=$_SESSION['clinicname']; 
include 'config.php';
include("header.php");
$starting=$_REQUEST['startingdate'];
$startingdate = date('d-m-y',strtotime($starting));
$payment=$_REQUEST['paymentdate'];
$paymentdate = date('d-m-y',strtotime($payment));
$smsno = $_REQUEST['smsno'];
$patname = $_REQUEST['patname'];
 $sms = $_REQUEST['sms'];
//echo $sms;
if( $sms != '')
{
$mobileno =  $smsno;
//echo $mobileno ;
  //$message1=$_REQUEST['message'];
  $message = "$sms";
  //echo $message;
     //user Email//
	  $ch = curl_init();
         $user="chennaidentalcare@gmail.com:orange123";
		 
		 
        $receipientno="<br>".$mobileno."<br>"; 
        $senderID="TEST SMS"; 
     $msgtxt="<br>".$message."<br>"; 
       curl_setopt($ch,CURLOPT_URL,  "http://api.mVaayoo.com/mvaayooapi/MessageCompose");
       curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
       curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "user=$user&senderID=$senderID&receipientno=$mobileno&msgtxt=$message");
       $buffer = curl_exec($ch);

$curdate = date("Y-m-d");
$ydate=date('Y-m-d',strtotime("-1 days"));
 $query="insert into rsms set dname ='NIL',total='NIL',card='NIL',cash='NIL',branch='CDC_ECR',date='$ydate'";

$exqquery=mysqli_query($dbcnx, $query) or die("select error".mysqli_error());
  /************email***********/



/************email***********/

}
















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
<script type="text/javascript">
function validation()
{


var a = document.smsform.smsno.value;
if(b=="")
{
alert("Please Enter Your Message Here");
document.smsform.smsno.focus();
return false;
}
}
</script>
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
<?php include('menu.php');?>

<div id="centercontent">

<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="reports" style="text-decoration:none;color:#000">Reports</a> >> Accounts</div><div class="gobackbutton"></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
	
   <td align="left" valign="top" class="rightmidlarge">
      
<form name="niw" action="#" method="POST" onmouseover="numinwrd() ">

<div class="searchbg"><table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="40%" align="left" valign="top"><div class="searchbgsmall">
      <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
          <td class="bord-txt">Search By  </td>
          <td><img src="images/search.png" width="18" height="18" /></td>
          </tr>
      </table>
      </div></td>
    <td width="3%">&nbsp;</td>
    <td width="37%">&nbsp;</td>
    <td width="20%">&nbsp;</td>
  </tr>
  <tr>
    <td colspan="4">
	
	<table width="100%" border="0" align="center">
 
  <tr>
    <td width="32%" height="40" align="right"><input type="text_box" class="tcal" value="" name="startingdate" placeholder="From Date" /></td>
    <td width="2%">&nbsp;</td>
	<td width="11%"><input type="text_box" class="tcal" name="enddate" value="" placeholder="End Date" /></td>
	<td width="4%"> <input type="hidden" name="course_val1" id="course_val1" /></td>
   <!-- <td width="25%"><input type="text" name="patname"  id="patname" value="" placeholder="Paient Name"/></td>-->
    <td width="26%"><input type="submit" value="Search" name="search" /></td>
  </tr>
</table></td>
    </tr>
    
    
    <?php 
$sdate = $_REQUEST['startingdate'];
	$sdate = str_replace('/', '-', $sdate);
    $sdate = date('Y-m-d', strtotime($sdate));
	$edate = $_REQUEST['enddate'];
	$edate = str_replace('/', '-', $edate);
    $edate = date('Y-m-d', strtotime($edate));
?>
    
    
    

  
</table>
</div>

</form>
<?php ?>
<form name="smsform" action="#" method="POST" onsubmit="return validation()">

  <br />
  <table width="98%">
  
      <?php 
$sdate = $_REQUEST['startingdate'];
	$sdate = str_replace('/', '-', $sdate);
    $sdate = date('Y-m-d', strtotime($sdate));
	$edate = $_REQUEST['enddate'];
	$edate = str_replace('/', '-', $edate);
    $edate = date('Y-m-d', strtotime($edate));



if( $edate == '') 
	{
	$gsms = mysqli_query($dbcnx, "SELECT DISTINCT createddate FROM patient_registeration order by createddate asc");
	//echo "SELECT DISTINCT createddate FROM patient_registeration where createddate between $sdate and $edate order by createddate desc";
	}
	else
	{
	$gsms = mysqli_query($dbcnx, "SELECT DISTINCT email, mobileno FROM patient_registeration order by createddate desc");
	//echo "SELECT DISTINCT createddate FROM patient_registeration where createddate between '$sdate' and '$edate' order by createddate desc";
	}
	?>
    
    
   <tr valign="top">
     <td width="13%" valign="top">&nbsp;&nbsp;&nbsp;&nbsp;<strong>Patient Numbers : </strong>&nbsp;&nbsp;&nbsp;</td>
    <td width="28%" height="40"  valign="middle" >
      <textarea  rows="10" cols="50" id="smsno" name="smsno" readonly="readonly"  >
<?php while($report = mysqli_fetch_array($gsms, MYSQLI_ASSOC))
	 
  {
	  $rsms = $report['email'];
	  echo $rsms;?>,<?php
	
	} ?>
</textarea> </td>
    <td width="0%">&nbsp;</td><td width="10%" valign="top">&nbsp;&nbsp;&nbsp;&nbsp;<strong>Message :  </strong>&nbsp;&nbsp;&nbsp;</td>
	<td  valign="middle" ><!--<textarea id="sms" name="sms"  rows="10" cols="50"   ></textarea> --><input style="height:165px;" size="45" height="165" type="text" required="required" id="sms" name="sms" />

</td>
<td width="20%" align="center" valign="middle">&nbsp;<input type="submit" value="sms" name="msg" id="msg" height="75"  width="200"/> </td>
    
    </tr>
  
  
  
  <!--<tr  class="">
  <td width="1232" height="53"  class="">&nbsp;<div align="right"><a href="accountsprint?startingdate=<?php echo $sdate; ?> && enddate=<?php echo $edate ; ?>" style="text-decoration:none"><img src="images/printButton.gif"/></a>
 </div></td>
  <td width="65"  class="">&nbsp; <div align="left"><a  href="csms?patientid=<?php echo $patientid;?>&id=<?php echo $id;?>" onClick="window.open('csms?patientid=<? echo $patientid;?>&id=<?php echo $id;?>','popup','width=1200,height=550,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');"><input type="button" value="mess"  /></a>
  </div></td></tr>--></table>
 
</form>
 <table><tr  class="headtr">
 
  <td width="300"  class="heading1">&nbsp;<b>Patient Name</b></td>
   <td width="285" class="heading1">&nbsp;<b>Patient No</b></td>
    
     <td width="567"  class="heading1">&nbsp;<b>Message  </b></td>
     
    
    </tr>
    <?php
    include 'config.php'; 
	$sdate = $_REQUEST['startingdate'];
	$sdate = str_replace('/', '-', $sdate);
    $sdate = date('Y-m-d', strtotime($sdate));
	$edate = $_REQUEST['enddate'];
	$edate = str_replace('/', '-', $edate);
    $edate = date('Y-m-d', strtotime($edate));
	//echo $edate;
	//echo $sdate;
	if( $sms != '') 
	{
	$gsms = mysqli_query($dbcnx, "SELECT * FROM patient_registeration order by createddate asc");
	//echo "SELECT DISTINCT createddate FROM patient_registeration where createddate between $sdate and $edate order by createddate desc";
	}
	else
	{
	$gsms = mysqli_query($dbcnx, "SELECT * FROM patient_registeration where createddate between '$sdate' and '$edate' order by createddate desc");
	//echo "SELECT DISTINCT createddate FROM patient_registeration where createddate between '$sdate' and '$edate' order by createddate desc";
	}
	
	while($report = mysqli_fetch_array($gsms, MYSQLI_ASSOC))
	 
  {
	  $rep = $report['patientname'];
	  $msgmob = $report['mobileno'];
	  $mss = "Message has been sent" ;
	  //echo $report['createddate'];
	if( $sms != '') {
	?>
	
	
	
	
    
    <tr  class="">
    
    <td width="300"  class="">&nbsp; <?php echo $rep; ?></td>
    <td width="285" class="">&nbsp;  <?php echo $msgmob; ?></td>
    <td width="567" class="">&nbsp;  <?php echo $mss; ?></td>
    
	</tr>
     
    
    <?php }} ?>
    
    </table>
 <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
 
  <tr class="headtr">
  
 
    </tr>
 
 <?php  ?>
 
	</table>
    
		<table width='100%' border='0'   align='center' cellpadding='0' cellspacing='0'  style='border-left:1px solid #dddddd;border-right:1px solid #dddddd'>
  
  
	
</table>
<center> <? if($Msg!='') echo $Msg; ?></center> 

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


<?php include('footer.php');?>
 
   
  







