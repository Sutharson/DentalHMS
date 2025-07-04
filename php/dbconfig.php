<?php
class DBConnection{
	function getConnection(){
	// 	echo "LOG ERROR"
	//   //change to your database server/user name/password
	// 	mysqli_connect("localhost","chennaid","``0909ECR+123cdc~~~") or
    //      die("Could not connect: " . mysqli_error());
    // //change to your database name
	// 	mysqli_select_db("newoms") or 
	// 	     die("Could not select database: " . mysqli_error());


	$host = "localhost";
    $user = "chennaid_root";
    $pwd = "``0909ECR+123cdc~~~";
    $dbname = "newoms";

	 // Create connection
	 $dbcnx = @mysqli_connect($host, $user, $pwd);

	 // Check connection
	 if (!$dbcnx) {
	        die("Connection failed: " . mysqli_connect_error());
			echo( "<p>Unable to connect to the database server at this time.</p>" );
	 		exit();
	 }else{ 
		// echo "Connected successfully  <br>";
		
		//Select Database
		 $dbSelect = @mysqli_select_db($dbcnx, $dbname);
		 
		if($dbSelect){
			//echo "db selected successfully  <br>";
		}else{
			echo( "<p>Unable to locate the mysql database at this time.</p>" );
			exit();
		}
	 }

	}
}
?>


