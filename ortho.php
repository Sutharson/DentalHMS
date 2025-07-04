<?php 
error_reporting(1);
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
$clinicname=$_SESSION['clinicname'];

$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,treatment,clinicname,patname,patientid from treatmentdone where pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$date-$month-$year' and   treatment = 'Ortho' and  clinicname='$result1' and patname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if(isset($_POST['Ortho']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1)) && (!empty($RCT) || !empty($RCT1)) ) // all non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />prosthesis( $prosthesis $prosthesis1)<br />ortho($ortho $ortho1)<br /> esthetic($esthetic $esthetic1)<br />RCT($RCT $RCT1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Ortho']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1))  && (empty($RCT) || empty($RCT1))) //5 empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />prosthesis( $prosthesis $prosthesis1)<br />ortho($ortho $ortho1)<br />esthetic($esthetic $esthetic1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Ortho']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (empty($esthetic) || empty($esthetic1)) && (!empty($RCT) || !empty($RCT1)) ) //4 empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />prosthesis( $prosthesis $prosthesis1)<br />ortho($ortho $ortho1)<br />RCT($RCT $RCT1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Ortho']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1)) && (!empty($RCT) || !empty($RCT1)) ) //3 empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />prosthesis( $prosthesis $prosthesis1)<br />esthetic($esthetic $esthetic1)<br />RCT($RCT $RCT1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Ortho']) && $res==0 &&  (!empty($fill) || !empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1)) && (!empty($RCT) || !empty($RCT1)) ) // 2nd empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />ortho($ortho $ortho1)<br />esthetic($esthetic $esthetic1) <br />RCT($RCT $RCT1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}

elseif(isset($_POST['Ortho']) &&  $res==0 && (empty($fill) || empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1)) && (!empty($RCT) || !empty($RCT1))) //1 empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'prosthesis( $prosthesis $prosthesis1)<br />ortho($ortho $ortho1)<br />esthetic($esthetic $esthetic1) <br />RCT($RCT $RCT1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Ortho']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (empty($esthetic) || empty($esthetic1)) && (empty($RCT) || empty($RCT1)) ) //1,2 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />prosthesis( $prosthesis $prosthesis1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Ortho']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (empty($esthetic) || empty($esthetic1)) && (empty($RCT) || empty($RCT1))) //1,3 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />ortho($ortho $ortho1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}

elseif(isset($_POST['Ortho']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1)) && (empty($RCT) || empty($RCT1))) //1,4 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />esthetic($esthetic $esthetic1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Ortho']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (empty($esthetic) || empty($esthetic1)) && (!empty($RCT) || !empty($RCT1))) //1,5 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />RCT($RCT $RCT1)<br />
'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Ortho']) && $res==0 &&  (empty($fill) || empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (empty($esthetic) || empty($esthetic1)) && (empty($RCT) || empty($RCT1))) //2,3 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'prosthesis( $prosthesis $prosthesis1)<br />ortho($ortho $ortho1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}

