<?php
session_start();

include 'config.php';

if (empty($_SESSION['username']))
    echo "<script>window.location.href='index'</script>";

if (empty($_SESSION['clinicname']))
    echo "<script>window.location.href='index'</script>";

$clinicname = $_SESSION['clinicname'];

include("config.php");

include 'header.php';

error_reporting(1);


session_start();


date_default_timezone_set("Asia/Calcutta");


$res3 = implode(',', $_POST['others']);
$others = $_POST['text'];
$others1 = $_POST['text1'];
$rad = $_POST['radio'];
$res1 = implode(',', $_POST['jqdemo']);
//echo $res1;
$fill = $_POST['filling'];
$prosthesis = $_POST['prosthesis'];
$ortho = $_POST['ortho'];
$esthetic = $_POST['esthetic'];
$RCT = $_POST['RCT'];
$RCT1 = $_POST['RCT1'];
$fill1 = $_POST['filling1'];
$prosthesis1 = $_POST['prosthesis1'];
$ortho1 = $_POST['ortho1'];
$esthetic1 = $_POST['esthetic1'];
$id = $_SESSION['patientid'];
$sql = mysqli_query($dbcnx, "select  patientid,patientname,clinicname,age,gender,createddate,doctorname from patient_registeration where patientid='$id' and clinicname='$clinicname'") or die("select error" . mysqli_error());

$result = mysqli_fetch_array($sql, MYSQLI_ASSOC);

$patientname = $result['patientname'];
$result1 = $result['clinicname'];
$patientid = $_POST['patientid'];
$treatment = $_POST['treatment'];
$doctorname = $_POST['doctorname'];
$clinicname = $_POST['clinicname'];
$paymentdate = $_POST['paymentdate'];

$paymentdate = str_replace('/', '-', $paymentdate);
$paymentdate = date('Y-m-d', strtotime($paymentdate));

$amount = $_POST['amount'];
$resdp = $_POST['resdp'];
$cfteeth = $_POST['cfteeth'];
date_default_timezone_set('Asia/Calcutta');
if ($exqquery || exqqueryf || $exqqueryp || $exqqueryo || $exqquerye || $exqqueryr || $exqqueryfc || $exqquerypc || $exqqueryoc || $exqqueryec || $exqqueryrc || $exqquery5) {
    
    echo "<script>window.location.href='estimate?id='$id'</script>";
}

if (isset($_GET['action']) == "submit") {
    $did = $_GET['patientid'];
    
    $did1 = $_GET['id'];
    
    $sql = "delete from treatmentplan where patientid='$did' and id='$did1'";
    
    $exqquery1 = mysqli_query($dbcnx, $sql) or die("delete error" . mysqli_error());
}


if ($exqquery1) {
    
    echo "<script>window.location.href='estimate?id='$did'</script>";  
}

?>

<script type='text/javascript' src='js/jquery.autocomplete.js'></script>

<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />

<script type="text/javascript">

