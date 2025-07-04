<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<?php

// $sdate = $_POST['startdate'];
// $sdate = str_replace('/', '-', $sdate);
// $sdate = date('Y-m-d', strtotime($sdate));

// $edate = $_POST['enddate'];
// $edate = str_replace('/', '-', $edate);
// $edate = date('Y-m-d', strtotime($edate));

?>

<!-- Auto Complete Styles and Scripts -->
<script type='text/javascript' src='js/jquery.autocomplete.js'></script>
<link rel="stylesheet" type="text/css" href="css/jquery.autocomplete.css" />
<link rel="stylesheet" href="css/autosugession.css" />
<!-- End Auto Complete Styles and Scripts -->

<link href="css/style2.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="style.css" type="text/css" media="screen" />

<link rel="alternate stylesheet" type="text/css" href="style/dark/style.css" title="styles1" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/red/style.css" title="styles2" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/orange/style.css" title="styles3" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/lightblue/style.css" title="styles4" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/green/style.css" title="styles5" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/brown/style.css" title="styles6" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/demo7/style.css" title="styles7" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/demo8/style.css" title="styles8" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/demo9/style.css" title="styles9" media="screen" />
<link rel="alternate stylesheet" type="text/css" href="style/demo10/style.css" title="styles10" media="screen" />

<script type='text/javascript' src='script/jquery-1.6.2.min.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/jquery-ui-1.8.12.custom.min.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/jquery.fancybox-1.3.4.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/pirobox_extended.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/common.js?ver=3.2.1'></script>
<script type='text/javascript' src='script/styleswitch.js?ver=3.2.1'></script>
<script type="text/javascript" src="js/displayhide.js"></script>

<script src="js/jquery-ui.js"></script>    
<link rel="stylesheet" type="text/css" href="style/tcal.css" />
<script type="text/javascript" src="js/tcal.js"></script>




 
<script src="Scripts/AC_RunActiveContent.js" type="text/javascript"></script>

    <!--Stylesheets-->
    <link rel="stylesheet" href="css/styles.css">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Print</title>
