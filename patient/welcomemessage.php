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
 <? 
 error_reporting(E_ALL);
ini_set("display_errors",1);
$clinicname=$_SESSION['clinicname'];
 include('config.php');
 
  date_default_timezone_set('Asia/Calcutta');
 
    $hour=date('His');
 //echo $hour;
  if($hour>=50000 && $hour<=120000)
	   {
	    echo "<div class='time2' align='center'>HAI"."&nbsp;&nbsp;&nbsp;".strtoupper($_SESSION['patientcode'])."&nbsp;&nbsp;&nbsp;"."Good Morning !!! "."&nbsp;&nbsp;&nbsp;</div>";
		}
		else if($hour>120000 && $hour<=170000)
		{
	echo "<div align='center' class='time2'>Hai"."&nbsp;&nbsp;&nbsp;".strtoupper($_SESSION['patientcode'])."&nbsp;&nbsp;&nbsp;"."Good After Noon !!! "."&nbsp;&nbsp;&nbsp;</div>";
	 }
	 else if($hour>170000 && $hour<=210000)
	 {
	  echo "<div align='center' class='time2'>Hai"."&nbsp;&nbsp;&nbsp;".strtoupper($_SESSION['patientcode'])."&nbsp;&nbsp;&nbsp;"."Good Evening !!! "."&nbsp;&nbsp;&nbsp;</div>";
	  }
	  else
	  {
	  	  echo "<div class='time' align='center'>HAI"."&nbsp;&nbsp;&nbsp;".strtoupper($_SESSION['patientcode'])."&nbsp;&nbsp;&nbsp;"."Good Night !!! "."&nbsp;&nbsp;&nbsp;</div>";
		  }  
		?>
	