elseif(isset($_POST['Ortho']) &&  $res==0 && (empty($fill) || empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1))  && (empty($RCT) || empty($RCT1))) //2,4 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'prosthesis( $prosthesis $prosthesis1)<br />esthetic($esthetic $esthetic1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}elseif(isset($_POST['Ortho']) && $res==0 &&  (empty($fill) || empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (empty($esthetic) || empty($esthetic1)) && (!empty($RCT) || !empty($RCT1)) ) //2,5 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'prosthesis( $prosthesis $prosthesis1)<br />RCT($RCT $RCT1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}elseif(isset($_POST['Ortho']) &&  $res==0 && (empty($fill) || empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1)) && (empty($RCT) || empty($RCT1)) ) //3,4 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'ortho($ortho $ortho1)<br />esthetic($esthetic $esthetic1)<br />
'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}elseif(isset($_POST['Ortho']) &&  $res==0 && (empty($fill) || empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (empty($esthetic) || empty($esthetic1)) && (!empty($RCT) || !empty($RCT1))) //3,5 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'ortho($ortho $ortho1)<br />RCT($RCT $RCT1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}elseif(isset($_POST['Ortho']) &&  $res==0 && (empty($fill) || empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1))  && (!empty($RCT) || !empty($RCT1))) //4,5 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'esthetic($esthetic $esthetic1)<br />RCT($RCT $RCT1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Ortho']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (empty($esthetic) || empty($esthetic1))  && (empty($RCT) || empty($RCT1))) //1 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Ortho']) &&  $res==0 && (empty($fill) || empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (empty($esthetic) || empty($esthetic1))  && (empty($RCT) || empty($RCT1))) //2 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'prosthesis( $prosthesis $prosthesis1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Ortho']) &&  $res==0 && (empty($fill) || empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (empty($esthetic) || empty($esthetic1))  && (empty($RCT) || empty($RCT1))) //3 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'ortho($ortho $ortho1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Ortho']) &&  $res==0 && (empty($fill) || empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1))  && (empty($RCT) || empty($RCT1))) //4 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'esthetic($esthetic $esthetic1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Ortho']) &&  $res==0 && (empty($fill) || empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (empty($esthetic) || empty($esthetic1))  && (!empty($RCT) || !empty($RCT1))) //5 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'RCT($RCT $RCT1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Ortho']) &&  $res==0 && (empty($fill) || empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (empty($esthetic) || empty($esthetic1))  && (empty($RCT) || empty($RCT1))) //all empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
?>

<?php 
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index'</script>";
$clinicname=$_SESSION['clinicname'];

$sql1=mysqli_query($dbcnx, "select pat_type,type,teeth,paymentdate,treatment,clinicname,patname,patientid from treatmentdone where pat_type = '$rad' and type = '$res3' and teeth = '$res1' and  paymentdate = '$date-$month-$year' and   treatment = 'Ortho' and  clinicname='$result1' and patname = '$patientname' and patientid='$id'") or die("select error".mysqli_error());
$res=mysqli_num_rows($sql1);
if($res>0)
{
}
else if(isset($_POST['Orthoc']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1)) && (!empty($RCT) || !empty($RCT1)) ) // all non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />prosthesis( $prosthesis $prosthesis1)<br />ortho($ortho $ortho1)<br /> esthetic($esthetic $esthetic1)<br />RCT($RCT $RCT1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Orthoc']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1))  && (empty($RCT) || empty($RCT1))) //5 empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />prosthesis( $prosthesis $prosthesis1)<br />ortho($ortho $ortho1)<br />esthetic($esthetic $esthetic1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Orthoc']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (empty($esthetic) || empty($esthetic1)) && (!empty($RCT) || !empty($RCT1)) ) //4 empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />prosthesis( $prosthesis $prosthesis1)<br />ortho($ortho $ortho1)<br />RCT($RCT $RCT1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Orthoc']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1)) && (!empty($RCT) || !empty($RCT1)) ) //3 empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />prosthesis( $prosthesis $prosthesis1)<br />esthetic($esthetic $esthetic1)<br />RCT($RCT $RCT1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Orthoc']) && $res==0 &&  (!empty($fill) || !empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1)) && (!empty($RCT) || !empty($RCT1)) ) // 2nd empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />ortho($ortho $ortho1)<br />esthetic($esthetic $esthetic1) <br />RCT($RCT $RCT1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}

elseif(isset($_POST['Orthoc']) &&  $res==0 && (empty($fill) || empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1)) && (!empty($RCT) || !empty($RCT1))) //1 empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'prosthesis( $prosthesis $prosthesis1)<br />ortho($ortho $ortho1)<br />esthetic($esthetic $esthetic1) <br />RCT($RCT $RCT1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Orthoc']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (empty($esthetic) || empty($esthetic1)) && (empty($RCT) || empty($RCT1)) ) //1,2 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />prosthesis( $prosthesis $prosthesis1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Orthoc']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (empty($esthetic) || empty($esthetic1)) && (empty($RCT) || empty($RCT1))) //1,3 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />ortho($ortho $ortho1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}

