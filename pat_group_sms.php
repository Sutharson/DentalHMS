<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
error_reporting(1);
$clinicname=$_SESSION['clinicname']; 
include ("config.php");
include ("header.php");
if(isset($_POST['Send']))
{
$mobileno = $_POST['mobileno'];
$message = $_POST['message'];
if($mobileno != '')
{

	     $ch = curl_init();
         $user="chennaidentalcare@gmail.com:orange123";
		 $senderID="TEST SMS"; 
         curl_setopt($ch,CURLOPT_URL,  "http://api.mVaayoo.com/mvaayooapi/MessageCompose");
         curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
         curl_setopt($ch, CURLOPT_POST, 1);
         curl_setopt($ch, CURLOPT_POSTFIELDS, "user=$user&senderID=$senderID&receipientno=$mobileno&msgtxt=$message");
         $return_val = curl_exec($ch);
		 

}
}
if($return_val!='')
{
$msg="Message has been sent";
}
?>
<script type="text/javascript">
function validation()
{


var a = document.smsform.mobileno.value;
if(b=="")
{
alert("Please Enter Your Message Here");
document.smsform.mobileno.focus();
return false;
}
}
</script>



<?php include('menu.php');?>

<div id="centercontent">

<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a><a href="groupsms" style="text-decoration:none;color:#000">Group Sms</a> >> Patient Group Sms</div><div class="gobackbutton"></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
   
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   
	
   <td align="left" valign="top" class="rightmidlarge">
      
<form name="niw" action="#" method="get" onmouseover="numinwrd() ">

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
    
   
    

  
</table>
</div>

</form>
<?php ?>
<form name="smsform" action="#" method="post" onsubmit="return validation()">

  <br />
  <table width="98%">
  
      <?php 
     $sdate =date('Y-m-d',strtotime($_GET['startingdate']));
	
	$edate = date('Y-m-d',strtotime($_GET['enddate']));
	



	if($sdate!='' && $edate!='')
	{
	$gsms = mysqli_query($dbcnx, "SELECT DISTINCT mobileno FROM patient_registeration where mobileno!='' and  status='Active' and createddate between '$sdate' and '$edate' order by createddate desc");
	
	}
	?>
    <center><font color="#009900"><b><?php if($msg!=''){ echo $msg;}?></b></font></center>
    
   <tr valign="top">
     <td width="13%" valign="top">&nbsp;&nbsp;&nbsp;&nbsp;<strong>Patient Numbers : </strong>&nbsp;&nbsp;&nbsp;</td>
    <td width="28%" height="40"  valign="middle" >
      <textarea  rows="10" cols="50" id="mobileno" name="mobileno"   >
<?php while($report = mysqli_fetch_array($gsms, MYSQLI_ASSOC))
	 
  {
	  $rsms = $report['mobileno'];
	  echo $rsms.",";
	  }
	  
	  ?>
	
</textarea> </td>
    <td width="0%">&nbsp;</td><td width="10%" valign="top">&nbsp;&nbsp;&nbsp;&nbsp;<strong>Message :  </strong>&nbsp;&nbsp;&nbsp;</td>
	<td  valign="middle" ><textarea name="message" rows="10" cols="10"></textarea></td>

</td>
<td width="20%" align="center" valign="middle">&nbsp;<input type="submit" value="Send" name="Send" height="75"  width="200"/> </td>
    
    </tr>
  </table>
 
</form>
 <font color="#009933"> <b>Total Mobileno Count :</b></font> <font color="#FF0000"><b><?php 
     $sdate =date('Y-m-d',strtotime($_GET['startingdate']));
	
	$edate = date('Y-m-d',strtotime($_GET['enddate']));
	
	if($sdate!='' && $edate!='')
	{
	$gsms = mysqli_query($dbcnx, "SELECT DISTINCT mobileno,patientname FROM patient_registeration where  mobileno!='' and status='Active' and createddate between '$sdate' and '$edate' order by createddate desc");
	echo $gsmsval=mysqli_num_rows($gsms);
	}
	?></b></font>
 <table><tr  class="headtr">
 
  <td width="300"  class="heading1">&nbsp;<b>Patient Name</b></td>
   <td width="285" class="heading1">&nbsp;<b>Mobileno</b></td>
    
     <td width="567"  class="heading1">&nbsp;<b>Status</b></td>
     
    
    </tr>
     <?php 
     $sdate =date('Y-m-d',strtotime($_GET['startingdate']));
	
	$edate = date('Y-m-d',strtotime($_GET['enddate']));
	
	if($sdate!='' && $edate!='')
	{
	$gsms = mysqli_query($dbcnx, "SELECT DISTINCT mobileno,patientname FROM patient_registeration where  mobileno!='' and status='Active' and createddate between '$sdate' and '$edate' order by createddate desc");
	while($row=mysqli_fetch_array($gsms, MYSQLI_ASSOC))
	{
	$patientname=$row['patientname'];
	$mobileno=$row['mobileno'];
	$msg="Message In Queue";
	
	?>
	
	
	
	
    
    <tr  class="">
    
    <td width="300"  class="">&nbsp; <?php echo $patientname; ?></td>
    <td width="285" class="">&nbsp;  <?php echo $mobileno; ?></td>
    <td width="567" class="">&nbsp;  <?php echo $msg; ?></td>
    
	</tr>
     
    
    <?php }}?>
    
    </table>
 <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
 
  <tr class="headtr">
  
 
    </tr>
 
 <?  ?>
 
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
  


<?php include('footer.php');?>
 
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
