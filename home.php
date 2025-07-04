<?php
session_start();
if(empty($_SESSION['username']))
echo"<script>window.location.href='index.php'</script>";
if(empty($_SESSION['clinicname']))
echo"<script>window.location.href='index.php'</script>";
error_reporting(E_ALL);
ini_set("display_errors",1);
$clinicname=$_SESSION['clinicname'];
 include('config.php');
include("header1.php");
?>

<link rel="stylesheet" href="css/styles.css">
<div id="modal">
	<div id="heading">
		Renewed Date
	</div>

	<div id="content">
		<p><?php include 'welcomemessage.php' ?></p>

		<a href="main.php" class="button2 green2 close"><img src="images/tick.png">Click Here to Home </a>
        
	</div>
</div>

<script src="js/jquery.reveal.js"></script>

	<script type="text/javascript">
		$(document).ready(function() {
			$('#button').ready(function(e) { // Button which will activate our modal
			   	$('#modal').reveal({ // The item which will be opened with reveal
				  	animation: 'fade',                   // fade, fadeAndPop, none
					animationspeed: 600,                       // how fast animtions are
					closeonbackgroundclick: false,              // if you click background will modal close?
					dismissmodalclass: 'close'    // the class of a button or element that will close an open modal
				});
			return false;
			});
		});
		
		

	</script>

