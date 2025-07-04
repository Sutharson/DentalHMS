 <style>
 .time2
 {
	 font-size:16px;
	 font-family: "Segoe UI Web Semibold","Segoe UI Web Regular","Segoe UI","Helvetica Neue",Arial;
	 font-weight: 600;    
	 padding-bottom: 6px;
	 color:#2672EC;
	 
	 
 }
 </style>
 <?php 
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(E_ALL);
ini_set("display_errors",1);
$clinicname=$_SESSION['clinicname'];
$username=$_SESSION['username'];
 include('config.php');
 
  date_default_timezone_set('Asia/Calcutta');
  
  $sql=mysqli_query($dbcnx,"select max(logid) as logid from logreport where username='$username' and clinicname='$clinicname' and logoutdate!='' order by logid desc") or die("select error".mysqli_error());
 $res=mysqli_fetch_array($sql,MYSQLI_ASSOC); $res1=$res['logid']; $res5=$res1-1;   $sql1=mysqli_query($dbcnx,"select logindate from logreport where logid='$res5'") or die("select error".mysqli_error()); $res2=mysqli_fetch_array($sql1,MYSQLI_ASSOC); $res4=mysqli_num_rows($sql1);   
 
    $hour=date('His');
 //echo $hour;
  if($hour>=50000 && $hour<=120000)
	   {
	    echo "<div class='time2' align='center'>HAI"."&nbsp;&nbsp;&nbsp;".strtoupper($_SESSION['username'])."&nbsp;&nbsp;&nbsp;"."Good Morning !!!  "."<br>"."Last Login :"."&nbsp;&nbsp;".$res3= date("d-m-Y h:i:s a", strtotime($res2['logindate']))."&nbsp;&nbsp;&nbsp;</div>";
		}
		else if($hour>120000 && $hour<=170000)
		{
	echo "<div align='center' class='time2'>Hai"."&nbsp;&nbsp;&nbsp;".strtoupper($_SESSION['username'])."&nbsp;&nbsp;&nbsp;"."Good After Noon !!! "."<br>"."Last Login :"."&nbsp;&nbsp;".$res3= date("d-m-Y h:i:s a", strtotime($res2['logindate']))."&nbsp;&nbsp;&nbsp;</div>";
	 }
	 else if($hour>170000 && $hour<=210000)
	 {
	  echo "<div align='center' class='time2'>Hai"."&nbsp;&nbsp;&nbsp;".strtoupper($_SESSION['username'])."&nbsp;&nbsp;&nbsp;"."Good Evening !!! "."<br>"."Last Login :"."&nbsp;&nbsp;".$res3= date("d-m-Y h:i:s a", strtotime($res2['logindate']))."&nbsp;&nbsp;&nbsp;</div>";
	  }
	  else
	  {
	  	  echo "<div class='time' align='center'>HAI"."&nbsp;&nbsp;&nbsp;".strtoupper($_SESSION['username'])."&nbsp;&nbsp;&nbsp;"."Good Night !!! "."<br>"."Last Login :"."&nbsp;&nbsp;".$res3= date("d-m-Y h:i:s a", strtotime($res2['logindate']))."&nbsp;&nbsp;&nbsp;</div>";
		  }  
		?>
	
