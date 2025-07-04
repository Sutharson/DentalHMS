<?php
session_start();
if (empty($_SESSION['username']))
    echo "<script>window.location.href='index'</script>";
if (empty($_SESSION['clinicname']))
    echo "<script>window.location.href='index'</script>";
error_reporting(1);
include('config.php');
include('header.php');
$patientid = $_GET['patientid'];
$id        = $_GET['id'];
$sql = mysqli_query($dbcnx,"select * from temptreatmentplan where patientid='$patientid' and id='$id'") or die("select error" . mysqli_error());
$res  = mysqli_fetch_array($sql, MYSQLI_ASSOC);
$res1 = $res['note_other'];
if (isset($_POST['action']) == "Register") {
    
    $note_other = $_POST['note_other'];
    if ($note_other == '') {
        $emsg = "<font color='#CC3300'>Please Enter Your Notes</font>";
    } else {
        $ins = "update temptreatmentplan set
                
                 note_other='$note_other'
                               where  patientid='$patientid' and id='$id'
                  
                  ";
        $exqquery = mysqli_query($dbcnx,$ins) or die("Notes Information Update error" . mysqli_error());
    }
    if ($exqquery) {
        $emsg = "<font color='#009900'>Notes information Successfully Updated</font>";
    }
}
?>
<?php
include('menu.php');
?>

<div id="centercontent">

<div class="smallmenu"><a href="main">Home >> </a><a href="pendingcases" style="text-decoration:none">Pending Cases >></a>Edit Extraction Pending Cases</div>
<br>
<div class="gobackbutton"><a style="float:right" href="javascript:history.go(-1)">
          <img  src="images/Untitled-3.png" class="myButton" value="" alt="" title="Go Back"/></a></div> 
<table width="100%" border="0" cellpadding="0" cellspacing="0">
  <tr>
  
    <td width="73%" class="righttoplarge">&nbsp;</td>
  </tr>
  <tr>
  
   <td align="left" valign="top" class="rightmidlarge">
   <form name="newpatient" action="#" method="post">
<input type="hidden" name="action" value="Register"/> <fieldset><legend><b>Edit Extraction Pending Cases</b></legend>
      
      <table width="100%" border="0" cellpadding="0" cellspacing="5">
         <tr>
            <td width="26%">Notes</td>
            <td width="74%"><label><textarea name="note_other" cols="3" rows="5"><?php
echo $res['note_other'];
?></textarea>
                        </label></td>
            </tr>
            <tr>
             <td>&nbsp;&nbsp;</td>
              <td><input type="submit"  name="Register" value="Update" />&nbsp;&nbsp;
             <a href="extractionpendingcases" style="text-decoration:none"><input type="button"  name="Cancel" value="Cancel" /></a>
            </td>
          </tr>
        </table>
      </fieldset> </form><center><?php
if ($emsg != '')
    echo $emsg;
?></center>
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