 <?php 
 if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['master_id']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(E_ALL);
ini_set("display_errors",1);
 include('config.php');
 $username=$_SESSION['username'];

  date_default_timezone_set('Asia/Calcutta');
 
    $hour=date('His');
 //echo $hour;
  if($hour>=50000 && $hour<=120000)
	   {
	    echo "<h2  style='text-shadow:  1px 0px 1px #000000;'><div class='glidetext'>HAI"."&nbsp;&nbsp;&nbsp;".$_SESSION['username']."&nbsp;&nbsp;&nbsp;"."Good Morning!!! "."&nbsp;&nbsp;&nbsp;</div></h2>";
		}
		else if($hour>120000 && $hour<=170000)
		{
	echo "<h2  style='text-shadow: 1px 0px 1px #000000;'><div class='glidetext'>HAI"."&nbsp;&nbsp;&nbsp;".$_SESSION['username']."&nbsp;&nbsp;&nbsp;"."Good After Noon!!! "."&nbsp;&nbsp;&nbsp;</div></h2>";
	 }
	 else if($hour>170000 && $hour<=210000)
	 {
	  echo "<h2  style='text-shadow:  1px 0px 1px #000000;'><div class='glidetext'>HAI"."&nbsp;&nbsp;&nbsp;".$_SESSION['username']."&nbsp;&nbsp;&nbsp;"."Good Evening!!! "."&nbsp;&nbsp;&nbsp;</div></h2>";
	  }
	  else
	  {
	  	  echo "<h2  style='text-shadow:  1px 0px 1px #000000;'><div class='glidetext'>HAI"."&nbsp;&nbsp;&nbsp;".$_SESSION['username']."&nbsp;&nbsp;&nbsp;"."Good Night!!! "."&nbsp;&nbsp;&nbsp;</div></h2>";
		  }  
		?>
	
