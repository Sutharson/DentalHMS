<?php

session_start();

if(empty($_SESSION['username']))
echo"<script>window.location.href='../index'</script>";

error_reporting(1);

include ("config.php");

include ("header.php");

?>

<script type='text/javascript' src='js/jquery.autocomplete.js'></script>

<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />

<script type="text/javascript">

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

	


</script>



<div id="centercontent">



<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000"> <img src="./images/homeicon.png" height="25" width="25"  title="Main Page"  /> Home >> </a> Consultant Payment</div><div class="gobackbutton"></div><div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="./images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div>

<table width="100%" border="0" cellpadding="0" cellspacing="0">

  <tr>

   

    <td width="73%" class="righttoplarge">&nbsp;</td>

  </tr>

  <tr>

   

	

   <td align="left" valign="top" class="rightmidlarge">

      

<form name="niw" action="#" method="get" onmouseover="numinwrd() ">

<br /><br />
 

 <table><tr  class="headtr">

  <td width="200"  class="heading1">&nbsp;<b>S.No</b></td>
  
  <td width="600"  class="heading1">&nbsp;<b>Consultant Name</b></td>

  <td width="200"  class="heading1">&nbsp;<b>No Of Cases</b></td>

   


    </tr>

    <?

    include 'config.php'; 

	date_default_timezone_set("Asia/Calcutta");
	
	$cdate=date('Y-m-d');
	//$cdate1=date('d-m-Y');
	 $x=date('Y-m-d',strtotime('first day of this month'));
	$rpt = mysql_query("SELECT DISTINCT name FROM chennaid_ecr.tbl_consultant_info where status='Active' order by name asc");

    $i=0;
	 while($report = mysql_fetch_array($rpt))

	 

  {
     $i++;
	 
	  $name = $report['name'];

	

  ?>

 

    <tr class='headinnertr'>
	
	  <td width="200"   class="headinnerpad">&nbsp;<b><? echo $i; ?></b></td>

  <td width="600"  class="headinnerpad">&nbsp;<b><? echo $name; ?></b></td>

  
	
	<td width="200"  class="">&nbsp;<?  

	

	$econs = mysql_query("select * from chennaid_ecr.treatmentdone where  consultant='$name' and paymentdate between '$x' and '$cdate' ");    

	

	$echeck=mysql_num_rows($econs);
	
	/*$acons = mysql_query("select * from chennaid_ady.treatmentdone where  consultant='$name' and paymentdate between '$x' and '$cdate' ");    

	

	$acheck=mysql_num_rows($acons);
	
	$ccons = mysql_query("select * from chennaid_chrompet.treatmentdone where  consultant='$name' and paymentdate between '$x' and '$cdate' ");    

	

	$ccheck=mysql_num_rows($ccons);
	
	$ocons = mysql_query("select * from chennaid_omr.treatmentdone where  consultant='$name' and paymentdate between '$x' and '$cdate' ");    

	

	$ocheck=mysql_num_rows($ocons);
	
	$tcons = mysql_query("select * from chennaid_tri.treatmentdone where  consultant='$name' and paymentdate between '$x' and '$cdate' ");    

	

	$tcheck=mysql_num_rows($tcons);
	
	$mcons = mysql_query("select * from chennaid_medavakkam.treatmentdone where  consultant='$name' and paymentdate between '$x' and '$cdate' ");    

	

	$mcheck=mysql_num_rows($mcons);


   echo $totcheck=$echeck+$acheck+$ccheck+$ocheck+$tcheck+$mcheck;*/
 echo $totcheck=$echeck;
	

	 }?></td>
	

    

    </tr>
	
	<tr  >
	
	
    </tr>
	

    </table>

 


 
</form>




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