elseif(isset($_POST['Orthoc']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1)) && (empty($RCT) || empty($RCT1))) //1,4 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />esthetic($esthetic $esthetic1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Orthoc']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (empty($esthetic) || empty($esthetic1)) && (!empty($RCT) || !empty($RCT1))) //1,5 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />RCT($RCT $RCT1)<br />
'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Orthoc']) && $res==0 &&  (empty($fill) || empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (empty($esthetic) || empty($esthetic1)) && (empty($RCT) || empty($RCT1))) //2,3 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'prosthesis( $prosthesis $prosthesis1)<br />ortho($ortho $ortho1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}

elseif(isset($_POST['Orthoc']) &&  $res==0 && (empty($fill) || empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1))  && (empty($RCT) || empty($RCT1))) //2,4 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'prosthesis( $prosthesis $prosthesis1)<br />esthetic($esthetic $esthetic1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}elseif(isset($_POST['Orthoc']) && $res==0 &&  (empty($fill) || empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (empty($esthetic) || empty($esthetic1)) && (!empty($RCT) || !empty($RCT1)) ) //2,5 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'prosthesis( $prosthesis $prosthesis1)<br />RCT($RCT $RCT1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}elseif(isset($_POST['Orthoc']) &&  $res==0 && (empty($fill) || empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1)) && (empty($RCT) || empty($RCT1)) ) //3,4 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'ortho($ortho $ortho1)<br />esthetic($esthetic $esthetic1)<br />
'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());

}elseif(isset($_POST['Orthoc']) &&  $res==0 && (empty($fill) || empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (empty($esthetic) || empty($esthetic1)) && (!empty($RCT) || !empty($RCT1))) //3,5 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'ortho($ortho $ortho1)<br />RCT($RCT $RCT1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}elseif(isset($_POST['Orthoc']) &&  $res==0 && (empty($fill) || empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1))  && (!empty($RCT) || !empty($RCT1))) //4,5 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'esthetic($esthetic $esthetic1)<br />RCT($RCT $RCT1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Orthoc']) &&  $res==0 && (!empty($fill) || !empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (empty($esthetic) || empty($esthetic1))  && (empty($RCT) || empty($RCT1))) //1 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'filling($fill $fill1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Orthoc']) &&  $res==0 && (empty($fill) || empty($fill1)) && (!empty($prosthesis) || !empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (empty($esthetic) || empty($esthetic1))  && (empty($RCT) || empty($RCT1))) //2 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'prosthesis( $prosthesis $prosthesis1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Orthoc']) &&  $res==0 && (empty($fill) || empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (!empty($ortho) || !empty($ortho1)) && (empty($esthetic) || empty($esthetic1))  && (empty($RCT) || empty($RCT1))) //3 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'ortho($ortho $ortho1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Orthoc']) &&  $res==0 && (empty($fill) || empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (!empty($esthetic) || !empty($esthetic1))  && (empty($RCT) || empty($RCT1))) //4 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'esthetic($esthetic $esthetic1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Orthoc']) &&  $res==0 && (empty($fill) || empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (empty($esthetic) || empty($esthetic1))  && (!empty($RCT) || !empty($RCT1))) //5 non empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id',auto_value = 'RCT($RCT $RCT1)<br />'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());
$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
elseif(isset($_POST['Orthoc']) &&  $res==0 && (empty($fill) || empty($fill1)) && (empty($prosthesis) || empty($prosthesis1)) && (empty($ortho) || empty($ortho1)) && (empty($esthetic) || empty($esthetic1))  && (empty($RCT) || empty($RCT1))) //all empty
{

$query ="insert into treatmentdone set pat_type = '$rad',type = '$res3',teeth = '$res1', paymentdate = '$date-$month-$year', note_other = '$others $others1', treatment = 'Ortho',   clinicname='$result1', patname = '$patientname',doctorname='$doctorname',patientid='$id'";
$exqquery=mysqli_query($dbcnx, $query) or die("insert error".mysqli_error());

$query ="delete from temptreatmentplan where  treatmentname = 'Ortho'";
$exqquery=mysqli_query($dbcnx, $query) or die("delete error".mysqli_error());
}
?>