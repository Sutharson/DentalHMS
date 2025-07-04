<?php
	@ob_start();
	@session_start();
		
	$host = "localhost";
	$user = "chennaid";
	$pwd  = "``0909ECR+123cdc~~~";
	$dbname = "chennaid_broadway";
		
	$dbcnx = @mysql_connect($host,$user,$pwd);
	if (!$dbcnx) {
		echo( "<p>Unable to connect to the database server at this time.</p>" );
		exit();
	}	
	if (! @mysql_select_db($dbname) ) {
	echo( "<p>Unable to locate the mysql database at this time.</p>" );
	exit();
	}
	

?>