<?php

session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(1);
$clinicname=$_SESSION['clinicname']; 
include 'config.php';
include("header.php");
$startingdate=$_REQUEST['startingdate'];
$paymentdate=$_REQUEST['paymentdate'];
$patname = $_REQUEST['patname'];
if(($startingdate!='') && ($paymentdate!='') && ($patname!=''))
{
$query1 ="select * from treatmentdone where clinicname='$clinicname' and patname like '%$paname%' and paymentdate between '$startingdate' and '$paymentdate' ";
}
elseif(($startingdate!='') && ($paymentdate!=''))
{
	$query1 ="select * from treatmentdone where  clinicname='$clinicname' and  paymentdate between '$startingdate' and '$paymentdate'";
}
elseif(($patname!='') && ($paymentdate!=''))
{
	$query1 ="select * from treatmentdone where clinicname='$clinicname' and patname like '%$patname%' and paymentdate='$paymentdate'";
}
elseif(($patname!='') && ($startingdate!=''))
{
	$query1 ="select * from treatmentdone where clinicname='$clinicname' and patname like '%$patname%' and paymentdate='$startingdate'";
}
elseif(empty($startingdate) && empty($paymentdate))
{
	$query1 ="select * from treatmentdone where clinicname='$clinicname' and  patname like '%$patname%'";
}
elseif(empty($startingdate) && empty($patname))
{
	$query1 ="select * from treatmentdone where clinicname='$clinicname' and paymentdate  between '$paymentdate' and '$paymentdate' ";
}
elseif(empty($paymentdate) && empty($patname))
{
	$query1 ="select * from treatmentdone where clinicname='$clinicname' and paymentdate  like '%$startingdate%' ";
}
else
{
	$query1 ="select * from treatmentdone where clinicname='$clinicname'";
}

?>
<link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" src="js/tcal.js"></script>
<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<script type="text/javascript">
$().ready(function() {
	
	$("#mobileno").autocomplete("automobileno.php", {
		width:190,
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
	
	$("#patname").autocomplete("autoapppatientname1.php", {
		width:190,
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


<div id="centercontent">

<div class="smallmenu">Dashboard </a><a href="reports.php" style="text-decoration:none;color:#000">Reports</a> >> Accounts</div>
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
    <td width="32%" height="40" align="right"><input type="text_box" autocomplete="off" class="tcal" name="startingdate" placeholder="From Date" /></td>
    <td width="2%">&nbsp;</td>
	<td width="11%"><input type="text_box" autocomplete="off" class="tcal" name="paymentdate" placeholder="Payment Date" /></td>
	<td width="4%"> <input type="hidden" name="course_val1" id="course_val1" /></td>
    <td width="25%"><input type="text" name="patname"  id="patname" value="" placeholder="Paient Name"/></td>
    <td width="26%"><input type="submit" value="Search" name="search" /></td>
  </tr>
</table></td>
    </tr>
  
</table>
</div>


  <br />
  <div align="right"><a href="accountsprint.php" style="text-decoration:none"><img src="images/printButton.gif"/></a></div>


 <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
  <tr class="headtr">
  <td width="10%" class="heading1">&nbsp;No</td>
  <td width="35%" class="heading1">&nbsp;Patient Name</td>
   <td width="20%" class="heading1">&nbsp;Total amount</td>
    <td width="20%" class="heading1">&nbsp;Total Paid</td>
	<td width="15%" class="heading1">&nbsp;Balance</td>
    </tr>
	</table>
    
		<table width='100%' border='0'   align='center' cellpadding='0' cellspacing='0'  style='border-left:1px solid #dddddd;border-right:1px solid #dddddd'>
  <?php
    include 'config.php';
if(isset($_POST['name']))
    $names = explode(" ", $_POST['name']);
	$result=mysqli_query($dbcnx,$query1)or die("Select error".mysqli_error());
	
   $check=mysqli_num_rows($result);
  if($check==0)
	{
	$Msg="<font color='#CC3300'>No Records Found!</font>";
	}else{	
	
  while($fet = mysqil_fetch_array($result,MYSQLI_ASSOC))
  {
	$id=$fet['id'];  
	$patientid=$fet['patientid']; 
  $patname=$fet['patname'];
 $totalamount=$fet['totalamount']; 
	$totalpaid=$fet['totalpaid'];
 $balance=$fet['balance']; 
  
  echo " <tr class='headinnertr'>
                                            <td class='headinnerpad' width='10%'>$id</td>
										    <td class='headinnerpad' width='35%'>$patname</td>
											  <td class='headinnerpad' width='20%'>$totalamount</td>
											  <td class='headinnerpad' width='20%'>$totalpaid</td>
											  <td class='headinnerpad' width='15%'>$balance</td>
										 	
										
							 						 	
										
							</tr>";
}}?>
  
	<tr height="30">
   			 <td colspan="10" align="right">
             Total Collection Amount:<input type="text" name="num" id="num" maxlength=9   onmouseover="isNumeric()" value=<?php 
			 
 
  
  if(($startingdate!='') && ($paymentdate!='') && ($patname!=''))
{
$select1 = mysqli_query($dbcnx,"select sum(totalpaid) as addtion from treatmentdone where clinicname='$clinicname' and patname like '%$paname%' and paymentdate between '$startingdate' and '$paymentdate' ");
}
elseif(($startingdate!='') && ($paymentdate!=''))
{
	$select1 = mysqli_query($dbcnx,"select sum(totalpaid) as addtion from treatmentdone where  clinicname='$clinicname' and  paymentdate between '$startingdate' and '$paymentdate' ");
}
elseif(($patname!='') && ($paymentdate!=''))
{
	$select1 = mysqli_query($dbcnx,"select sum(totalpaid) as addtion from treatmentdone where clinicname='$clinicname' and patname like '%$patname%' and paymentdate='$paymentdate'");
}
elseif(($patname!=''))
{
	$select1 = mysqli_query($dbcnx,"select sum(totalpaid) as addtion from treatmentdone where clinicname='$clinicname' and  patname like '%$patname%'");
}
elseif(($paymentdate!=''))
{
	$select1 = mysqli_query($dbcnx,"select sum(totalpaid) as addtion from treatmentdone where clinicname='$clinicname' and paymentdate  between '$paymentdate' and '$paymentdate' ");
}
else
{
	$select1 = mysqli_query($dbcnx,"select sum(totalpaid) as addtion from treatmentdone where clinicname='$clinicname' limit 0,10");
}
  $fetch=mysqil_fetch_array($select1,MYSQLI_ASSOC);
 echo  $fetch['addtion'];

 
 		 ?>>
		 <div id="number"></div></td></tr>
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


<?php include('footer.php');?>
 
   
  