<style type="text/css">
body{ font-family:Arial, Helvetica, sans-serif; font-size:12px; color: #000000; background:
#FFFFFF;}
.headtr{ 
    background:#666666; 
    font-family:Arial, Helvetica, sans-serif ; 
    text-align:left; 
    font-size:12px; 
    font-weight:bold; 
    height:30px; 
    color:#FFFFFF; 
    border-top:1px solid #000000;
     }    
    
.headinnertr{ 
    background: #ffffff; 
    font-family:verdana,arial,sans-serif ;
    text-align:left; 
    font-size:11px; 
    font-weight:normal; 
    height:30px; 
    color: #333333;
    padding-left:10px; 
    border-bottom:1px solid  #CCCCCC; 
    background: url(../images/trreapet.jpg) bottom repeat-x }

.headinnertr:hover{ 
    background: #dbe6e8; 
    font-family:verdana,arial,sans-serif; 
    font-size:11px; 
    font-weight:normal; 
    height:30px; 
    color: #333333; 
    padding-left:10px;}


.headinnertrinactive{  
    font-family:verdana,arial,sans-serif ; 
    font-size:11px; 
    font-weight:normal; 
    height:60px; color: #333333;
    padding-left:10px; 
    border-bottom:1px solid  #CCCCCC; 
    background:#fdd8c1 url(../images/headinactive.png) bottom repeat-x ; 
    text-align:left;
}
.headinnertrinactive:hover{ 
    background: #dbe6e8; 
    font-family:verdana,arial,sans-serif; 
    font-size:11px; 
    font-weight:normal; 
    height:60px; 
    color: #333333; 
    padding-left:10px;
    }
.headinnerpadinactive{  
    height:60px; 
    padding-left:5px;
    text-align:left; }

.headinnerpad{  
    padding-top:5px; 
    padding-bottom:5px; 
    padding-left:5px;
    text-align:left; }
    
.headinnerpadimage    {padding-left:5px;text-align: center; }

</style>
</head>

<?php
// session_start();
// if (empty($_SESSION['username']))
//     echo "<script>window.location.href='index.php'</script>";   //$#kaviya
// if (empty($_SESSION['clinicname']))
//     echo "<script>window.location.href='index.php'</script>";
// $clinicname = $_SESSION['clinicname'];
error_reporting(1);
include("config.php");
date_default_timezone_set('Asia/Calcutta');
$start = date('F');
if (isset($_GET['action']) == "delete") {
    $did  = $_GET['patientid'];
    $did1 = $_GET['id'];
    $sql  = "update temptreatmentplan set treatmentname=replace(treatmentname,'Extraction','') where  treatmentname like 'Extraction%' and patientid='$did' and id='$did1'";
    $exqquery4 = mysqli_query($dbcnx, $sql) or die("update error" . mysqli_error());
}
if ($exqquery4) {
    echo "<script>window.location.href='extractionpendingcases.php'</script>";
}
?>
<body onLoad="window.print();">

<table width="700px" style="border:1px solid #BFBFBF ; padding:10px;" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td valign="top">
      </td>
  </tr>
  <tr>
    <td valign="top">
    <table width="687" >
   <form method="POST" id="cms" action="" onSubmit="return sayHello()">
  <tr>
    <td width="48%" height="36" align="right">&nbsp;Starting Date&nbsp;&nbsp;:&nbsp;&nbsp; <input type="text" name="startdate" id="startdate" class="tcal" readonly="readonly"  value="<?php
echo date('d-m-Y');
?>" style="width:135px;height:20px;font-weight:bold;color:#9999FF;" />&nbsp;&nbsp;</td>
    <td width="51%">Ending Date&nbsp;&nbsp;:&nbsp;&nbsp; <input type="text"  class="tcal"  name="enddate" id="enddate" readonly="readonly"  value="<?php
echo date('d-m-Y');
?>" style="width:135px;height:20px;font-weight:bold;color:#9999FF;" />&nbsp;&nbsp&nbsp;</td>
   <td width="51%"><input type="submit" name="date"  id="Consultation" value="Submit" /></td>
  </tr>
  </form>
</table>

    </td>
  </tr>
  <tr>
    <td>
    <div align="center">
        <h2><strong>List Of Extraction Pending Cases</strong>&nbsp;&nbsp;&nbsp;&nbsp;<?php
echo $start;
?></h2>
    </div>
     <form name="" action="" method="post">
    <table  width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
  <tr class="headtr">
   <td width="10%" class="heading1">&nbsp;Reg.No</td>
     <td width="20%" class="heading1">&nbsp;Patient Name & mobile no</td>
     <td width="15%" class="heading1">&nbsp;Clinicname</td>
     <td width="20%" class="heading1">&nbsp;Procedure</td>
      <td width="25%" class="heading1">&nbsp;Notes</td>
      <td width="5%" class="heading1">&nbsp;manage</td>
      
      
  </tr>
  </table> </td>
  </tr>
  <tr>
    <td><table width='100%' border='0'   align='center' cellpadding='0' cellspacing='0'  style='border-left:1px solid #dddddd;border-bottom:1px solid #dddddd;border-right:1px solid #dddddd'>
  <?php
include 'config.php';
$clinicname = $_SESSION['clinicname'];
mysqli_query($dbcnx,"truncate table extractionpendingcases");
$query = "insert into extractionpendingcases(patientid,patientname,clinicname,treatmentname,note_other,treatmentdate)select id,patientname,clinicname,treatmentname,note_other,treatmentdate from treatmentplan where treatmentname like 'Extraction%'";
$result = mysqli_query($dbcnx, $query) or die("Select error" . mysqli_error());

date_default_timezone_set('Asia/Calcutta');
$sdate = $_POST['startdate'];

$edate                = $_POST['enddate'];
$first_day_this_month = $sdate; // hard-coded '01' for first day
$last_day_this_month  = $edate;

$query1 = "select * from extractionpendingcases where treatmentdate between  '$first_day_this_month' and '$last_day_this_month' and clinicname='$clinicname'";
//echo "select sid,tid,patientname,clinicname,treatmentname,note_other,treatmentdate from extractionpendingcases where treatmentdate between  '$first_day_this_month' and '$last_day_this_month' and clinicname='$clinicname' and  treatmentname like 'Extraction%' and sid = '$delid'" ;
$result1 = mysqli_query($dbcnx, $query1) or die("Select error" . mysqli_error());
$check = mysqli_num_rows($result1);
if ($check == 0) {
    $Msg = "<font color='#CC3300'>No Records Found!</font>";
    
} else {
    while ($fet = mysqli_fetch_array($result1, MYSQLI_ASSOC)) {
        //$sid=$fet['sid'];
        //$id=$fet['tid'];
        $patientid     = $fet['patientid'];
        $patientname   = $fet['patientname'];
        $clinicname    = $fet['clinicname'];
        $treatmentname = $fet['treatmentname'];
        $note_other    = $fet['note_other'];
        $sql = mysqli_query($dbcnx, "select patientid,patientname,mobileno from patient_registeration where patientname='$patientname'") or die("select error" . mysqli_error());
        
        $resmob  = mysqli_fetch_array($sql, MYSQLI_ASSOC);
        $resmob1 = $resmob['mobileno'];
        $respat  = $resmob['patientid'];
        
        $sql23 = mysqli_query($dbcnx, "select patientid,doctorname from  treatmentplan where patientid='$respat' and treatmentname = '$treatmentname' ") or die("select error" . mysql_error());
        
        
        $resdoc1 = mysqli_fetch_array($sql23, MYSQLI_ASSOC);
        $resdoc1 = $resdoc1['doctorname'];
        
        echo "<tr class='headinnertr'>                
                               <td class='headinnerpad' width='10%'>$respat</td>
                                              <td class='headinnerpad' width='20%'>$patientname<br/>$resmob1 </td>
                                                <td class='headinnerpad' width='15%'>$clinicname-$resdoc1</td>
                                               <td class='headinnerpad' width='20%'>$treatmentname</td>
                                            <td class='headinnerpad' width='25%'>$note_other</td>
                                              <td class='headinnerpad' width='5%'><a href=\"editextractionpendingcases.php?patientid=$respat&id=$id\" style='text-decoration:none'><img src='images/1349441595_document_edit.png' height='18' width='18' /></a></td>
                                              <td class='headinnerpad'width='5%'><a href=\"extractionpendingcases.php?action=delete&patientid=$respat&id=$id\" onClick=\"if( confirm('Do You Want To Delete This Record?')) { return true; }  else { return false; }\"><img src='images/icon/1355122016_delete.png' height='18' width='18'></a></td>    
                                                                                  
                                                            
                                        
                                </tr>";
    }
}
?>
                               
</table></form></td>
  </tr>
</table>
<table><tr><td><a href="export2.php?sdate=<?php
echo $sdate;
?>&edate=<?php
echo $edate;
?>"><input type="button" value="Download" name="download" id="downaload" /></a></td></tr></table>
<?= $pagination ?> 


</body>
</html>




