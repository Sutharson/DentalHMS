<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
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
session_start();
if (empty($_SESSION['username']))
    echo "<script>window.location.href='index.php'</script>";
error_reporting(1);
include("config.php");
date_default_timezone_set('Asia/Calcutta');
$start = date('F');

?>
<body onLoad="window.print();">

<table width="700px" style="border:1px solid #BFBFBF ; padding:10px;" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td valign="top">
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
   <td width="10%" class="heading1">&nbsp;S.No</td>
    <td width="20%" class="heading1">&nbsp;Patient Name & mobile no</td>
     <td width="15%" class="heading1">&nbsp;Clinicname</td>
     <td width="20%" class="heading1">&nbsp;Procedure</td>
      <td width="25%" class="heading1">&nbsp;Notes</td>
    
      
      
  </tr>
  </table> </td>
  </tr>
  <tr>
    <td><table width='100%' border='0'   align='center' cellpadding='0' cellspacing='0'  style='border-left:1px solid #dddddd;border-bottom:1px solid #dddddd;border-right:1px solid #dddddd'>
  <?php
include 'config.php';
mysqli_query($dbcnx,"truncate table extractionpendingcases");
$query = "insert into extractionpendingcases(tid,patientname,clinicname,treatmentname,note_other,treatmentdate)select id,patientname,clinicname,treatmentname,note_other,treatmentdate from temptreatmentplan where treatmentname like 'Extraction%'";
$result = mysqli_query($dbcnx, $query) or die("Select error".mysqli_error());
date_default_timezone_set('Asia/Calcutta');
$x      = date('d-m-Y', strtotime('first day of this month'));
//echo $x;
$y      = date('d-m-Y', strtotime('last day of this month'));
$query1 = "select sid,tid,patientname,clinicname,treatmentname,note_other,treatmentdate from extractionpendingcases where treatmentdate between '$x' and '$y' and treatmentname like 'Extraction%'";
$result1 = mysqli_query($dbcnx, $query1) or die("Select error" . mysqli_error());
$check = mysqli_num_rows($result1);
if ($check == 0) {
    $Msg = "<font color='#CC3300'>No Records Found!</font>";
    
} else {
    while ($fet = mysqli_fetch_array($result1, MYSQLI_ASSOC)) {
        $sid           = $fet['sid'];
        $id            = $fet['tid'];
        $patientid     = $fet['patientid'];
        $patientname   = $fet['patientname'];
        $clinicname    = $fet['clinicname'];
        $treatmentname = $fet['treatmentname'];
        $note_other    = $fet['note_other'];
        $sql = mysqli_query($dbcnx, "select patientid,patientname,mobileno from patient_registeration where patientname='$patientname'") or die("select error" . mysqli_error());
        $resmob  = mysqli_fetch_array($sql, MYSQLI_ASSOC);
        $resmob1 = $resmob['mobileno'];
        $respat  = $resmob['patientid'];
        echo "<tr class='headinnertr'>                
                               <td class='headinnerpad' width='10%'>$sid</td>
                                              <td class='headinnerpad' width='20%'>$patientname<br/>$resmob1 </td>
                                              <td class='headinnerpad' width='15%'>$clinicname</td>
                                               <td class='headinnerpad' width='20%'>$treatmentname</td>
                                            <td class='headinnerpad' width='25%'>$note_other</td>
                                                
                                                                                  
                                                            
                                        
                                </tr>";
    }
}
?>
                               
</table></form></td>
  </tr>
</table>
<?php= $pagination ?> 


</body>
</html>