$().ready(function() {

    $('#estimate').addClass('active');
    $("#course").autocomplete("get_course_list1", {
        width: 110,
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



</script>



<script type="text/javascript">



$().ready(function() {



    



    $("#filling").autocomplete("note_fill", {



        width: 150,



        matchContains: true,



        mustMatch: false,



        //minChars: 0,



        //multiple: true,



        //highlight: false,



        //multipleSeparator: ",",



        selectFirst: false



    });



    



    $("#filling").result(function(event, data, formatted) {



        $("#course_val").val(data[1]);



    });



});



</script>



<script type="text/javascript">



$().ready(function() {



    



    $("#note_other").autocomplete("autotreatmentdone", {



        width:810,



        matchContains: true,



        mustMatch: false,



        //minChars: 0,



        //multiple: true,



        //highlight: false,



        //multipleSeparator: ",",




        selectFirst: false



    });



    



    $("#note_other").result(function(event, data, formatted) {



        $("#course_val").val(data[1]);



    });



});



</script>



<script type="text/javascript">



$().ready(function() {



    



    $("#note_other1").autocomplete("autotreatmentdone", {



        width:810,



        matchContains: true,



        mustMatch: false,



        //minChars: 0,



        //multiple: true,



        //highlight: false,



        //multipleSeparator: ",",



        selectFirst: false



    });



    



    $("#note_other1").result(function(event, data, formatted) {



        $("#course_val").val(data[1]);



    });



});



</script>



<script type="text/javascript">



$().ready(function() {



    



    $("#prosthesis").autocomplete("note_prosthesis", {



        width: 150,



        matchContains: true,



        mustMatch: false,



        //minChars: 0,



        //multiple: true,



        //highlight: false,



        //multipleSeparator: ",",



        selectFirst: false



    });



    



    $("#prosthesis").result(function(event, data, formatted) {



        $("#course_val").val(data[1]);



    });



});



</script>



<script type="text/javascript">



$().ready(function() {



    



    $("#ortho").autocomplete("note_ortho", {



        width: 150,



        matchContains: true,



        mustMatch: false,



        //minChars: 0,



        //multiple: true,



        //highlight: false,



        //multipleSeparator: ",",



        selectFirst: false



    });



    



    $("#ortho").result(function(event, data, formatted) {



        $("#course_val").val(data[1]);



    });



});



</script>



<script type="text/javascript">



$().ready(function() {



    



    $("#esthetic").autocomplete("note_esthetic", {



        width: 150,



        matchContains: true,



        mustMatch: false,



        //minChars: 0,



        //multiple: true,



        //highlight: false,



        //multipleSeparator: ",",



        selectFirst: false



    });



    



    $("#esthetic").result(function(event, data, formatted) {



        $("#course_val").val(data[1]);



    });



});



</script>



<script type="text/javascript">



$().ready(function() {



    



    $("#RCTa").autocomplete("note_rct", {



        width: 150,



        matchContains: true,



        mustMatch: false,



        //minChars: 0,



        //multiple: true,



        //highlight: false,



        //multipleSeparator: ",",



        selectFirst: false



    });



    



    $("#RCTa").result(function(event, data, formatted) {



        $("#course_val").val(data[1]);



    });



});



</script>







<script type="text/javascript">



$().ready(function() {



    



    $("#filling1").autocomplete("note_fill", {



        width: 150,



        matchContains: true,



        mustMatch: false,



        //minChars: 0,



        //multiple: true,



        //highlight: false,



        //multipleSeparator: ",",



        selectFirst: false



    });



    



    $("#filling1").result(function(event, data, formatted) {



        $("#course_val").val(data[1]);



    });



});



</script>



<script type="text/javascript">



$().ready(function() {



    



    $("#prosthesis1").autocomplete("note_prosthesis", {



        width: 150,



        matchContains: true,



        mustMatch: false,



        //minChars: 0,



        //multiple: true,



        //highlight: false,



        //multipleSeparator: ",",



        selectFirst: false



    });



    



    $("#prosthesis1").result(function(event, data, formatted) {



        $("#course_val").val(data[1]);



    });



});



</script>



<script type="text/javascript">



$().ready(function() {



    



    $("#ortho1").autocomplete("note_ortho", {



        width: 150,



        matchContains: true,



        mustMatch: false,



        //minChars: 0,



        //multiple: true,




        //highlight: false,



        //multipleSeparator: ",",



        selectFirst: false



    });



    



    $("#ortho1").result(function(event, data, formatted) {



        $("#course_val").val(data[1]);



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



        width:145,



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
 <?php
include 'menu_admin_patient.php';

?>

<div id="centercontent">

<div class="smallmenu"><a href="main" style="text-decoration:none;color:#000">Home >> </a>Estimate Details<a href="pat_search" style="text-decoration:none"><img src="images/icon/1355738418_search.png" width="25" height="25" title="Old patient"/></a>&nbsp;&nbsp;&nbsp;<a href="totalpatientreport" style="text-decoration:none"><img src="images/icon/1366210170_User Info.png" width="25" height="25"  title="Patient Total Profile"/></a>&nbsp;&nbsp;&nbsp;<a href="pendingcases" style="text-decoration:none"><img src="images/icon/pending.jpg" width="25" height="25"  title="Pending Cases"/></a>&nbsp;<a href="main" style="text-decoration:none"><img src="images/homeicon.png" height="25" width="25"  title="Main Page"  /></a>&nbsp;<a  style="cursor:pointer" onClick="window.open('profile_old?patientid=<?php
echo $_SESSION['patientid'];
?>','popup','width=1200,height=650,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');" return false><img src="images/useredit.jpg" height="25" width="25"  title="update patient profile information"/></a></div>

<div class="gobackbutton"><a href="newpatient" style="text-decoration:none"><img src="images/icon/1355738137_contact-new.png" height="25" width="25"  title="New Patient"/></a><a style="float:right" href="javascript:history.go(-1)">

          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div> 


<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>

    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
   <td align="left" valign="top" class="rightmidlarge">
    <link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" language="javascript" src="JScript/autosuggestapp.js"></script>
<script type="text/javascript" src="js/tcal.js"></script>
<script type="text/javascript" src="jquery.valid ate.min.js"></script>
<style>

.error {
    color: #FB3A3A;
    display: inline-block;
    padding: 0;
    text-align: left;
}

</style>
<script type="text/javascript" src="js/valida tion.js"></script>
   <form method="POST" id="cms" action="" onSubmit="return sayHello()">
    <style type="text/css">
/* This class is placed on the HTML Panel Container element
 * whenever it is loading data. */
 .button {
     background: rgb(28, 184, 65); 
     width:200px;
     height:70px;
}

.teet
{ 
    width:105px;
    overflow:auto;
    text-align:center;
}



.HTMLPanelLoading {
 background-color:#999999;
}



/* This class is placed on the HTML Panel Container element
 * when a load request has failed. */

.HTMLPanelError {
    background-color:#FF0000;
}

/* These classes are used to hide any HTML Panel state markup
 * within an HTML Panel container. */

.HTMLPanelLoadingContent, .HTMLPanelErrorContent {
    display: none;
}

</style>
<script>
$(document).ready(function(){
  $("p").dblclick(function(){
   alert("Session Passed Successfully");
  });
});


</script>

<script type="text/javascript"> 

$(document).ready(function() {
    /* see if anything is previously checked and reflect that in the view*/
    $(".checklist input:checked").parent().addClass("selected");
    /* handle the user selections */
    $(".checklist .checkbox-select").click(
        function(event) {
            event.preventDefault();
            $(this).parent().addClass("selected");
            $(this).parent().find(":checkbox").attr("checked","checked");
        }
    );

    $(".checklist .checkbox-deselect").click(

        function(event) {

            event.preventDefault();
            $(this).parent().removeClass("selected");
            $(this).parent().find(":checkbox").removeAttr("checked");

        }

    );
});


</script>
<script type="text/javascript"> 
$(document).ready(function() {

    /* see if anything is previously checked and reflect that in the view*/
    $(".checklist1 input:checked").parent().addClass("selected"); 
    /* handle the user selections */
    $(".checklist1 .checkbox-select").click(

        function(event) {
            event.preventDefault();
            $(this).parent().addClass("selected");
            $(this).parent().find(":checkbox").attr("checked","checked");

        }
    );


    $(".checklist1 .checkbox-deselect").click(
        function(event) {
            event.preventDefault();
            $(this).parent().removeClass("selected");
            $(this).parent().find(":checkbox").removeAttr("checked");
        }
    );


});

</script>
<script type="text/javascript">



        function show() { document.getElementById('adult').style.display = 'block'; }

        function hide() { document.getElementById('adult').style.display = 'none'; }

        function show1() { document.getElementById('child').style.display = 'block'; }

        function hide1() { document.getElementById('child').style.display = 'none'; }

        function show2() { document.getElementById('text').style.display = 'block'; }

        function hide2() { document.getElementById('text').style.display = 'none'; }  
        function submitform()
{
  document.cart.submit();
}
      </script>

  <div class="inner_title"><div style="float:left; width:35%">Estimate</div><div  style="float:left; width:65%">
  <table width="100%" border="0" cellpadding="0" cellspacing="5">

           <tr>
         <td style="width:50%" align="center"><b><?php
echo $result['patientid'];
?></b>&nbsp;&nbsp;<b><?php
echo $result['patientname'];
?></b></td>


           <td style="width:25%" align="center"><b><?php
echo $result['age'];
?>  <strong> / </strong> <?php
echo $result['gender'];
?></b></td>

                        <td style="width:25%" align="center"><b><?php
echo date('d-m-Y', strtotime($result['createddate']));
?></b></td>
           </tr>

       </table>

       </div></div><br />
       <div align="left"><strong>Treatment Plan</strong></div>
        <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>

  <tr class="headtr">
     <td width="8%" class="heading1">&nbsp;Date</td>
     <td width="22%" class="heading1">&nbsp;Doctor Name</td>
      <td width="14%" class="heading1">&nbsp;Treatment Name</td>
      <td width="10%" class="heading1">&nbsp;Amount</td>
      <td width="15%" class="heading1">&nbsp;Tooth No </td>
        <td width="15%" class="heading1">&nbsp;Notes</td>
           <td width="8%" align="center" class="heading1">Add</td>
  </tr>
  <?php

include 'config.php';

mysqli_query($dbcnx, "DROP TABLE totaltreatmentplan");

if (isset($_POST['name']))
    $names = explode(" ", $_POST['name']);

$id = $_SESSION['patientid'];



$clinicname = $_SESSION['clinicname'];

$query1 = "create table totaltreatmentplan(select id,patientid,patientname,treatmentname,auto_value,teeth,doctorname,treatmentdate,note_other,clinicname,amount,estimateoption from treatmentplan where patientid = '$id'  and clinicname='$clinicname'  order by id desc)";

$result = mysqli_query($dbcnx, $query1) or die("Select error" . mysqli_error());


$tbl_name = "totaltreatmentplan";



$targetpage = "estimate.php";



include("pagefunction.php");










$check = mysqli_num_rows($result);



if ($check == 0) {
    
    
    
    $Msg = "<font color='#CC3300'>No Records Found!</font>";
    
    
    
    
    
    
    
} else {
    
    
    
    while ($fet = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                
        $id = $fet['id'];
        
        $patientid = $fet['patientid'];
        $patientname = $fet['patientname'];
        $treatmentname = $fet['treatmentname'];
        $auto_value = $fet['auto_value'];
        $note_other = $fet['note_other'];  
        $teeth = $fet['teeth'];
        $doctorname = $fet['doctorname'];
        $treatmentdate = $fet['treatmentdate']; 
        $note_other = $fet['note_other'];
        $amount = $fet['amount'];
        
?>


   <tr class='headinnertr'>

                                            <td class='headinnerpad'><?php
        echo date('d-m-Y', strtotime($fet['treatmentdate']));
?></td>



                                           <td class='headinnerpad'><?php
        echo $fet['doctorname'];
?></td>



                                           <td class='headinnerpad'><?php
        echo $fet['treatmentname'];
?></td>



                                            <td class='headinnerpad'><?php
        echo $fet['amount'];
?></td>



                                            <td class='headinnerpad'><?php
        echo "<div class='teet'><a href=\"javascript:alert('Tooth No: $teeth')\">$teeth</a></div>";
?></td>



                                             <td class='headinnerpad'><?php
        echo $fet['auto_value'];
?><?php
        echo $fet['note_other'];
?></td>                                         

                                              <td class='headinnerpad' ><a href="#" onClick="window.open('addestimate?patientid=<?php
        echo $_SESSION['patientid'];
?>&id=<?php
        echo $id;
?>','popup','width=1200,height=550,scrollbars=yes,resizable=no,toolbar=no,directories=no,location=no,menubar=no,status=no,screenX=250,screenY=280');"><img src="images/add.png" height="18" width="18" /></a></td>



                                </tr>
<?php
    }
}
?>


</table><center> <?php
if ($Msg != '')
    echo $Msg;
?></center> <?= $pagination ?>
 <table width="100%" border="0" cellpadding="0" cellspacing="0" >

  <tr>
    <td>
     <table width="100%" border="0" cellspacing="0" cellpadding="0" >
  <tr>
  <tr>

      </table> 


</td>

  </tr>

</table>

<br /><br />

 <div align="right"><button href="#collapse2" class="nav-toggle" style="color:#666666"><font color="#9999FF"><strong>Estimate</strong></font><img src="images/viewdetails.png" height="18" width="18" title="View details" /></button><a href="totalestimateprint?patientid=<?php
echo $_SESSION['patientid'];
?>" style="text-decoration:none" target="_blank"><img src="images/printer.png" height="18" width="18" /></a></div>

 <div id="collapse2">
 <p>


<table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center" style='border-left:1px solid #dddddd;border-right:1px solid #dddddd;'>

  <tr class="headtr">
<td width="10%" class="heading1">&nbsp;Date</td>
   <td width="21%" class="heading1">Treatment Name </td>
   <td width="8%" class="heading1">Amount</td>
   <td width="20%" class="heading1">Doctor Name </td>
    <td width="10%" class="heading1">Tooth No</td>
    <td width="15%" class="heading1">Notes</td>
       <td width="6%" class="heading1" align="center">Delete</td>
    <td width="10%" class="heading1" align="center" >Print</td>
  </tr>

  <?php

include 'config.php';

mysqli_query($dbcnx, "DROP TABLE totaltreatmentplan");

if (isset($_POST['name']))
    $names = explode(" ", $_POST['name']);

$id = $_SESSION['patientid'];

$clinicname = $_SESSION['clinicname'];

$query1 = "create table totaltreatmentplan(select id,patientname,patientid,treatmentname,teeth,note_other,auto_value,treatmentdate,doctorname,clinicname,amount,payment,fpayment from treatmentplan where patientid='$id' and   payment!='0' order by id desc)";


$result = mysqli_query($dbcnx, $query1) or die("Select error" . mysqli_error());

$tbl_name = "totaltreatmentplan";
$targetpage = "estimate.php";

include("pagefunction.php");

$check = mysqli_num_rows($result);



if ($check == 0) {  
    
    $Msg1 = "<font color='#CC3300'>No  Records Found!</font>";
    
} else {
    
    
    
    while ($fet = mysqli_fetch_array($result, MYSQLI_ASSOC)) { 
        
        $id = $fet['id'];
        $patname = $fet['patientname'];
        $patientid = $fet['patientid'];
        $treatment = $fet['treatmentname'];
        $doctorname = $fet['doctorname'];
        $teeth = $fet['teeth'];        
        $note_other = $fet['note_other'];
        $auto_value = $fet['auto_value'];  
        $fpayment = $fet['fpayment'];
        
        $paymentdate = str_replace('01-01-1970', '-', date('d-m-Y', strtotime($fet['treatmentdate'])));        
        
        
        echo " <tr class='headinnertr'>

                                           <td class='headinnerpad' >$paymentdate</td>



                                            <td class='headinnerpad' >$treatment</td>



                                            <td class='headinnerpad' >$fpayment</td>



                                             <td class='headinnerpad' >$doctorname</td>



                                            <td class='headinnerpad' ><div class='teet'><a href=\"javascript:alert('Tooth No: $teeth')\">$teeth</a></div></td>                                    <td class='headinnerpad' >$auto_value$note_other</td>



                                               <td class='headinnerpadimage'><a href=\"estimate_old?action=submit&patientid=$patientid & id=$id\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>    



                                                    <td class='headinnerpadimage'><a href=\"estimateprint?patientid=$patientid&id=$id\" target='_blank'><img src='images/printer.png' height='18' width='18'/></a></td>    



                                                                      



                                        



                                </tr>";
        
        
    }
}
?>



</table> <center> <?php
if ($Msg1 != '')
    echo $Msg1;
?></center> </p></div>
</form>



<?= $pagination ?>



<br /><br /><br />

   </td>
   </tr>
  <tr>
    <td class="rightbotlarge">&nbsp;</td>
  </tr>
</table>
</div>



<?php
include("footer.php");
?>


 <script language="javascript">

function sayHello()

{
alert("Treatment Done Details Are Successfully Saved-Thank You");
return true;
}
</script>



